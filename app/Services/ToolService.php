<?php

namespace App\Services;

class ToolService
{
    protected JsonFormatterService $jsonFormatter;
    protected CsvToJsonService $csvToJson;

    public function __construct(JsonFormatterService $jsonFormatter, CsvToJsonService $csvToJson)
    {
        $this->jsonFormatter = $jsonFormatter;
        $this->csvToJson = $csvToJson;
    }
    /**
     * Process tool conversion logic.
     *
     * @param string $slug
     * @param mixed $input
     * @return string
     * @throws \Exception
     */
    public function process($slug, $input)
    {
        switch ($slug) {
            // JSON Tools
            case 'json-formatter':
                return $this->jsonFormatter->format($input, true);
            case 'json-minifier':
                return $this->jsonFormatter->format($input, false);
            case 'json-validator':
                return $this->validateJson($input);
            case 'json-to-csv':
                return $this->jsonToCsv($input);
            case 'csv-to-json':
                return $this->csvToJson->convert($input);

            case 'json-beautifier':
                return $this->formatJson($input, true);
            case 'json-to-xml':
                return $this->jsonToXml($input);
            case 'xml-to-json':
                return $this->xmlToJson($input);
            case 'html-minifier':
                return $this->minifyHtml($input);
            case 'url-encoder':
                return urlencode($input);
            case 'url-decoder':
                return urldecode($input);

            // Encryption & Hash
            case 'md5-hash-generator':
                return md5($input);
            case 'sha1-hash-generator':
                return sha1($input);
            case 'sha256-hash-generator':
                return hash('sha256', $input);
            case 'sha512-hash-generator':
                return hash('sha512', $input);

            // Text Tools
            case 'text-to-uppercase':
                return strtoupper($input);
            case 'text-to-lowercase':
                return strtolower($input);
            case 'word-counter':
                return "Words: " . str_word_count($input) . "\nCharacters: " . strlen($input);
            case 'text-reverser':
                return strrev($input);

            // Web Tools
            case 'html-encode':
                return htmlspecialchars($input);
            case 'html-decode':
                return htmlspecialchars_decode($input);

            // Developer Utils
            case 'uuid-generator':
                return (string) \Illuminate\Support\Str::uuid();
            case 'password-generator':
                return \Illuminate\Support\Str::random(16);
            case 'regex-tester':
                return "Regex Tester requires pattern input. Standard logic coming soon.";

            // Date & Time
            case 'timestamp-to-date':
                return date('Y-m-d H:i:s', (int)$input);
            case 'date-to-timestamp':
                return strtotime($input);

            // Number Tools
            case 'binary-to-decimal':
                return bindec($input);
            case 'decimal-to-binary':
                return decbin($input);
            case 'hex-to-decimal':
                return hexdec($input);
            case 'decimal-to-hex':
                return dechex($input);

            // Utils
            case 'color-converter-hex-rgb':
                return $this->hexToRgb($input);
            case 'csv-to-json':
                return $this->csvToJson->convert($input);
            case 'json-to-csv':
                return $this->jsonToCsv($input);

            default:
                throw new \Exception("Logic for $slug is under development.");
        }
    }

    private function validateJson($input)
    {
        json_decode($input);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return "❌ Invalid JSON: " . json_last_error_msg();
        }
        return "✅ Valid JSON";
    }

    private function jsonToCsv($input)
    {
        $data = json_decode($input, true);
        if (!is_array($data)) throw new \Exception("JSON must be an array of objects.");
        
        $output = fopen('php://temp', 'r+');
        if (!empty($data)) {
            fputcsv($output, array_keys(is_array($data[0]) ? $data[0] : $data));
            foreach ($data as $row) {
                if (is_array($row)) fputcsv($output, $row);
            }
        }
        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);
        return $csv;
    }

    private function minifyHtml($input)
    {
        return preg_replace(['/<!--(.*?)-->/s', '/\>\s+\</', '/\s+/'], ['', '><', ' '], $input);
    }

    // Helper for Number Base Conversion
    private function baseConvert($input, $from, $to)
    {
        return base_convert($input, $from, $to);
    }

    // Helper for Color Conversion
    private function hexToRgb($hex)
    {
        $hex = str_replace("#", "", $hex);
        if(strlen($hex) == 3) {
            $r = hexdec(substr($hex,0,1).substr($hex,0,1));
            $g = hexdec(substr($hex,1,1).substr($hex,1,1));
            $b = hexdec(substr($hex,2,1).substr($hex,2,1));
        } else {
            $r = hexdec(substr($hex,0,2));
            $g = hexdec(substr($hex,2,2));
            $b = hexdec(substr($hex,4,2));
        }
        return "rgb($r, $g, $b)";
    }
}
