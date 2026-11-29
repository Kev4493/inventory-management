<?php

namespace App\Entity;

use App\Repository\ItemRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

// Entity für die Items = Darstellung einer Datenbanktabelle als PHP-Klasse
// Jede Eigenschaft der Klasse entspricht einer Spalte in der Datenbank.
// Die Assert-Regeln prüft der Controller vor dem Speichern (Längen passend zu den Spalten).
#[ORM\Entity(repositoryClass: ItemRepository::class)]
#[UniqueEntity(fields: ['inventoryNumber'], message: 'Die Inventarnummer {{ value }} ist bereits vergeben.')]
class Item
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\Length(max: 255, maxMessage: 'Der Produktname darf höchstens {{ limit }} Zeichen lang sein.')]
    private ?string $name = null;

    #[ORM\Column(length: 100)]
    #[Assert\Length(max: 100, maxMessage: 'Die Kategorie darf höchstens {{ limit }} Zeichen lang sein.')]
    private ?string $category = null;

    #[ORM\Column(length: 100)]
    #[Assert\Length(max: 100, maxMessage: 'Der Standort darf höchstens {{ limit }} Zeichen lang sein.')]
    private ?string $location = null;

    // Pflichtfeld und eindeutig, damit jedes Gerät über seine Inventarnummer auffindbar ist.
    #[ORM\Column(length: 100, unique: true)]
    #[Assert\Length(max: 100, maxMessage: 'Die Inventarnummer darf höchstens {{ limit }} Zeichen lang sein.')]
    private ?string $inventoryNumber = null;

    // Zugeordneter Mitarbeiter. Die Spalte heißt weiter person_id, der Fremdschlüssel verhindert das Löschen von Mitarbeitern mit Geräten.
    #[ORM\ManyToOne(targetEntity: Employee::class)]
    #[ORM\JoinColumn(name: 'person_id', nullable: true, onDelete: 'RESTRICT')]
    private ?Employee $employee = null;

    // Anschaffungsjahr, z. B. 2024 (nur das Jahr, kein Datum).
    #[ORM\Column]
    private ?int $purchaseYear = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Length(max: 5000, maxMessage: 'Die Anmerkungen dürfen höchstens {{ limit }} Zeichen lang sein.')]
    private ?string $notes = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $imageFilename = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function setCategory(string $category): static
    {
        $this->category = $category;

        return $this;
    }

    public function getLocation(): ?string
    {
        return $this->location;
    }

    public function setLocation(string $location): static
    {
        $this->location = $location;

        return $this;
    }

    public function getInventoryNumber(): ?string
    {
        return $this->inventoryNumber;
    }

    public function setInventoryNumber(?string $inventoryNumber): static
    {
        $this->inventoryNumber = $inventoryNumber;

        return $this;
    }

    public function getEmployee(): ?Employee
    {
        return $this->employee;
    }

    public function setEmployee(?Employee $employee): static
    {
        $this->employee = $employee;

        return $this;
    }

    public function getPurchaseYear(): ?int
    {
        return $this->purchaseYear;
    }

    public function setPurchaseYear(int $purchaseYear): static
    {
        $this->purchaseYear = $purchaseYear;

        return $this;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): static
    {
        $this->notes = $notes;

        return $this;
    }

    public function getImageFilename(): ?string
    {
        return $this->imageFilename;
    }

    public function setImageFilename(?string $imageFilename): static
    {
        $this->imageFilename = $imageFilename;

        return $this;
    }
}
