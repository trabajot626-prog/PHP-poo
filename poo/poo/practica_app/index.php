<?php
/**
 * index.php — Inicio de la app de flota vehicular
 *
 * TODO 20: Carga las 5 clases con require_once:
 *   - classes/Conducible.php
 *   - classes/Vehiculo.php
 *   - classes/Auto.php
 *   - classes/Moto.php
 *   - classes/Camion.php
 *
 * TODO 21: Crea al menos 2 instancias de cada clase:
 *   Autos:   new Auto('Toyota', 'Corolla', 2022, 75000000)
 *            new Auto('Ford',   'Mustang', 2023, 180000000, 2)
 *   Motos:   new Moto('Honda', 'CB500', 2021, 25000000, 500)
 *            new Moto('Yamaha','R1',    2023, 60000000, 1000)
 *   Camiones:new Camion('Kenworth', 'T680', 2020, 450000000, 30.0, 5)
 *
 * TODO 22: Guárdalos todos en un solo array $flota = [...];
 *
 * TODO 23: Muestra en la página:
 *   a) Total de vehículos: count($flota)
 *   b) Total creados (estático): Vehiculo::getContador()
 *   c) Cuántos son Autos, Motos y Camiones (usa instanceof)
 *   d) Botón "Ver flota completa" → pages/flota.php
 */

$titulo = 'Flota de Vehículos';

require_once __DIR__ . '/classes/Conducible.php';
require_once __DIR__ . '/classes/Vehiculo.php';
require_once __DIR__ . '/classes/Auto.php';
require_once __DIR__ . '/classes/Moto.php';
require_once __DIR__ . '/classes/Camion.php';

$flota = [
		new Auto('Toyota', 'Corolla', 2022, 75000000),
		new Auto('Ford', 'Mustang', 2023, 180000000, 2),
		new Moto('Honda', 'CB500', 2021, 25000000, 500),
		new Moto('Yamaha', 'R1', 2023, 60000000, 1000),
		new Camion('Kenworth', 'T680', 2020, 450000000, 30.0, 5),
		new Camion('Volvo', 'FH16', 2021, 470000000, 32.0, 5),
];

$totalAutos = count(array_filter($flota, fn ($v) => $v instanceof Auto));
$totalMotos = count(array_filter($flota, fn ($v) => $v instanceof Moto));
$totalCamiones = count(array_filter($flota, fn ($v) => $v instanceof Camion));

require_once __DIR__ . '/includes/header.php';
?>

<section class="row g-3">
	<div class="col-md-3">
		<div class="card h-100 p-3">
			<h6 class="text-muted">Total en flota</h6>
			<div class="display-6 fw-bold"><?= count($flota) ?></div>
		</div>
	</div>
	<div class="col-md-3">
		<div class="card h-100 p-3">
			<h6 class="text-muted">Contador estatico</h6>
			<div class="display-6 fw-bold"><?= Vehiculo::getContador() ?></div>
		</div>
	</div>
	<div class="col-md-2">
		<div class="card h-100 p-3 text-center">
			<div class="fw-semibold">Autos</div>
			<div class="h2 mb-0"><?= $totalAutos ?></div>
		</div>
	</div>
	<div class="col-md-2">
		<div class="card h-100 p-3 text-center">
			<div class="fw-semibold">Motos</div>
			<div class="h2 mb-0"><?= $totalMotos ?></div>
		</div>
	</div>
	<div class="col-md-2">
		<div class="card h-100 p-3 text-center">
			<div class="fw-semibold">Camiones</div>
			<div class="h2 mb-0"><?= $totalCamiones ?></div>
		</div>
	</div>
</section>

<section class="card p-4 mt-4">
	<h4 class="mb-3">Resumen rapido</h4>
	<p class="mb-2">La flota mezcla objetos de tipo Auto, Moto y Camion en un mismo arreglo para aplicar polimorfismo.</p>
	<a href="pages/flota.php" class="btn btn-primary">Ver flota completa</a>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
