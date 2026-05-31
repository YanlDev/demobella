<?php

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('courses catalog page is accessible without authentication', function () {
    $response = $this->get('/cursos');

    $response->assertStatus(200);
});

test('courses catalog shows only visible and active courses', function () {
    Course::factory()->create([
        'visible_en_web' => true,
        'estado' => 'activo',
        'nombre' => 'Curso Visible',
    ]);

    Course::factory()->create([
        'visible_en_web' => false,
        'estado' => 'activo',
        'nombre' => 'Curso Oculto',
    ]);

    Course::factory()->create([
        'visible_en_web' => true,
        'estado' => 'inactivo',
        'nombre' => 'Curso Inactivo',
    ]);

    $response = $this->get('/cursos');

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page
        ->where('courses', fn ($courses) => count($courses) === 1 && $courses[0]['nombre'] === 'Curso Visible')
    );
});

test('course detail page shows course information', function () {
    $course = Course::factory()->create([
        'visible_en_web' => true,
        'estado' => 'activo',
        'nombre' => 'Curso de Belleza',
        'descripcion' => 'Aprende técnicas de belleza',
        'duracion_horas' => 40,
        'precio_base' => 1500.00,
    ]);

    $response = $this->get("/cursos/{$course->slug}");

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page
        ->where('course.nombre', 'Curso de Belleza')
        ->where('course.descripcion', 'Aprende técnicas de belleza')
    );
});

test('course detail page returns 404 for hidden course', function () {
    $course = Course::factory()->create([
        'visible_en_web' => false,
        'slug' => 'curso-oculto',
    ]);

    $response = $this->get("/cursos/{$course->slug}");

    $response->assertStatus(404);
});

test('courses are sorted alphabetically by default', function () {
    Course::factory()->create(['visible_en_web' => true, 'estado' => 'activo', 'nombre' => 'Zapato']);
    Course::factory()->create(['visible_en_web' => true, 'estado' => 'activo', 'nombre' => 'Amor']);
    Course::factory()->create(['visible_en_web' => true, 'estado' => 'activo', 'nombre' => 'Casa']);

    $response = $this->get('/cursos');

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page
        ->where('courses.0.nombre', 'Amor')
        ->where('courses.1.nombre', 'Casa')
        ->where('courses.2.nombre', 'Zapato')
    );
});
