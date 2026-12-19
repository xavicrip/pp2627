<?php

use App\Models\Boleto;
use App\Models\User;

function createTestBoleto(array $attributes = []): Boleto
{
    return Boleto::create(array_merge([
        'codigo' => 'BOL-001',
        'pasajero' => 'Ana Perez',
        'origen' => 'Loja',
        'destino' => 'Cuenca',
        'fecha_viaje' => '2026-12-20',
        'precio' => 25.50,
        'estado' => 'emitido',
    ], $attributes));
}

test('authenticated users can view boleto pages', function () {
    $user = User::factory()->create();
    $boleto = createTestBoleto();

    $this->actingAs($user);

    $this->get(route('boletos.index'))->assertOk();
    $this->get(route('boletos.create'))->assertOk();
    $this->get(route('boletos.show', $boleto))->assertOk();
    $this->get(route('boletos.edit', $boleto))->assertOk();
});

test('authenticated users can create a boleto', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('boletos.store'), [
        'codigo' => 'BOL-100',
        'pasajero' => 'Carlos Lopez',
        'origen' => 'Loja',
        'destino' => 'Quito',
        'fecha_viaje' => '2026-12-25',
        'precio' => 40.75,
        'estado' => 'emitido',
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('boletos.index'));

    $this->assertDatabaseHas('boletos', [
        'codigo' => 'BOL-100',
        'pasajero' => 'Carlos Lopez',
    ]);
});

test('boleto code must be unique', function () {
    $user = User::factory()->create();
    createTestBoleto();

    $this->actingAs($user)
        ->post(route('boletos.store'), [
            'codigo' => 'BOL-001',
            'pasajero' => 'Carlos Lopez',
            'origen' => 'Loja',
            'destino' => 'Quito',
            'fecha_viaje' => '2026-12-25',
            'precio' => 40.75,
            'estado' => 'emitido',
        ])
        ->assertSessionHasErrors('codigo');
});

test('authenticated users can update and delete a boleto', function () {
    $user = User::factory()->create();
    $boleto = createTestBoleto();

    $this->actingAs($user)
        ->put(route('boletos.update', $boleto), [
            'codigo' => 'BOL-002',
            'pasajero' => 'Ana Actualizada',
            'origen' => 'Loja',
            'destino' => 'Cuenca',
            'fecha_viaje' => '2026-12-21',
            'precio' => 30,
            'estado' => 'usado',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('boletos.index'));

    $boleto->refresh();

    expect($boleto->codigo)->toBe('BOL-002');
    expect($boleto->estado)->toBe('usado');

    $this->actingAs($user)
        ->delete(route('boletos.destroy', $boleto))
        ->assertRedirect(route('boletos.index'));

    $this->assertDatabaseMissing('boletos', ['id' => $boleto->id]);
});

test('unauthenticated users cannot access boleto routes', function () {
    $boleto = createTestBoleto();

    $this->get(route('boletos.index'))->assertRedirect(route('login'));
    $this->get(route('boletos.create'))->assertRedirect(route('login'));
    $this->post(route('boletos.store'), [])->assertRedirect(route('login'));
    $this->get(route('boletos.show', $boleto))->assertRedirect(route('login'));
    $this->get(route('boletos.edit', $boleto))->assertRedirect(route('login'));
    $this->put(route('boletos.update', $boleto), [])->assertRedirect(route('login'));
    $this->delete(route('boletos.destroy', $boleto))->assertRedirect(route('login'));
});
