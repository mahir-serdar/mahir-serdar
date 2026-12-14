<?php
declare(strict_types=1);

namespace Portfolio\Forms;

final class Template
{
    /** Render an HTML text fragment, not an attribute, URL, or script context. */
    public static function render(string $template, array $fields): string
    {
        $escape = static fn(string $value): string => htmlspecialchars(
            $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'
        );
        // Escape the entire template before inserting escaped values.
        $result = preg_replace_callback(
            '/\{\{([a-zA-Z][a-zA-Z0-9_]*)\}\}/',
            static function (array $match) use ($fields, $escape): string {
                $key = $match[1];
                if (!array_key_exists($key, $fields)) {
                    return $match[0];
                }
                $value = $fields[$key];
                if (!is_string($value) && !is_int($value)) {
                    throw new \InvalidArgumentException('Expected a string or integer.');
                }
                return $escape((string) $value);
            },
            $escape($template)
        );
        if ($result === null) {
            throw new \RuntimeException('Template rendering failed.');
        }
        return $result;
    }
}
