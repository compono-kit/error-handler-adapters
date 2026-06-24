<?php declare(strict_types=1);

namespace ComponoKit\ErrorHandlers\Adapters;

use ComponoKit\ErrorHandlers\Interfaces\HandlesErrors;
use ComponoKit\ErrorHandlers\Models\Types\ErrorLevel;
use Psr\Log\LoggerInterface;

final class Psr3ErrorHandler implements HandlesErrors
{
	public function __construct( private readonly LoggerInterface $logger ) {}

	public function install(): void {}

	public function exception( \Throwable $throwable, string $message = '', array $context = [], array $tags = [], ErrorLevel $level = ErrorLevel::EMERGENCY ): void
	{
		$this->logger->log(
			strtolower( $level->name ),
			$message !== '' ? $message : $throwable->getMessage(),
			array_merge( $context, [ 'exception' => $throwable, 'tags' => $tags ] ),
		);
	}

	public function warning( string $message, array $context = [], array $tags = [] ): void
	{
		$this->logger->warning( $message, array_merge( $context, [ 'tags' => $tags ] ) );
	}

	public function error( string $message, array $context = [], array $tags = [] ): void
	{
		$this->logger->error( $message, array_merge( $context, [ 'tags' => $tags ] ) );
	}

	public function critical( string $message, array $context = [], array $tags = [] ): void
	{
		$this->logger->critical( $message, array_merge( $context, [ 'tags' => $tags ] ) );
	}

	public function alert( string $message, array $context = [], array $tags = [] ): void
	{
		$this->logger->alert( $message, array_merge( $context, [ 'tags' => $tags ] ) );
	}

	public function emergency( string $message, array $context = [], array $tags = [] ): void
	{
		$this->logger->emergency( $message, array_merge( $context, [ 'tags' => $tags ] ) );
	}
}
