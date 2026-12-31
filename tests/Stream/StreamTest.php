<?php declare(strict_types=1);

namespace XBase\Tests\Stream;

use PHPUnit\Framework\TestCase;
use XBase\Stream\Stream;

class StreamTest extends TestCase
{
    public function testRead3ByteDateWithUnsignedYear(): void
    {
        $stream = Stream::createFromString("\x7f\x01\x01\x80\x02\x1d");

        self::assertSame('2027-01-01', date('Y-m-d', $stream->read3ByteDate()));
        self::assertSame('2028-02-29', date('Y-m-d', $stream->read3ByteDate()));
    }
}
