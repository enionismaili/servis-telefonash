<?php

class ContactPage extends Page
{
    protected string $title = 'Kontakti';

    protected function content(): void
    {
        $email = filter_var(getenv('SERVIS_EMAIL'), FILTER_VALIDATE_EMAIL);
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
<?php if ($email): ?>
        <section class="section">
            <h2>Pyetje të tjera</h2>
            <p>Na shkruaj në <a href="mailto:<?= $this->escape($email) ?>"><?= $this->escape($email) ?></a>.</p>
        </section>
<?php endif; ?>
        <?php
    }
}
