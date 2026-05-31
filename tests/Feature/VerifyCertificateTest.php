<?php

use App\Models\Certificate;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('verification page shows valid certificate', function () {
    $certificate = Certificate::factory()->create();

    $response = $this->get("/verificar-certificado/{$certificate->codigo}");

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page
        ->where('certificate.id', $certificate->id)
        ->where('codigo', $certificate->codigo)
    );
});

test('verification page shows not found for invalid code', function () {
    $response = $this->get('/verificar-certificado/INVALIDCODE123');

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page
        ->where('certificate', null)
        ->where('codigo', 'INVALIDCODE123')
    );
});

test('certificate index page requires authentication', function () {
    $response = $this->get('/certificates');

    $response->assertStatus(302);
    $response->assertRedirect('/login');
});

test('certificate create page requires authentication', function () {
    $response = $this->get('/certificates/create');

    $response->assertStatus(302);
    $response->assertRedirect('/login');
});

test('certificate show page requires authentication', function () {
    $certificate = Certificate::factory()->create();

    $response = $this->get("/certificates/{$certificate->id}");

    $response->assertStatus(302);
    $response->assertRedirect('/login');
});

test('certificate download endpoint requires authentication', function () {
    $certificate = Certificate::factory()->create();

    $response = $this->get("/certificates/{$certificate->id}/download");

    $response->assertStatus(302);
    $response->assertRedirect('/login');
});

test('certificate regenerate endpoint requires authentication', function () {
    $certificate = Certificate::factory()->create();

    $response = $this->post("/certificates/{$certificate->id}/regenerate");

    $response->assertStatus(302);
    $response->assertRedirect('/login');
});

test('certificate verify page is publicly accessible', function () {
    $certificate = Certificate::factory()->create();

    $response = $this->get("/verificar-certificado/{$certificate->codigo}");

    $response->assertStatus(200);
});
