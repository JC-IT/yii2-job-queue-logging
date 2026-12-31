<?php
declare(strict_types=1);

namespace JCIT\jobqueue\tests\unit\migrations;

use JCIT\jobqueue\migrations\M201103160001CreateJobExecution;
use JCIT\jobqueue\migrations\M201103160002CreateLogJobExecution;
use JCIT\jobqueue\tests\unit\DatabaseTestCase;
use JCIT\jobqueue\tests\unit\TestQueryBuilder;

class MigrationsTest extends DatabaseTestCase
{
    protected array $migrations = [
        M201103160001CreateJobExecution::class,
        M201103160002CreateLogJobExecution::class,
    ];

    protected function _before(): void
    {
        TestQueryBuilder::$foreignKeys = [];
        parent::_before();
    }

    public function testForeignKeys(): void
    {
        $this->assertSame([
            // The executions are kept when their recurring job is deleted, the logs are deleted with their execution
            'fk-job_execution-recurringJobId-recurring_job-id' => ['{{%job_execution}}', ['recurringJobId'], '{{%recurring_job}}', ['id'], 'SET NULL', 'CASCADE'],
            'fk-log_job_execution-jobExecutionId-job_execution-id' => ['{{%log_job_execution}}', ['jobExecutionId'], '{{%job_execution}}', ['id'], 'CASCADE', 'CASCADE'],
        ], TestQueryBuilder::$foreignKeys);
    }

    public function testDown(): void
    {
        $db = \Yii::$app->db;
        $this->assertNotNull($db->getTableSchema('{{%job_execution}}', true));
        $this->assertNotNull($db->getTableSchema('{{%log_job_execution}}', true));

        (new M201103160002CreateLogJobExecution(['db' => $db, 'compact' => true]))->safeDown();
        $this->assertNull($db->getTableSchema('{{%log_job_execution}}', true));

        (new M201103160001CreateJobExecution(['db' => $db, 'compact' => true]))->safeDown();
        $this->assertNull($db->getTableSchema('{{%job_execution}}', true));
    }
}
