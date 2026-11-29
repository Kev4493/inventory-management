<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Item: Spalte purchase_date heißt purchase_year, weil sie nur das Anschaffungsjahr enthält.
 */
final class Version20261129150205 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Item: purchase_date in purchase_year umbenennen';
    }

    public function up(Schema $schema): void
    {
        // CHANGE benennt die Spalte um und behält die Daten.
        $this->addSql('ALTER TABLE item CHANGE purchase_date purchase_year INT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE item CHANGE purchase_year purchase_date INT NOT NULL');
    }
}
