<?php

class ProfilePage extends Page
{
    protected string $title = 'Profili';

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->isLoggedIn()) {
            $this->session->setError('Hyr në llogari për të parë kërkesat e tua.');
            $this->redirect('hyrja.php');
        }

        if ($this->session->isAdmin()) {
            $this->redirect('admin/index.php');
        }
    }

    protected function content(): void
    {
        ?>
        <section class="page-intro">
            <h1>Profili im</h1>
            <p>Përshëndetje, <?= $this->escape($this->session->userName()) ?>!</p>
            <a class="button" href="kerkesa.php">Kërkesë e re</a>
        </section>
        <section class="section" aria-labelledby="my-requests">
            <h2 id="my-requests">Kërkesat e mia</h2>
            <?php $this->showSafely(fn() => $this->history()); ?>
        </section>
        <?php
    }

    private function history(): void
    {
        $users = new User(Database::connect());
        $requests = $users->requests($this->session->userId());
        if ($requests === []) {
            echo '<p class="note">Ende nuk ke dërguar kërkesa për riparim.</p>';
            return;
        }

        foreach ($requests as $request) {
            ?>
            <article class="account-panel">
                <h3><?= $this->escape($request['brand'] . ' ' . $request['model']) ?></h3>
                <p><strong>Statusi:</strong> <span class="repair-status" data-status="<?= $this->escape($request['status']) ?>"><?= $this->escape(RepairRequest::STATUSES[$request['status']]) ?></span></p>
                <p>Data e kërkesës: <?= date('d.m.Y', strtotime($request['created_at'])) ?></p>
<?php if ($request['service'] !== null): ?>
                <p>Shërbimi: <?= $this->escape($request['service']) ?></p>
<?php endif; ?>
                <p><?= nl2br($this->escape($request['description'])) ?></p>
<?php if ($request['photo'] !== null): ?>
                <a href="uploads/<?= $this->escape($request['photo']) ?>">Shiko foton e telefonit</a>
<?php endif; ?>
            </article>
            <?php
        }
    }
}
