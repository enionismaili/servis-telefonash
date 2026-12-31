<?php

class ServicesPage extends Page
{
    protected string $title = 'Shërbimet';

    protected function content(): void
    {
        ?>
        <section class="page-intro">
            <h1>Shërbimet dhe çmimet</h1>
            <p id="price-note" class="note">Çmimet janë orientuese. Çmimi përfundimtar varet nga modeli dhe gjendja e telefonit.</p>
        </section>
        <section class="section" aria-label="Çmimorja">
            <?php $this->showSafely(fn() => $this->priceList()); ?>
            <a class="button" href="kerkesa.php">Kërko riparim</a>
        </section>
        <?php
    }

    private function priceList(): void
    {
        $services = (new Service(Database::connect()))->all();
        if ($services === []) {
            echo '<p class="note">Ende nuk ka shërbime të publikuara.</p>';
            return;
        }
        ?>
        <div class="service-search" hidden>
            <label for="service-search">Kërko shërbim</label>
            <input id="service-search" type="search" placeholder="P.sh. ekran ose bateri" aria-controls="service-prices">
            <p role="status" id="service-results"></p>
        </div>
        <div class="table-wrapper" role="region" aria-label="Çmimorja e shërbimeve" tabindex="0">
            <table id="service-prices" aria-describedby="price-note">
                <caption>Çmimorja e riparimeve</caption>
                <thead>
                    <tr>
                        <th scope="col">Shërbimi</th>
                        <th scope="col">Përshkrimi</th>
                        <th scope="col">Çmimi nga</th>
                    </tr>
                </thead>
                <tbody>
<?php foreach ($services as $service): ?>
                    <tr data-price="<?= $this->escape($service['price']) ?>">
                        <th scope="row">
<?php if ($service['photo'] !== null): ?>
                            <img src="uploads/<?= $this->escape($service['photo']) ?>" alt="" width="56" height="56" loading="lazy">
<?php endif; ?>
                            <?= $this->escape($service['name']) ?>
                        </th>
                        <td><?= $this->escape($service['description']) ?></td>
                        <td><?= Service::formatPrice($service['price']) ?></td>
                    </tr>
<?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
    }
}
