<?php
/**
 * Regla: el pedido debe tener un paciente.
 */
final class PatientRequiredHandler extends OrderValidationHandler
{
    protected function check(Order $order): ?string
    {
        return trim($order->patient) === '' ? 'Falta el paciente' : null;
    }
}
