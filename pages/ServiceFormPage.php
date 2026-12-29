<?php

// I njejti formular perdoret per sherbim te ri dhe per ndryshim.
class ServiceFormPage extends AdminFormPage
{
    protected string $title = 'Shërbim i ri';
    protected array $values = [
        'name' => '',
        'description' => '',
        'price' => '',
        'photo' => null,
    ];

    private ?int $id = null;

    public function __construct()
    {
        parent::__construct();

        if (isset($_GET['id'])) {
            $this->title = 'Ndrysho shërbimin';
            $this->load();
        }
    }

    private function load(): void
    {
        $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);

        try {
            $service = $id ? $this->services()->find($id) : null;
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            $this->session->setMessage('Shërbimi nuk mund të hapet për momentin.');
            $this->redirect('sherbimet.php');
        }

        if ($service === null) {
            $this->session->setMessage('Shërbimi nuk u gjet.');
            $this->redirect('sherbimet.php');
        }

        $this->id = $id;
        $this->values = array_intersect_key($service, $this->values);
    }

    protected function submit(): void
    {
        $photo = new Photo('photo');
        $this->errors = $this->check($photo);

        if ($this->errors !== []) {
            return;
        }

        try {
            $this->save($photo);
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            $this->errors['form'] = 'Shërbimi nuk u ruajt. Provo përsëri.';
            return;
        }

        $this->session->setMessage($this->id === null ? 'Shërbimi u shtua.' : 'Ndryshimet u ruajtën.');
        $this->redirect('sherbimet.php');
    }

    private function check(Photo $photo): array
    {
        $validator = new Validator($_POST);

        $this->values = [
            'name' => $validator->text('name', 'Emri', 100),
            'description' => $validator->text('description', 'Përshkrimi', 500),
            'price' => $validator->price('price'),
            'photo' => $this->values['photo'],
        ];

        $this->checkPhoto($photo, $validator);

        return $validator->errors();
    }

    private function save(Photo $photo): void
    {
        $this->saveWithPhoto($photo, $this->values, function (array $service): void {
            if ($this->id === null) {
                $this->services()->create($service);
            } else {
                $this->services()->update($this->id, $service);
            }
        });
    }

    private function services(): Service
    {
        return new Service(Database::connect());
    }

    protected function content(): void
    {
        ?>
        <section class="account-panel">
            <h1><?= $this->title ?></h1>

            <form class="account-form" method="post" enctype="multipart/form-data">
                <?= $this->tokenField() ?>
                <?php $this->error('form'); ?>

                <label for="name">Emri i shërbimit</label>
                <input id="name" name="name" data-rule="text" maxlength="100" value="<?= $this->escape($this->values['name']) ?>" required>
                <?php $this->error('name'); ?>

                <label for="description">Përshkrimi</label>
                <textarea id="description" name="description" data-rule="text" rows="4" maxlength="500" required><?= $this->escape($this->values['description']) ?></textarea>
                <?php $this->error('description'); ?>

                <label for="price">Çmimi në euro</label>
                <input id="price" name="price" data-rule="price" inputmode="decimal" maxlength="9" placeholder="P.sh. 15,50" value="<?= $this->escape(str_replace('.', ',', $this->values['price'])) ?>" required>
                <?php $this->error('price'); ?>

                <?php $this->photoField('Fotoja e shërbimit'); ?>

                <button type="submit" class="button">Ruaj</button>
            </form>

            <p><a href="sherbimet.php">Kthehu te shërbimet</a></p>
        </section>
        <?php
    }
}
