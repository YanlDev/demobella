<?php

use App\Models\Certificate;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('certificate verification page is publicly accessible', function () {
    $certificate = Certificate::factory()->create();

    $response = $this->get("/verificar-certificado/{$certificate->codigo}");

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page
        ->where('certificate.id', $certificate->id)
        ->where('codigo', $certificate->codigo)
    );
});

test('certificate verification page shows not found for invalid code', function () {
    $response = $this->get('/verificar-certificado/INVALIDCODE999');

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page
        ->where('certificate', null)
        ->where('codigo', 'INVALIDCODE999')
    );
});

test('verification page shows certificate details when valid', function () {
    $certificate = Certificate::factory()->create();

    $response = $this->get("/verificar-certificado/{$certificate->codigo}");

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page
        ->where('certificate.codigo', $certificate->codigo)
        ->where('certificate.tipo', $certificate->tipo->value)
    );
});
