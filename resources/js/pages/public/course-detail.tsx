import { Head, usePage, Link } from '@inertiajs/react';
import { ArrowLeft, Clock, GraduationCap, Users } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { PublicFooter } from '@/components/public/public-footer';
import { PublicNavbar } from '@/components/public/public-navbar';

export default function CourseDetail() {
    const { course } = usePage<{ course: any }>().props;

    return (
        <>
            <Head>
                <title>{course.nombre} - Bella Barbara Escuela de Belleza</title>
                <meta name="description" content={course.descripcion || `Curso de ${course.nombre}`} />
                <meta property="og:title" content={`${course.nombre} - Bella Barbara Escuela de Belleza`} />
            </Head>

            <div className="min-h-screen flex flex-col bg-black">
                <PublicNavbar />

                <main className="flex-1 pt-20 pb-8">
                    <div className="container mx-auto px-4">
                        <div className="mb-6">
                            <Button variant="ghost" size="sm" asChild className="uppercase tracking-wider text-xs text-zinc-400 hover:text-white hover:bg-white/5">
                                <Link href="/cursos">
                                    <ArrowLeft className="mr-2 h-4 w-4" />
                                    Volver a Cursos
                                </Link>
                            </Button>
                        </div>

                        <div className="grid gap-8 lg:grid-cols-3">
                            <div className="lg:col-span-2 space-y-6">
                                <div>
                                    <div className="flex items-center gap-3 mb-3">
                                        <div className="h-px w-8 bg-gold/50" />
                                        <p className="text-xs font-medium uppercase tracking-[0.25em] text-gold-light">Curso</p>
                                    </div>
                                    <h1 className="font-heading text-3xl font-semibold tracking-tight text-white mb-4">
                                        {course.nombre}
                                    </h1>
                                    <p className="text-zinc-400 leading-relaxed">
                                        {course.descripcion || 'Curso especializado en estetica y belleza.'}
                                    </p>
                                </div>

                                <Card className="rounded-lg border-white/10 bg-zinc-950">
                                    <CardHeader>
                                        <CardTitle className="font-heading text-lg text-white">Informacion del Curso</CardTitle>
                                    </CardHeader>
                                    <CardContent className="grid gap-4 sm:grid-cols-2">
                                        <div className="flex items-center gap-3">
                                            <Clock className="h-5 w-5 text-gold-light" />
                                            <div>
                                                <p className="text-xs uppercase tracking-wider text-zinc-500">Duracion</p>
                                                <p className="font-medium text-white">{course.duracion_horas} horas</p>
                                            </div>
                                        </div>
                                        <div className="flex items-center gap-3">
                                            <GraduationCap className="h-5 w-5 text-gold-light" />
                                            <div>
                                                <p className="text-xs uppercase tracking-wider text-zinc-500">Modulos</p>
                                                <p className="font-medium text-white">{course.modules?.length || 0} modulos</p>
                                            </div>
                                        </div>
                                    </CardContent>
                                </Card>

                                {course.modules && course.modules.length > 0 && (
                                    <Card className="rounded-lg border-white/10 bg-zinc-950">
                                        <CardHeader>
                                            <CardTitle className="font-heading text-lg text-white">Contenido del Curso</CardTitle>
                                        </CardHeader>
                                        <CardContent>
                                            <div className="space-y-4">
                                                {course.modules.map((module: any, index: number) => (
                                                    <div key={module.id} className="flex gap-4">
                                                        <div className="flex h-8 w-8 items-center justify-center bg-gold/20 text-gold-light font-medium text-sm">
                                                            {index + 1}
                                                        </div>
                                                        <div>
                                                            <p className="font-medium text-white">{module.nombre}</p>
                                                            {module.descripcion && (
                                                                <p className="text-sm text-zinc-400 leading-relaxed">
                                                                    {module.descripcion}
                                                                </p>
                                                            )}
                                                        </div>
                                                    </div>
                                                ))}
                                            </div>
                                        </CardContent>
                                    </Card>
                                )}

                                {course.groups && course.groups.length > 0 && (
                                    <Card className="rounded-lg border-white/10 bg-zinc-950">
                                        <CardHeader>
                                            <CardTitle className="font-heading text-lg text-white">Grupos Disponibles</CardTitle>
                                        </CardHeader>
                                        <CardContent>
                                            <div className="space-y-4">
                                                {course.groups.map((group: any) => (
                                                    <div key={group.id} className="flex items-center justify-between pb-4 last:pb-0 last:border-0 border-b border-white/10">
                                                        <div>
                                                            <p className="font-medium text-white">{group.codigo}</p>
                                                            <p className="text-sm text-zinc-400">
                                                                {group.horario} | {group.teacher ? group.teacher.nombres : 'Por asignar'}
                                                            </p>
                                                        </div>
                                                        <div className="flex items-center gap-2">
                                                            <Users className="h-4 w-4 text-zinc-500" />
                                                            <span className="text-sm text-zinc-400">
                                                                {group.alumnos_count || 0}/{group.cupos}
                                                            </span>
                                                        </div>
                                                    </div>
                                                ))}
                                            </div>
                                        </CardContent>
                                    </Card>
                                )}
                            </div>

                            <div className="lg:col-span-1">
                                <Card className="sticky top-24 rounded-lg border-white/10 bg-zinc-950">
                                    <CardContent className="pt-6">
                                        <div className="text-center mb-6">
                                            <p className="text-xs uppercase tracking-wider text-zinc-500 mb-1">Precio del curso</p>
                                            <p className="font-heading text-4xl font-semibold text-gold-light">
                                                S/ {parseFloat(course.precio_base).toFixed(2)}
                                            </p>
                                        </div>

                                        <div className="space-y-3 mb-6">
                                            <div className="flex items-center gap-2 text-sm text-zinc-300">
                                                <Clock className="h-4 w-4 text-gold-light" />
                                                <span>{course.duracion_horas} horas de formacion</span>
                                            </div>
                                            <div className="flex items-center gap-2 text-sm text-zinc-300">
                                                <GraduationCap className="h-4 w-4 text-gold-light" />
                                                <span>Certificado incluido</span>
                                            </div>
                                            <div className="flex items-center gap-2 text-sm text-zinc-300">
                                                <Users className="h-4 w-4 text-gold-light" />
                                                <span>Grupos reducidos</span>
                                            </div>
                                        </div>

                                        <Button className="w-full uppercase tracking-wider text-xs bg-gold hover:bg-gold-dark text-black font-medium" size="lg" asChild>
                                            <a href="/register">Inscribirme Ahora</a>
                                        </Button>

                                        <p className="text-center text-xs text-zinc-500 mt-4 leading-relaxed">
                                            Tienes preguntas? Contactanos al 914 331 708
                                        </p>
                                    </CardContent>
                                </Card>
                            </div>
                        </div>
                    </div>
                </main>

                <PublicFooter />
            </div>
        </>
    );
}
