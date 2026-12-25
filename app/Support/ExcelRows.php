<?php

namespace App\Support;

use RuntimeException;
use SimpleXMLElement;
use ZipArchive;
use DateTimeImmutable;

/** Reads the simple Excel files exported by this CRM. */
class ExcelRows
{
    public static function read(string $path): array
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return $extension === 'xls' ? self::readXls($path) : self::readXlsx($path);
    }

    public static function date(?string $value): ?string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }
        try {
            $date = is_numeric($value)
                ? (new DateTimeImmutable('1899-12-30'))->modify('+'.(int) $value.' days')
                : new DateTimeImmutable($value);

            return (int) $date->format('Y') >= 1900 ? $date->format('Y-m-d') : null;
        } catch (\Throwable) {
            return null;
        }
    }

    public static function paise(?string $value): ?int
    {
        $clean = preg_replace('/[^0-9.\-]/', '', (string) $value);
        return is_numeric($clean) ? (int) round((float) $clean * 100) : null;
    }

    private static function readXls(string $path): array
    {
        $text = file_get_contents($path);
        if ($text === false || strlen($text) > 8_000_000 || stripos($text, '<!DOCTYPE') !== false) {
            throw new RuntimeException('This Excel file is missing, too large, or unsupported.');
        }
        $book = @simplexml_load_string($text, SimpleXMLElement::class, LIBXML_NONET);
        if ($book === false) {
            throw new RuntimeException('Could not read this Excel file. Save it as .xls or .xlsx and try again.');
        }

        $namespaces = $book->getNamespaces(true);
        $spreadsheet = $namespaces['ss'] ?? 'urn:schemas-microsoft-com:office:spreadsheet';
        $sheets = $book->children($spreadsheet)->Worksheet;
        $table = $sheets?->children($spreadsheet)->Table;
        $rows = [];
        foreach ($table?->children($spreadsheet)->Row ?? [] as $row) {
            $values = [];
            foreach ($row->children($spreadsheet)->Cell ?? [] as $cell) {
                $values[] = trim((string) $cell->children($spreadsheet)->Data);
            }
            $rows[] = $values;
        }

        return self::makeRows($rows);
    }

    private static function readXlsx(string $path): array
    {
        $zip = new ZipArchive;
        if ($zip->open($path, ZipArchive::RDONLY) !== true) {
            throw new RuntimeException('Could not open this Excel workbook.');
        }

        try {
            $shared = [];
            if ($zip->locateName('xl/sharedStrings.xml') !== false) {
                $strings = self::xml($zip->getFromName('xl/sharedStrings.xml'));
                foreach ($strings->si as $item) {
                    $shared[] = self::text($item);
                }
            }
            $sheet = self::xml($zip->getFromName('xl/worksheets/sheet1.xml'));
            $rows = [];
            foreach ($sheet->sheetData->row as $row) {
                $values = [];
                $nextColumn = 0;
                foreach ($row->c as $cell) {
                    preg_match('/^[A-Z]+/i', (string) $cell['r'], $match);
                    $column = isset($match[0]) ? self::columnNumber(strtoupper($match[0])) : $nextColumn;
                    $value = (string) $cell->v;
                    $values[$column] = match ((string) $cell['t']) {
                        's' => $shared[(int) $value] ?? '',
                        'inlineStr' => self::text($cell->is),
                        default => $value,
                    };
                    $nextColumn = $column + 1;
                }
                if ($values !== []) {
                    ksort($values);
                    $rows[] = array_replace(array_fill(0, max(array_keys($values)) + 1, ''), $values);
                } else {
                    $rows[] = [];
                }
            }

            return self::makeRows($rows);
        } finally {
            $zip->close();
        }
    }

    private static function makeRows(iterable $rows): array
    {
        $headers = [];
        $result = [];
        foreach ($rows as $row) {
            $values = array_map(static fn ($value) => trim((string) $value), $row);
            if (!$headers) {
                $headers = array_map(static fn ($value) => strtolower(trim((string) $value)), $values);
                continue;
            }
            $record = [];
            foreach ($headers as $index => $header) {
                if ($header !== '') {
                    $record[$header] = trim((string) ($values[$index] ?? ''));
                }
            }
            if (array_filter($record, static fn ($value) => $value !== '') !== []) {
                $result[] = $record;
            }
        }

        if (!$headers || count($result) > 3000) {
            throw new RuntimeException('The workbook needs a header row and can contain up to 3,000 data rows.');
        }

        return $result;
    }

    private static function xml(string|false $text): SimpleXMLElement
    {
        if ($text === false || strlen($text) > 8_000_000 || stripos($text, '<!DOCTYPE') !== false) {
            throw new RuntimeException('The workbook contains a missing or oversized sheet.');
        }
        $xml = @simplexml_load_string($text, SimpleXMLElement::class, LIBXML_NONET);
        if ($xml === false) {
            throw new RuntimeException('The workbook contains invalid Excel data.');
        }

        return $xml;
    }

    private static function text(SimpleXMLElement $cell): string
    {
        $text = (string) $cell->t;
        foreach ($cell->r as $run) {
            $text .= (string) $run->t;
        }

        return $text;
    }

    // Convert Excel column letters (A, B, ..., AA) to a zero-based position.
    private static function columnNumber(string $letters): int
    {
        $number = 0;
        foreach (str_split($letters) as $letter) {
            $number = $number * 26 + ord($letter) - 64;
        }

        return $number - 1;
    }
}
