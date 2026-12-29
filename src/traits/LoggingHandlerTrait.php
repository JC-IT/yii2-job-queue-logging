<?php
declare(strict_types=1);

namespace JCIT\jobqueue\traits;

use JCIT\jobqueue\interfaces\JobHandlerLoggerInterface;
use JCIT\jobqueue\interfaces\JobInterface;
use yii\log\Logger;

/**
 * Adds logging to a handler, set the logger in the constructor
 */
trait LoggingHandlerTrait
{
    private JobHandlerLoggerInterface $jobHandlerLogger;

    public function handle(JobInterface $job): void
    {
        $this->getJobHandlerLogger()->begin($job);
        try {
            $this->handleInternal($job);
            $this->getJobHandlerLogger()->completed($job);
        } catch (\Throwable $t) {
            $this->getJobHandlerLogger()->log($job, $t->getMessage(), Logger::LEVEL_ERROR);
            $this->getJobHandlerLogger()->failed($job);
            throw $t;
        }
    }

    abstract protected function handleInternal(JobInterface $job): void;

    protected function getJobHandlerLogger(): JobHandlerLoggerInterface
    {
        return $this->jobHandlerLogger;
    }
}
