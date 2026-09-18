<?php

test('it renders custom 404 page for non-existent url', function () {
    $response = $this->get('/non-existent-page-url-xyz');

    $response->assertStatus(404);
    $response->assertSee('Page Not Found', false);
    $response->assertSee('Lost Your Way', false);
});
