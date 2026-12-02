<?php
// TODO (UT3): Definir el array asociativo multidimensional $usuarios_base
// Debe contener: 'admin' (clave '1234', rol 'admin'), 'usuario' (clave '1234', rol 'cliente') y 'editor' (clave '1234', rol 'cliente')
$usuarios_base = [
    'admin' => ['clave' => '1234', 'rol' => 'admin'],
    'usuario' => ['clave' => '1234', 'rol' => 'cliente'],
    'editor' => ['clave' => '1234', 'rol' => 'cliente'],
];

// TODO (UT3): Definir el array multidimensional $catalogo_base indexado por ID ('P01', 'P02', ...)
// Campos por producto: 'nombre', 'categoria' ('Procesadores', 'Graficas', 'Perifericos'), 'precio' (float), 'stock' (int)
$catalogo_base = [
    'P01' => ['nombre' => 'Intel Core i5', 'categoria' => 'Procesadores', 'precio' => 180.00, 'stock' => 15],
    'P02' => ['nombre' => 'AMD Ryzen 5', 'categoria' => 'Procesadores', 'precio' => 160.00, 'stock' => 10],
    'P03' => ['nombre' => 'NVIDIA RTX 4060', 'categoria' => 'Graficas', 'precio' => 350.00, 'stock' => 8],
    'P04' => ['nombre' => 'AMD Radeon RX 7600', 'categoria' => 'Graficas', 'precio' => 300.00, 'stock' => 6],
    'P05' => ['nombre' => 'Teclado mecanico', 'categoria' => 'Perifericos', 'precio' => 45.00, 'stock' => 20],
    'P06' => ['nombre' => 'Raton inalambrico', 'categoria' => 'Perifericos', 'precio' => 25.00, 'stock' => 25],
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
