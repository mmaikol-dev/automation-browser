<?php

use Laravel\Dusk\Browser;

test('visit instagram homepage', function () {
    $this->browse(function (Browser $browser) {
        $browser->visit('https://www.instagram.com/')
            ->assertSee('Instagram');
    });
});
