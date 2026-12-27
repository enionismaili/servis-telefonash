<?php

// Faqet e panelit e trashegojne kete klase, qe te hapen vetem per adminin.
abstract class AdminPage extends Page
{
    protected string $root = '../';
    protected array $styles = ['style.css', 'klientet.css', 'admin.css'];
    protected array $scripts = [];

    public function __construct()
    {
        parent::__construct();
        $this->allowOnlyAdmin();
    }

    // Nese databaza nuk punon, ne vend te permbajtjes shfaqet nje mesazh.
    protected function showSafely(callable $part): void
    {
        ob_start();

        try {
            $part();
            ob_end_flush();
        } catch (RuntimeException $exception) {
            ob_end_clean();
            error_log($exception->getMessage());
            echo '<p class="note" role="alert">Të dhënat nuk mund të lexohen për momentin.</p>';
        }
    }

    private function allowOnlyAdmin(): void
    {
        if (!$this->session->isLoggedIn()) {
            $this->session->setMessage('Hyr në llogari për ta hapur panelin.');
            $this->redirect($this->root . 'hyrja.php');
        }

        if (!$this->session->isAdmin()) {
            $this->session->setMessage('Paneli hapet vetëm për administratorin.');
            $this->redirect($this->root . 'index.php');
        }
    }
}
