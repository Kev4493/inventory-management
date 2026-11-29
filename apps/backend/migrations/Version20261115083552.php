<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Mitarbeiter bekommen einen Aktiv-Status, Geräte verweisen per Fremdschlüssel auf Mitarbeiter.
 */
final class Version20261115083552 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Employee: Aktiv-Status; Item: Fremdschlüssel person_id auf employee';
    }

    public function up(Schema $schema): void
    {
        // Verwaiste Zuordnungen entfernen, sonst scheitert der Fremdschlüssel.
        $this->addSql('UPDATE item SET person_id = NULL WHERE person_id IS NOT NULL AND person_id NOT IN (SELECT id FROM employee)');
        $this->addSql('ALTER TABLE employee ADD active TINYINT(1) DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE item ADD CONSTRAINT FK_1F1B251E217BBB47 FOREIGN KEY (person_id) REFERENCES employee (id) ON DELETE RESTRICT');
        $this->addSql('CREATE INDEX IDX_1F1B251E217BBB47 ON item (person_id)');
    }

    public function down(Schema $schema): void
    {
        // Die Bereinigung der verwaisten Zuordnungen wird nicht rückgängig gemacht.
        $this->addSql('ALTER TABLE item DROP FOREIGN KEY FK_1F1B251E217BBB47');
        $this->addSql('DROP INDEX IDX_1F1B251E217BBB47 ON item');
        $this->addSql('ALTER TABLE employee DROP active');
    }
}
