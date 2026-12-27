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
