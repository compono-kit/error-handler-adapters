<?php declare(strict_types=1);

namespace ComponoKit\ErrorHandlers\Adapters\Tests\Unit;

use ComponoKit\ErrorHandlers\Adapters\Psr3ErrorHandler;
use ComponoKit\ErrorHandlers\Interfaces\HandlesErrors;
use ComponoKit\ErrorHandlers\Models\Types\ErrorLevel;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

class Psr3ErrorHandlerTest extends TestCase
{
    private LoggerInterface&MockObject $logger;
    private Psr3ErrorHandler $handler;

    protected function setUp(): void
    {
        $this->logger  = $this->createMock(LoggerInterface::class);
        $this->handler = new Psr3ErrorHandler($this->logger);
    }

    public function testImplementsHandlesErrorsInterface(): void
    {
        $this->assertInstanceOf(HandlesErrors::class, $this->handler);
    }

    public function testInstallDoesNotThrow(): void
    {
        $this->expectNotToPerformAssertions();
        $this->handler->install();
    }

    public function testExceptionUsesThrowableMessageWhenNoMessageGiven(): void
    {
        $throwable = new \RuntimeException('throwable message');

        $this->logger->expects($this->once())
            ->method('log')
            ->with('emergency', 'throwable message', $this->anything());

        $this->handler->exception($throwable);
    }

    public function testExceptionUsesProvidedMessageOverThrowableMessage(): void
    {
        $throwable = new \RuntimeException('throwable message');

        $this->logger->expects($this->once())
            ->method('log')
            ->with('emergency', 'custom message', $this->anything());

        $this->handler->exception($throwable, 'custom message');
    }

    public function testExceptionDefaultsToEmergencyLevel(): void
    {
        $throwable = new \RuntimeException('error');

        $this->logger->expects($this->once())
            ->method('log')
            ->with('emergency', $this->anything(), $this->anything());

        $this->handler->exception($throwable);
    }

    public function testExceptionMergesContextAndTagsWithThrowableInLogContext(): void
    {
        $throwable = new \RuntimeException('error');

        $this->logger->expects($this->once())
            ->method('log')
            ->with(
                $this->anything(),
                $this->anything(),
                ['user' => 'john', 'exception' => $throwable, 'tags' => ['critical-path']],
            );

        $this->handler->exception($throwable, '', ['user' => 'john'], ['critical-path']);
    }

    /**
     * @dataProvider errorLevelProvider
     */
    public function testExceptionMapsLevelToLowercasePsrLevelName(ErrorLevel $level, string $expectedPsrLevel): void
    {
        $throwable = new \RuntimeException('error');
        $logger    = $this->createMock(LoggerInterface::class);

        $logger->expects($this->once())
            ->method('log')
            ->with($expectedPsrLevel, $this->anything(), $this->anything());

        (new Psr3ErrorHandler($logger))->exception($throwable, '', [], [], $level);
    }

    public static function errorLevelProvider(): array
    {
        return [
            'warning'   => [ErrorLevel::WARNING, 'warning'],
            'error'     => [ErrorLevel::ERROR, 'error'],
            'critical'  => [ErrorLevel::CRITICAL, 'critical'],
            'alert'     => [ErrorLevel::ALERT, 'alert'],
            'emergency' => [ErrorLevel::EMERGENCY, 'emergency'],
        ];
    }

    public function testWarningDelegatesToLoggerWithMessage(): void
    {
        $this->logger->expects($this->once())
            ->method('warning')
            ->with('warn message', ['tags' => []]);

        $this->handler->warning('warn message');
    }

    public function testWarningMergesContextWithTags(): void
    {
        $this->logger->expects($this->once())
            ->method('warning')
            ->with('warn message', ['user' => 'alice', 'tags' => ['perf']]);

        $this->handler->warning('warn message', ['user' => 'alice'], ['perf']);
    }

    public function testErrorDelegatesToLoggerWithMessage(): void
    {
        $this->logger->expects($this->once())
            ->method('error')
            ->with('error message', ['tags' => []]);

        $this->handler->error('error message');
    }

    public function testErrorMergesContextWithTags(): void
    {
        $this->logger->expects($this->once())
            ->method('error')
            ->with('error message', ['user' => 'alice', 'tags' => ['database']]);

        $this->handler->error('error message', ['user' => 'alice'], ['database']);
    }

    public function testCriticalDelegatesToLoggerWithMessage(): void
    {
        $this->logger->expects($this->once())
            ->method('critical')
            ->with('critical message', ['tags' => []]);

        $this->handler->critical('critical message');
    }

    public function testCriticalMergesContextWithTags(): void
    {
        $this->logger->expects($this->once())
            ->method('critical')
            ->with('critical message', ['service' => 'auth', 'tags' => ['security']]);

        $this->handler->critical('critical message', ['service' => 'auth'], ['security']);
    }

    public function testAlertDelegatesToLoggerWithMessage(): void
    {
        $this->logger->expects($this->once())
            ->method('alert')
            ->with('alert message', ['tags' => []]);

        $this->handler->alert('alert message');
    }

    public function testAlertMergesContextWithTags(): void
    {
        $this->logger->expects($this->once())
            ->method('alert')
            ->with('alert message', ['server' => 'web-01', 'tags' => ['ops']]);

        $this->handler->alert('alert message', ['server' => 'web-01'], ['ops']);
    }

    public function testEmergencyDelegatesToLoggerWithMessage(): void
    {
        $this->logger->expects($this->once())
            ->method('emergency')
            ->with('emergency message', ['tags' => []]);

        $this->handler->emergency('emergency message');
    }

    public function testEmergencyMergesContextWithTags(): void
    {
        $this->logger->expects($this->once())
            ->method('emergency')
            ->with('emergency message', ['region' => 'eu', 'tags' => ['pager']]);

        $this->handler->emergency('emergency message', ['region' => 'eu'], ['pager']);
    }
}
