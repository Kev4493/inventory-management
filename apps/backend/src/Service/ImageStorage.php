<?php

namespace App\Service;

use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;

// Speichert hochgeladene Bilder in einem Verzeichnis außerhalb von public/.
// Wird in services.yaml je Einsatzzweck (Produktbilder, Mitarbeiterfotos) mit eigenem Verzeichnis konfiguriert.
class ImageStorage
{
    private const MAX_BYTES = 5 * 1024 * 1024;

    private const MIME_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    public function __construct(
        private readonly string $directory,
        private readonly LoggerInterface $logger,
    ) {
    }

    public function store(UploadedFile $upload): string
    {
        if (!$upload->isValid()) {
            throw new \InvalidArgumentException('Das Bild konnte nicht hochgeladen werden.');
        }

        if ($upload->getSize() > self::MAX_BYTES) {
            throw new \InvalidArgumentException('Das Bild darf höchstens 5 MB groß sein.');
        }

        $mimeType = (new \finfo(FILEINFO_MIME_TYPE))->file($upload->getPathname());
        if (!is_string($mimeType) || !isset(self::MIME_TYPES[$mimeType])) {
            throw new \InvalidArgumentException('Erlaubte Bildformate sind JPEG, PNG und WebP.');
        }

        if (!@getimagesize($upload->getPathname())) {
            throw new \InvalidArgumentException('Die hochgeladene Datei ist kein gültiges Bild.');
        }

        if (!is_dir($this->directory) && !mkdir($this->directory, 0770, true) && !is_dir($this->directory)) {
            throw new \RuntimeException('Das Bildverzeichnis konnte nicht angelegt werden.');
        }

        $filename = bin2hex(random_bytes(16)).'.'.self::MIME_TYPES[$mimeType];
        $upload->move($this->directory, $filename);

        return $filename;
    }

    public function path(string $filename): string
    {
        if (basename($filename) !== $filename) {
            throw new \InvalidArgumentException('Ungültiger Bildname.');
        }

        return $this->directory.'/'.$filename;
    }

    // Liefert das Bild zur Anzeige im Browser aus, oder null, wenn die Datei fehlt.
    public function response(string $filename): ?BinaryFileResponse
    {
        $path = $this->path($filename);
        if (!is_file($path)) {
            return null;
        }

        $response = new BinaryFileResponse($path);
        $mimeType = array_search(pathinfo($path, PATHINFO_EXTENSION), self::MIME_TYPES, true);
        $response->headers->set('Content-Type', $mimeType ?: 'application/octet-stream');
        // private: Nur der Browser darf cachen, keine Proxys oder CDNs (Mitarbeiterfotos sind personenbezogen).
        $response->setPrivate();
        $response->setMaxAge(3600);
        // Der Browser soll den Content-Type nicht selbst erraten.
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->setContentDisposition(ResponseHeaderBag::DISPOSITION_INLINE, basename($path));

        return $response;
    }

    // Entfernt eine Bilddatei. Wird nur zum Aufräumen aufgerufen, wenn die Datenbank schon
    // gespeichert ist oder eine Exception bereits weitergereicht wird. Ein Fehler wird deshalb
    // nur geloggt und nicht geworfen, sonst bekäme das Frontend einen Fehler, obwohl die
    // Änderung gespeichert ist. Übrig bleibt höchstens eine verwaiste Datei.
    public function remove(?string $filename): void
    {
        if ($filename === null) {
            return;
        }

        $path = $this->path($filename);
        // @ unterdrückt die PHP-Warnung, die Symfony im Dev-Modus sonst in eine Exception umwandelt.
        if (is_file($path) && !@unlink($path)) {
            $this->logger->warning('Bilddatei konnte nicht entfernt werden.', ['path' => $path]);
        }
    }
}
