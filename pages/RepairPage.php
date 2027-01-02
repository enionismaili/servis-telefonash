<?php

// Klienti i kycur e dergon vete kerkesen per riparim.
class RepairPage extends FormPage
{
    use RequestFields;

    protected string $title = 'Kërkesë për riparim';
    protected array $values = [
        'service_id' => '',
        'brand' => '',
        'model' => '',
        'description' => '',
        'urgency' => 'normal',
        'photo' => null,
    ];

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->isLoggedIn()) {
            $this->session->setError('Hyr në llogari për të kërkuar riparim.');
            $this->redirect('hyrja.php');
        }

        if ($this->session->isAdmin()) {
            $this->redirect('admin/kerkesa.php');
        }
    }

    protected function submit(): void
    {
        try {
            $photo = new Photo('photo');
            $validator = new Validator($_POST);
            $this->values = $this->checkRequest($validator) + $this->values;
            $this->checkPhoto($photo, $validator);
            $this->errors = $validator->errors();

            if ($this->errors !== []) {
                return;
            }

            $this->save($photo);
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            $this->errors['form'] = 'Kërkesa nuk u dërgua. Provo përsëri.';
            return;
        }

        $this->session->setMessage('Kërkesa u dërgua. Statusin e saj e sheh te profili.');
        $this->redirect('kerkesa.php');
    }

    // Klienti dhe statusi nuk merren nga formulari, qe te mos ndryshohen dot nga jashte.
    private function save(Photo $photo): void
    {
        $request = $this->values;
        $request['service_id'] = $request['service_id'] === '' ? null : $request['service_id'];
        $request['user_id'] = $this->session->userId();
        $request['status'] = 'pending';

        $this->saveWithPhoto($photo, $request, function (array $request): void {
            $this->requests()->create($request);
        });
    }

    protected function content(): void
    {
        ?>
        <section class="account-panel">
            <h1><?= $this->title ?></h1>
            <?php $this->showSafely(fn() => $this->form()); ?>
        </section>
        <?php
    }

    private function form(): void
    {
        ?>
            <form class="account-form" method="post" enctype="multipart/form-data">
                <?= $this->tokenField() ?>
                <?php $this->error('form'); ?>

                <?php $this->requestFields('Tjetër ose nuk e di'); ?>

                <?php $this->photoField('Fotoja e telefonit'); ?>

                <button type="submit" class="button">Dërgo kërkesën</button>
            </form>
        <?php
    }
}
