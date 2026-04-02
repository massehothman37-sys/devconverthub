<?php

namespace App\Services;

class CsvToJsonService
{
    /**
     * Convert CSV text to JSON.
     *
     * @param string $input
     * @return string
     * @throws \Exception
     */
    public function convert(string $input): string
    {
        $normalized = str_replace("\r", '', trim($input));
        if ($normalized === '') {
            throw new \Exception('CSV input is empty. Please paste some CSV data.');
        }

        $lines = explode("\n", $normalized);
        if (count($lines) < 2) {
            throw new \Exception('Invalid CSV format. At least one header row and one data row are required.');
        }

        $headers = str_getcsv(array_shift($lines));
        if (empty($headers) || count($headers) === 0) {
            throw new \Exception('Invalid CSV format. Could not detect header columns.');
        }

        $data = [];
        foreach ($lines as $index => $line) {
            if (trim($line) === '') {
                continue;
            }

            $row = str_getcsv($line);
            if (count($row) !== count($headers)) {
                throw new \Exception('Invalid CSV format. Please check your input: each row must have the same number of columns as the header.');
            }

            $data[] = array_combine($headers, $row);
        }

        return json_encode($data, JSON_PRETTY_PRINT);
    }
}

