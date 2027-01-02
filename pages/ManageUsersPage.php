<?php

class ManageUsersPage extends AdminPage
{
    protected string $title = 'Përdoruesit';
    protected array $scripts = ['admin.js'];

    protected function submit(): void
    {
        $id = filter_var($_POST['delete_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$id || $id === $this->session->userId()) {
            $this->session->setError($id ? 'Nuk mund ta fshish llogarinë tënde.' : 'Përdoruesi nuk u gjet.');
            $this->redirect('perdoruesit.php');
        }

        try {
            $users = new User(Database::connect());
            $deleted = $users->delete($id, $this->session->userId());

            if ($deleted) {
                $this->session->setMessage('Përdoruesi u fshi.');
            } else {
                $this->session->setError('Përdoruesi nuk u gjet.');
            }
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            $this->session->setError('Përdoruesi nuk u fshi. Provo përsëri.');
        }

        $this->redirect('perdoruesit.php');
    }

    protected function content(): void
    {
        ?>
        <section class="page-intro">
            <h1>Përdoruesit</h1>
            <p class="note">Fshirja e llogarisë fshin edhe kërkesat dhe fotot e saj.</p>
            <a class="button" href="perdoruesi.php">Shto përdorues</a>
        </section>
        <section class="section" aria-label="Lista e përdoruesve">
            <?php $this->showSafely(fn() => $this->table()); ?>
        </section>
        <?php
    }

    private function table(): void
    {
        $users = (new User(Database::connect()))->all();
        ?>
        <div class="table-wrapper" role="region" aria-label="Tabela e përdoruesve" tabindex="0">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Foto</th>
                        <th scope="col">Emri</th>
                        <th scope="col">Emaili</th>
                        <th scope="col">Roli</th>
                        <th scope="col">Veprimet</th>
                    </tr>
                </thead>
                <tbody>
<?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= $this->thumbnail($user['photo'], $user['name']) ?></td>
                        <th scope="row"><?= $this->escape($user['name']) ?></th>
                        <td><?= $this->escape($user['email']) ?></td>
                        <td><?= $user['role'] === 'admin' ? 'Administrator' : 'Klient' ?></td>
                        <td>
<?php if ((int) $user['id'] === $this->session->userId()): ?>
                            <a href="perdoruesi.php?id=<?= (int) $user['id'] ?>">Ndrysho llogarinë time</a>
<?php else: ?>
                            <?php $this->rowActions('perdoruesi.php', (int) $user['id'], $user['name']); ?>
<?php endif; ?>
                        </td>
                    </tr>
<?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
    }
}
