<?php
/**
 * Auto.php — Clase concreta (práctica)
 *
 * TODO 8: Crea la clase Auto que extienda Vehiculo.
 *
 *   Propiedad propia:
 *     - $puertas (int) — número de puertas (por defecto: 4)
 *
 *   Constructor:
 *     - Recibe: string $marca, string $modelo, int $anio, float $precio, int $puertas = 4
 *     - Llama a parent::__construct() con los primeros 4 parámetros
 *     - Asigna $this->puertas = $puertas
 *
 * TODO 9: Implementa los métodos abstractos:
 *     - getTipo():         return 'Auto'
 *     - getIcono():        return 'fas fa-car'
 *     - getColor():        return '#3b82f6'  (azul)
 *     - consumoPor100km(): return 8.5        (litros)
 *
 * TODO 10: Implementa los métodos del contrato Conducible:
 *     - arrancar(): "El Auto {$this->marca} {$this->modelo} arranca con la llave."
 *     - frenar():   "El Auto {$this->marca} frena con discos de freno."
 *
 * TODO 11: Getter propio:
 *     - getPuertas(): int
 */

class Auto extends Vehiculo
{
	public function __construct(
		string $marca,
		string $modelo,
		int $anio,
		float $precio,
		private int $puertas = 4
	) {
		parent::__construct($marca, $modelo, $anio, $precio);
	}

	public function getTipo(): string
	{
		return 'Auto';
	}

	public function getIcono(): string
	{
		return 'fas fa-car';
	}

	public function getColor(): string
	{
		return '#3b82f6';
	}

	public function consumoPor100km(): float
	{
		return 8.5;
	}

	public function arrancar(): string
	{
		return "El Auto {$this->marca} {$this->modelo} arranca con la llave.";
	}

	public function frenar(): string
	{
		return "El Auto {$this->marca} frena con discos de freno.";
	}

	public function getPuertas(): int
	{
		return $this->puertas;
	}
}
