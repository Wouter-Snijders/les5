<?php

test('renders the counter page with its initial count', function () {
    $response = $this->get('/counter');

    $response->assertOk()
        ->assertSee('0');
});
