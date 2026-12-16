<?php

declare(strict_types=1);

namespace Helpers;

final class ValidationHelper
{
    public static function validate(array $rules, array $data): array
    {
        $errors = [];
        foreach ($rules as $field => $ruleString) {
            $value = trim((string) ($data[$field] ?? ''));
            $rulesArr = explode('|', (string) $ruleString);
            foreach ($rulesArr as $rule) {
                $parameter = null;
                if (strpos($rule, ':') !== false) {
                    [$rule, $parameter] = explode(':', $rule, 2);
                }
                switch ($rule) {
                    case 'required':
                        if ($value === '') {
                            $errors[$field][] = 'Field ' . $field . ' wajib diisi.';
                        }
                        break;
                    case 'min':
                        if ($value !== '' && strlen($value) < (int) $parameter) {
                            $errors[$field][] = 'Field ' . $field . ' minimal ' . $parameter . ' karakter.';
                        }
                        break;
                    case 'max':
                        if ($value !== '' && strlen($value) > (int) $parameter) {
                            $errors[$field][] = 'Field ' . $field . ' maksimal ' . $parameter . ' karakter.';
                        }
                        break;
                    case 'email':
                        if ($value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                            $errors[$field][] = 'Field ' . $field . ' format email tidak valid.';
                        }
                        break;
                    case 'integer':
                        if ($value !== '' && !ctype_digit($value)) {
                            $errors[$field][] = 'Field ' . $field . ' harus berupa angka bulat yang valid.';
                        }
                        break;
                    case 'numeric':
                        if ($value !== '' && !is_numeric($value)) {
                            $errors[$field][] = 'Field ' . $field . ' harus berupa angka yang valid.';
                        }
                        break;
                    case 'in':
                        $list = array_map('trim', explode(',', (string) $parameter));
                        if ($value !== '' && !in_array($value, $list, true)) {
                            $errors[$field][] = 'Field ' . $field . ' memiliki nilai yang tidak diizinkan.';
                        }
                        break;
                    case 'unique':
                        if ($value !== '' && $parameter !== null) {
                            $parts = explode('.', (string) $parameter, 2);
                            if (count($parts) === 2) {
                                $table = preg_replace('/[^A-Za-z0-9_]/', '', $parts[0]);
                                $column = preg_replace('/[^A-Za-z0-9_]/', '', explode(',', $parts[1], 2)[0]);
                                $ignore = null;
                                if (strpos($parts[1], ',') !== false) {
                                    $suffix = substr($parts[1], strpos($parts[1], ',') + 1);
                                    $ignore = ctype_digit($suffix) ? (int) $suffix : (int) ($data['id'] ?? 0);
                                }
                                $sql = 'SELECT COUNT(*) FROM `' . $table . '` WHERE `' . $column . '` = :value';
                                $params = [':value' => $value];
                                if ($ignore !== null && $ignore > 0) {
                                    $sql .= ' AND `id` <> :ignore';
                                    $params[':ignore'] = $ignore;
                                }
                                $stmt = \Core\Database::getInstance()->prepare($sql);
                                $stmt->execute($params);
                                if ((int) $stmt->fetchColumn() > 0) {
                                    $errors[$field][] = 'Field ' . $field . ' sudah digunakan.';
                                }
                            }
                        }
                        break;
                }
            }
        }
        return $errors;
    }

    public static function store(?array $errors): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION['validation_errors'] = $errors ?? [];
            $old = isset($_POST) && is_array($_POST) ? $_POST : [];
            $oldInput = [];
            foreach ($old as $key => $value) {
                $oldInput[(string) $key] = is_string($value) ? trim($value) : $value;
            }
            $_SESSION['old_input'] = $oldInput;
            if (empty($errors)) {
                unset($_SESSION['old_input']);
            }
        }
    }

    public static function old(string $key, string $default = ''): string
    {
        $oldInput = isset($_SESSION['old_input']) && is_array($_SESSION['old_input']) ? $_SESSION['old_input'] : [];
        $value = array_key_exists($key, $oldInput) ? $oldInput[$key] : ($_POST[$key] ?? $default);
        return trim(is_string($value) ? $value : (string) $value);
    }

    public static function get(): array
    {
        $errors = $_SESSION['validation_errors'] ?? [];
        unset($_SESSION['validation_errors']);
        return is_array($errors) ? $errors : [];
    }
}
