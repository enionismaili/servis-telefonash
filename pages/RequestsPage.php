<?php

class RequestsPage extends AdminPage
{
    protected string $title = 'Kërkesat';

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
                            <th scope="col">Telefoni</th>
                            <th scope="col">Klienti</th>
                            <th scope="col">Shërbimi</th>
                            <th scope="col">Urgjenca</th>
                            <th scope="col">Statusi</th>
                            <th scope="col">Data</th>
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
                            <th scope="row"><?= $phone ?><p class="request-text"><?= $this->escape($request['description']) ?></p></th>
                            <td><?= $this->escape($request['client']) ?></td>
                            <td><?= $this->escape($request['service'] ?? 'Pa shërbim') ?></td>
                            <td><?= RepairRequest::URGENCIES[$request['urgency']] ?></td>
                            <td><?= RepairRequest::STATUSES[$request['status']] ?></td>
                            <td><?= date('d.m.Y', strtotime($request['created_at'])) ?></td>
                        </tr>
        <?php
    }
}
