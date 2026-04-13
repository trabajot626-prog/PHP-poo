<?php
/**
 * Conducible.php — Interface de la práctica
 *
 * TODO 1: Define la interface Conducible con los métodos:
 *
 *   arrancar(): string
 *     → Devuelve un mensaje de texto describiendo cómo arranca el vehículo.
 *       Ejemplo: "El Auto Ford arranca con llave."
 *
 *   frenar(): string
 *     → Devuelve un mensaje describiendo cómo frena.
 *
 *   calcularCombustible(float $km): float
 *     → Recibe kilómetros y devuelve los litros de combustible necesarios.
 *       Ejemplo: 100 km a 8 L/100km → 8.0 litros
 *
 * RECUERDA: Las interfaces solo declaran la FIRMA, no el cuerpo del método.
 */

interface Conducible
{
	public function arrancar(): string;

	public function frenar(): string;

	public function calcularCombustible(float $km): float;
}
