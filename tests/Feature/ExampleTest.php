<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Halaman utama langsung membuka halaman masuk (pelanggan / kasir / admin).
     */
    public function test_halaman_utama_diarahkan_ke_halaman_masuk(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_halaman_masuk_bisa_dibuka(): void
    {
        $this->get('/login')->assertOk();
    }
}
