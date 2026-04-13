<?php
/**
 * Moto.php — Clase concreta (práctica)
 *
 * TODO 12: Crea la clase Moto que extienda Vehiculo.
 *
 *   Propiedad propia:
 *     - $cilindrada (int) — cc del motor (ej: 150, 600, 1000)
 *
 *   Constructor:
 *     - Recibe: string $marca, string $modelo, int $anio, float $precio, int $cilindrada = 150
 *     - Llama parent::__construct() + asigna $cilindrada
 *
 * TODO 13: Implementa los métodos abstractos:
 *     - getTipo():         return 'Moto'
 *     - getIcono():        return 'fas fa-motorcycle'
 *     - getColor():        return '#f59e0b'  (ámbar)
 *     - consumoPor100km(): return 4.0        (las motos gastan menos)
 *
 * TODO 14: Implementa los métodos del contrato:
 *     - arrancar(): "La Moto {$this->marca} arranca con patada o botón."
 *     - frenar():   "La Moto {$this->marca} frena con frenos de tambor/disco."
 *
 * TODO 15: Getter:
 *     - getCilindrada(): int
 */

class Moto extends Vehiculo
{
	public function __construct(
		string $marca,
		string $modelo,
		int $anio,
		float $precio,
		private int $cilindrada = 150
	) {
		parent::__construct($marca, $modelo, $anio, $precio);
	}

	public function getTipo(): string
	{
		return 'Moto';
	}

	public function getIcono(): string
	{
		return 'fas fa-motorcycle';
	}

	public function getColor(): string
	{
		return '#f59e0b';
	}

	public function consumoPor100km(): float
	{
		return 4.0;
	}

	public function arrancar(): string
	{
		return "La Moto {$this->marca} arranca con patada o boton.";
	}

	public function frenar(): string
	{
		return "La Moto {$this->marca} frena con frenos de tambor/disco.";
	}

	public function getCilindrada(): int
	{
		return $this->cilindrada;
	}
}
