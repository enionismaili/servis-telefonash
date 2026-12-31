<?php

class ServicesPage extends Page
{
    protected string $title = 'Shërbimet';
    protected array $styles = ['style.css', 'klientet.css', 'cmimorja.css'];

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
            <div>
                <label for="service-search">Kërko shërbim</label>
                <input id="service-search" type="search" placeholder="P.sh. ekran ose bateri" aria-controls="service-prices">
            </div>
            <div>
                <label for="price-order">Rendit sipas</label>
                <select id="price-order" aria-controls="service-prices">
                    <option value="name">Emrit A–Z</option>
                    <option value="asc">Çmimit në rritje</option>
                    <option value="desc">Çmimit në zbritje</option>
                </select>
            </div>
            <div>
                <label for="page-size">Rreshta për faqe</label>
                <select id="page-size" aria-controls="service-prices">
                    <option>2</option>
                    <option selected>5</option>
                    <option>10</option>
                    <option>20</option>
                </select>
            </div>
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
        <div class="price-pages" hidden>
            <button type="button" class="button button-outline" id="previous-page" aria-controls="service-prices">Faqja e kaluar</button>
            <span id="price-page" aria-live="polite"></span>
            <button type="button" class="button button-outline" id="next-page" aria-controls="service-prices">Faqja tjetër</button>
        </div>
        <?php
    }
}
