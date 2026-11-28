# Mapa de deudas — laboratorio-pedidos

Planilla de trabajo para la clase práctica. Cada grupo completa **una fila**
durante la ronda de refactor y la usa como descripción de su Pull Request.

| Archivo | Síntoma sembrado | Principio violado | Patrón que lo repara | Grupo | Rama | PR |
|---|---|---|---|---|---|---|
| `public/index.php` | Requires manuales, credenciales, ruteo con `if` | OCP + configuración en código | Autoload + tabla de rutas | Grupo 1 | `main` | #0 |
| `src/Database/Connection.php` | Conexión nueva por consulta, excepción silenciada | Gestión de recursos | Singleton | Grupo 1 | `feat/patron-singleton` | #8 |
| `src/Models/Order.php` | El modelo persiste y calcula precios | SRP | Repository + Strategy | Grupo 1 | `feat/patron-facade` | #6 |
| `src/Pricing/PriceCalculator.php` | `switch` con todos los algoritmos, duplicado | OCP + DRY | Strategy | Grupo 1 | `feat/patron-strategy` | #1 |
| `src/Notifications/NotificationSender.php` | `if` por tipo repetido en 3 archivos | OCP + DIP | Factory | Grupo 2 | `feat/patron-factory` | #2 |
| `src/Legacy/LegacyNotifier.php` | Clase de terceros modificada + copia y pega | DRY + límites del sistema | Adapter | Grupo 4 | `feat/patron-adapter` | #4 |
| `src/Reports/ReportGenerator.php` | Banderas booleanas (`boolean trap`) | OCP | Decorator | Grupo 3 | `feat/patron-decorator` | #3 |
| `src/Events/OrderEvents.php` → `src/Events/OrderSubject.php` | Avisos encadenados a clases concretas | DIP | Observer | Grupo 1 | `feat/patron-observer` | #5 |
| `src/Services/OrderService.php` | Método que hace de todo | SRP | Facade | Grupo 1 | `feat/patron-facade` | #6 |
| `src/Controllers/OrderController.php` | SQL + negocio + HTML juntos | SRP + MVC | MVC | Grupo 1 | `feat/patron-mvc` | #7 |
| `views/orders.php` | Consulta, calcula y no escapa | MVC + seguridad | MVC | Grupo 1 | `feat/patron-mvc` | #7 |
| `src/Services/OrderService.php` | Validación con `if` sueltos y repetida entre capas | SRP + OCP | Chain of Responsibility | Grupo 1 | `feat/patron-chain-of-responsibility` | — |

## Referencias

- **SRP** — una clase, un motivo de cambio.
- **OCP** — abierto a extensión, cerrado a modificación.
- **DIP** — depender de abstracciones, no de implementaciones concretas.
- **DRY** — el mismo conocimiento no se escribe dos veces.

## Métrica del proyecto

El descuento de obra social (`0.7`) aparece en **5 archivos**.
Contar cuántos quedan después del refactor: esa diferencia es el trabajo hecho.
