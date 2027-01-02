<?php

class Session
{
    public function __construct()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            $this->start();
        }

        if (!isset($_SESSION['form_token'])) {
            $_SESSION['form_token'] = bin2hex(random_bytes(32));
        }
    }

    private function start(): void
    {
        $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

        session_name('servis_session');
        session_start([
            'use_strict_mode' => true,
            'use_only_cookies' => true,
            'cookie_httponly' => true,
            'cookie_secure' => $https,
            'cookie_samesite' => 'Lax',
        ]);
    }

    // Pas hyrjes ndryshohet ID-ja e sesionit, qe e vjetra te mos vleje me.
    public function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['form_token'] = bin2hex(random_bytes(32));
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION['form_token'] = bin2hex(random_bytes(32));
    }

    public function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public function isAdmin(): bool
    {
        return $this->isLoggedIn() && $_SESSION['user_role'] === 'admin';
    }

    public function userId(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    public function userName(): string
    {
        return $_SESSION['user_name'] ?? '';
    }

    // Mesazhi ruhet deri ne faqen tjeter dhe shfaqet vetem nje here.
    public function setMessage(string $text): void
    {
        $_SESSION['notice'] = ['text' => $text, 'type' => 'success'];
    }

    public function setError(string $text): void
    {
        $_SESSION['notice'] = ['text' => $text, 'type' => 'error'];
    }

    public function takeMessage(): ?array
    {
        $message = $_SESSION['notice'] ?? null;
        unset($_SESSION['notice']);

        return $message;
    }

    // Shenja tregon qe formulari eshte derguar nga faqja jone.
    public function formToken(): string
    {
        return $_SESSION['form_token'];
    }

    public function validToken(mixed $token): bool
    {
        return is_string($token) && hash_equals($_SESSION['form_token'], $token);
    }
}
