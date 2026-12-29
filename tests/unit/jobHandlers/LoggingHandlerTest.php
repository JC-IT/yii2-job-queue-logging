<?php
declare(strict_types=1);

namespace JCIT\jobqueue\tests\unit\jobHandlers;

use Codeception\Test\Unit;
use JCIT\jobqueue\interfaces\JobHandlerLoggerInterface;
use JCIT\jobqueue\interfaces\JobInterface;
use JCIT\jobqueue\jobHandlers\LoggingHandler;
use JCIT\jobqueue\jobs\HelloJob;

class LoggingHandlerTest extends Unit
{
    /** @var array<string> */
    private array $calls = [];

    private function createHandler(?\Throwable $throwable = null): LoggingHandler
    {
        $logger = $this->createMock(JobHandlerLoggerInterface::class);
        foreach (['begin', 'completed', 'failed', 'log'] as $method) {
            $logger->method($method)->willReturnCallback(function () use ($method) {
                $this->calls[] = $method;
            });
        }

        return new class ($logger, $throwable) extends LoggingHandler {
            public function __construct(JobHandlerLoggerInterface $jobHandlerLogger, private readonly ?\Throwable $throwable)
            {
                parent::__construct($jobHandlerLogger);
            }

            protected function handleInternal(JobInterface $job): void
            {
                if ($this->throwable) {
                    throw $this->throwable;
                }
            }
        };
    }

    public function testCompleted(): void
    {
        $this->createHandler()->handle(new HelloJob('world'));
        $this->assertSame(['begin', 'completed'], $this->calls);
    }

    public function testFailed(): void
    {
        $exception = new \RuntimeException('Failed');
        try {
            $this->createHandler($exception)->handle(new HelloJob('world'));
            $this->fail('The exception must be thrown.');
        } catch (\RuntimeException $e) {
            $this->assertSame($exception, $e);
        }
        $this->assertSame(['begin', 'log', 'failed'], $this->calls);
    }
}
