import { Link } from '@inertiajs/react';
import { Clock, GraduationCap } from 'lucide-react';
import { Card, CardContent, CardFooter, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';

type CourseCardProps = {
    course: {
        id: number;
        slug: string;
        nombre: string;
        descripcion: string;
        duracion_horas: number;
        precio_base: string;
        modules_count?: number;
        groups_count?: number;
    };
};

const COURSE_IMAGES = [
    'https://images.unsplash.com/photo-1487412912498-0447578fcca8?w=600&q=80',
    'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=600&q=80',
    'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?w=600&q=80',
    'https://images.unsplash.com/photo-1512290923902-8a9f81dc236c?w=600&q=80',
    'https://images.unsplash.com/photo-1457972729786-0411a3b2b626?w=600&q=80',
    'https://images.unsplash.com/photo-1616394584738-fc6e612e71b9?w=600&q=80',
];

export function CourseCard({ course }: CourseCardProps) {
    const image = COURSE_IMAGES[course.id % COURSE_IMAGES.length];

    return (
        <Card className="group relative flex flex-col h-full transition-all duration-500 rounded-lg overflow-hidden border-white/10 bg-black">
            {/* Gold shimmer line on hover */}
            <div className="absolute inset-0 z-10 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                <div className="absolute -inset-px rounded-lg overflow-hidden">
                    <div className="absolute -inset-[100%] bg-[conic-gradient(from_0deg_at_50%_50%,transparent_0deg,rgba(201,162,39,0.15)_60deg,transparent_120deg)] animate-[spin_4s_linear_infinite]" />
                </div>
            </div>

            <div className="relative h-48 overflow-hidden bg-zinc-900">
                <img
                    src={image}
                    alt={course.nombre}
                    className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                    loading="lazy"
                />
                <div className="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent" />
                {course.groups_count !== undefined && course.groups_count > 0 && (
                    <Badge className="absolute top-3 right-3 bg-gold/20 text-gold-light border-gold/30 text-[10px] uppercase tracking-wider backdrop-blur">
                        {course.groups_count} grupos activos
                    </Badge>
                )}
            </div>
            <CardHeader className="relative z-20 pb-2">
                <CardTitle className="line-clamp-2 text-lg font-heading text-white group-hover:text-gold-light transition-colors">
                    {course.nombre}
                </CardTitle>
            </CardHeader>
            <CardContent className="relative z-20 flex-1 pb-4">
                <p className="text-sm text-zinc-400 line-clamp-3 mb-4 leading-relaxed">
                    {course.descripcion || 'Curso especializado en estetica y cosmetria.'}
                </p>
                <div className="flex items-center gap-4 text-sm text-zinc-500">
                    <div className="flex items-center gap-1.5">
                        <Clock className="h-4 w-4 text-gold" />
                        <span>{course.duracion_horas} horas</span>
                    </div>
                    {course.modules_count !== undefined && (
                        <div className="flex items-center gap-1.5">
                            <GraduationCap className="h-4 w-4 text-gold" />
                            <span>{course.modules_count} modulos</span>
                        </div>
                    )}
                </div>
            </CardContent>
            <CardFooter className="relative z-20 flex flex-col items-stretch gap-4 pt-0">
                <div className="flex items-center justify-between">
                    <span className="text-2xl font-bold text-white">
                        S/ {parseFloat(course.precio_base).toFixed(2)}
                    </span>
                </div>
                <Button asChild className="w-full bg-gold hover:bg-gold-dark text-black font-medium">
                    <Link href={`/cursos/${course.slug}`}>
                        Ver Detalles
                    </Link>
                </Button>
            </CardFooter>
        </Card>
    );
}
