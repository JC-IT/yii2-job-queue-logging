<?php
declare(strict_types=1);

namespace JCIT\jobqueue\jobHandlers;

use JCIT\jobqueue\interfaces\JobHandlerInterface;
use JCIT\jobqueue\interfaces\JobHandlerLoggerInterface;
use JCIT\jobqueue\traits\LoggingHandlerTrait;

/**
 * Example of how logging can be added to the handler
 *
 * Class LogHandler
 * @package JCIT\jobqueue\jobHandlers
 */
abstract class LoggingHandler implements JobHandlerInterface
{
    use LoggingHandlerTrait;

    public function __construct(
        JobHandlerLoggerInterface $jobHandlerLogger
    ) {
        $this->jobHandlerLogger = $jobHandlerLogger;
    }
}
