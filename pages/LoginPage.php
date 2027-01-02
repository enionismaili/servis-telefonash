<?php

class LoginPage extends FormPage
{
    use AccountFields;

    protected string $title = 'Hyrja';
    protected array $values = ['email' => ''];

    public function __construct()
    {
        parent::__construct();
        $this->guestOnly();
    }

    protected function submit(): void
    {
        $validator = new Validator($_POST);
        $email = $validator->email('email');
        $password = $validator->password('password');
        $this->values['email'] = $email;
        $this->errors = $validator->errors();
        if ($this->errors !== []) {
            return;
        }

        try {
            $database = Database::connect();
            $attempts = new LoginAttempt($database);
            if ($attempts->blocked($email)) {
                http_response_code(429);
                $this->errors['form'] = 'Ke provuar shumë herë. Provo përsëri pas 15 minutash.';
                return;
            }

            $user = (new User($database))->byEmail($email);
            if (!$user || !password_verify($password, $user['password_hash'])) {
                $attempts->record($email);
                $this->errors['form'] = 'Emaili ose fjalëkalimi është i pasaktë.';
                return;
            }

            $attempts->clear($email);
            $this->session->login($user);
            $this->redirect($this->session->isAdmin() ? 'admin/index.php' : 'profili.php');
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            $this->errors['form'] = 'Hyrja nuk është e disponueshme për momentin.';
        }
    }

    protected function content(): void
    {
        ?>
        <section class="account-panel">
            <h1>Hyrja</h1>
            <form method="post" class="account-form">
                <?= $this->tokenField() ?>
                <?php $this->error('form'); ?>
                <?php $this->accountInputs(false); ?>
                <button type="submit" class="button">Hyr</button>
            </form>
            <p>S’ke llogari? <a href="regjistrimi.php">Regjistrohu</a>.</p>
        </section>
        <?php
    }
}
