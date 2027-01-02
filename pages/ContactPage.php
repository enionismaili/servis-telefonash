<?php

class ContactPage extends Page
{
    private const EMAIL = 'info@servis-telefonash.example';
    private const PHONE = '+383 44 000 000';

    protected string $title = 'Kontakti';

    protected function content(): void
    {
        ?>
        <section class="page-intro">
            <h1>Kontakti</h1>
            <p>Për një problem me telefonin, na shkruaj përmes formularit të riparimit.</p>
        </section>
        <section class="section repair-steps" aria-label="Mënyrat e kontaktit">
            <ol>
                <li>
                    <strong>Kërko ndihmë për telefonin</strong>
                    <p>Shkruaj markën dhe modelin, përshkruaj problemin dhe shto një foto nëse të ndihmon ta shpjegosh.</p>
                    <a class="button" href="kerkesa.php">Dërgo kërkesë</a>
                </li>
                <li>
                    <strong>Ndiq një riparim në proces</strong>
                    <p>Te profili gjen datën, modelin dhe statusin e çdo kërkese që ke dërguar.</p>
                    <a class="button button-outline" href="profili.php">Hap profilin</a>
                </li>
            </ol>
        </section>
        <section class="section">
            <h2>Pyetje të tjera</h2>
            <p>Emaili: <a href="mailto:<?= self::EMAIL ?>"><?= self::EMAIL ?></a></p>
            <p>Telefoni: <a href="tel:<?= str_replace(' ', '', self::PHONE) ?>"><?= self::PHONE ?></a></p>
        </section>
        <?php
    }
}
