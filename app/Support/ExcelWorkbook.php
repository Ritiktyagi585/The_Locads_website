<?php

namespace App\Support;

use Symfony\Component\HttpFoundation\StreamedResponse;

class ExcelWorkbook
{
    public static function download(string $filename, string $sheet, array $headers, iterable $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($sheet, $headers, $rows) {
            $escape = static fn (mixed $value): string => htmlspecialchars((string) ($value ?? ''), ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $writeRow = static function (array $values) use ($escape): void {
                echo '<Row>'.implode('', array_map(static fn ($value) => '<Cell><Data ss:Type="String">'.$escape($value).'</Data></Cell>', $values)).'</Row>';
            };
            echo '<?xml version="1.0" encoding="UTF-8"?>';
            echo '<?mso-application progid="Excel.Sheet"?>';
            echo '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">';
            echo '<Worksheet ss:Name="'.$escape($sheet).'"><Table>';
            $writeRow($headers);
            foreach ($rows as $row) {
                $writeRow($row);
            }
            echo '</Table></Worksheet></Workbook>';
        }, $filename.'.xls', ['Content-Type' => 'application/vnd.ms-excel; charset=UTF-8']);
    }
}
