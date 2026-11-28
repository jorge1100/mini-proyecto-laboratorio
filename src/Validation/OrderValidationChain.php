<?php
/**
 * Punto de armado de la cadena de validacion.
 * Es el unico lugar que conoce el orden de los eslabones.
 */
final class OrderValidationChain
{
    public static function default(): OrderValidationHandler
    {
        $patient = new PatientRequiredHandler();
        $patient->setNext(new PositiveAmountHandler());

        return $patient;
    }
}
