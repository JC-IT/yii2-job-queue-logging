<?php
declare(strict_types=1);

namespace JCIT\jobqueue\tests\unit;

use yii\db\sqlite\QueryBuilder;

/**
 * Sqlite cannot add foreign keys to an existing table, keep them so they can be checked
 */
class TestQueryBuilder extends QueryBuilder
{
    /** @var array<string, array<mixed>> */
    public static array $foreignKeys = [];

    public function addForeignKey($name, $table, $columns, $refTable, $refColumns, $delete = null, $update = null): string
    {
        self::$foreignKeys[$name] = [$table, $columns, $refTable, $refColumns, $delete, $update];
        return 'SELECT 1';
    }
}
