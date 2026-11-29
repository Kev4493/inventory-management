<?php

namespace App\Entity;

use App\Repository\EmployeeRepository;
use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

// Entity für die Employee = Darstellung einer Datenbanktabelle als PHP-Klasse
// Jede Eigenschaft der Klasse entspricht einer Spalte in der Datenbank.
// Die Assert-Regeln prüft der Controller vor dem Speichern (Längen passend zu den Spalten).
#[ORM\Entity(repositoryClass: EmployeeRepository::class)]
class Employee
{
    // Erlaubte Werte, gleiche Liste wie EMPLOYMENT_TYPES / DEPARTMENTS im Frontend (types/employee.ts).
    public const EMPLOYMENT_TYPES = ['fullTime', 'partTime', 'workingStudent', 'intern', 'trainee', 'freelancer'];
    public const DEPARTMENTS = ['development', 'marketing', 'sales', 'design', 'management', 'humanResources'];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\Length(max: 255, maxMessage: 'Der Vorname darf höchstens {{ limit }} Zeichen lang sein.')]
    private ?string $firstName = null;

    #[ORM\Column(length: 255)]
    #[Assert\Length(max: 255, maxMessage: 'Der Nachname darf höchstens {{ limit }} Zeichen lang sein.')]
    private ?string $lastName = null;

    #[ORM\Column(length: 255)]
    #[Assert\Length(max: 255, maxMessage: 'Die Straße darf höchstens {{ limit }} Zeichen lang sein.')]
    private ?string $street = null;

    #[ORM\Column(length: 20)]
    #[Assert\Length(max: 20, maxMessage: 'Die PLZ darf höchstens {{ limit }} Zeichen lang sein.')]
    private ?string $zipCode = null;

    #[ORM\Column(length: 255)]
    #[Assert\Length(max: 255, maxMessage: 'Der Ort darf höchstens {{ limit }} Zeichen lang sein.')]
    private ?string $city = null;

    #[ORM\Column(length: 255)]
    #[Assert\Choice(choices: self::EMPLOYMENT_TYPES, message: 'Unbekannte Beschäftigungsart.')]
    private ?string $typeOfEmployment = null;

    #[ORM\Column(length: 255)]
    #[Assert\Choice(choices: self::DEPARTMENTS, message: 'Unbekannte Abteilung.')]
    private ?string $department = null;

    #[ORM\Column(length: 255)]
    #[Assert\Email(message: 'Bitte eine gültige E-Mail-Adresse angeben.')]
    #[Assert\Length(max: 255, maxMessage: 'Die E-Mail-Adresse darf höchstens {{ limit }} Zeichen lang sein.')]
    private ?string $emailAddress = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?DateTimeInterface $dateOfEntry = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    #[Assert\GreaterThanOrEqual(propertyPath: 'dateOfEntry', message: 'Das Austrittsdatum darf nicht vor dem Eintrittsdatum liegen.')]
    private ?DateTimeInterface $dateOfLeaving = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Length(max: 5000, maxMessage: 'Die Anmerkungen dürfen höchstens {{ limit }} Zeichen lang sein.')]
    private ?string $notes = null;

    // Dateiname des Mitarbeiterfotos im Fotoverzeichnis, null ohne Foto.
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $photoFilename = null;

    // Vertikaler Bildausschnitt in Prozent (0 = oben, 100 = unten), wird als object-position genutzt.
    #[ORM\Column(type: Types::SMALLINT, options: ['default' => 25])]
    private int $photoPositionY = 25;

    // Aktiv = Mitarbeiter erscheint zur Auswahl bei neuen Zuordnungen. Inaktive bleiben bei bestehenden Geräten erhalten.
    #[ORM\Column(options: ['default' => true])]
    private bool $active = true;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): static
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): static
    {
        $this->lastName = $lastName;

        return $this;
    }

    public function getStreet(): ?string
    {
        return $this->street;
    }

    public function setStreet(string $street): static
    {
        $this->street = $street;

        return $this;
    }

    public function getZipCode(): ?string
    {
        return $this->zipCode;
    }

    public function setZipCode(string $zipCode): static
    {
        $this->zipCode = $zipCode;

        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(string $city): static
    {
        $this->city = $city;

        return $this;
    }

    public function getTypeOfEmployment(): ?string
    {
        return $this->typeOfEmployment;
    }

    public function setTypeOfEmployment(string $typeOfEmployment): static
    {
        $this->typeOfEmployment = $typeOfEmployment;

        return $this;
    }

    public function getDepartment(): ?string
    {
        return $this->department;
    }

    public function setDepartment(string $department): static
    {
        $this->department = $department;

        return $this;
    }

    public function getEmailAddress(): ?string
    {
        return $this->emailAddress;
    }

    public function setEmailAddress(string $emailAddress): static
    {
        $this->emailAddress = $emailAddress;

        return $this;
    }

    public function getDateOfEntry(): ?DateTimeInterface
    {
        return $this->dateOfEntry;
    }

    public function setDateOfEntry(DateTimeInterface $d): static
    {
        $this->dateOfEntry = $d;
        return $this;
    }

    public function getDateOfLeaving(): ?DateTimeInterface
    {
        return $this->dateOfLeaving;
    }

    public function setDateOfLeaving(?DateTimeInterface $d): static
    {
        $this->dateOfLeaving = $d;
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

    public function getPhotoFilename(): ?string
    {
        return $this->photoFilename;
    }

    public function setPhotoFilename(?string $photoFilename): static
    {
        $this->photoFilename = $photoFilename;

        return $this;
    }

    public function getPhotoPositionY(): int
    {
        return $this->photoPositionY;
    }

    public function setPhotoPositionY(int $photoPositionY): static
    {
        $this->photoPositionY = $photoPositionY;

        return $this;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function setActive(bool $active): static
    {
        $this->active = $active;

        return $this;
    }
}
