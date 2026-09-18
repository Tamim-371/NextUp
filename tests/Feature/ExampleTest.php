<?php

it('returns the api root', function () {
    $this->getJson('/')
        ->assertOk()
        ->assertJsonPath('message', 'Barber booking API. Use /api routes.');
});
