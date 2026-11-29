<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Spalten an die neuen Eingabeprüfungen anpassen:
 * E-Mail-Adresse bis 255 Zeichen, Mitarbeiter-Anmerkungen als TEXT,
 * Inventarnummer als Pflichtfeld und eindeutig.
 */
final class Version20261129152948 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Employee: email_address 255, notes TEXT; Item: inventory_number NOT NULL und UNIQUE';
    }

    public function up(Schema $schema): void
    {
        // Leere oder doppelte Inventarnummern würden NOT NULL bzw. den Unique-Index verletzen.
        // Statt Daten automatisch zu ändern, bricht die Migration mit einem Hinweis ab, damit sie von Hand bereinigt werden.
        $empty = (int) $this->connection->fetchOne("SELECT COUNT(*) FROM item WHERE inventory_number IS NULL OR inventory_number = ''");
        $this->abortIf($empty > 0, sprintf('%d Geräte haben keine Inventarnummer. Bitte zuerst eintragen.', $empty));

        $duplicates = $this->connection->fetchFirstColumn('SELECT inventory_number FROM item GROUP BY inventory_number HAVING COUNT(*) > 1');
        $this->abortIf($duplicates !== [], 'Doppelte Inventarnummern: '.implode(', ', $duplicates).'. Bitte zuerst bereinigen.');

        $this->addSql('ALTER TABLE employee CHANGE email_address email_address VARCHAR(255) NOT NULL, CHANGE notes notes LONGTEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE item CHANGE inventory_number inventory_number VARCHAR(100) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1F1B251E964C83FF ON item (inventory_number)');
    }

    public function down(Schema $schema): void
    {
        // Achtung: Längere E-Mail-Adressen (> 50) oder Anmerkungen (> 255) lassen den Rückweg im Strict-Modus scheitern.
        $this->addSql('DROP INDEX UNIQ_1F1B251E964C83FF ON item');
        $this->addSql('ALTER TABLE item CHANGE inventory_number inventory_number VARCHAR(100) DEFAULT NULL');
        $this->addSql('ALTER TABLE employee CHANGE email_address email_address VARCHAR(50) NOT NULL, CHANGE notes notes VARCHAR(255) DEFAULT NULL');
    }
}
