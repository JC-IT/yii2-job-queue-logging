<?php
declare(strict_types=1);

namespace JCIT\jobqueue\tests\unit\models;

use JCIT\jobqueue\components\JobHandlerLogger;
use JCIT\jobqueue\interfaces\JobInterface;
use JCIT\jobqueue\interfaces\JobStoreExecutionInterface;
use JCIT\jobqueue\jobs\HelloJob;
use JCIT\jobqueue\migrations\M201103160000CreateRecurringJob;
use JCIT\jobqueue\migrations\M201103160001CreateJobExecution;
use JCIT\jobqueue\migrations\M201103160002CreateLogJobExecution;
use JCIT\jobqueue\models\activeRecord\JobExecution;
use JCIT\jobqueue\models\activeRecord\LogJobExecution;
use JCIT\jobqueue\tests\unit\DatabaseTestCase;
use JCIT\jobqueue\traits\JobStoreExecutionTrait;

class JobExecutionTest extends DatabaseTestCase
{
    protected array $migrations = [
        M201103160000CreateRecurringJob::class,
        M201103160001CreateJobExecution::class,
        M201103160002CreateLogJobExecution::class,
    ];

    private function createJob(): JobStoreExecutionInterface
    {
        return new class implements JobStoreExecutionInterface {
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
    }

    public function testLogger(): void
    {
        $job = $this->createJob();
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

    public function testCompleted(): void
    {
        $job = $this->createJob();
        (new JobHandlerLogger())->completed($job);

        $jobExecution = $job->getJobExecution();
        $this->assertSame(JobExecution::STATUS_COMPLETED, $jobExecution->status);
        $this->assertNotNull($jobExecution->endedAt);
    }

    public function testIgnoresJobWithoutExecution(): void
    {
        $job = new HelloJob('world');
        $logger = new JobHandlerLogger();
        $logger->begin($job);
        $logger->log($job, 'Message');
        $logger->completed($job);
        $logger->failed($job);

        $this->assertSame(0, (int) JobExecution::find()->count());
        $this->assertSame(0, (int) LogJobExecution::find()->count());
    }

    public function testSetJobExecution(): void
    {
        $jobExecution = $this->createJob()->getJobExecution();
        $job = $this->createJob();

        $this->assertSame($job, $job->setJobExecution($jobExecution));
        $this->assertSame($jobExecution->id, $job->getJobExecution()->id);
        $this->assertSame(1, (int) JobExecution::find()->count());
    }

    public function testRecurringJobMustExist(): void
    {
        \Yii::$app->db->createCommand()->insert('{{%recurring_job}}', ['id' => 1, 'name' => 'Test', 'cron' => '* * * * *'])->execute();

        $this->assertTrue((new JobExecution(['recurringJobId' => 1]))->validate(['recurringJobId']));
        $this->assertFalse((new JobExecution(['recurringJobId' => 2]))->validate(['recurringJobId']));
    }

    public function testInvalidJobData(): void
    {
        $jobExecution = new JobExecution(['jobData' => ['class' => 'app\jobs\RemovedJob', 'data' => []]]);
        $this->assertFalse($jobExecution->validate(['jobData']));
    }
}
