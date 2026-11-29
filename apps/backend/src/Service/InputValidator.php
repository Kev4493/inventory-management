<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Validator\Validator\ValidatorInterface;

// Prüft Eingaben aus API-Requests, bevor sie in Entities landen.
// Alle Methoden geben eine 400-Antwort mit deutscher Meldung zurück oder null, wenn alles passt.
class InputValidator
{
    public function __construct(private readonly ValidatorInterface $validator)
    {
    }

    // Erstes fehlendes oder leeres Pflichtfeld.
    public function missingFieldResponse(array $data, array $requiredFields): ?JsonResponse
    {
        foreach ($requiredFields as $field) {
            if (!array_key_exists($field, $data) || $data[$field] === '' || $data[$field] === null) {
                return $this->error("Pflichtfeld fehlt: $field");
            }
        }

        return null;
    }

    // Textfelder müssen Strings sein, sonst würde z. B. ein Array beim Setzen einen TypeError (500) auslösen.
    // Optionale Felder dürfen fehlen oder null sein.
    public function nonTextFieldResponse(array $data, array $textFields, array $optionalFields = []): ?JsonResponse
    {
        foreach ($textFields as $field) {
            $value = $data[$field] ?? null;
            if ($value === null && in_array($field, $optionalFields, true)) {
                continue;
            }
            if (!is_string($value)) {
                return $this->error("Das Feld $field muss Text sein.");
            }
        }

        return null;
    }

    // Prüft die Assert-Regeln der Entity und meldet den ersten Verstoß.
    public function violationResponse(object $entity): ?JsonResponse
    {
        $violations = $this->validator->validate($entity);

        return count($violations) > 0 ? $this->error((string) $violations[0]->getMessage()) : null;
    }

    private function error(string $message): JsonResponse
    {
        return new JsonResponse(['error' => $message], 400);
    }
}
