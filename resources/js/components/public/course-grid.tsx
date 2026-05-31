import { CourseCard } from './course-card';

type Course = {
    id: number;
    slug: string;
    nombre: string;
    descripcion: string;
    duracion_horas: number;
    precio_base: string;
    modules_count?: number;
    groups_count?: number;
};

type CourseGridProps = {
    courses: Course[];
};

export function CourseGrid({ courses }: CourseGridProps) {
    if (courses.length === 0) {
        return (
            <div className="py-12 text-center">
                <p className="text-muted-foreground">
                    No hay cursos disponibles en este momento.
                </p>
            </div>
        );
    }

    return (
        <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            {courses.map((course) => (
                <CourseCard key={course.id} course={course} />
            ))}
        </div>
    );
}