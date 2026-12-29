<?php

class ManageServicesPage extends AdminPage
{
    protected string $title = 'Menaxho shërbimet';
    protected array $scripts = ['admin.js'];

    // Ne kete faqe me POST vjen vetem fshirja.
    protected function submit(): void
    {
        $id = filter_var($_POST['delete_id'] ?? null, FILTER_VALIDATE_INT);

        try {
            $services = new Service(Database::connect());
            $service = $id ? $services->find($id) : null;

            if ($service === null) {
                $this->session->setMessage('Shërbimi nuk u gjet.');
            } else {
                $services->delete($id);
                Photo::delete($service['photo']);
                $this->session->setMessage('Shërbimi u fshi.');
            }
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            $this->session->setMessage('Shërbimi nuk u fshi. Provo përsëri.');
        }

        $this->redirect('sherbimet.php');
    }

    protected function content(): void
    {
        ?>
        <section class="page-intro">
            <h1>Shërbimet</h1>
            <p class="note">Kur fshihet një shërbim, kërkesat e tij mbeten pa shërbim.</p>
            <a class="button" href="sherbimi.php">Shto shërbim</a>
        </section>

        <section class="section" aria-label="Lista e shërbimeve">
            <?php $this->showSafely(fn() => $this->table()); ?>
        </section>
        <?php
    }

    private function table(): void
    {
        $services = (new Service(Database::connect()))->all();

        if ($services === []) {
            echo '<p class="note">Ende nuk ka shërbime.</p>';
            return;
        }
        ?>
            <div class="table-wrapper" role="region" aria-label="Tabela e shërbimeve" tabindex="0">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Foto</th>
                            <th scope="col">Shërbimi</th>
                            <th scope="col">Përshkrimi</th>
                            <th scope="col">Çmimi nga</th>
                            <th scope="col">Veprimet</th>
                        </tr>
                    </thead>
                    <tbody>
<?php foreach ($services as $service): ?>
                        <tr>
                            <td><?= $this->thumbnail($service['photo'], $service['name']) ?></td>
                            <th scope="row"><?= $this->escape($service['name']) ?></th>
                            <td><?= $this->escape($service['description']) ?></td>
                            <td><?= Service::formatPrice($service['price']) ?></td>
                            <td>
                                <?php $this->rowActions('sherbimi.php', $service['id'], $service['name']); ?>
                            </td>
                        </tr>
<?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php
    }
}
