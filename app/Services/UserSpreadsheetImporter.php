<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use ZipArchive;

class UserSpreadsheetImporter
{
    private const REQUIRED_HEADERS = [
        'name_user',
        'email',
        'matricule',
        'phone_number',
        'date_of_birth',
        'sexe',
        'id_departement',
        'password',
    ];

    public function import(UploadedFile $file): int
    {
        $rows = strtolower($file->getClientOriginalExtension()) === 'csv'
            ? $this->readCsv($file->getRealPath())
            : $this->readXlsx($file->getRealPath());

        $headers = array_map(
            fn ($header) => strtolower(trim((string) $header, " \t\n\r\0\x0B\xEF\xBB\xBF")),
            array_shift($rows) ?? []
        );

        foreach (self::REQUIRED_HEADERS as $requiredHeader) {
            if (! in_array($requiredHeader, $headers, true)) {
                throw ValidationException::withMessages([
                    'fichier' => "La colonne obligatoire « {$requiredHeader} » est absente.",
                ]);
            }
        }

        if (count($rows) > 2000) {
            throw ValidationException::withMessages([
                'fichier' => 'Le fichier ne peut pas contenir plus de 2 000 lignes.',
            ]);
        }

        $validRows = [];
        $errors = [];
        $seenEmails = [];
        $seenMatricules = [];

        foreach ($rows as $index => $values) {
            if (count(array_filter($values, fn ($value) => $value !== null && trim((string) $value) !== '')) === 0) {
                continue;
            }

            $row = array_combine($headers, array_pad(array_slice($values, 0, count($headers)), count($headers), null));

            if (is_numeric($row['date_of_birth'] ?? null)) {
                $row['date_of_birth'] = (new \DateTimeImmutable('1899-12-30'))
                    ->modify('+'.(int) $row['date_of_birth'].' days')
                    ->format('Y-m-d');
            }

            $validator = Validator::make($row, [
                'name_user' => ['required', 'string', 'max:120'],
                'last_name_user' => ['nullable', 'string', 'max:120'],
                'email' => ['required', 'email', 'max:190', 'unique:users,email'],
                'matricule' => ['required', 'string', 'max:30', 'unique:users,matricule'],
                'phone_number' => ['required', 'string', 'max:20'],
                'date_of_birth' => ['required', 'date', 'before:today'],
                'sexe' => ['required', 'in:M,F'],
                'id_departement' => ['required', 'integer', 'exists:departement,id_departement'],
                'password' => ['required', 'string', 'min:8'],
            ]);

            $email = strtolower((string) ($row['email'] ?? ''));
            $matricule = strtolower((string) ($row['matricule'] ?? ''));
            if ($email !== '' && isset($seenEmails[$email])) {
                $validator->errors()->add('email', 'Cette adresse e-mail apparaît plusieurs fois dans le fichier.');
            }
            if ($matricule !== '' && isset($seenMatricules[$matricule])) {
                $validator->errors()->add('matricule', 'Ce matricule apparaît plusieurs fois dans le fichier.');
            }

            if ($validator->fails()) {
                foreach ($validator->errors()->all() as $message) {
                    $errors['ligne_'.($index + 2)][] = $message;
                }

                continue;
            }

            $seenEmails[$email] = true;
            $seenMatricules[$matricule] = true;
            $validRows[] = $validator->validated();
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        if ($validRows === []) {
            throw ValidationException::withMessages([
                'fichier' => 'Le fichier ne contient aucune ligne utilisateur valide.',
            ]);
        }

        DB::transaction(function () use ($validRows): void {
            foreach ($validRows as $row) {
                $row['password'] = Hash::make($row['password']);
                User::create($row);
            }
        });

        return count($validRows);
    }

    private function readCsv(string $path): array
    {
        $handle = fopen($path, 'rb');

        if ($handle === false) {
            throw ValidationException::withMessages([
                'fichier' => 'Le fichier CSV ne peut pas être lu.',
            ]);
        }

        $firstLine = fgets($handle);
        rewind($handle);
        $delimiter = substr_count((string) $firstLine, ';') > substr_count((string) $firstLine, ',') ? ';' : ',';
        $rows = [];

        while (($row = fgetcsv($handle, 0, $delimiter, '"', '')) !== false) {
            $rows[] = $row;
        }

        fclose($handle);

        return $rows;
    }

    private function readXlsx(string $path): array
    {
        $archive = new ZipArchive;

        if ($archive->open($path) !== true) {
            throw ValidationException::withMessages([
                'fichier' => 'Le fichier Excel est illisible ou endommagé.',
            ]);
        }

        try {
            $workbook = $this->readXml($archive, 'xl/workbook.xml');
            $relationships = $this->readXml($archive, 'xl/_rels/workbook.xml.rels');
            $workbookNamespace = $workbook->getNamespaces(true)[''] ?? '';
            $packageNamespace = 'http://schemas.openxmlformats.org/package/2006/relationships';
            $relationshipNamespace = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';
            $sheet = $workbook->children($workbookNamespace)->sheets->children($workbookNamespace)->sheet[0] ?? null;

            if ($sheet === null) {
                throw ValidationException::withMessages([
                    'fichier' => 'Le classeur Excel ne contient aucune feuille.',
                ]);
            }

            $relationshipId = (string) $sheet->attributes($relationshipNamespace)['id'];
            $target = null;
            foreach ($relationships->children($packageNamespace)->Relationship as $relationship) {
                if ((string) $relationship['Id'] === $relationshipId) {
                    $target = (string) $relationship['Target'];
                    break;
                }
            }

            if ($target === null || str_contains($target, '..') || str_contains($target, '\\')) {
                throw ValidationException::withMessages([
                    'fichier' => 'La première feuille du classeur Excel est invalide.',
                ]);
            }

            $sheetPath = 'xl/'.ltrim($target, '/');
            $sheetPath = str_replace('xl/xl/', 'xl/', $sheetPath);
            $worksheet = $this->readXml($archive, $sheetPath);
            $sharedStrings = [];

            if ($archive->locateName('xl/sharedStrings.xml') !== false) {
                $stringTable = $this->readXml($archive, 'xl/sharedStrings.xml');
                $stringNamespace = $stringTable->getNamespaces(true)[''] ?? '';

                foreach ($stringTable->children($stringNamespace)->si as $item) {
                    $text = '';
                    foreach ($item->children($stringNamespace) as $part) {
                        $text .= $part->getName() === 'r'
                            ? (string) $part->children($stringNamespace)->t
                            : (string) $part;
                    }
                    $sharedStrings[] = $text;
                }
            }

            $rows = [];
            $worksheetNamespace = $worksheet->getNamespaces(true)[''] ?? '';

            foreach ($worksheet->children($worksheetNamespace)->sheetData->children($worksheetNamespace)->row as $row) {
                $values = [];
                foreach ($row->children($worksheetNamespace)->c as $cell) {
                    $reference = (string) $cell['r'];
                    preg_match('/^[A-Z]+/', $reference, $columnLetters);
                    $column = $this->columnIndex($columnLetters[0] ?? 'A');
                    $type = (string) $cell['t'];
                    $cellChildren = $cell->children($worksheetNamespace);
                    $value = (string) ($cellChildren->v ?? '');

                    if ($type === 's') {
                        $value = $sharedStrings[(int) $value] ?? '';
                    } elseif ($type === 'inlineStr') {
                        $value = (string) $cellChildren->is->children($worksheetNamespace)->t;
                    }

                    $values[$column] = $value;
                }

                if ($values !== []) {
                    ksort($values);
                    $rows[] = array_values(array_replace(array_fill(0, max(array_keys($values)) + 1, null), $values));
                } else {
                    $rows[] = [];
                }
            }

            return $rows;
        } finally {
            $archive->close();
        }
    }

    private function readXml(ZipArchive $archive, string $file): \SimpleXMLElement
    {
        $stat = $archive->statName($file);
        if ($stat === false || $stat['size'] > 20 * 1024 * 1024) {
            throw ValidationException::withMessages([
                'fichier' => 'Le classeur Excel est invalide ou trop volumineux.',
            ]);
        }

        $contents = $archive->getFromName($file);

        if ($contents === false || strlen($contents) > 20 * 1024 * 1024) {
            throw ValidationException::withMessages([
                'fichier' => 'Le classeur Excel est invalide ou trop volumineux.',
            ]);
        }

        $xml = simplexml_load_string($contents, \SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOBLANKS);

        if ($xml === false) {
            throw ValidationException::withMessages([
                'fichier' => 'Le classeur Excel contient un fichier XML invalide.',
            ]);
        }

        return $xml;
    }

    private function columnIndex(string $letters): int
    {
        $index = 0;
        foreach (str_split($letters) as $letter) {
            $index = ($index * 26) + ord($letter) - ord('A') + 1;
        }

        return $index - 1;
    }
}
