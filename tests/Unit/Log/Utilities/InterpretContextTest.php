<?php

namespace AnthonyEdmonds\LaravelDatabaseLog\Tests\Unit\Log\Utilities;

use AnthonyEdmonds\LaravelDatabaseLog\Log;
use AnthonyEdmonds\LaravelDatabaseLog\Tests\TestCase;
use ErrorException;
use Illuminate\Support\Str;
use ReflectionProperty;

class InterpretContextTest extends TestCase
{
    public function testHandlesExceptions(): void
    {
        $exception = new ErrorException(
            message: str_repeat('blah1', 1000),
            code: 123,
            filename: 'My file',
            line: 321,
        );

        $log = new Log();
        $log->interpretContext([
            'exception' => $exception,
        ]);

        $this->assertEquals(123, $log->code);
        $this->assertEquals('My file', $log->file);
        $this->assertEquals(321, $log->line);
        $this->assertEquals(
            Str::limit($exception->getMessage(), 1000, '')
            . "\n"
            . $exception->getTraceAsString(),
            $log->trace,
        );
    }

    public function testCodeNullWhenNotInt(): void
    {
        $exception = new ErrorException();

        $property = new ReflectionProperty($exception, 'code');
        $property->setValue($exception, '23000');

        $log = new Log();
        $log->interpretContext([
            'exception' => $exception,
        ]);

        $this->assertNull($log->code);
    }
}
