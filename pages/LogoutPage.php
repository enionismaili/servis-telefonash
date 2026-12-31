<?php

class LogoutPage extends Page
{
    protected string $title = 'Dalja';

    protected function submit(): void
    {
        $this->session->logout();
        $this->redirect('index.php');
    }

    protected function content(): void
    {
        ?>
        <section class="account-panel">
            <h1>Dil nga llogaria</h1>
            <form method="post">
                <?= $this->tokenField() ?>
                <button class="button" type="submit">Konfirmo daljen</button>
                <a class="button button-outline" href="profili.php">Anulo</a>
            </form>
        </section>
        <?php
    }
}
