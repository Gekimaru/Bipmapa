<?php

declare(strict_types=1);

namespace App\Validation;

/** Checks form values against rules and collects at most one error message per field. */
final class Validator
{
    /** @var array<string,string> field name => error message */
    private array $errors = [];

    /** @param array<string,string> $values field name => submitted text */
    public function __construct(private readonly array $values)
    {
    }

    public function required(string $field, string $message): self
    {
        return $this->check($field, $this->value($field) !== '', $message);
    }

    public function email(string $field): self
    {
        $isValid = filter_var($this->value($field), FILTER_VALIDATE_EMAIL) !== false;

        return $this->check($field, $isValid, 'Podaj poprawny adres e-mail.');
    }

    public function minLength(string $field, int $min): self
    {
        $isValid = mb_strlen($this->value($field)) >= $min;

        return $this->check($field, $isValid, sprintf('Wpisz co najmniej %d znaków.', $min));
    }

    public function same(string $field, string $otherField, string $message): self
    {
        return $this->check($field, $this->value($field) === $this->value($otherField), $message);
    }

    public function isValid(): bool
    {
        return $this->errors === [];
    }

    /** @return array<string,string> */
    public function errors(): array
    {
        return $this->errors;
    }

    private function value(string $field): string
    {
        return $this->values[$field] ?? '';
    }

    /** Saves the message if the rule failed. The first error of a field wins. */
    private function check(string $field, bool $isValid, string $message): self
    {
        if (!$isValid && !isset($this->errors[$field])) {
            $this->errors[$field] = $message;
        }

        return $this;
    }
}
