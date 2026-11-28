<?php
/**
 * ============================================================================
 *  CHAIN OF RESPONSIBILITY - VALIDACION DE PEDIDOS
 * ============================================================================
 *
 *  Deuda que repara:
 *     La validacion estaba escrita con if sueltos dentro de
 *     OrderService::procesarPedidoCompleto() y ademas repetida (o ausente) en
 *     OrderController y en Order. Cada regla nueva obligaba a tocar el servicio.
 *
 *  Como funciona:
 *     Cada regla es un eslabon que revisa UNA condicion. Si pasa, delega en el
 *     siguiente; si falla, devuelve el mensaje y la cadena se corta.
 *     El servicio solo conoce el primer eslabon, no las reglas concretas.
 *
 *  Consecuencia asumida:
 *     Mas clases y un orden de encadenado que importa: si un eslabon no llama a
 *     next, las reglas siguientes se saltean en silencio. Se compensa con
 *     nombres explicitos y pruebas sobre la cadena completa.
 * ============================================================================
 */

abstract class OrderValidationHandler
{
    private ?OrderValidationHandler $next = null;

    /**
     * Engancha el siguiente eslabon y lo devuelve para poder encadenar.
     */
    public function setNext(OrderValidationHandler $next): OrderValidationHandler
    {
        $this->next = $next;

        return $next;
    }

    /**
     * Recorre la cadena hasta encontrar un error o llegar al final.
     * Devuelve el mensaje de error o null si el pedido es valido.
     */
    final public function handle(Order $order): ?string
    {
        $error = $this->check($order);

        if ($error !== null) {
            return $error;
        }

        if ($this->next === null) {
            return null;
        }

        return $this->next->handle($order);
    }

    /**
     * Cada eslabon implementa una unica regla.
     */
    abstract protected function check(Order $order): ?string;
}
