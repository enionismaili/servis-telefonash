<?php

class UserFormPage extends AdminFormPage
{
    protected string $title = 'Përdorues i ri';
    protected array $values = ['name' => '', 'email' => '', 'photo' => null];
    private ?int $id = null;

    public function __construct()
    {
        parent::__construct();
        if (isset($_GET['id'])) {
            $this->load();
        }
    }

    private function load(): void
    {
        $id = filter_var($_GET['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        try {
            $user = $id ? (new User(Database::connect()))->find($id) : null;
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            $this->session->setMessage('Llogaria nuk mund të hapet për momentin.');
            $this->redirect('perdoruesit.php');
        }

        if (!$user) {
            $this->session->setMessage('Përdoruesi nuk u gjet.');
            $this->redirect('perdoruesit.php');
        }

        $this->title = 'Ndrysho përdoruesin';
        $this->id = $id;
        $this->values = array_intersect_key($user, $this->values);
    }

    protected function submit(): void
    {
        $photo = new Photo('photo');
        $validator = new Validator($_POST);
        $this->values['name'] = $validator->name('name');
        $this->values['email'] = $validator->email('email');
        $password = '';
        if ($this->id === null || ($_POST['password'] ?? '') !== '') {
            $password = $validator->password('password');
        }
        $validator->same('confirmation', 'password');
        $this->checkPhoto($photo, $validator);
        $this->errors = $validator->errors();
        if ($this->errors !== []) {
            return;
        }

        try {
            $users = new User(Database::connect());
            $this->saveWithPhoto($photo, $this->values + ['password' => $password], function (array $data) use ($users): void {
                if ($this->id === null) {
                    $users->create($data);
                } else {
                    $users->update($this->id, $data);
                }
            });
        } catch (RuntimeException $exception) {
            if ($exception instanceof PDOException && ($exception->errorInfo[1] ?? null) === 1062) {
                $this->errors['email'] = 'Ky email është në përdorim.';
                return;
            }
            error_log($exception->getMessage());
            $this->errors['form'] = 'Përdoruesi nuk u ruajt. Provo përsëri.';
            return;
        }

        if ($this->id === $this->session->userId()) {
            $this->session->login(['id' => $this->id, 'name' => $this->values['name'], 'role' => 'admin']);
        }
        $this->session->setMessage($this->id === null ? 'Përdoruesi u shtua.' : 'Ndryshimet u ruajtën.');
        $this->redirect('perdoruesit.php');
    }

    protected function content(): void
    {
        ?>
        <section class="account-panel">
            <h1><?= $this->escape($this->title) ?></h1>
            <form class="account-form" method="post" enctype="multipart/form-data">
                <?= $this->tokenField() ?>
                <?php $this->error('form'); ?>

                <label for="name">Emri</label>
                <input id="name" name="name" data-rule="name" maxlength="100" value="<?= $this->escape($this->values['name']) ?>" required>
                <?php $this->error('name'); ?>

                <label for="email">Emaili</label>
                <input type="email" id="email" name="email" data-rule="email" maxlength="254" value="<?= $this->escape($this->values['email']) ?>" required>
                <?php $this->error('email'); ?>

                <label for="password">Fjalëkalimi i ri</label>
                <input type="password" id="password" name="password" autocomplete="new-password" data-rule="password"
                    minlength="8" maxlength="72"<?= $this->id === null ? ' required' : '' ?>>
                <p class="field-hint">Të paktën 8 shenja, me shkronja dhe numra.<?= $this->id !== null ? ' Lëre bosh për të mbajtur fjalëkalimin aktual.' : '' ?></p>
                <?php $this->error('password'); ?>

                <label for="confirmation">Përsërit fjalëkalimin e ri</label>
                <input type="password" id="confirmation" name="confirmation" autocomplete="new-password"
                    data-rule="confirmation" maxlength="72"<?= $this->id === null ? ' required' : '' ?>>
                <?php $this->error('confirmation'); ?>
                <?php $this->photoField('Fotoja e profilit'); ?>
                <button type="submit" class="button">Ruaj</button>
            </form>
            <p><a href="perdoruesit.php">Kthehu te përdoruesit</a></p>
        </section>
        <?php
    }
}
