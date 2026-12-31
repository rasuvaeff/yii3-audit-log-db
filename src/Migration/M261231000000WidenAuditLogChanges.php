<?php

declare(strict_types=1);

namespace Rasuvaeff\Yii3AuditLogDb\Migration;

use Rasuvaeff\Yii3AuditLogDb\AuditLogTableName;
use Yiisoft\Db\Migration\MigrationBuilder;
use Yiisoft\Db\Migration\RevertibleMigrationInterface;
use Yiisoft\Db\Migration\TransactionalMigrationInterface;

/**
 * Widens `changes` to `LONGTEXT` on MySQL and MariaDB, where `TEXT` ends at
 * 65,535 bytes.
 *
 * A longer list of changes cannot be written: in strict mode `write()` fails,
 * without it the server cuts the JSON and says nothing.
 *
 * Only a `text` column on the MySQL driver is changed. A column already widened
 * by hand is left alone, so nobody pays for a second table rebuild and a
 * `longtext` is never narrowed. PostgreSQL and SQLite do not limit `text`.
 *
 * `down()` keeps the wider column: narrowing it could cut stored data.
 *
 * @api
 */
final readonly class M261231000000WidenAuditLogChanges implements RevertibleMigrationInterface, TransactionalMigrationInterface
{
    public function __construct(
        private AuditLogTableName $table = new AuditLogTableName(),
    ) {}

    #[\Override]
    public function up(MigrationBuilder $b): void
    {
        $db = $b->getDb();

        if ($db->getDriverName() !== 'mysql') {
            return;
        }

        if ($db->getTableSchema($this->table->value, true)?->getColumn('changes')?->getDbType() !== 'text') {
            return;
        }

        $b->alterColumn($this->table->value, 'changes', 'longtext NOT NULL');
    }

    #[\Override]
    public function down(MigrationBuilder $b): void {}
}
