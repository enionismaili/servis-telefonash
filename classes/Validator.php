<?php

class Validator
{
    // Te njejtat rregulla perdoren edhe ne JavaScript.
    private const NAME = '/^\p{L}[\p{L}\p{M} .\'’-]{1,99}$/uD';
    private const EMAIL = '/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/uD';
    private const PASSWORD = '/^(?=.*\p{L})(?=.*\d).{8,}$/uD';
    private const PRICE = '/^\d{1,6}([.,]\d{1,2})?$/D';

    private array $data;
    private array $errors = [];

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function name(string $field): string
    {
        $value = $this->value($field);

        if (!preg_match(self::NAME, $value)) {
            $this->addError($field, 'Emri duhet të ketë 2 deri në 100 shkronja, pa numra.');
        }

        return $value;
    }

    public function email(string $field): string
    {
        $value = strtolower($this->value($field));

        if (strlen($value) > 254 || !preg_match(self::EMAIL, $value)
            || !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->addError($field, 'Shkruaj një email të vlefshëm.');
        }

        return $value;
    }

    // Fjalekalimi nuk pastrohet, sepse edhe hapesira mund te jete pjese e tij.
    public function password(string $field): string
    {
        $value = $this->raw($field);

        // Bcrypt i lexon vetem 72 bajtet e para.
        if (strlen($value) > 72 || str_contains($value, "\0") || !preg_match(self::PASSWORD, $value)) {
            $this->addError($field, 'Fjalëkalimi duhet të ketë të paktën 8 shenja, me shkronja dhe numra.');
        }

        return $value;
    }

    public function same(string $field, string $other): void
    {
        if ($this->raw($field) !== $this->raw($other)) {
            $this->addError($field, 'Fjalëkalimet nuk përputhen.');
        }
    }

    public function text(string $field, string $label, int $max): string
    {
        $value = $this->value($field);

        if ($value === '') {
            $this->addError($field, $label . ': plotëso fushën.');
        } elseif (mb_strlen($value, 'UTF-8') > $max) {
            $this->addError($field, $label . ': lejohen deri në ' . $max . ' shenja.');
        }

        return $value;
    }

    // Cmimi mund te shkruhet me presje, por ne databaze ruhet me pike.
    public function price(string $field): string
    {
        $value = $this->value($field);

        if (!preg_match(self::PRICE, $value)) {
            $this->addError($field, 'Shkruaj një çmim si 15 ose 15,50.');
        }

        return str_replace(',', '.', $value);
    }

    public function choice(string $field, array $allowed): string
    {
        $value = $this->value($field);

        if (!in_array($value, $allowed, true)) {
            $this->addError($field, 'Zgjidh një nga opsionet e listës.');
        }

        return $value;
    }

    public function accepted(string $field): void
    {
        if ($this->raw($field) === '') {
            $this->addError($field, 'Duhet t’i pranosh kushtet.');
        }
    }

    // Per nje fushe mbahet vetem gabimi i pare.
    public function addError(string $field, string $message): void
    {
        $this->errors[$field] ??= $message;
    }

    public function isValid(): bool
    {
        return $this->errors === [];
    }

    public function errors(): array
    {
        return $this->errors;
    }

    private function value(string $field): string
    {
        return trim($this->raw($field));
    }

    // Listat dhe teksti i prishur trajtohen si fushe bosh.
    private function raw(string $field): string
    {
        $value = $this->data[$field] ?? '';

        return is_string($value) && mb_check_encoding($value, 'UTF-8') ? $value : '';
    }
}
