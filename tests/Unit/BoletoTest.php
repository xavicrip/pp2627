<?php

use App\Models\Boleto;

test('casts boleto travel date and price attributes', function () {
    $boleto = new Boleto([
        'codigo' => 'ABC123',
        'pasajero' => 'John Doe',
        'origen' => 'City A',
        'destino' => 'City B',
        'fecha_viaje' => '2026-12-20',
        'precio' => 25.5,
        'estado' => 'emitido',
    ]);

    expect($boleto->codigo)->toBe('ABC123');
    expect($boleto->pasajero)->toBe('John Doe');
    expect($boleto->origen)->toBe('City A');
    expect($boleto->destino)->toBe('City B');
    expect($boleto->fecha_viaje->format('Y-m-d'))->toBe('2026-12-20');
    expect($boleto->precio)->toBe('25.50');
    expect($boleto->estado)->toBe('emitido');
});
