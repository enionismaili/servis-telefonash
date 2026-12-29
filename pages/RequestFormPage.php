<?php

// I njejti formular perdoret per kerkese te re dhe per ndryshim.
class RequestFormPage extends AdminFormPage
{
    use RequestFields;

    protected string $title = 'Kërkesë e re';

    private ?int $id = null;
    protected array $values = [
        'user_id' => '',
        'service_id' => '',
        'brand' => '',
        'model' => '',
        'description' => '',
        'urgency' => 'normal',
        'status' => 'pending',
        'photo' => null,
    ];

    public function __construct()
    {
        parent::__construct();

        if (isset($_GET['id'])) {
            $this->title = 'Ndrysho kërkesën';
            $this->load();
        }
    }

    private function load(): void
    {
        $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);

        try {
            $request = $id ? $this->requests()->find($id) : null;
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            $this->session->setMessage('Kërkesa nuk mund të hapet për momentin.');
            $this->redirect('kerkesat.php');
        }

        if ($request === null) {
            $this->session->setMessage('Kërkesa nuk u gjet.');
            $this->redirect('kerkesat.php');
        }

        $this->id = $id;
        $this->values = array_intersect_key($request, $this->values);
    }

    protected function submit(): void
    {
        try {
            $photo = new Photo('photo');
            $this->errors = $this->check($photo);

            if ($this->errors !== []) {
                return;
            }

            $this->save($photo);
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            $this->errors['form'] = 'Kërkesa nuk u ruajt. Provo përsëri.';
            return;
        }

        $this->session->setMessage($this->id === null ? 'Kërkesa u shtua.' : 'Ndryshimet u ruajtën.');
        $this->redirect('kerkesat.php');
    }

    private function check(Photo $photo): array
    {
        $validator = new Validator($_POST);

        $this->values = [
            'user_id' => $validator->choice('user_id', $this->keys($this->requests()->clients())),
            ...$this->checkRequest($validator),
            'status' => $validator->choice('status', array_keys(RepairRequest::STATUSES)),
            'photo' => $this->values['photo'],
        ];

        $this->checkPhoto($photo, $validator);

        return $validator->errors();
    }

    private function save(Photo $photo): void
    {
        $request = $this->values;
        $request['service_id'] = $request['service_id'] === '' ? null : $request['service_id'];

        $this->saveWithPhoto($photo, $request, function (array $request): void {
            if ($this->id === null) {
                $this->requests()->create($request);
            } else {
                $this->requests()->update($this->id, $request);
            }
        });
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
        ?>
            <form class="account-form" method="post" enctype="multipart/form-data">
                <?= $this->tokenField() ?>
                <?php $this->error('form'); ?>

                <label for="user_id">Klienti</label>
                <?php $this->select('user_id', ['' => 'Zgjidh klientin'] + $this->requests()->clients(), true); ?>

                <?php $this->requestFields('Pa shërbim'); ?>

                <label for="status">Statusi</label>
                <?php $this->select('status', RepairRequest::STATUSES, true); ?>

                <?php $this->photoField('Fotoja e telefonit'); ?>

                <button type="submit" class="button">Ruaj</button>
            </form>
        <?php
    }
}
