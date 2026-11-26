<?php

/**
 * Calcula la recompensa total de un array de misiones.
 * @param array $listaMisiones Array de misiones (cada una con clave 'recompensa').
 * @return int Suma total de recompensas.
 */
function calcularRecompensaTotal(array $listaMisiones): int {
    $total = 0;
    foreach ($listaMisiones as $mision) {
        $total += $mision['recompensa'];
    }
    return $total;
}

/**
 * Filtra misiones por dificultad.
 * @param array $listaMisiones Array completo de misiones.
 * @param string $dificultad Dificultad a filtrar ('Fácil', 'Media', 'Difícil').
 * @return array Subarray con las misiones que coinciden.
 */
function filtrarPorDificultad(array $listaMisiones, string $dificultad): array {
    $resultado = [];
    foreach ($listaMisiones as $mision) {
        if ($mision['dificultad'] === $dificultad) {
            $resultado[] = $mision;
        }
    }
    return $resultado;
}

/**
 * Genera un saludo personalizado para el agente.
 * @param string $nombre Nombre del personaje.
 * @return string Mensaje de bienvenida.
 */
function saludarAgente(string $nombre): string {
    return "Agente <strong>" . htmlspecialchars($nombre) . "</strong>, bienvenido a " . CIUDAD . ".";
}

/**
 * He añadido esto:
 */

/**
 * Genera una cadena de estrellas según la dificultad.
 * @param string $dificultad 'Fácil' (1), 'Media' (2) o 'Difícil' (3).
 * @return string Cadena con los emojis de estrella.
 */
function generarEstrellas(string $dificultad): string {
    $estrellas = 1;
    if ($dificultad === 'Media') $estrellas = 2;
    if ($dificultad === 'Difícil') $estrellas = 3;

    $cadena = '';
    for ($i = 0; $i < $estrellas; $i++) {
        $cadena .= '⭐';
    }
    return $cadena;
}

/**
 * He añadido esto:
 */

/**
 * Devuelve la misión con mayor recompensa.
 * @param array $listaMisiones Array de misiones.
 * @return array|null La misión más cara, o null si la lista está vacía.
 */
function obtenerMisionMasCara(array $listaMisiones): ?array {
    $masCara = null;
    foreach ($listaMisiones as $mision) {
        if ($masCara === null || $mision['recompensa'] > $masCara['recompensa']) {
            $masCara = $mision;
        }
    }
    return $masCara;
}

/**
 * He añadido esto:
 */

/**
 * Ordena las misiones por recompensa, de mayor a menor.
 * @param array $listaMisiones Array de misiones.
 * @return array Nuevo array ordenado.
 */
function ordenarPorRecompensa(array $listaMisiones): array {
    usort($listaMisiones, function (array $a, array $b): int {
        return $b['recompensa'] <=> $a['recompensa'];
    });
    return $listaMisiones;
}
?>