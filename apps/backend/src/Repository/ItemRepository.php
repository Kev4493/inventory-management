<?php

namespace App\Repository;

use App\Entity\Employee;
use App\Entity\Item;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Item>
 */

// Das Repository ist die Klasse, die für das Lesen aus der Datenbank zuständig ist.
class ItemRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Item::class);
    }

    // Anzahl der Geräte, die dem Mitarbeiter zugeordnet sind.
    public function countByEmployee(Employee $employee): int
    {
        return $this->count(['employee' => $employee]);
    }
}
