<?php

namespace App\Core\General\Utilities;

use Dotenv\Dotenv;
use Dotenv\Repository\AdapterRepository;
use Hekmatinasser\Jalali\Jalali;
use Illuminate\Support\Str;

class DotEnvEditor
{
    /**
     * Load values from .env file
     *
     * @param  string  $fileName
     * @param  string|null  $path
     *
     * @return array
     */
    public function load(string $fileName = '.env', string $path = null): array
    {
        $path            = $path ?: base_path();
        $dotEnv          = Dotenv::create(new AdapterRepository([], [], true), [$path], $fileName);
        $values          = $dotEnv->load();
        $lowercaseValues = [];

        foreach ($values as $key => $value) {
            if (strtolower($value) === 'null') {
                $lowercaseValues[strtolower($key)] = null;
            } else if (strtolower($value) === 'false') {
                $lowercaseValues[strtolower($key)] = false;
            } else if (strtolower($value) === 'true') {
                $lowercaseValues[strtolower($key)] = true;
            } else if (preg_match('/\A([\'"])(.*)\1\z/', $value, $matches)) {
                $lowercaseValues[strtolower($key)] = $matches[2];
            } else {
                $lowercaseValues[strtolower($key)] = $value;
            }
        }

        return $lowercaseValues;
    }

    /**
     * Write specified settings to .env file.
     *
     * @param  array  $values
     * @param  string  $fileName
     *
     * @return void
     */
    public function write(array $values = [], string $fileName = '.env')
    {
        $content = file_get_contents(base_path($fileName));

        foreach ($values as $key => $value) {
            $value = $this->formatValue($value);
            $key   = strtoupper($key);

            if (Str::contains($content, $key . '=')) {
                preg_match("/($key=)(.*?)(\n|\Z)/msi", $content, $matches);
                $content = str_replace($matches[1] . $matches[2], $matches[1] . $value, $content);
            } else {
                $content .= "\n$key=$value";
            }
        }

        file_put_contents(base_path($fileName), $content);
    }

    /**
     * Format specified value to be compatible with .env file
     *
     * @param  string|null  $value
     *
     * @return string
     */
    private function formatValue(?string $value): string
    {
        $numeric_value = $value !== null ? Jalali::faToEnNumbers($value) : null;

        $value = ($numeric_value === "0" || $value === false) ? 'false' : $value;
        $value = ($numeric_value === "1" || $value === true) ? 'true' : $value;
        $value = (!$value) ? 'null' : $value;

        $value = $this->escapeSpecialCharacters($value);

        return "'" . $value . "'";
    }

    private function escapeSpecialCharacters(string $value): string
    {
        $value = trim($value);

        return str_replace(
            ['\\', "'", "\n", "\t", "\r"],
            ['\\\\', "", '\\n', '\\t', '\\r'],
            $value
        );
    }

}
