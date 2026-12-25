<?php

namespace App\Support;

use App\Http\Controllers\Admin\Lead\SalesLeadController;
use App\Models\SalesLead;
use DateTimeImmutable;
use Illuminate\Support\Facades\Validator;
use RuntimeException;
use SimpleXMLElement;
use ZipArchive;

class SalesLeadWorkbook
{
    private const HEADERS = [
        'Create-Date' => 'lead_date', 'Full-Name' => 'name', 'Phone' => 'phone',
        'City' => 'city', 'First-Call' => 'first_call', 'First-Call-Date' => 'first_call_date',
        'Priority' => 'priority', 'Sales Stage' => 'stage', 'Remarks' => 'remarks',
    ];

    public static function read(string $path): array
    {
        $zip = new ZipArchive;
        if ($zip->open($path, ZipArchive::RDONLY) !== true) {
            throw new RuntimeException('Could not open this Excel workbook.');
        }

        try {
            $book = self::part($zip, 'xl/workbook.xml');
            $relations = self::part($zip, 'xl/_rels/workbook.xml.rels');
            $strings = [];
            if ($zip->locateName('xl/sharedStrings.xml') !== false) {
                foreach (self::part($zip, 'xl/sharedStrings.xml')->si as $item) {
                    $strings[] = self::cellText($item);
                }
            }
            foreach ($book->sheets->sheet as $sheet) {
                if ((string) $sheet['name'] !== 'Lead Data') {
                    continue;
                }
                $id = (string) $sheet->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships')['id'];
                foreach ($relations->Relationship as $relation) {
                    if ((string) $relation['Id'] === $id) {
                        $target = (string) $relation['Target'];
                        $part = str_starts_with($target, '/') ? ltrim($target, '/') : 'xl/'.$target;
                        if (!preg_match('~^xl/worksheets/[A-Za-z0-9_.-]+\.xml$~D', $part)) {
                            break;
                        }

                        return self::rows(self::part($zip, $part), $strings, in_array((string) $book->workbookPr['date1904'], ['1', 'true'], true));
                    }
                }
            }
            throw new RuntimeException('The workbook needs a Lead Data sheet.');
        } finally {
            $zip->close();
        }
    }

    private static function part(ZipArchive $zip, string $path): SimpleXMLElement
    {
        $text = $zip->getFromName($path, 8_000_001);
        if ($text === false || strlen($text) > 8_000_000 || stripos($text, '<!DOCTYPE') !== false) {
            throw new RuntimeException('The workbook contains a missing, oversized or unsupported sheet.');
        }
        $xml = @simplexml_load_string($text, SimpleXMLElement::class, LIBXML_NONET);
        if ($xml === false) {
            throw new RuntimeException('The workbook contains invalid Excel data.');
        }

        return $xml;
    }

    private static function cellText(SimpleXMLElement $cell): string
    {
        $text = (string) $cell->t;
        foreach ($cell->r as $run) {
            $text .= (string) $run->t;
        }

        return $text;
    }

    private static function rows(SimpleXMLElement $sheet, array $strings, bool $date1904): array
    {
        $columns = $rows = $issues = $seen = [];
        $duplicates = 0;
        foreach ($sheet->sheetData->row as $row) {
            $line = (int) $row['r'];
            $values = [];
            foreach ($row->c as $cell) {
                if (isset($cell->f)) {
                    continue;
                }
                $column = rtrim((string) $cell['r'], '0123456789');
                $values[$column] = trim(match ((string) $cell['t']) {
                    's' => $strings[(int) $cell->v] ?? '',
                    'inlineStr' => self::cellText($cell->is),
                    default => (string) $cell->v,
                });
            }
            if (!$columns) {
                if (in_array('Full-Name', $values, true)) {
                    $columns = array_map(fn ($header) => self::HEADERS[$header], array_intersect($values, array_keys(self::HEADERS)));
                }
                continue;
            }
            $data = [];
            foreach ($columns as $column => $field) {
                $value = $values[$column] ?? '';
                $data[$field] = $value === '' ? null : $value;
            }
            if (!array_filter($data, fn ($value) => $value !== null)) {
                continue;
            }
            if (count($rows) + count($issues) + $duplicates >= 3000) {
                throw new RuntimeException('Import up to 3,000 lead rows per workbook.');
            }
            foreach (['lead_date', 'first_call_date'] as $field) {
                $value = $data[$field] ?? null;
                if ($value !== null && is_numeric($value)) {
                    if ((float) $value >= 0 && (float) $value <= 2_958_465) {
                        $epoch = $date1904 ? '1904-01-01' : ((float) $value < 60 ? '1899-12-31' : '1899-12-30');
                        $data[$field] = (new DateTimeImmutable($epoch))->modify('+'.(int) $value.' days')->format('Y-m-d');
                    } else {
                        $data[$field] = null;
                    }
                } elseif ($value !== null) {
                    try {
                        $parsedDate = new DateTimeImmutable($value);
                        $data[$field] = (int) $parsedDate->format('Y') >= 1900 && (int) $parsedDate->format('Y') <= 9998
                            ? $parsedDate->format('Y-m-d')
                            : null;
                    } catch (\Throwable) {
                        $data[$field] = null;
                    }
                }
            }
            $priority = strtolower(trim((string) ($data['priority'] ?? '')));
            $data['priority'] = in_array($priority, ['high', 'medium', 'low'], true) ? ucfirst($priority) : null;
            $stage = strtolower(trim((string) ($data['stage'] ?? '')));
            $data['stage'] = match ($stage) {
                '', 'new', 'new lead' => 'New',
                'contacted' => 'Contacted',
                'call back', 'callback' => 'Call Back',
                'demo' => 'Demo',
                'close', 'closed', 'converted' => 'Close',
                'closed-lost', 'closed lost', 'lost' => 'Closed-Lost',
                'in progress' => 'Contacted',
                default => 'New',
            };
            $data['name'] ??= '';
            $validationData = $data;
            $validationData['name'] = $data['name'] !== '' ? $data['name'] : 'Imported lead';
            $validator = Validator::make($validationData, SalesLeadController::rules());
            if ($validator->fails()) {
                $issues[$line] = $validator->errors()->first();
                continue;
            }
            $identity = [mb_strtolower($data['name']), preg_replace('/\D+/', '', $data['phone'] ?? ''), $data['lead_date']];
            if (!$identity[1]) {
                $identity[] = mb_strtolower($data['city'] ?? '');
            }
            $data['import_key'] = hash('sha256', json_encode($identity, JSON_THROW_ON_ERROR));
            if (isset($seen[$data['import_key']])) {
                $duplicates++;
                continue;
            }
            $seen[$data['import_key']] = true;
            $rows[] = $data;
        }
        if (!$columns) {
            throw new RuntimeException('Full-Name column was not found in Lead Data.');
        }

        return compact('rows', 'issues', 'duplicates');
    }
}
