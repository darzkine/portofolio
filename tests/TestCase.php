<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        // PHP 8.6 menandai ArraySessionHandler bawaan Laravel sebagai deprecated saat dimuat.
        // Muat kelasnya sebelum handler error Laravel terpasang supaya tes pertama tidak gagal.
        @class_exists(\Illuminate\Session\ArraySessionHandler::class);

        parent::setUp();
    }
}
