<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ToolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $toolData = [
            'JSON Tools' => [
                'icon' => 'code-bracket',
                'tools' => [
                    'JSON Formatter', 'JSON Validator', 'JSON Minifier', 'JSON Beautifier',
                    'JSON to CSV', 'CSV to JSON', 'JSON to XML', 'XML to JSON',
                    'JSON to YAML', 'YAML to JSON', 'JSON to HTML Table', 'JSON Compare',
                    'JSON Path Tester', 'JSON Escape / Unescape', 'JSON to PHP Array'
                ]
            ],
            'CSV / Data Tools' => [
                'icon' => 'table-cells',
                'tools' => [
                    'CSV to SQL', 'CSV to HTML Table', 'CSV Formatter', 'CSV Viewer',
                    'CSV Sorter', 'CSV Filter', 'CSV Validator', 'CSV Column Extractor'
                ]
            ],
            'Encryption & Hash Tools' => [
                'icon' => 'lock-closed',
                'tools' => [
                    'MD5 Hash Generator', 'SHA1 Hash Generator', 'SHA256 Hash Generator',
                    'SHA512 Hash Generator', 'bcrypt Hash Generator', 'Password Hash Generator',
                    'Hash Compare Tool', 'HMAC Generator', 'Checksum Generator', 'File Hash Generator'
                ]
            ],
            'Encoding Tools' => [
                'icon' => 'shield-check',
                'tools' => [
                    'Base64 Encode', 'Base64 Decode', 'URL Encode', 'URL Decode',
                    'HTML Encode', 'HTML Decode', 'Unicode Encode', 'Unicode Decode',
                    'Binary Encode', 'Binary Decode'
                ]
            ],
            'Text Tools' => [
                'icon' => 'document-text',
                'tools' => [
                    'Text to Uppercase', 'Text to Lowercase', 'Text to Title Case',
                    'Remove Duplicate Lines', 'Remove Empty Lines', 'Word Counter',
                    'Character Counter', 'Line Counter', 'Text Sorter', 'Text Reverser',
                    'Random Text Generator', 'Lorem Ipsum Generator', 'Text Diff Checker',
                    'Text Find & Replace', 'Text Slug Generator'
                ]
            ],
            'Web Developer Tools' => [
                'icon' => 'globe-alt',
                'tools' => [
                    'HTML Formatter', 'HTML Minifier', 'CSS Formatter', 'CSS Minifier',
                    'JS Formatter', 'JS Minifier', 'HTML to Markdown', 'Markdown to HTML',
                    'HTML Table Generator', 'Meta Tag Generator'
                ]
            ],
            'Date & Time Tools' => [
                'icon' => 'clock',
                'tools' => [
                    'Timestamp Converter', 'Date to Timestamp', 'Timestamp to Date',
                    'Timezone Converter', 'Date Difference Calculator', 'Age Calculator',
                    'Unix Time Converter', 'ISO Date Converter', 'Time Duration Calculator',
                    'Cron Expression Generator'
                ]
            ],
            'Number / Math Tools' => [
                'icon' => 'calculator',
                'tools' => [
                    'Number Base Converter', 'Binary to Decimal', 'Decimal to Binary',
                    'Hex to Decimal', 'Decimal to Hex', 'Random Number Generator',
                    'Percentage Calculator', 'Scientific Notation Converter',
                    'Roman Numeral Converter', 'Number Formatter'
                ]
            ],
            'Developer Utility Tools' => [
                'icon' => 'wrench-screwdriver',
                'tools' => [
                    'UUID Generator', 'Password Generator', 'Color Converter (HEX → RGB)',
                    'RGB → HEX Converter', 'QR Code Generator', 'QR Code Decoder',
                    'Regex Tester', 'HTTP Header Parser', 'JWT Decoder', 'JWT Encoder'
                ]
            ],
        ];

        foreach ($toolData as $catName => $data) {
            $category = \App\Models\Category::create([
                'name' => $catName,
                'slug' => \Illuminate\Support\Str::slug($catName),
                'icon' => $data['icon']
            ]);

            foreach ($data['tools'] as $toolName) {
                \App\Models\Tool::create([
                    'category_id' => $category->id,
                    'name' => $toolName,
                    'slug' => \Illuminate\Support\Str::slug($toolName),
                    'description' => "Easy to use online $toolName utility.",
                    'tool_type' => 'text',
                    'is_active' => true,
                ]);
            }
        }
    }
}
