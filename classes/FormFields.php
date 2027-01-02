<?php

// Pjesa e perbashket e formulareve: vlerat, gabimet, listat dhe fotoja.
trait FormFields
{
    protected array $errors = [];
    protected array $values = [];

    protected function select(string $field, array $options, bool $required = false): void
    {
        ?>
                <select id="<?= $field ?>" name="<?= $field ?>"<?= $required ? ' data-rule="choice" required' : '' ?>>
<?php foreach ($options as $value => $label): ?>
                    <option value="<?= $value ?>"<?= (string) $this->values[$field] === (string) $value ? ' selected' : '' ?>><?= $this->escape($label) ?></option>
<?php endforeach; ?>
                </select>
        <?php
        $this->error($field);
    }

    protected function photoField(string $label): void
    {
        ?>
                <label for="photo"><?= $label ?></label>
<?php if ($this->values['photo'] !== null): ?>
                <img class="thumbnail" src="<?= $this->root ?>uploads/<?= $this->escape($this->values['photo']) ?>" alt="Fotoja e tanishme">
<?php endif; ?>
                <input type="file" id="photo" name="photo" data-rule="photo" accept="image/jpeg,image/png,image/webp" aria-describedby="photo-hint">
                <p id="photo-hint" class="field-hint">Opsionale. JPG, PNG ose WebP, deri në 2 MB.</p>
        <?php
        $this->error('photo');
    }

    protected function checkPhoto(Photo $photo, Validator $validator): void
    {
        if ($photo->isChosen() && $photo->error() !== '') {
            $validator->addError('photo', $photo->error());
        }
    }

    // Fotoja e vjeter fshihet vetem pasi te dhenat e reja te jene ruajtur.
    protected function saveWithPhoto(Photo $photo, array $data, callable $save): void
    {
        $oldPhoto = $data['photo'];
        $newPhoto = $photo->isChosen() ? $photo->save() : null;
        $data['photo'] = $newPhoto ?? $oldPhoto;

        try {
            $save($data);
        } catch (PDOException $exception) {
            Photo::delete($newPhoto);
            throw $exception;
        }

        if ($newPhoto !== null) {
            Photo::delete($oldPhoto);
        }
    }

    protected function error(string $field): void
    {
        // Gabimi i gjithe formularit del ne kuti, si mesazhet e faqes.
        if ($field === 'form' && isset($this->errors['form'])) {
            $this->printMessage($this->errors['form'], 'error');
        } elseif (isset($this->errors[$field])) {
            echo '<p id="' . $field . '-error" class="field-error" role="alert">' . $this->escape($this->errors[$field]) . '</p>';
        }
    }
}
