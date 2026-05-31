<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\Module;
use App\Models\Payment;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->createRoles();
        $this->createAdminUser();
        $this->createCoursesWithModules();
        $this->createTeachers();
        $this->createGroups();
        $this->createStudentsAndEnrollments();
    }

    private function createRoles(): void
    {
        Role::create(['name' => 'admin', 'guard_name' => 'web']);
        Role::create(['name' => 'docente', 'guard_name' => 'web']);
        Role::create(['name' => 'recepcionista', 'guard_name' => 'web']);
    }

    private function createAdminUser(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Academia',
            'email' => 'admin@academia.com',
            'password' => Hash::make('password'),
        ]);
        $admin->assignRole('admin');

        $receptionist = User::factory()->create([
            'name' => 'Recepcionista',
            'email' => 'recepcion@academia.com',
            'password' => Hash::make('password'),
        ]);
        $receptionist->assignRole('recepcionista');
    }

    private function createCoursesWithModules(): void
    {
        $cursos = [
            'Barbería Profesional' => ['Corte Básico', 'Fade Clásico', 'Degradado Completo', 'Barba Diseño', 'Acabados y Estilo'],
            'Colorimetría Avanzada' => ['Color Base', 'Decoloración', 'Mechas', 'Baño de Color', 'Corrección de Color'],
            'Uñas Acrílicas y Gel' => ['Uñas Base', 'French Manicure', 'Acrílico Completo', 'Nail Art', 'Retoque y Mantenimiento'],
            'Maquillaje Social' => ['Maquillaje Día', 'Maquillaje Noche', 'Maquillaje Novia', 'Corrección Facial', 'Colorimetria'],
            'Peluquería Integral' => ['Corte Mujer', 'Corte Hombre', 'Peinados', 'Tratamientos Capilares', 'Secado y Brushing'],
        ];

        foreach ($cursos as $nombre => $modulos) {
            $curso = Course::factory()->create([
                'nombre' => $nombre,
                'slug' => Str::slug($nombre),
                'duracion_horas' => fake()->randomElement([20, 30, 40, 60]),
                'precio_base' => fake()->randomElement([500, 800, 1000, 1500]),
                'descripcion' => "Curso profesional de {$nombre} con certificación.",
                'visible_en_web' => true,
            ]);

            foreach ($modulos as $orden => $nombreModulo) {
                Module::factory()->create([
                    'curso_id' => $curso->id,
                    'nombre' => $nombreModulo,
                    'orden' => $orden + 1,
                ]);
            }
        }
    }

    private function createTeachers(): void
    {
        $teachersData = [
            ['especialidad' => 'Barbería', 'name' => 'Carlos Mendoza'],
            ['especialidad' => 'Colorimetría', 'name' => 'María García'],
            ['especialidad' => 'Uñas Acrílicas', 'name' => 'Laura Rodríguez'],
        ];

        foreach ($teachersData as $data) {
            $user = User::factory()->create([
                'name' => $data['name'],
                'email' => strtolower(str_replace(' ', '.', $data['name'])).'@academia.com',
                'password' => Hash::make('password'),
            ]);
            $teacher = Teacher::factory()->create([
                'user_id' => $user->id,
                'especialidad' => $data['especialidad'],
                'bio' => "Profesional con experiencia en {$data['especialidad']}.",
            ]);
            $user->assignRole('docente');
        }
    }

    private function createGroups(): void
    {
        $courses = Course::all();
        $teachers = Teacher::all();

        $gruposData = [
            ['nombre' => 'Barbería - Marzo 2026 - Mañana', 'curso' => 'Barbería Profesional'],
            ['nombre' => 'Colorimetría - Abril 2026 - Noche', 'curso' => 'Colorimetría Avanzada'],
            ['nombre' => 'Uñas - Mayo 2026 - Sabado', 'curso' => 'Uñas Acrílicas y Gel'],
        ];

        foreach ($gruposData as $index => $data) {
            $curso = $courses->firstWhere('nombre', $data['curso']);
            $teacher = $teachers->random();

            Group::factory()->create([
                'curso_id' => $curso->id,
                'docente_id' => $teacher->id,
                'codigo' => strtoupper(Str::slug($data['nombre'], '-')),
                'aula' => 'Aula '.($index + 1),
                'cupos' => 15,
                'horario' => $index === 0 ? 'Lun-Mié 09:00-12:00' : ($index === 1 ? 'Lun-Mié 18:00-21:00' : 'Sáb 09:00-14:00'),
                'fecha_inicio' => now()->addDays($index * 30),
                'fecha_fin' => now()->addDays(90 + ($index * 30)),
                'sesiones_previstas' => 12,
            ]);
        }
    }

    private function createStudentsAndEnrollments(): void
    {
        $groups = Group::all();
        $totalStudents = 15;

        for ($i = 0; $i < $totalStudents; $i++) {
            $student = Student::factory()->create([
                'dni' => fake()->unique()->numerify('########'),
                'nombres' => fake()->firstName(),
                'apellidos' => fake()->lastName(),
            ]);

            $group = $groups->random();
            $precioAcordado = $group->course->precio_base;

            $enrollment = Enrollment::factory()->create([
                'estudiante_id' => $student->id,
                'grupo_id' => $group->id,
                'precio_acordado' => $precioAcordado,
                'fecha_inscripcion' => now()->subDays(rand(1, 30)),
            ]);

            $paid = fake()->randomFloat(2, 100, $precioAcordado);
            Payment::factory()->create([
                'matricula_id' => $enrollment->id,
                'monto' => $paid,
                'fecha' => now()->subDays(rand(1, 20)),
                'registrado_por' => User::where('email', 'admin@academia.com')->first()->id,
            ]);
        }
    }
}
