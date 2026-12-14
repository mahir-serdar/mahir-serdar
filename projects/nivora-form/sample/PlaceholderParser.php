<?php
declare(strict_types=1);

namespace Portfolio\NivoraForm;

/**
 * Portfolio adaptation of Nivora Form's original PlaceholderParser.
 * Model dependencies, meeting attributes and raw HTML formatting are omitted.
 */
final class PlaceholderParser
{
    public static function parse(string $message, array $fields): string
    {
        $data = self::extractData($fields);

        return preg_replace_callback('/\[([^\]\s]+)\]/', function ($matches) use ($data) {
            $key = $matches[1];
            return $data[$key] ?? $matches[0];
        }, $message);
    }

    public static function parseHtmlText(string $message, array $fields): string
    {
        return htmlspecialchars(self::parse($message, $fields), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function availablePlaceholders(array $fields): array
    {
        return array_keys(self::extractData($fields));
    }

    private static function extractData(array $fields): array
    {
        $result = [];
        foreach ($fields as $rows) {
            if (!is_array($rows)) {
                continue;
            }
            foreach ($rows as $row) {
                if (!is_array($row) || !isset($row['name']) || !is_string($row['name'])
                    || !preg_match('/\A[A-Za-z_][A-Za-z0-9_]*\z/', $row['name'])) {
                    continue;
                }
                $value = '';
                if (isset($row['value'])) {
                    $value = $row['value'];
                } elseif (isset($row['values']) && is_array($row['values'])) {
                    $vals = [];
                    foreach ($row['values'] as $opt) {
                        if (is_array($opt) && ($opt['selected'] ?? false) === true) {
                            $label = $opt['label'] ?? $opt['value'] ?? '';
                            if (is_scalar($label)) {
                                $vals[] = (string) $label;
                            }
                        }
                    }
                    $value = implode(', ', $vals);
                }
                $result[$row['name']] = is_array($value)
                    ? json_encode($value, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE)
                    : (is_scalar($value) ? (string) $value : '');
            }
        }
        return $result;
    }
}
