<?php

declare(strict_types=1);

namespace TaskManager\Core;

final class Validator
{
    public static function validate(array $rules, array $data): array
    {
        $errors = [];
        foreach ($rules as $field => $fieldRules) {
            $value = $data[$field] ?? null;
            foreach (explode('|', $fieldRules) as $rule) {
                if ($rule === 'required' && ($value === null || trim((string)$value) === '')) {
                    $errors[$field][] = 'This field is required.';
                } elseif (
                    $rule === 'email'
                    && $value !== null
                    && !filter_var($value, FILTER_VALIDATE_EMAIL)
                ) {
                    $errors[$field][] = 'A valid email is required.';
                } elseif ($rule === 'min:8' && $value !== null && strlen((string)$value) < 8) {
                    $errors[$field][] = 'Password must be at least 8 characters.';
                }
            }
        }
        return $errors;
    }
}
