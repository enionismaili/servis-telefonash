<?php

// Pjesa e perbashket e formulareve te panelit: vlerat, gabimet dhe listat.
abstract class AdminFormPage extends AdminPage
{
    protected array $errors = [];
    protected array $values = [];

    protected function select(string $field, array $options, bool $required = false): void
    {
        ?>
                <select id="<?= $field ?>" name="<?= $field ?>"<?= $required ? ' required' : '' ?>>
<?php foreach ($options as $value => $label): ?>
                    <option value="<?= $value ?>"<?= (string) $this->values[$field] === (string) $value ? ' selected' : '' ?>><?= $this->escape($label) ?></option>
<?php endforeach; ?>
                </select>
        <?php
        $this->error($field);
    }

    protected function error(string $field): void
    {
        if (isset($this->errors[$field])) {
            echo '<p class="field-error" role="alert">' . $this->escape($this->errors[$field]) . '</p>';
        }
    }
}
