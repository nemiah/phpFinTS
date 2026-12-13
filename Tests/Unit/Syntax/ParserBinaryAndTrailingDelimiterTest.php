<?php

namespace Fhp\Tests\Unit\Syntax;

use Fhp\Syntax\Parser;

class ParserBinaryAndTrailingDelimiterTest extends \PHPUnit\Framework\TestCase
{
    public function testSplitWithTrailingDelimiterKeepsDelimiter(): void
    {
        $this->assertSame(["A'", "B'"], Parser::splitEscapedString("'", "A'B'", true));
    }

    public function testSplitWithTrailingDelimiterRejectsTrailingContent(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Unexpected content after last delimiter: B');
        Parser::splitEscapedString("'", "A'B", true);
    }

    public function testParseBinaryBlock(): void
    {
        $this->assertNull(Parser::parseBinaryBlock(''));
        $this->assertSame('abcd', Parser::parseBinaryBlock('@4@abcd')->getData());
    }

    public function testParseBinaryBlockWithWrongLengthThrows(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Parser::parseBinaryBlock('@4@abc');
    }

    public function testParseBinaryBlockWithoutHeaderThrows(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Parser::parseBinaryBlock('abcd');
    }
}
