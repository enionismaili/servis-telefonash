<?php

class RegisterPage extends FormPage
{
    use AccountFields;

    protected string $title = 'Regjistrimi';
    protected array $values = ['name' => '', 'email' => ''];

    public function __construct()
    {
        parent::__construct();
        $this->guestOnly();
    }

    protected function submit(): void
    {
        $validator = new Validator($_POST);
        $this->values = [
            'name' => $validator->name('name'),
            'email' => $validator->email('email'),
        ];
        $password = $validator->password('password');
        $validator->same('confirmation', 'password');
        $validator->accepted('kushtet');
        $this->errors = $validator->errors();
        if ($this->errors !== []) {
            return;
        }

        try {
            $users = new User(Database::connect());
            $users->create($this->values + ['password' => $password]);
        } catch (RuntimeException $exception) {
            if ($exception instanceof PDOException && ($exception->errorInfo[1] ?? null) === 1062) {
                $this->errors['email'] = 'Ky email është regjistruar më herët.';
                return;
            }

            error_log($exception->getMessage());
            $this->errors['form'] = 'Regjistrimi nuk është i disponueshëm për momentin.';
            return;
        }

        $this->session->setMessage('Llogaria u krijua. Tani mund të hysh.');
        $this->redirect('hyrja.php');
    }

    protected function content(): void
    {
        ?>
        <section class="account-panel">
            <h1>Regjistrimi</h1>
            <form method="post" class="account-form">
                <?= $this->tokenField() ?>
                <?php $this->error('form'); ?>
                <label for="name">Emri</label>
                <input id="name" name="name" data-rule="name" autocomplete="name" maxlength="100"
                    value="<?= $this->escape($this->values['name']) ?>" required>
                <?php $this->error('name'); ?>

                <?php $this->accountInputs(true); ?>
                <p class="field-hint">Përdor të paktën 8 shenja me shkronja dhe numra, deri në 72 bajte.</p>
                <label for="confirmation">Përsërit fjalëkalimin</label>
                <input type="password" id="confirmation" name="confirmation" data-rule="confirmation"
                    autocomplete="new-password" minlength="8" maxlength="72" required>
                <?php $this->error('confirmation'); ?>

                <label class="checkbox-label"><input id="kushtet" type="checkbox" name="kushtet"
                    data-rule="accepted" required<?= isset($_POST['kushtet']) && is_string($_POST['kushtet']) ? ' checked' : '' ?>> Pranoj kushtet</label>
                <?php $this->error('kushtet'); ?>

                <button type="submit" class="button">Regjistrohu</button>
            </form>
            <p>Ke llogari? <a href="hyrja.php">Hyr këtu</a>.</p>
        </section>
        <?php
    }
}
