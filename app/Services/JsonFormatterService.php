<?php

namespace App\Services;

class JsonFormatterService
{
    /**
     * Pretty-print JSON or minify it.
     *
     * @param string $input
     * @param bool $pretty
     * @return string
     * @throws \Exception
     */
    public function format(string $input, bool $pretty = true): string
    {
        $data = json_decode($input);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception('Invalid JSON input. Please check your JSON syntax.');
        }

        return json_encode(
            $data,
            $pretty ? (JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : 0
        );
    }
}

