<?php

class RequestsPage extends AdminPage
{
    protected string $title = 'Kërkesat';
    protected array $scripts = ['admin.js'];

    // Ne kete faqe me POST vjen vetem fshirja.
    protected function submit(): void
    {
        $id = filter_var($_POST['delete_id'] ?? null, FILTER_VALIDATE_INT);

        try {
            $requests = new RepairRequest(Database::connect());
            $request = $id ? $requests->find($id) : null;

            if ($request === null) {
                $this->session->setMessage('Kërkesa nuk u gjet.');
            } else {
                $requests->delete($id);
                Photo::delete($request['photo']);
                $this->session->setMessage('Kërkesa u fshi.');
            }
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            $this->session->setMessage('Kërkesa nuk u fshi. Provo përsëri.');
        }

        $this->redirect('kerkesat.php');
    }

    protected function content(): void
    {
        ?>
        <section class="page-intro">
            <h1>Kërkesat për riparim</h1>
            <a class="button" href="kerkesa.php">Shto kërkesë</a>
        </section>

        <section class="section" aria-label="Lista e kërkesave">
            <?php $this->showSafely(fn() => $this->table()); ?>
        </section>
        <?php
    }

    private function table(): void
    {
        $requests = (new RepairRequest(Database::connect()))->all();

        if ($requests === []) {
            echo '<p class="note">Ende nuk ka kërkesa.</p>';
            return;
        }
        ?>
            <div class="table-wrapper" role="region" aria-label="Tabela e kërkesave" tabindex="0">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Foto</th>
                            <th scope="col">Telefoni</th>
                            <th scope="col">Klienti</th>
                            <th scope="col">Shërbimi</th>
                            <th scope="col">Urgjenca</th>
                            <th scope="col">Statusi</th>
                            <th scope="col">Data</th>
                            <th scope="col">Veprimet</th>
                        </tr>
                    </thead>
                    <tbody>
<?php foreach ($requests as $request) {
    $this->row($request);
} ?>
                    </tbody>
                </table>
            </div>
        <?php
    }

    private function row(array $request): void
    {
        $phone = $this->escape($request['brand'] . ' ' . $request['model']);
        ?>
                        <tr>
                            <td>
<?php if ($request['photo'] !== null): ?>
                                <img class="thumbnail" src="../uploads/<?= $this->escape($request['photo']) ?>" alt="<?= $phone ?>">
<?php else: ?>
                                –
<?php endif; ?>
                            </td>
                            <th scope="row"><?= $phone ?><p class="request-text"><?= $this->escape($request['description']) ?></p></th>
                            <td><?= $this->escape($request['client']) ?></td>
                            <td><?= $this->escape($request['service'] ?? 'Pa shërbim') ?></td>
                            <td><?= RepairRequest::URGENCIES[$request['urgency']] ?></td>
                            <td><?= RepairRequest::STATUSES[$request['status']] ?></td>
                            <td><?= date('d.m.Y', strtotime($request['created_at'])) ?></td>
                            <td>
                                <div class="row-actions">
                                    <a href="kerkesa.php?id=<?= $request['id'] ?>" aria-label="Ndrysho: <?= $phone ?>">Ndrysho</a>
                                    <form method="post" data-confirm="Ta fshij kërkesën për <?= $phone ?>?">
                                        <?= $this->tokenField() ?>
                                        <input type="hidden" name="delete_id" value="<?= $request['id'] ?>">
                                        <button type="submit" class="delete-button" aria-label="Fshi: <?= $phone ?>">Fshi</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
        <?php
    }
}
