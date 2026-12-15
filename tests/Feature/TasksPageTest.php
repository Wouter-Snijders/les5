<?php

test('renders the tasks page without template syntax errors', function () {
    $response = $this->get('/tasks');

    $response->assertOk()
        ->assertSee('Toevoegen');
});
