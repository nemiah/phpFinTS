<?php

namespace Fhp\Tests\Unit\CAMT;

use Fhp\CAMT\CAMT;
use PHPUnit\Framework\TestCase;

class CAMTStatusTest extends TestCase
{
    /**
     * @return array<string, array{string, bool}>
     */
    public static function statusProvider(): array
    {
        return [
            'nested Cd (camt.*.08), booked' => ['<Sts><Cd>BOOK</Cd></Sts>', true],
            'nested Cd (camt.*.08), pending' => ['<Sts><Cd>PDNG</Cd></Sts>', false],
            'plain Sts, booked' => ['<Sts>BOOK</Sts>', true],
            'plain Sts, pending' => ['<Sts>PDNG</Sts>', false],
            'missing Sts defaults to booked' => ['', true],
        ];
    }

    /**
     * @dataProvider statusProvider
     */
    public function testBookedStatus(string $stsXml, bool $expectedBooked): void
    {
        $xml = <<<XML
<Document xmlns="urn:iso:std:iso:20022:tech:xsd:camt.052.001.08">
  <BkToCstmrAcctRpt>
    <Rpt>
      <Ntry>
        <Amt Ccy="EUR">10</Amt>
        <CdtDbtInd>CRDT</CdtDbtInd>
        {$stsXml}
        <BookgDt><Dt>2026-06-23</Dt></BookgDt>
        <ValDt><Dt>2026-06-23</Dt></ValDt>
      </Ntry>
    </Rpt>
  </BkToCstmrAcctRpt>
</Document>
XML;

        $result = (new CAMT())->parse([$xml]);

        $this->assertSame($expectedBooked, $result['2026-06-23']['transactions'][0]['booked']);
    }
}
