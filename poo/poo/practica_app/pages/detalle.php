<?php
/**
 * pages/detalle.php — Detalle de un tipo de vehículo
 *
 * TODO 29: Obtén el tipo del vehículo desde $_GET['tipo'].
 *   Crea UN objeto de ese tipo para mostrar su información detallada.
 *   Si el tipo no es válido, redirige a flota.php.
 *
 * TODO 30: Muestra en detalle:
 *   - Todos los datos del vehículo
 *   - El resultado de arrancar() y frenar()
 *   - Una tabla con el combustible para 100, 300, 500 y 1000 km
 *     (usa calcularCombustible() en un bucle)
 *   - Lo que devuelve echo $vehiculo; (magic method __toString)
 *   - Si es instanceof Auto: muestra las puertas
 *   - Si es instanceof Moto: muestra la cilindrada
 *   - Si es instanceof Camion: muestra capacidad de carga y ejes
 */
require_once __DIR__ . '/../classes/Conducible.php';
require_once __DIR__ . '/../classes/Vehiculo.php';
require_once __DIR__ . '/../classes/Auto.php';
require_once __DIR__ . '/../classes/Moto.php';
require_once __DIR__ . '/../classes/Camion.php';

$tipo = strtolower((string) ($_GET['tipo'] ?? 'auto'));

$vehiculo = match ($tipo) {
		'auto' => new Auto('Toyota', 'Corolla', 2022, 75000000),
		'moto' => new Moto('Honda', 'CB500', 2021, 25000000, 500),
		'camion' => new Camion('Kenworth', 'T680', 2020, 450000000, 30.0, 5),
		default => null,
};

if (!$vehiculo instanceof Vehiculo) {
		header('Location: flota.php');
		exit;
}

$titulo = 'Detalle: ' . $vehiculo->getTipo();

require_once __DIR__ . '/../includes/header.php';
?>

<section class="card p-4 mb-4">
	<h2 class="mb-3">
		<i class="<?= htmlspecialchars($vehiculo->getIcono(), ENT_QUOTES, 'UTF-8') ?> me-2"></i>
		<?= htmlspecialchars($vehiculo->getTipo(), ENT_QUOTES, 'UTF-8') ?>
	</h2>
	<p class="mb-1"><strong>Marca:</strong> <?= htmlspecialchars($vehiculo->getMarca(), ENT_QUOTES, 'UTF-8') ?></p>
	<p class="mb-1"><strong>Modelo:</strong> <?= htmlspecialchars($vehiculo->getModelo(), ENT_QUOTES, 'UTF-8') ?></p>
	<p class="mb-1"><strong>Año:</strong> <?= htmlspecialchars((string) $vehiculo->getAnio(), ENT_QUOTES, 'UTF-8') ?></p>
	<p class="mb-1"><strong>Precio:</strong> <?= htmlspecialchars($vehiculo->getPrecioFormateado(), ENT_QUOTES, 'UTF-8') ?></p>
	<p class="mb-1"><strong>Arrancar:</strong> <?= htmlspecialchars($vehiculo->arrancar(), ENT_QUOTES, 'UTF-8') ?></p>
	<p class="mb-1"><strong>Frenar:</strong> <?= htmlspecialchars($vehiculo->frenar(), ENT_QUOTES, 'UTF-8') ?></p>
	<p class="mb-0"><strong>__toString:</strong> <?= htmlspecialchars((string) $vehiculo, ENT_QUOTES, 'UTF-8') ?></p>
</section>

<section class="card p-4 mb-4">
	<h4>Consumo estimado</h4>
	<div class="table-responsive">
		<table class="table table-striped mb-0">
			<thead>
				<tr>
					<th>Kilometros</th>
					<th>Litros requeridos</th>
				</tr>
			</thead>
			<tbody>
			<?php foreach ([100, 300, 500, 1000] as $km): ?>
				<tr>
					<td><?= htmlspecialchars((string) $km, ENT_QUOTES, 'UTF-8') ?> km</td>
					<td><?= htmlspecialchars((string) $vehiculo->calcularCombustible((float) $km), ENT_QUOTES, 'UTF-8') ?> L</td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</section>

<section class="card p-4">
	<h4>Datos especificos por tipo</h4>
	<?php if ($vehiculo instanceof Auto): ?>
		<p class="mb-0"><strong>Puertas:</strong> <?= htmlspecialchars((string) $vehiculo->getPuertas(), ENT_QUOTES, 'UTF-8') ?></p>
	<?php elseif ($vehiculo instanceof Moto): ?>
		<p class="mb-0"><strong>Cilindrada:</strong> <?= htmlspecialchars((string) $vehiculo->getCilindrada(), ENT_QUOTES, 'UTF-8') ?> cc</p>
	<?php elseif ($vehiculo instanceof Camion): ?>
		<p class="mb-1"><strong>Capacidad:</strong> <?= htmlspecialchars((string) $vehiculo->getCapacidadTon(), ENT_QUOTES, 'UTF-8') ?> toneladas</p>
		<p class="mb-0"><strong>Ejes:</strong> <?= htmlspecialchars((string) $vehiculo->getEjes(), ENT_QUOTES, 'UTF-8') ?></p>
	<?php endif; ?>
</section>

<?php
require_once __DIR__ . '/../includes/footer.php';
