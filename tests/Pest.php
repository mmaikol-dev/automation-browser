<?php

use Tests\DuskTestCase;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Browser (Laravel Dusk)
|--------------------------------------------------------------------------
|
| Use DuskTestCase for browser tests, but ensure Pest does NOT try
| to run DuskTestCase itself as a test case.
|
*/

pest()
    ->extend(DuskTestCase::class)
    ->in('Browser');

/*
|--------------------------------------------------------------------------
| Feature Tests
|--------------------------------------------------------------------------
|
| Default Laravel feature tests.
|
*/

pest()
    ->extend(TestCase::class)
    // ->use(Illuminate\Foundation\Testing\RefreshDatabase::class)
    ->in('Feature');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Helper Functions
|--------------------------------------------------------------------------
*/

function something()
{
    // ..
}
