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
            <div class="list-tools" hidden>
                <label for="status-filter">Statusi</label>
                <select id="status-filter" aria-controls="requests">
                    <option value="">Të gjitha</option>
<?php foreach (RepairRequest::STATUSES as $value => $label): ?>
                    <option value="<?= $value ?>"><?= $label ?></option>
<?php endforeach; ?>
                </select>
                <label for="date-sort">Renditja</label>
                <select id="date-sort" aria-controls="requests">
                    <option value="newest">Më të rejat</option>
                    <option value="oldest">Më të vjetrat</option>
                </select>
                <p role="status" id="filter-results"></p>
            </div>
            <div class="table-wrapper" role="region" aria-label="Tabela e kërkesave" tabindex="0">
                <table id="requests">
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
        $name = $request['brand'] . ' ' . $request['model'];
        ?>
                        <tr data-status="<?= $request['status'] ?>" data-created="<?= $request['created_at'] ?>" data-id="<?= $request['id'] ?>">
                            <td><?= $this->thumbnail($request['photo'], $name) ?></td>
                            <th scope="row"><?= $this->escape($name) ?><p class="request-text"><?= $this->escape($request['description']) ?></p></th>
                            <td><?= $this->escape($request['client']) ?></td>
                            <td><?= $this->escape($request['service'] ?? 'Pa shërbim') ?></td>
                            <td><?= RepairRequest::URGENCIES[$request['urgency']] ?></td>
                            <td><?= RepairRequest::STATUSES[$request['status']] ?></td>
                            <td><?= date('d.m.Y', strtotime($request['created_at'])) ?></td>
                            <td>
                                <?php $this->rowActions('kerkesa.php', $request['id'], $name); ?>
                            </td>
                        </tr>
        <?php
    }
}
