<?php

use Livewire\Livewire;

test('renders the counter page with its initial count', function () {
    $response = $this->get('/counter');

    $response->assertOk()
        ->assertSee('0')
        ->assertSee('−1')
        ->assertSee('Reset')
        ->assertSee('Stapgrootte');
});

test('changes the counter by the selected step and never goes below zero', function () {
    Livewire::test('pages::counter')
        ->set('step', 5)
        ->call('increment')
        ->assertSet('count', 5)
        ->call('decrement')
        ->assertSet('count', 0)
        ->call('decrement')
        ->assertSet('count', 0);
});

test('resets the counter without changing the selected step', function () {
    Livewire::test('pages::counter')
        ->set('count', 15)
        ->set('step', 5)
        ->call('resetCount')
        ->assertSet('count', 0)
        ->assertSet('step', 5);
});
