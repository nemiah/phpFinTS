<?php

namespace Fhp\Tests\Unit\Model\StatementOfAccount;

use Fhp\Model\StatementOfAccount\Transaction;

class TransactionTest extends \PHPUnit\Framework\TestCase
{
    public function testDescriptionGettersWithoutStructuredDescription()
    {
        $transaction = new Transaction();
        $this->assertSame('', $transaction->getMainDescription());
        $this->assertSame('', $transaction->getEndToEndID());
    }

    public function testDescriptionGettersWithStructuredDescription()
    {
        $transaction = new Transaction();
        $transaction->setStructuredDescription(['SVWZ' => 'Rent', 'EREF' => 'E2E-1']);
        $this->assertSame('Rent', $transaction->getMainDescription());
        $this->assertSame('E2E-1', $transaction->getEndToEndID());
    }
}
