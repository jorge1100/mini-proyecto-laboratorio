<?php
/**
 * ============================================================================
 *  CONEXION A LA BASE DE DATOS
 *  Patron aplicado: SINGLETON (creacional)
 * ============================================================================
 *
 *  DEUDA PAGADA (ver docs/DEUDA-TECNICA.md, fila 7)
 *     1. obtener() devolvia una conexion NUEVA en cada llamada: con 40
 *        consultas por request, el sistema abria 40 conexiones.
 *     2. La excepcion se tragaba en silencio y el sistema seguia como si nada
 *        (el pedido "se guardo" aunque no se guardo nada).
 *     3. Las credenciales llegaban por constantes globales.
 *
 *  COMO QUEDO
 *     1. Constructor PRIVADO + getInstance(): una unica instancia por proceso.
 *     2. Nada de new Connection() desde afuera: la creacion queda controlada.
 *     3. Si algo falla, la excepcion se propaga: fallar rapido y fuerte.
 *
 *  CONSECUENCIA NEGATIVA (obligatoria en el PR)
 *     Estado global compartido: la instancia es unica para todo el proceso,
 *     asi que el estado persiste entre pruebas (hay que llamar a reset() para
 *     arrancar limpio) y hay que cuidar la concurrencia si algun dia hay
 *     requests simultaneos. Singleton sirve para conexion, logger y
 *     configuracion, NO para guardar el pedido actual ni el usuario logueado:
 *     ahi deja de ser un patron y pasa a ser una variable global disfrazada.
 * ============================================================================
 */
final class Connection
{
    /** Unica instancia del proceso. null hasta la primera consulta. */
    private static ?Connection $instance = null;

    /** @var list<string> consultas ejecutadas en esta instancia */
    private array $consultas = [];

    /**
     * Constructor privado a proposito: nadie puede hacer new Connection()
     * desde afuera y romper la garantia de instancia unica.
     */
    private function __construct() {}

    /** Clonar la instancia unica romperia la garantia: nadie la clona. */
    private function __clone() {}

    /**
     * Devuelve la unica instancia de la conexion.
     */
    public static function getInstance(): Connection
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Ejecuta una consulta.
     *
     * @throws InvalidArgumentException si la consulta viene vacia
     */
    public function ejecutar(string $sql): void
    {
        // Antes: try { ... } catch (Throwable $e) {}  => la excepcion se tragaba.
        // Ahora: si hay un problema, el error se propaga en lugar de silenciarlo.
        if (trim($sql) === '') {
            throw new InvalidArgumentException('La consulta no puede estar vacia');
        }

        $this->consultas[] = $sql;
    }

    /**
     * @return list<string>
     */
    public function consultas(): array
    {
        return $this->consultas;
    }

    /**
     * Descarta la instancia unica.
     *
     * Existe para las pruebas: el estado de un Singleton es global y cada
     * test necesita empezar limpio. En la aplicacion no deberia usarse.
     */
    public static function reset(): void
    {
        self::$instance = null;
    }
}
