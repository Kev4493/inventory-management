<?php

namespace App\Controller;

use App\Entity\Employee;
use App\Repository\EmployeeRepository;
use App\Repository\ItemRepository;
use App\Service\ImageStorage;
use App\Service\InputValidator;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

// Der Controller enthält die eigentliche Logik hinter den API-Endpunkten -
// er empfängt die Anfrage vom Frontend, verarbeitet sie und schickt eine Antwort zurück.

#[Route('/api')]
class EmployeeController
{
    // Pflichtfelder für Anlegen und Bearbeiten (POST und PUT).
    private const REQUIRED_FIELDS = ['firstName', 'lastName', 'street', 'zipCode', 'city', 'typeOfEmployment', 'department', 'emailAddress', 'dateOfEntry'];

    // Felder, die als Text kommen müssen. notes ist optional.
    private const TEXT_FIELDS = ['firstName', 'lastName', 'street', 'zipCode', 'city', 'typeOfEmployment', 'department', 'emailAddress', 'notes'];

    public function __construct(private readonly InputValidator $inputValidator)
    {
    }

    // GET /api/employees → lädt alle Einträge aus der DB und gibt sie als JSON zurück
    #[Route('/employees', methods: ['GET'])]
    public function loadEmployees(EmployeeRepository $repo): JsonResponse
    {
        $employees = $repo->findBy([], ['id' => 'DESC']);

        return new JsonResponse(array_map(fn(Employee $e) => $this->employeeData($e), $employees));
    }

    // POST /api/employees → nimmt die Daten vom Frontend entgegen und legt einen neuen Eintrag in der DB an.
    #[Route('/employees', methods: ['POST'])]
    public function createEmployee(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        if (!is_array($data)) {
            return new JsonResponse(['error' => 'Ungültige Mitarbeiterdaten.'], 400);
        }

        if ($error = $this->inputValidator->missingFieldResponse($data, self::REQUIRED_FIELDS)) {
            return $error;
        }

        if ($error = $this->inputValidator->nonTextFieldResponse($data, self::TEXT_FIELDS, ['notes'])) {
            return $error;
        }

        $employee = new Employee();
        $employee->setFirstName((string)$data['firstName']);
        $employee->setLastName((string)$data['lastName']);
        $employee->setStreet((string)$data['street']);
        $employee->setZipCode((string)$data['zipCode']);
        $employee->setCity((string)$data['city']);
        $employee->setTypeOfEmployment((string)$data['typeOfEmployment']);
        $employee->setDepartment((string)$data['department']);
        $employee->setEmailAddress((string)$data['emailAddress']);

        $dateOfEntry = $this->parseDate($data['dateOfEntry']);
        if (!$dateOfEntry) {
            return new JsonResponse(['error' => 'Ungültiges Eintrittsdatum, erwartet wird JJJJ-MM-TT.'], 400);
        }
        $employee->setDateOfEntry($dateOfEntry);

        if (!empty($data['dateOfLeaving'])) {
            $dateOfLeaving = $this->parseDate($data['dateOfLeaving']);
            if (!$dateOfLeaving) {
                return new JsonResponse(['error' => 'Ungültiges Austrittsdatum, erwartet wird JJJJ-MM-TT.'], 400);
            }
            $employee->setDateOfLeaving($dateOfLeaving);
        }

        $employee->setNotes($data['notes'] ?? null);

        if ($error = $this->applyPhotoPosition($employee, $data)) {
            return $error;
        }

        if ($error = $this->applyActive($employee, $data)) {
            return $error;
        }

        if ($error = $this->inputValidator->violationResponse($employee)) {
            return $error;
        }

        $em->persist($employee);
        $em->flush();

        return new JsonResponse($this->employeeData($employee), 201);
    }

    // PUT /api/employees/{id} → aktualisiert einen vorhandenen Mitarbeiter.
    #[Route('/employees/{id}', methods: ['PUT'])]
    public function updateEmployee(int $id, Request $request, EmployeeRepository $repo, EntityManagerInterface $em): JsonResponse
    {
        $employee = $repo->find($id);

        if (!$employee) {
            return new JsonResponse(['error' => 'Mitarbeiter nicht gefunden.'], 404);
        }

        $data = json_decode($request->getContent(), true);
        if (!is_array($data)) {
            return new JsonResponse(['error' => 'Ungültige Mitarbeiterdaten.'], 400);
        }

        if ($error = $this->inputValidator->missingFieldResponse($data, self::REQUIRED_FIELDS)) {
            return $error;
        }

        if ($error = $this->inputValidator->nonTextFieldResponse($data, self::TEXT_FIELDS, ['notes'])) {
            return $error;
        }

        $dateOfEntry = $this->parseDate($data['dateOfEntry']);
        $dateOfLeaving = !empty($data['dateOfLeaving']) ? $this->parseDate($data['dateOfLeaving']) : null;
        if (!$dateOfEntry || (!empty($data['dateOfLeaving']) && !$dateOfLeaving)) {
            return new JsonResponse(['error' => 'Ungültiges Datum, erwartet wird JJJJ-MM-TT.'], 400);
        }

        $employee->setFirstName((string) $data['firstName']);
        $employee->setLastName((string) $data['lastName']);
        $employee->setStreet((string) $data['street']);
        $employee->setZipCode((string) $data['zipCode']);
        $employee->setCity((string) $data['city']);
        $employee->setTypeOfEmployment((string) $data['typeOfEmployment']);
        $employee->setDepartment((string) $data['department']);
        $employee->setEmailAddress((string) $data['emailAddress']);
        $employee->setDateOfEntry($dateOfEntry);
        $employee->setDateOfLeaving($dateOfLeaving);
        $employee->setNotes($data['notes'] ?? null);

        if ($error = $this->applyPhotoPosition($employee, $data)) {
            return $error;
        }

        if ($error = $this->applyActive($employee, $data)) {
            return $error;
        }

        if ($error = $this->inputValidator->violationResponse($employee)) {
            return $error;
        }

        $em->flush();

        return new JsonResponse($this->employeeData($employee));
    }

    // POST /api/employees/{id}/photo → speichert ein neues Foto und ersetzt ein vorhandenes.
    #[Route('/employees/{id}/photo', methods: ['POST'])]
    public function uploadEmployeePhoto(int $id, Request $request, EmployeeRepository $repo, EntityManagerInterface $em, ImageStorage $employeePhotoStorage): JsonResponse
    {
        $employee = $repo->find($id);
        if (!$employee) {
            return new JsonResponse(['error' => 'Mitarbeiter nicht gefunden.'], 404);
        }

        $upload = $request->files->get('photo');
        if ($upload === null) {
            return new JsonResponse(['error' => 'Bitte ein Foto auswählen.'], 400);
        }

        try {
            $newFilename = $employeePhotoStorage->store($upload);
        } catch (\InvalidArgumentException $exception) {
            return new JsonResponse(['error' => $exception->getMessage()], 400);
        }

        $oldFilename = $employee->getPhotoFilename();
        $employee->setPhotoFilename($newFilename);
        try {
            $em->flush();
        } catch (\Throwable $exception) {
            $employeePhotoStorage->remove($newFilename);
            throw $exception;
        }
        $employeePhotoStorage->remove($oldFilename);

        return new JsonResponse($this->employeeData($employee));
    }

    // GET /api/employees/{id}/photo → liefert das Foto aus.
    #[Route('/employees/{id}/photo', methods: ['GET'])]
    public function loadEmployeePhoto(int $id, EmployeeRepository $repo, ImageStorage $employeePhotoStorage): BinaryFileResponse|JsonResponse
    {
        $employee = $repo->find($id);
        $response = $employee?->getPhotoFilename() !== null
            ? $employeePhotoStorage->response($employee->getPhotoFilename())
            : null;

        return $response ?? new JsonResponse(['error' => 'Mitarbeiterfoto nicht gefunden.'], 404);
    }

    // DELETE /api/employees/{id}/photo → entfernt das Foto, der Mitarbeiter bleibt erhalten.
    #[Route('/employees/{id}/photo', methods: ['DELETE'])]
    public function deleteEmployeePhoto(int $id, EmployeeRepository $repo, EntityManagerInterface $em, ImageStorage $employeePhotoStorage): JsonResponse
    {
        $employee = $repo->find($id);
        if (!$employee) {
            return new JsonResponse(['error' => 'Mitarbeiter nicht gefunden.'], 404);
        }

        $oldFilename = $employee->getPhotoFilename();
        $employee->setPhotoFilename(null);
        $em->flush();
        $employeePhotoStorage->remove($oldFilename);

        return new JsonResponse($this->employeeData($employee));
    }

    // DELETE /api/employees/{id} → entfernt einen Employee aus der DB anhand der ID
    #[Route('/employees/{id}', methods: ['DELETE'])]
    public function deleteEmployee(int $id, EmployeeRepository $repo, ItemRepository $itemRepo, EntityManagerInterface $em, ImageStorage $employeePhotoStorage): JsonResponse
    {
        $employee = $repo->find($id);

        if (!$employee) {
            return new JsonResponse(['error' => 'Mitarbeiter nicht gefunden.'], 404);
        }

        // Mitarbeiter mit zugeordneten Geräten dürfen nicht gelöscht werden, sie werden stattdessen auf inaktiv gesetzt.
        $itemCount = $itemRepo->countByEmployee($employee);
        if ($itemCount > 0) {
            return $this->hasItemsResponse($employee, $itemCount);
        }

        $photoFilename = $employee->getPhotoFilename();
        $em->remove($employee);
        try {
            $em->flush();
        } catch (ForeignKeyConstraintViolationException) {
            // Race: Dem Mitarbeiter wurde zwischen Prüfung und Löschen ein Gerät zugeordnet, der Fremdschlüssel greift.
            return $this->hasItemsResponse($employee, max($itemCount, 1));
        }
        $employeePhotoStorage->remove($photoFilename);

        return new JsonResponse(null, 204);
    }

    private function employeeData(Employee $employee): array
    {
        return [
            'id' => $employee->getId(),
            'firstName' => $employee->getFirstName(),
            'lastName' => $employee->getLastName(),
            'street' => $employee->getStreet(),
            'zipCode' => $employee->getZipCode(),
            'city' => $employee->getCity(),
            'typeOfEmployment' => $employee->getTypeOfEmployment(),
            'department' => $employee->getDepartment(),
            'emailAddress' => $employee->getEmailAddress(),
            'dateOfEntry' => $employee->getDateOfEntry()?->format('Y-m-d'),
            'dateOfLeaving' => $employee->getDateOfLeaving()?->format('Y-m-d'),
            'notes' => $employee->getNotes(),
            'photoUrl' => $this->photoUrl($employee),
            'photoPositionY' => $employee->getPhotoPositionY(),
            'active' => $employee->isActive(),
        ];
    }

    // Übernimmt den optionalen Bildausschnitt. Fehlt das Feld, bleibt der bisherige Wert.
    // Gibt bei ungültigem Wert die Fehlerantwort zurück, sonst null.
    private function applyPhotoPosition(Employee $employee, array $data): ?JsonResponse
    {
        if (!array_key_exists('photoPositionY', $data)) {
            return null;
        }

        $position = $data['photoPositionY'];
        if (!is_int($position) || $position < 0 || $position > 100) {
            return new JsonResponse(['error' => 'photoPositionY muss eine ganze Zahl zwischen 0 und 100 sein.'], 400);
        }

        $employee->setPhotoPositionY($position);

        return null;
    }

    // Liest ein reines Kalenderdatum im Format YYYY-MM-DD, ohne Uhrzeit und Zeitzone.
    // Zeitstempel wie 2026-02-28T23:00:00Z werden abgelehnt, weil sie je nach Zeitzone einen anderen Tag meinen.
    // Gibt null zurück, wenn der Wert kein gültiges Datum ist (auch bei Überlauf wie 2026-02-30).
    private function parseDate(mixed $value): ?\DateTime
    {
        if (!is_string($value)) {
            return null;
        }

        $date = \DateTime::createFromFormat('!Y-m-d', $value);

        return $date && $date->format('Y-m-d') === $value ? $date : null;
    }

    // Übernimmt den optionalen Aktiv-Status. Fehlt das Feld, bleibt der bisherige Wert.
    // Gibt bei ungültigem Wert die Fehlerantwort zurück, sonst null.
    private function applyActive(Employee $employee, array $data): ?JsonResponse
    {
        if (!array_key_exists('active', $data)) {
            return null;
        }

        if (!is_bool($data['active'])) {
            return new JsonResponse(['error' => 'active muss true oder false sein.'], 400);
        }

        $employee->setActive($data['active']);

        return null;
    }

    // Antwort 409 für den Versuch, einen Mitarbeiter mit zugeordneten Geräten zu löschen.
    private function hasItemsResponse(Employee $employee, int $count): JsonResponse
    {
        $message = sprintf(
            'Mitarbeiter:in %s %s hat noch %d zugeordnete(s) Gerät(e) und kann nicht gelöscht werden. Bitte stattdessen auf inaktiv setzen.',
            $employee->getFirstName(),
            $employee->getLastName(),
            $count,
        );

        return new JsonResponse(['error' => $message], 409);
    }

    // Der Dateiname im Parameter v ändert sich bei jedem neuen Foto, damit der Browser-Cache nicht greift.
    private function photoUrl(Employee $employee): ?string
    {
        return $employee->getPhotoFilename() === null
            ? null
            : '/api/employees/'.$employee->getId().'/photo?v='.rawurlencode($employee->getPhotoFilename());
    }
}
