<?php
/**
 * ============================================================================
 *  BUILDER - ARMADO DE REPORTES DECORADOS
 * ============================================================================
 *
 *  Deuda que repara:
 *     El mismo encadenado de decoradores estaba escrito dos veces:
 *       - OrderService::procesarPedidoCompleto()  (reporte del pedido)
 *       - OrderController::report()               (reporte del dia)
 *     Cada lugar repetia el orden BasicReport -> firma -> PDF -> marca de agua.
 *     Agregar o quitar un decorador obligaba a tocar todos los lugares, y el
 *     orden del encadenado quedaba disperso (DRY).
 *
 *  Patron aplicado:
 *     Builder con interfaz fluida. Construye paso a paso un Report ya decorado
 *     y devuelve la abstraccion Report. El llamador pide los agregados por
 *     nombre; no arma la cadena a mano.
 *
 *  Alternativa descartada:
 *     Una fabrica ReportFactory::create($firma, $pdf, $agua) volvia al
 *     "boolean trap" que el Decorator habia eliminado. Una jerarquia de
 *     subclases por combinacion explotaba combinatoriamente.
 *
 *  Consecuencia asumida:
 *     Una clase mas y un API fluida que oculta la cadena de decoradores: en el
 *     punto de uso ya no se ve el orden real. Se compensa con nombres
 *     explicitos (withPdf, withWatermark) y porque el orden queda en un unico
 *     lugar: este builder.
 * ============================================================================
 */

final class ReportBuilder
{
    private Report $report;

    public function __construct(string $contenido)
    {
        $this->report = new BasicReport($contenido);
    }

    public function withDigitalSignature(): self
    {
        $this->report = new DigitalSignatureDecorator($this->report);

        return $this;
    }

    public function withPdf(): self
    {
        $this->report = new PdfReportDecorator($this->report);

        return $this;
    }

    public function withWatermark(): self
    {
        $this->report = new WatermarkDecorator($this->report);

        return $this;
    }

    public function build(): Report
    {
        return $this->report;
    }
}
