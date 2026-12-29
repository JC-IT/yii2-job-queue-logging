<?php
declare(strict_types=1);

namespace JCIT\jobqueue\tests\unit\models;

use JCIT\jobqueue\components\JobHandlerLogger;
use JCIT\jobqueue\interfaces\JobInterface;
use JCIT\jobqueue\interfaces\JobStoreExecutionInterface;
use JCIT\jobqueue\models\activeRecord\JobExecution;
use JCIT\jobqueue\models\activeRecord\LogJobExecution;
use JCIT\jobqueue\tests\unit\DatabaseTestCase;
use JCIT\jobqueue\traits\JobStoreExecutionTrait;

class JobExecutionTest extends DatabaseTestCase
{
    protected function _before(): void
    {
        parent::_before();
        // Sqlite does not support adding the foreign keys of the migrations
        $db = \Yii::$app->db;
        $db->createCommand('CREATE TABLE job_execution (id integer PRIMARY KEY, recurringJobId integer, jobData json, status text, createdBy integer, createdAt timestamp, updatedAt timestamp, queuedAt timestamp, startedAt timestamp, endedAt timestamp)')->execute();
        $db->createCommand('CREATE TABLE log_job_execution (id integer PRIMARY KEY, jobExecutionId integer, type text, message text, createdAt timestamp)')->execute();
    }

    public function testLogger(): void
    {
        $job = new class implements JobStoreExecutionInterface {
            use JobStoreExecutionTrait;

            public static function fromArray(array $config): JobInterface
            {
                return new self();
            }

            public function jsonSerialize(): array
            {
                return [];
            }
        };
        $logger = new JobHandlerLogger();

        $logger->begin($job);
        $jobExecution = $job->getJobExecution();
        $this->assertSame(JobExecution::STATUS_STARTED, $jobExecution->status);
        $this->assertNotNull($jobExecution->createdAt);
        $this->assertNotNull($jobExecution->startedAt);

        $logger->log($job, 'Message');
        $log = LogJobExecution::findOne(['jobExecutionId' => $jobExecution->id]);
        $this->assertSame('Message', $log->message);
        $this->assertNotNull($log->createdAt);

        $logger->failed($job);
        $jobExecution->refresh();
        $this->assertSame(JobExecution::STATUS_FAILED, $jobExecution->status);
        $this->assertNotNull($jobExecution->endedAt);
    }
}
