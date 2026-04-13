<?php
/**
 * Camion.php — Clase concreta (práctica)
 *
 * TODO 16: Crea la clase Camion que extienda Vehiculo.
 *
 *   Propiedades propias:
 *     - $capacidadTon (float) — capacidad de carga en toneladas
 *     - $ejes (int)           — número de ejes (ej: 2, 3, 5)
 *
 *   Constructor:
 *     - Recibe: string $marca, string $modelo, int $anio, float $precio,
 *               float $capacidadTon = 5.0, int $ejes = 2
 *
 * TODO 17: Implementa los métodos abstractos:
 *     - getTipo():         return 'Camión'
 *     - getIcono():        return 'fas fa-truck'
 *     - getColor():        return '#e74c3c'  (rojo)
 *     - consumoPor100km(): return 28.0       (los camiones gastan mucho)
 *
 * TODO 18: Implementa los métodos del contrato:
 *     - arrancar(): "El Camión {$this->marca} arranca con sistema de aire comprimido."
 *     - frenar():   "El Camión {$this->marca} frena con frenos neumáticos de {$this->ejes} ejes."
 *
 * TODO 19: Getters:
 *     - getCapacidadTon(): float
 *     - getEjes(): int
 */

class Camion extends Vehiculo
{
	public function __construct(
		string $marca,
		string $modelo,
		int $anio,
		float $precio,
		private float $capacidadTon = 5.0,
		private int $ejes = 2
	) {
		parent::__construct($marca, $modelo, $anio, $precio);
	}

	public function getTipo(): string
	{
		return 'Camion';
	}

	public function getIcono(): string
	{
		return 'fas fa-truck';
	}

	public function getColor(): string
	{
		return '#e74c3c';
	}

	public function consumoPor100km(): float
	{
		return 28.0;
	}

	public function arrancar(): string
	{
		return "El Camion {$this->marca} arranca con sistema de aire comprimido.";
	}

	public function frenar(): string
	{
		return "El Camion {$this->marca} frena con frenos neumaticos de {$this->ejes} ejes.";
	}

	public function getCapacidadTon(): float
	{
		return $this->capacidadTon;
	}

	public function getEjes(): int
	{
		return $this->ejes;
	}
}
