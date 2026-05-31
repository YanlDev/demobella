import { Head, usePage } from '@inertiajs/react';
import { CourseGrid } from '@/components/public/course-grid';
import { PublicFooter } from '@/components/public/public-footer';
import { PublicNavbar } from '@/components/public/public-navbar';
import { useState } from 'react';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';

export default function Courses() {
    const { courses } = usePage<{ courses: any[] }>().props;
    const [search, setSearch] = useState('');
    const [sortBy, setSortBy] = useState('nombre');

    const filteredCourses = courses
        .filter((course) =>
            course.nombre.toLowerCase().includes(search.toLowerCase()) ||
            (course.descripcion && course.descripcion.toLowerCase().includes(search.toLowerCase()))
        )
        .sort((a, b) => {
            if (sortBy === 'precio') {
                return parseFloat(a.precio_base) - parseFloat(b.precio_base);
            }
            if (sortBy === 'duracion') {
                return a.duracion_horas - b.duracion_horas;
            }
            return a.nombre.localeCompare(b.nombre);
        });

    return (
        <>
            <Head>
                <title>Cursos - Bella Barbara Escuela de Belleza</title>
                <meta name="description" content="Explora todos nuestros cursos de estetica, belleza y bienestar. Encuentra el curso perfecto para ti." />
            </Head>

            <div className="min-h-screen flex flex-col bg-black">
                <PublicNavbar />

                <main className="flex-1 pt-20 pb-12">
                    <div className="container mx-auto px-4">
                        <div className="mb-10">
                            <div className="flex items-center gap-3 mb-3">
                                <div className="h-px w-8 bg-gold/50" />
                                <p className="text-xs font-medium uppercase tracking-[0.25em] text-gold-light">Formacion</p>
                            </div>
                            <h1 className="font-heading text-3xl font-semibold tracking-tight text-white">Nuestros Cursos</h1>
                            <p className="text-zinc-400 mt-2 leading-relaxed">
                                Encuentra el curso ideal para iniciar tu carrera en estetica y belleza.
                            </p>
                        </div>

                        <div className="mb-10 flex flex-col gap-4 md:flex-row md:items-end">
                            <div className="flex-1">
                                <Label htmlFor="search" className="sr-only">Buscar</Label>
                                <Input
                                    id="search"
                                    placeholder="Buscar por nombre o descripcion..."
                                    value={search}
                                    onChange={(e) => setSearch(e.target.value)}
                                />
                            </div>
                            <div className="w-full md:w-48">
                                <Label htmlFor="sort" className="sr-only">Ordenar por</Label>
                                <Select value={sortBy} onValueChange={setSortBy}>
                                    <SelectTrigger>
                                        <SelectValue placeholder="Ordenar por" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="nombre">Nombre</SelectItem>
                                        <SelectItem value="precio">Precio</SelectItem>
                                        <SelectItem value="duracion">Duracion</SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>
                        </div>

                        {filteredCourses.length > 0 ? (
                            <>
                                <p className="mb-6 text-xs uppercase tracking-wider text-zinc-500">
                                    Mostrando {filteredCourses.length} curso{filteredCourses.length !== 1 ? 's' : ''}
                                </p>
                                <CourseGrid courses={filteredCourses} />
                            </>
                        ) : (
                            <div className="py-16 text-center bg-white/5 rounded-lg border border-white/10">
                                <p className="text-zinc-400">
                                    No se encontraron cursos que coincidan con tu busqueda.
                                </p>
                            </div>
                        )}
                    </div>
                </main>

                <PublicFooter />
            </div>
        </>
    );
}
