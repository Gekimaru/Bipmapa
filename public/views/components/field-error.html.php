<?php
/**
 * Component: error message under a form field (prints nothing when the field is valid).
 * Props: string $field - field name; array $errors - field name => message.
 *
 * @var string $field
 * @var array<string,string> $errors
 */
?>
<?php if (isset($errors[$field])): ?>
<span class="field-error" id="<?= $e($field) ?>-error"><?= $e($errors[$field]) ?></span>
<?php endif; ?>
