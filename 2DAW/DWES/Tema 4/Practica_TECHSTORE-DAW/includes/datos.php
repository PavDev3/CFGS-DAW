<?php
// TODO (UT3): Definir el array asociativo multidimensional $usuarios_base
// Debe contener: 'admin' (clave '1234', rol 'admin'), 'usuario' (clave '1234', rol 'cliente') y 'editor' (clave '1234', rol 'cliente')
$usuarios_base = [
    // Completar aquí...
];

// TODO (UT3): Definir el array multidimensional $catalogo_base indexado por ID ('P01', 'P02', ...)
// Campos por producto: 'nombre', 'categoria' ('Procesadores', 'Graficas', 'Perifericos'), 'precio' (float), 'stock' (int)
$catalogo_base = [
    // Completar aquí...
];

// TODO (UT3/UT4): Definir array asociativo $textos para soporte multi-idioma ('es' y 'en')
$textos = [
    'es' => [
        'bienvenida' => 'Bienvenido/a',
        'catalogo' => 'Catálogo',
        'carrito' => 'Carrito',
        'admin' => 'Panel Admin',
        'salir' => 'Cerrar sesión',
        'visitas' => 'Visitas a la tienda'
    ],
    'en' => [
        'bienvenida' => 'Welcome',
        'catalogo' => 'Catalog',
        'carrito' => 'Cart',
        'admin' => 'Admin Panel',
        'salir' => 'Logout',
        'visitas' => 'Store visits'
    ]
];