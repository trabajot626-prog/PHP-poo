<?php
/**
 * pages/flota.php — Lista todos los vehículos de la flota
 *
 * TODO 24: Carga todas las clases (igual que en index.php).
 *
 * TODO 25: Crea el mismo array $flota con todos los vehículos.
 *
 * TODO 26: Muestra una tabla o grid de tarjetas (tipo Bootstrap card).
 *   Cada tarjeta/fila debe mostrar:
 *     - Tipo de vehículo con su ícono (getTipo(), getIcono())
 *     - Marca y modelo
 *     - Año
 *     - Precio formateado (getPrecioFormateado())
 *     - Consumo por 100 km (consumoPor100km())
 *     - Combustible para 300 km (calcularCombustible(300))
 *     - Mensaje de arrancar() ← del contrato Conducible
 *     - Un enlace "Detalle" → detalle.php?tipo=auto (o moto, camion)
 *
 *   REGLA: usa htmlspecialchars() en todos los valores de texto.
 *   POLIMORFISMO: llama a los mismos métodos para todos sin importar la clase.
 *
 * BONUS TODO: Agrega un filtro por tipo de vehículo ($_GET['tipo']).
 */
$titulo = 'Flota completa';

require_once __DIR__ . '/../classes/Conducible.php';
require_once __DIR__ . '/../classes/Vehiculo.php';
require_once __DIR__ . '/../classes/Auto.php';
require_once __DIR__ . '/../classes/Moto.php';
require_once __DIR__ . '/../classes/Camion.php';

$flota = [
		new Auto('Toyota', 'Corolla', 2022, 75000000),
		new Auto('Ford', 'Mustang', 2023, 180000000, 2),
		new Moto('Honda', 'CB500', 2021, 25000000, 500),
		new Moto('Yamaha', 'R1', 2023, 60000000, 1000),
		new Camion('Kenworth', 'T680', 2020, 450000000, 30.0, 5),
		new Camion('Volvo', 'FH16', 2021, 470000000, 32.0, 5),
];

$tipo = strtolower((string) ($_GET['tipo'] ?? ''));

if ($tipo !== '') {
		$flota = array_values(array_filter($flota, function (Vehiculo $vehiculo) use ($tipo): bool {
				return match ($tipo) {
						'auto' => $vehiculo instanceof Auto,
						'moto' => $vehiculo instanceof Moto,
						'camion' => $vehiculo instanceof Camion,
						default => true,
				};
		}));
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
	<h2 class="mb-0">Listado de flota</h2>
	<div class="btn-group" role="group" aria-label="Filtro de tipo">
		<a class="btn btn-outline-secondary <?= $tipo === '' ? 'active' : '' ?>" href="flota.php">Todos</a>
		<a class="btn btn-outline-secondary <?= $tipo === 'auto' ? 'active' : '' ?>" href="flota.php?tipo=auto">Autos</a>
		<a class="btn btn-outline-secondary <?= $tipo === 'moto' ? 'active' : '' ?>" href="flota.php?tipo=moto">Motos</a>
		<a class="btn btn-outline-secondary <?= $tipo === 'camion' ? 'active' : '' ?>" href="flota.php?tipo=camion">Camiones</a>
	</div>
</section>

<section class="row g-3">
	<?php foreach ($flota as $vehiculo): ?>
		<?php
			$tipoLink = $vehiculo instanceof Auto ? 'auto' : ($vehiculo instanceof Moto ? 'moto' : 'camion');
		?>
		<div class="col-md-6 col-xl-4">
			<article class="card h-100" style="border-top: 4px solid <?= htmlspecialchars($vehiculo->getColor(), ENT_QUOTES, 'UTF-8') ?>;">
				<div class="card-body">
					<h5 class="card-title d-flex align-items-center gap-2">
						<i class="<?= htmlspecialchars($vehiculo->getIcono(), ENT_QUOTES, 'UTF-8') ?>"></i>
						<?= htmlspecialchars($vehiculo->getTipo(), ENT_QUOTES, 'UTF-8') ?>
					</h5>
					<p class="mb-1"><strong>Marca/Modelo:</strong> <?= htmlspecialchars($vehiculo->getMarca() . ' ' . $vehiculo->getModelo(), ENT_QUOTES, 'UTF-8') ?></p>
					<p class="mb-1"><strong>Año:</strong> <?= htmlspecialchars((string) $vehiculo->getAnio(), ENT_QUOTES, 'UTF-8') ?></p>
					<p class="mb-1"><strong>Precio:</strong> <?= htmlspecialchars($vehiculo->getPrecioFormateado(), ENT_QUOTES, 'UTF-8') ?></p>
					<p class="mb-1"><strong>Consumo (100km):</strong> <?= htmlspecialchars((string) $vehiculo->consumoPor100km(), ENT_QUOTES, 'UTF-8') ?> L</p>
					<p class="mb-1"><strong>Combustible (300km):</strong> <?= htmlspecialchars((string) $vehiculo->calcularCombustible(300), ENT_QUOTES, 'UTF-8') ?> L</p>
					<p class="mb-3"><strong>Arranque:</strong> <?= htmlspecialchars($vehiculo->arrancar(), ENT_QUOTES, 'UTF-8') ?></p>
					<a class="btn btn-sm btn-primary" href="detalle.php?tipo=<?= htmlspecialchars($tipoLink, ENT_QUOTES, 'UTF-8') ?>">Detalle</a>
				</div>
			</article>
		</div>
	<?php endforeach; ?>
</section>

<?php
require_once __DIR__ . '/../includes/footer.php';
