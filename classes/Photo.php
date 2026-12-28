<?php

class Photo
{
    private const FOLDER = __DIR__ . '/../uploads/';
    private const MAX_SIZE = 2 * 1024 * 1024;
    private const TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    private array $file;

    public function __construct(string $field)
    {
        $file = $_FILES[$field] ?? [];

        // Lejohet vetem nje foto, jo nje liste.
        $this->file = is_int($file['error'] ?? null) ? $file : ['error' => UPLOAD_ERR_NO_FILE];
    }

    public function isChosen(): bool
    {
        return $this->file['error'] !== UPLOAD_ERR_NO_FILE;
    }

    public function error(): string
    {
        if (in_array($this->file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
            return 'Fotoja mund të jetë deri në 2 MB.';
        }

        if ($this->file['error'] !== UPLOAD_ERR_OK) {
            return 'Fotoja nuk u ngarkua. Provo përsëri.';
        }

        if ($this->file['size'] > self::MAX_SIZE) {
            return 'Fotoja mund të jetë deri në 2 MB.';
        }

        return $this->extension() === null ? 'Zgjidh një foto JPG, PNG ose WebP.' : '';
    }

    // Emri i ri krijohet nga serveri, qe skedari te mos varet nga emri i derguar.
    public function save(): string
    {
        $name = bin2hex(random_bytes(16)) . '.' . $this->extension();

        if (!is_dir(self::FOLDER)) {
            mkdir(self::FOLDER, 0755, true);
        }

        if (!move_uploaded_file($this->file['tmp_name'], self::FOLDER . $name)) {
            throw new RuntimeException('Fotoja nuk u ruajt.');
        }

        return $name;
    }

    public static function delete(?string $name): void
    {
        if ($name !== null && is_file(self::FOLDER . basename($name))) {
            unlink(self::FOLDER . basename($name));
        }
    }

    // Lloji lexohet nga permbajtja, sepse emri i skedarit mund te mashtroje.
    private function extension(): ?string
    {
        $type = (new finfo(FILEINFO_MIME_TYPE))->file($this->file['tmp_name']);

        return self::TYPES[$type] ?? null;
    }
}
