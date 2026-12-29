<?php

// Fushat e kerkeses qe i plotesojne edhe klienti, edhe admini.
trait RequestFields
{
    protected function requests(): RepairRequest
    {
        return new RepairRequest(Database::connect());
    }

    // Validatori krahason tekst, kurse ID-te vijne si numra.
    protected function keys(array $options): array
    {
        return array_map('strval', array_keys($options));
    }

    protected function checkRequest(Validator $validator): array
    {
        return [
            'service_id' => $validator->choice('service_id', ['', ...$this->keys($this->requests()->services())]),
            'brand' => $validator->text('brand', 'Marka', 60),
            'model' => $validator->text('model', 'Modeli', 80),
            'description' => $validator->text('description', 'Përshkrimi', 1000),
            'urgency' => $validator->choice('urgency', array_keys(RepairRequest::URGENCIES)),
        ];
    }

    protected function requestFields(string $noService): void
    {
        ?>
                <label for="service_id">Shërbimi</label>
                <?php $this->select('service_id', ['' => $noService] + $this->requests()->services()); ?>

                <label for="brand">Marka e telefonit</label>
                <input id="brand" name="brand" data-rule="text" maxlength="60" value="<?= $this->escape($this->values['brand']) ?>" required>
                <?php $this->error('brand'); ?>

                <label for="model">Modeli</label>
                <input id="model" name="model" data-rule="text" maxlength="80" value="<?= $this->escape($this->values['model']) ?>" required>
                <?php $this->error('model'); ?>

                <label for="description">Përshkrimi i problemit</label>
                <textarea id="description" name="description" data-rule="text" rows="5" maxlength="1000" aria-describedby="description-limit" required><?= $this->escape($this->values['description']) ?></textarea>
                <p id="description-limit" class="field-hint">Deri në 1000 shenja.</p>
                <?php $this->error('description'); ?>

                <fieldset class="choice-group">
                    <legend>Urgjenca</legend>
<?php foreach (RepairRequest::URGENCIES as $value => $label): ?>
                    <label><input type="radio" name="urgency" value="<?= $value ?>"<?= $this->values['urgency'] === $value ? ' checked' : '' ?>> <?= $label ?></label>
<?php endforeach; ?>
                </fieldset>
                <?php $this->error('urgency'); ?>
        <?php
    }
}
