<?php

class RequestFormPage extends AdminPage
{
    protected string $title = 'Kërkesë e re';

    private array $errors = [];
    private array $values = [
        'user_id' => '',
        'service_id' => '',
        'brand' => '',
        'model' => '',
        'description' => '',
        'urgency' => 'normal',
        'status' => 'pending',
    ];

    protected function submit(): void
    {
        try {
            $this->errors = $this->check();

            if ($this->errors !== []) {
                return;
            }

            $this->save();
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            $this->errors['form'] = 'Kërkesa nuk u ruajt. Provo përsëri.';
            return;
        }

        $this->session->setMessage('Kërkesa u shtua.');
        $this->redirect('kerkesat.php');
    }

    private function check(): array
    {
        $requests = $this->requests();
        $validator = new Validator($_POST);

        $this->values = [
            'user_id' => $validator->choice('user_id', $this->keys($requests->clients())),
            'service_id' => $validator->choice('service_id', ['', ...$this->keys($requests->services())]),
            'brand' => $validator->text('brand', 'Marka', 60),
            'model' => $validator->text('model', 'Modeli', 80),
            'description' => $validator->text('description', 'Përshkrimi', 1000),
            'urgency' => $validator->choice('urgency', array_keys(RepairRequest::URGENCIES)),
            'status' => $validator->choice('status', array_keys(RepairRequest::STATUSES)),
        ];

        return $validator->errors();
    }

    private function save(): void
    {
        $request = $this->values;
        $request['service_id'] = $request['service_id'] === '' ? null : $request['service_id'];

        $this->requests()->create($request);
    }

    private function requests(): RepairRequest
    {
        return new RepairRequest(Database::connect());
    }

    // Validatori krahason tekst, kurse ID-te vijne si numra.
    private function keys(array $options): array
    {
        return array_map('strval', array_keys($options));
    }

    protected function content(): void
    {
        ?>
        <section class="account-panel">
            <h1><?= $this->title ?></h1>
            <?php $this->showSafely(fn() => $this->form()); ?>
            <p><a href="kerkesat.php">Kthehu te kërkesat</a></p>
        </section>
        <?php
    }

    private function form(): void
    {
        $requests = $this->requests();
        ?>
            <form class="account-form" method="post">
                <?= $this->tokenField() ?>
                <?php $this->error('form'); ?>

                <label for="user_id">Klienti</label>
                <?php $this->select('user_id', ['' => 'Zgjidh klientin'] + $requests->clients(), true); ?>

                <label for="service_id">Shërbimi</label>
                <?php $this->select('service_id', ['' => 'Pa shërbim'] + $requests->services()); ?>

                <label for="brand">Marka e telefonit</label>
                <input id="brand" name="brand" maxlength="60" value="<?= $this->escape($this->values['brand']) ?>" required>
                <?php $this->error('brand'); ?>

                <label for="model">Modeli</label>
                <input id="model" name="model" maxlength="80" value="<?= $this->escape($this->values['model']) ?>" required>
                <?php $this->error('model'); ?>

                <label for="description">Përshkrimi i problemit</label>
                <textarea id="description" name="description" rows="5" maxlength="1000" required><?= $this->escape($this->values['description']) ?></textarea>
                <?php $this->error('description'); ?>

                <fieldset class="choice-group">
                    <legend>Urgjenca</legend>
<?php foreach (RepairRequest::URGENCIES as $value => $label): ?>
                    <label><input type="radio" name="urgency" value="<?= $value ?>"<?= $this->values['urgency'] === $value ? ' checked' : '' ?>> <?= $label ?></label>
<?php endforeach; ?>
                </fieldset>
                <?php $this->error('urgency'); ?>

                <label for="status">Statusi</label>
                <?php $this->select('status', RepairRequest::STATUSES, true); ?>

                <button type="submit" class="button">Ruaj</button>
            </form>
        <?php
    }

    private function select(string $field, array $options, bool $required = false): void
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

    private function error(string $field): void
    {
        if (isset($this->errors[$field])) {
            echo '<p class="field-error" role="alert">' . $this->escape($this->errors[$field]) . '</p>';
        }
    }
}
