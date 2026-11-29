<?php
namespace App\Controller;

use App\Entity\Employee;
use App\Entity\Item;
use App\Repository\EmployeeRepository;
use App\Repository\ItemRepository;
use App\Service\ImageStorage;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

// Der Controller enthält die eigentliche Logik hinter den API-Endpunkten -
// er empfängt die Anfrage vom Frontend, verarbeitet sie und schickt eine Antwort zurück.

#[Route('/api')]
class ItemController
{
    // GET /api/items → lädt alle Einträge aus der DB und gibt sie als JSON ans FE zurück
    #[Route('/items', methods: ['GET'])]
    public function loadItems(ItemRepository $repo): JsonResponse
    {
        $items = $repo->findBy([], ['id' => 'DESC']);

        $data = array_map(fn(Item $i) => [
            'id' => $i->getId(),
            'name' => $i->getName(),
            'category' => $i->getCategory(),
            'location' => $i->getLocation(),
            'inventoryNumber' => $i->getInventoryNumber(),
            'personId' => $i->getEmployee()?->getId(),
            'purchaseDate' => $i->getPurchaseDate(),
            'notes' => $i->getNotes(),
            'imageUrl' => $this->imageUrl($i),
        ], $items);

        return new JsonResponse($data);
    }

    // POST /api/items → nimmt die Daten vom Frontend entgegen und legt einen neuen Eintrag in der DB an.
    #[Route('/items', methods: ['POST'])]
    public function createItem(Request $request, EntityManagerInterface $em, EmployeeRepository $employeeRepo, ImageStorage $itemImageStorage): JsonResponse
    {
        $data = $this->requestData($request);
        if (!is_array($data)) {
            return new JsonResponse(['error' => 'Ungültige Produktdaten.'], 400);
        }

        foreach (['name','category','location','inventoryNumber','purchaseDate'] as $f) {
            if (!array_key_exists($f, $data) || $data[$f] === '') {
                return new JsonResponse(['error' => "Pflichtfeld fehlt: $f"], 400);
            }
        }

        $employee = $this->resolveEmployee($data, null, $employeeRepo);
        if ($employee instanceof JsonResponse) {
            return $employee;
        }

        $item = new Item();
        $item->setName((string)$data['name']);
        $item->setCategory((string)$data['category']);
        $item->setLocation((string)$data['location']);
        $item->setInventoryNumber((string)$data['inventoryNumber']);
        $item->setEmployee($employee);
        $item->setPurchaseDate((int)$data['purchaseDate']);
        $item->setNotes($data['notes'] ?? null);

        try {
            if (($upload = $request->files->get('image')) !== null) {
                $item->setImageFilename($itemImageStorage->store($upload));
            }
        } catch (\InvalidArgumentException $exception) {
            return new JsonResponse(['error' => $exception->getMessage()], 400);
        }

        $em->persist($item);
        try {
            $em->flush();
        } catch (\Throwable $exception) {
            $itemImageStorage->remove($item->getImageFilename());
            // Race: Der Mitarbeiter wurde zwischen Prüfung und Speichern gelöscht, der Fremdschlüssel greift.
            if ($exception instanceof ForeignKeyConstraintViolationException) {
                return new JsonResponse(['error' => 'Mitarbeiter nicht gefunden.'], 400);
            }
            throw $exception;
        }

        return new JsonResponse($this->itemData($item), 201);
    }

    // PUT /api/items/{id} → aktualisiert ein vorhandenes Inventar-Item.
    #[Route('/items/{id}', methods: ['PUT'])]
    public function updateItem(int $id, Request $request, ItemRepository $repo, EmployeeRepository $employeeRepo, EntityManagerInterface $em): JsonResponse
    {
        $item = $repo->find($id);

        if (!$item) {
            return new JsonResponse(['error' => 'Produkt nicht gefunden.'], 404);
        }

        $data = $this->requestData($request);
        if (!is_array($data)) {
            return new JsonResponse(['error' => 'Ungültige Produktdaten.'], 400);
        }

        foreach (['name', 'category', 'location', 'inventoryNumber', 'purchaseDate'] as $f) {
            if (!array_key_exists($f, $data) || $data[$f] === '') {
                return new JsonResponse(['error' => "Pflichtfeld fehlt: $f"], 400);
            }
        }

        $employee = $this->resolveEmployee($data, $item, $employeeRepo);
        if ($employee instanceof JsonResponse) {
            return $employee;
        }

        $item->setName((string) $data['name']);
        $item->setCategory((string) $data['category']);
        $item->setLocation((string) $data['location']);
        $item->setInventoryNumber((string) $data['inventoryNumber']);
        $item->setEmployee($employee);
        $item->setPurchaseDate((int) $data['purchaseDate']);
        $item->setNotes($data['notes'] ?? null);

        try {
            $em->flush();
        } catch (ForeignKeyConstraintViolationException) {
            // Race: Der Mitarbeiter wurde zwischen Prüfung und Speichern gelöscht, der Fremdschlüssel greift.
            return new JsonResponse(['error' => 'Mitarbeiter nicht gefunden.'], 400);
        }

        return new JsonResponse($this->itemData($item));
    }

    #[Route('/items/{id}/image', methods: ['POST'])]
    public function uploadItemImage(int $id, Request $request, ItemRepository $repo, EntityManagerInterface $em, ImageStorage $itemImageStorage): JsonResponse
    {
        $item = $repo->find($id);
        if (!$item) {
            return new JsonResponse(['error' => 'Produkt nicht gefunden.'], 404);
        }

        $upload = $request->files->get('image');
        if ($upload === null) {
            return new JsonResponse(['error' => 'Bitte ein Bild auswählen.'], 400);
        }

        try {
            $newFilename = $itemImageStorage->store($upload);
        } catch (\InvalidArgumentException $exception) {
            return new JsonResponse(['error' => $exception->getMessage()], 400);
        }

        $oldFilename = $item->getImageFilename();
        $item->setImageFilename($newFilename);
        try {
            $em->flush();
        } catch (\Throwable $exception) {
            $itemImageStorage->remove($newFilename);
            throw $exception;
        }
        $itemImageStorage->remove($oldFilename);

        return new JsonResponse($this->itemData($item));
    }

    #[Route('/items/{id}/image', methods: ['GET'])]
    public function loadItemImage(int $id, ItemRepository $repo, ImageStorage $itemImageStorage): BinaryFileResponse|JsonResponse
    {
        $item = $repo->find($id);
        if (!$item || $item->getImageFilename() === null) {
            return new JsonResponse(['error' => 'Produktbild nicht gefunden.'], 404);
        }

        $response = $itemImageStorage->response($item->getImageFilename());

        return $response ?? new JsonResponse(['error' => 'Produktbild nicht gefunden.'], 404);
    }

    #[Route('/items/{id}/image', methods: ['DELETE'])]
    public function deleteItemImage(int $id, ItemRepository $repo, EntityManagerInterface $em, ImageStorage $itemImageStorage): JsonResponse
    {
        $item = $repo->find($id);
        if (!$item) {
            return new JsonResponse(['error' => 'Produkt nicht gefunden.'], 404);
        }

        $oldFilename = $item->getImageFilename();
        $item->setImageFilename(null);
        $em->flush();
        $itemImageStorage->remove($oldFilename);

        return new JsonResponse($this->itemData($item));
    }

    // DELETE /api/items/{id} → entfernt ein Inventar-Item aus der DB anhand der ID
    #[Route('/items/{id}', methods: ['DELETE'])]
    public function deleteItem(int $id, ItemRepository $repo, EntityManagerInterface $em, ImageStorage $itemImageStorage): JsonResponse
    {
        $item = $repo->find($id);

        if (!$item) {
            return new JsonResponse(['error' => 'Produkt nicht gefunden.'], 404);
        }

        $imageFilename = $item->getImageFilename();
        $em->remove($item);
        $em->flush();
        $itemImageStorage->remove($imageFilename);

        return new JsonResponse(null, 204);
    }

    private function itemData(Item $item): array
    {
        return [
            'id' => $item->getId(),
            'name' => $item->getName(),
            'category' => $item->getCategory(),
            'location' => $item->getLocation(),
            'inventoryNumber' => $item->getInventoryNumber(),
            'personId' => $item->getEmployee()?->getId(),
            'purchaseDate' => $item->getPurchaseDate(),
            'notes' => $item->getNotes(),
            'imageUrl' => $this->imageUrl($item),
        ];
    }

    // Ermittelt den Mitarbeiter aus personId. null = keine Zuordnung, JsonResponse = Fehlerantwort (400).
    // Inaktive Mitarbeiter sind nur erlaubt, wenn sie dem Gerät schon zugeordnet sind.
    private function resolveEmployee(array $data, ?Item $item, EmployeeRepository $employeeRepo): Employee|JsonResponse|null
    {
        $personId = $data['personId'] ?? null;
        if ($personId === null || $personId === '') {
            return null;
        }

        $employee = is_numeric($personId) ? $employeeRepo->find((int) $personId) : null;
        if (!$employee) {
            return new JsonResponse(['error' => 'Mitarbeiter nicht gefunden.'], 400);
        }

        if (!$employee->isActive() && $item?->getEmployee()?->getId() !== $employee->getId()) {
            return new JsonResponse(['error' => 'Inaktive Mitarbeiter können nicht neu zugeordnet werden.'], 400);
        }

        return $employee;
    }

    private function imageUrl(Item $item): ?string
    {
        return $item->getImageFilename() === null
            ? null
            : '/api/items/'.$item->getId().'/image?v='.rawurlencode($item->getImageFilename());
    }

    private function requestData(Request $request): ?array
    {
        if (str_starts_with((string) $request->headers->get('Content-Type'), 'multipart/form-data')) {
            return $request->request->all();
        }

        $data = json_decode($request->getContent(), true);

        return is_array($data) ? $data : null;
    }
}
