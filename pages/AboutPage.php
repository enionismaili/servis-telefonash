<?php

class AboutPage extends Page
{
    protected string $title = 'Rreth nesh';

    protected function content(): void
    {
        ?>
        <section class="page-intro">
            <h1>Rreth nesh</h1>
            <p>Servis telefonash është një projekt studentor i UBT-së. E ndërtuam që klienti dhe tekniku të mund ta ndjekin të njëjtën kërkesë nga raportimi i defektit deri te përfundimi i riparimit.</p>
        </section>
        <section class="section">
            <h2>Si punojmë me kërkesat?</h2>
            <p>Ti zgjedh shërbimin dhe përshkruan problemin. Nëse ende nuk e di çfarë ka telefoni, mjafton të na tregosh çfarë vëren kur e përdor.</p>
            <p>Servisi kontrollon telefonin dhe përditëson statusin. Te profili mund të ndjekësh disa pajisje dhe të shohësh historikun e riparimeve.</p>
            <a class="button" href="sherbimet.php">Shiko çmimet</a>
            <a class="button button-outline" href="kontakti.php">Na kontakto</a>
        </section>
        <?php
    }
}
