<?php
// Array asociativo de misiones
$misiones = [
    [
        'id' => 1,
        'nombre' => 'Atraco a Fleeca',
        'dificultad' => 'Fácil',
        'recompensa' => 50000,
        'protagonista' => 'Franklin',
        'descripcion' => 'Asalta una sucursal bancaria en el centro.'
    ],
    [
        'id' => 2,
        'nombre' => 'Persecución en el Aeropuerto',
        'dificultad' => 'Media',
        'recompensa' => 120000,
        'protagonista' => 'Trevor',
        'descripcion' => 'Escapa de la policía por las pistas del aeropuerto.'
    ],
    [
        'id' => 3,
        'nombre' => 'Golpe a la joyería',
        'dificultad' => 'Difícil',
        'recompensa' => 350000,
        'protagonista' => 'Michael',
        'descripcion' => 'El clásico golpe a la joyería de Vinewood.'
    ],
    [
        'id' => 4,
        'nombre' => 'Carrera clandestina',
        'dificultad' => 'Media',
        'recompensa' => 80000,
        'protagonista' => 'Franklin',
        'descripcion' => 'Compite en las calles de Los Santos.'
    ],
    [
        'id' => 5,
        'nombre' => 'Asalto al tren',
        'dificultad' => 'Difícil',
        'recompensa' => 500000,
        'protagonista' => 'Trevor',
        'descripcion' => 'Intercepta un tren de carga en el desierto.'
    ]
];

// Array asociativo de personajes disponibles
//He añadido el nuevo personaje de Lucia
$personajes = [
    'Michael' => 'Michael De Santa',
    'Franklin' => 'Franklin Clinton',
    'Trevor' => 'Trevor Philips',
    'Lucia' => 'Lucia Caminos'
];

// Array indexado de dificultades
$dificultades = ['Fácil', 'Media', 'Difícil'];
?>