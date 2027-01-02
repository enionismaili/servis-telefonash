<?php

// Cdo faqe e trashegon kete klase dhe shkruan vetem permbajtjen e vet.
abstract class Page
{
    protected Session $session;
    protected string $title = '';

    // Faqet brenda nje folderi, si admin/, e ndryshojne ne '../'.
    protected string $root = '';
    protected array $styles = ['style.css', 'klientet.css'];
    protected array $scripts = ['klientet.js'];

    public function __construct()
    {
        $this->session = new Session();
    }

    abstract protected function content(): void;

    // Faqet me formular e plotesojne kete metode.
    protected function submit(): void
    {
    }

    public function show(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkToken();
            $this->submit();
        }

        $this->header();
        $this->content();
        $this->footer();
    }

    private function checkToken(): void
    {
        if (!$this->session->validToken($_POST['form_token'] ?? null)) {
            $this->session->setError('Formulari nuk u dërgua si duhet. Provo përsëri.');
            $this->redirect($this->currentAddress());
        }
    }

    protected function redirect(string $file): never
    {
        header('Location: ' . $file, true, 303);
        exit;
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
            $this->printMessage('Të dhënat nuk mund të lexohen për momentin.', 'error');
        }
    }

    // Lloji eshte 'success' ose 'error' dhe e cakton ngjyren e kutise.
    protected function printMessage(string $text, string $type): void
    {
        $role = $type === 'error' ? 'alert' : 'status';
        echo '<p class="message message-' . $type . '" role="' . $role . '">' . $this->escape($text) . '</p>';
    }

    // Teksti nga perdoruesi nuk guxon te lexohet si HTML.
    protected function escape(?string $text): string
    {
        return htmlspecialchars($text ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    protected function tokenField(): string
    {
        return '<input type="hidden" name="form_token" value="' . $this->session->formToken() . '">';
    }

    protected function menu(): array
    {
        $links = [
            'index.php' => 'Ballina',
            'sherbimet.php' => 'Shërbimet',
            'kontakti.php' => 'Kontakti',
            'rreth-nesh.php' => 'Rreth nesh',
        ];

        // Administratori i menaxhon kerkesat te paneli, nuk dergon te vetat.
        if ($this->session->isAdmin()) {
            return $links + ['admin/index.php' => 'Paneli', 'dalja.php' => 'Dalja'];
        }

        $links['kerkesa.php'] = 'Kërko riparim';

        if (!$this->session->isLoggedIn()) {
            return $links + ['hyrja.php' => 'Hyrja', 'regjistrimi.php' => 'Regjistrimi'];
        }

        return $links + ['profili.php' => 'Profili', 'dalja.php' => 'Dalja'];
    }

    // Ruhet edhe pjesa pas ?, qe te hapet e njejta kerkese.
    private function currentAddress(): string
    {
        $query = $_SERVER['QUERY_STRING'] ?? '';

        return basename($_SERVER['SCRIPT_NAME']) . ($query === '' ? '' : '?' . $query);
    }

    private function isCurrent(string $file): bool
    {
        return realpath(__DIR__ . '/../' . $file) === realpath($_SERVER['SCRIPT_FILENAME']);
    }

    private function header(): void
    {
        $message = $this->session->takeMessage();
        ?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->escape($this->title) ?> | Servis telefonash</title>
<?php foreach ($this->styles as $style): ?>
    <link rel="stylesheet" href="<?= $this->root ?>assets/css/<?= $style ?>">
<?php endforeach; ?>
<?php foreach ($this->scripts as $script): ?>
    <script src="<?= $this->root ?>assets/js/<?= $script ?>" defer></script>
<?php endforeach; ?>
</head>
<body class="customer-page">
    <a class="skip-link" href="#main-content">Kalo te përmbajtja</a>
    <header class="site-header">
        <div class="container header-content">
            <a class="site-name customer-brand" href="<?= $this->root ?>index.php">
                <span class="brand-mark" aria-hidden="true"><span></span></span>
                <span>Servis<span class="brand-accent">.</span><small>telefonash</small></span>
            </a>
            <nav aria-label="Menuja kryesore">
<?php foreach ($this->menu() as $file => $label): ?>
                <a href="<?= $this->root . $file ?>"<?= $this->isCurrent($file) ? ' aria-current="page"' : '' ?>><?= $label ?></a>
<?php endforeach; ?>
            </nav>
        </div>
    </header>
    <main id="main-content" class="container">
        <?php
        if ($message !== null) {
            $this->printMessage($message['text'], $message['type']);
        }
    }

    private function footer(): void
    {
        ?>
    </main>
    <footer class="site-footer">
        <div class="container customer-footer">
            <p>&copy; <?= date('Y') ?> Servis telefonash <span>· Projekt studentor UBT</span></p>
            <a href="<?= $this->root ?>sherbimet.php">Shërbimet dhe çmimet</a>
        </div>
    </footer>
</body>
</html>
        <?php
    }
}
