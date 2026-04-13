<?php
/**
 * Vehiculo.php — Clase ABSTRACTA base (práctica)
 *
 * TODO 2: Crea la clase abstracta Vehiculo que implemente Conducible.
 *
 *   Propiedades protegidas (usa constructor promotion de PHP 8):
 *     - $marca  (string)
 *     - $modelo (string)
 *     - $anio   (int)
 *     - $precio (float)
 *
 *   Propiedad estática privada:
 *     - $contadorVehiculos (int = 0), que se incrementa en cada construcción.
 *
 * TODO 3: Define los métodos ABSTRACTOS (las clases hijas los implementarán):
 *     - getTipo(): string      → "Auto", "Moto", "Camión"
 *     - getIcono(): string     → clase CSS del ícono (ej: "fas fa-car")
 *     - getColor(): string     → color en HEX para el borde visual
 *     - consumoPor100km(): float → litros necesarios por cada 100 km
 *
 * TODO 4: Implementa calcularCombustible() usando consumoPor100km():
 *     calcularCombustible($km) → ($km / 100) * consumoPor100km()
 *
 * TODO 5: Implementa los getters públicos:
 *     getMarca(), getModelo(), getAnio(), getPrecio()
 *     y también getPrecioFormateado() → "$" . number_format($precio, 0, ',', '.')
 *
 * TODO 6: Implementa el método estático getContador(): int
 *
 * TODO 7: Implementa el magic method __toString():
 *     Ejemplo: "[Auto] Ford Mustang 2023"
 */

abstract class Vehiculo implements Conducible
{
	private static int $contadorVehiculos = 0;

	public function __construct(
		protected string $marca,
		protected string $modelo,
		protected int $anio,
		protected float $precio
	) {
		self::$contadorVehiculos++;
	}

	abstract public function getTipo(): string;

	abstract public function getIcono(): string;

	abstract public function getColor(): string;

	abstract public function consumoPor100km(): float;

	public function calcularCombustible(float $km): float
	{
		return round(($km / 100) * $this->consumoPor100km(), 2);
	}

	public function getMarca(): string
	{
		return $this->marca;
	}

	public function getModelo(): string
	{
		return $this->modelo;
	}

	public function getAnio(): int
	{
		return $this->anio;
	}

	public function getPrecio(): float
	{
		return $this->precio;
	}

	public function getPrecioFormateado(): string
	{
		return '$' . number_format($this->precio, 0, ',', '.');
	}

	public static function getContador(): int
	{
		return self::$contadorVehiculos;
	}

	public function __toString(): string
	{
		return sprintf('[%s] %s %s %d', $this->getTipo(), $this->marca, $this->modelo, $this->anio);
	}
}
