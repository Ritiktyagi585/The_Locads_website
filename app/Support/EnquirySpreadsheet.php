<?php

namespace App\Support;

use Illuminate\Support\Collection;
use RuntimeException;
use XMLWriter;
use ZipArchive;

class EnquirySpreadsheet
{
    private const SPREADSHEET_NS = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
    private const RELATIONSHIP_NS = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';
    private const PACKAGE_NS = 'http://schemas.openxmlformats.org/package/2006/relationships';

    public static function make(Collection $records): string
    {
        $path = tempnam(sys_get_temp_dir(), 'enquiries-xlsx-');
        if ($path === false) {
            throw new RuntimeException('Could not create the Excel download.');
        }

        try {
            $zip = new ZipArchive;
            if ($zip->open($path, ZipArchive::OVERWRITE) !== true) {
                throw new RuntimeException('Could not open the Excel archive.');
            }

            $files = [
                '[Content_Types].xml' => '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
                    . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
                    . '<Default Extension="xml" ContentType="application/xml"/>'
                    . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
                    . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>',
                '_rels/.rels' => self::relationship('officeDocument', 'xl/workbook.xml'),
                'xl/workbook.xml' => '<workbook xmlns="' . self::SPREADSHEET_NS . '" xmlns:r="' . self::RELATIONSHIP_NS . '">'
                    . '<sheets><sheet name="Enquiries" sheetId="1" r:id="rId1"/></sheets></workbook>',
                'xl/_rels/workbook.xml.rels' => self::relationship('worksheet', 'worksheets/sheet1.xml'),
                'xl/worksheets/sheet1.xml' => self::sheet($records),
            ];
            foreach ($files as $name => $content) {
                if (!$zip->addFromString($name, $content)) {
                    $zip->close();
                    throw new RuntimeException('Could not write the Excel archive.');
                }
            }
            if (!$zip->close() || ($content = file_get_contents($path)) === false) {
                throw new RuntimeException('Could not finish the Excel download.');
            }

            return $content;
        } finally {
            unlink($path);
        }
    }

    private static function relationship(string $type, string $target): string
    {
        return '<Relationships xmlns="' . self::PACKAGE_NS . '"><Relationship Id="rId1" Type="'
            . self::RELATIONSHIP_NS . '/' . $type . '" Target="' . $target . '"/></Relationships>';
    }

    private static function sheet(Collection $records): string
    {
        $xml = new XMLWriter;
        $xml->openMemory();
        $xml->startDocument('1.0', 'UTF-8');
        $xml->startElementNS(null, 'worksheet', self::SPREADSHEET_NS);
        $xml->startElement('sheetData');
        self::row($xml, ['Customer', 'Company', 'Email', 'Type', 'Source', 'Product', 'Category', 'Received', 'Message', 'Response / Solution']);

        foreach ($records as $item) {
            self::row($xml, [
                trim($item->first_name . ' ' . $item->last_name),
                $item->company_name, $item->email, $item->enquiry_type === 'rent' ? 'Rental' : ucfirst($item->enquiry_type),
                $item->source_page, $item->product_name, $item->product_category,
                $item->created_at?->format('d M Y, h:i A'), $item->message, $item->feedback_remark,
            ]);
        }

        $xml->endElement();
        $xml->endElement();
        $xml->endDocument();

        return $xml->outputMemory();
    }

    private static function row(XMLWriter $xml, array $values): void
    {
        $xml->startElement('row');
        foreach ($values as $value) {
            $xml->startElement('c');
            $xml->writeAttribute('t', 'inlineStr');
            $xml->startElement('is');
            $xml->startElement('t');
            $xml->writeAttribute('xml:space', 'preserve');
            $xml->text(preg_replace('/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u', '', (string) $value) ?? '');
            $xml->endElement();
            $xml->endElement();
            $xml->endElement();
        }
        $xml->endElement();
    }
}
