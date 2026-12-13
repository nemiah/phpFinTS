<?php

namespace Fhp\Tests\Unit\MT940;

use Fhp\MT940\MT940;
use Fhp\MT940\MT940Exception;
use PHPUnit\Framework\TestCase;

class MT940TransactionMarkTest extends TestCase
{
    /**
     * @return array<string, array{string, string, bool}>
     */
    public static function markProvider(): array
    {
        return [
            'credit' => ['C', MT940::CD_CREDIT, false],
            'debit' => ['D', MT940::CD_DEBIT, false],
            'reversal of credit' => ['RC', MT940::CD_CREDIT, true],
            'reversal of debit' => ['RD', MT940::CD_DEBIT, true],
        ];
    }

    /**
     * @dataProvider markProvider
     */
    public function testCreditDebitAndStornoMark(string $mark, string $expectedCreditDebit, bool $expectedStorno): void
    {
        $parsed = (new MT940())->parse(self::statement('1605110509' . $mark . '198,02NMSCNONREF'));

        $transaction = $parsed['2016-05-10']['transactions'][0];
        $this->assertSame($expectedCreditDebit, $transaction['credit_debit']);
        $this->assertSame($expectedStorno, $transaction['is_storno']);
        $this->assertSame('198.02', $transaction['amount']);
    }

    public function testUnknownMarkThrowsMT940Exception(): void
    {
        $this->expectException(MT940Exception::class);
        (new MT940())->parse(self::statement('1605110509X198,02NMSCNONREF'));
    }

    private static function statement(string $field61): string
    {
        $crlf = "\r\n";

        return ':20:STARTUMS' . $crlf
            . ':25:92020000/7210891793' . $crlf
            . ':28C:0' . $crlf
            . ':60F:C160510EUR10,00' . $crlf
            . ':61:' . $field61 . $crlf
            . ':86:166?00GUTSCHRIFT?20PAYMENT' . $crlf
            . ':62F:C160511EUR10,00' . $crlf
            . '-' . $crlf;
    }
}
