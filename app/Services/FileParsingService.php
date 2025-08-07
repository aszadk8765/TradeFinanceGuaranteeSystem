<?php

namespace App\Services;

class FileParsingService
{
    /**
     * Parse the uploaded file content into array of records.
     */
    public function parse(string $content, string $extension): array
    {
        $records = [];

        $ext = strtolower($extension);

        if ($ext === 'csv' || $ext === 'txt') {
            $lines = explode("\n", $content);
            $headers = str_getcsv(array_shift($lines));
            foreach ($lines as $line) {
                if (trim($line) === '') continue;
                $records[] = array_combine($headers, str_getcsv($line));
            }
        } elseif ($ext === 'json') {
            $records = json_decode($content, true);
        } elseif ($ext === 'xml') {
            $xml = simplexml_load_string($content, "SimpleXMLElement", LIBXML_NOCDATA);
            $json = json_encode($xml);
            $records = json_decode($json, true);
            $records = isset($records['record']) ? (array) $records['record'] : $records;
            $records = array_values($records);
        }

        return $records;
    }
}
