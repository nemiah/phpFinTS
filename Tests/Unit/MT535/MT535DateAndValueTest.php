<?php

namespace Fhp\Tests\Unit\MT535;

use Fhp\MT535\MT535;
use PHPUnit\Framework\TestCase;

class MT535DateAndValueTest extends TestCase
{
    private static function statement(string $field98): string
    {
        return ":16R:GENL\r\n:28E:1/ONLY\r\n:98C::STAT//20251030120000\r\n:16S:GENL\r\n"
            . ":16R:FIN\r\n"
            . ":35B:ISIN DE0005190003\r\n"
            . "/DE/519000\r\n"
            . "BAY.MOTOREN WERKE AG ST\r\n"
            . ":90B::MRKT//ACTU/EUR76,06\r\n"
            . $field98 . "\r\n"
            . ":93B::AGGR//UNIT/10,\r\n"
            . ":70E::HOLD//1STK\r\n" // the parser needs a field after :93B: to find the end of the amount
            . ":16S:FIN\r\n"
            . ":16R:ADDINFO\r\nEUR760,6\r\n:16S:ADDINFO\r\n-";
    }

    public function testDateOnlyField98AHasMidnightTime(): void
    {
        $holding = (new MT535(self::statement(':98A::PRIC//20251030')))->parseHoldings()->getHoldings()[0];

        $this->assertSame('2025-10-30', $holding->getDate()->format('Y-m-d'));
        $this->assertSame('00:00:00', $holding->getTime()->format('H:i:s'));
    }

    public function testField98CCarriesTime(): void
    {
        $holding = (new MT535(self::statement(':98C::STAT//20250104140541')))->parseHoldings()->getHoldings()[0];

        $this->assertSame('2025-01-04', $holding->getDate()->format('Y-m-d'));
        $this->assertSame('14:05:41', $holding->getTime()->format('H:i:s'));
    }

    public function testValueIsPriceTimesAmount(): void
    {
        $holding = (new MT535(self::statement(':98A::PRIC//20251030')))->parseHoldings()->getHoldings()[0];

        $this->assertEqualsWithDelta(10.0, $holding->getAmount(), 1e-9);
        $this->assertEqualsWithDelta(760.6, $holding->getValue(), 1e-9);
    }

    public function testParseDepotWert(): void
    {
        $this->assertEqualsWithDelta(
            760.6,
            (new MT535(self::statement(':98A::PRIC//20251030')))->parseDepotWert(),
            1e-9
        );
    }
}
