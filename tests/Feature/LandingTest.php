<?php

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('landing page is accessible without authentication', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

test('landing page shows featured courses when available', function () {
    Course::factory()->create([
        'visible_en_web' => true,
        'estado' => 'activo',
        'nombre' => 'Curso de Estética',
    ]);

    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page
        ->where('featuredCourses', fn ($courses) => count($courses) >= 1)
    );
});

test('landing page does not show hidden courses', function () {
    Course::factory()->create([
        'visible_en_web' => false,
        'estado' => 'activo',
        'nombre' => 'Curso Oculto',
    ]);

    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page
        ->where('featuredCourses', [])
    );
});

test('landing page does not show inactive courses', function () {
    Course::factory()->create([
        'visible_en_web' => true,
        'estado' => 'inactivo',
        'nombre' => 'Curso Inactivo',
    ]);

    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page
        ->where('featuredCourses', [])
    );
});
