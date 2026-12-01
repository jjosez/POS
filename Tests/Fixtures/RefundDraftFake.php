<?php

namespace FacturaScripts\Plugins\POS\Tests\Fixtures;

use FacturaScripts\Plugins\POS\Model\DevolucionPuntoVenta;

final class RefundDraftFake extends DevolucionPuntoVenta
{
    public int $completionCalls = 0;
    public bool $completionResult = true;

    protected function persistCompletion(string $date, string $time): bool
    {
        ++$this->completionCalls;
        return $this->completionResult;
    }
}
