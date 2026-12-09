<?php

class Validator
{
    private array $data;
    private array $errors = [];

    public function __construct(array $data)
    {
        $this->data = array_map(
            fn($value) => is_string($value) ? trim($value) : $value,
            $data
        );
    }

    public function required(string $field, string $message = 'Ce champ est obligatoire.'): self
    {
        $val = $this->data[$field] ?? '';
        if ($val === '' || $val === null) {
            $this->errors[$field] = $message;
        }
        return $this;
    }

    public function minLength(string $field, int $min, string $message): self
    {
        if (isset($this->errors[$field])) {
            return $this;
        }
        $val = (string)($this->data[$field] ?? '');
        if ($val !== '' && mb_strlen($val) < $min) {
            $this->errors[$field] = $message;
        }
        return $this;
    }

    public function maxLength(string $field, int $max, string $message): self
    {
        if (isset($this->errors[$field])) {
            return $this;
        }
        $val = (string)($this->data[$field] ?? '');
        if (mb_strlen($val) > $max) {
            $this->errors[$field] = $message;
        }
        return $this;
    }

    public function email(string $field, string $message = 'Adresse e-mail invalide.'): self
    {
        if (isset($this->errors[$field])) {
            return $this;
        }
        $val = (string)($this->data[$field] ?? '');
        if ($val !== '' && !filter_var($val, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = $message;
        }
        return $this;
    }

public function phone(string $field, string $message = 'Numéro de téléphone invalide (10 chiffres commençant par 033, 032, 034, 038 ou 020).'): self
    {
        if (isset($this->errors[$field])) {
            return $this;
        }
        $val = (string)($this->data[$field] ?? '');
        if ($val !== '') {
            $digitsOnly = preg_replace('/\s+/', '', $val);
            if (!preg_match('/^(033|032|034|038|020)\d{7}$/', (string)$digitsOnly)) {
                $this->errors[$field] = $message;
            }
        }
        return $this;
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function sanitized(): array
    {
        return $this->data;
    }
}