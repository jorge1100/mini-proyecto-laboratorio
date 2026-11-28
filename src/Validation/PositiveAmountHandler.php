<?php
/**
 * Regla: el importe debe ser mayor que cero.
 */
final class PositiveAmountHandler extends OrderValidationHandler
{
    protected function check(Order $order): ?string
    {
        return $order->amount <= 0 ? 'Monto invalido' : null;
    }
}
