import { Head, usePage } from '@inertiajs/react';
import { BookOpen, GraduationCap, School, Users } from 'lucide-react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { dashboard } from '@/routes';
import type { PageProps } from '@/types';

type GroupSummary = {
    id: number;
    codigo: string;
    cupos: number;
    horario: string;
    fecha_inicio: string;
    fecha_fin: string;
    estado: string;
    enrolled_count: number;
    course: { id: number; nombre: string };
    teacher: { id: number; user?: { name: string }; especialidad: string };
};

type Stats = {
    students_count: number;
    teachers_count: number;
    groups_count: number;
    active_groups_count: number;
    courses_count: number;
    recentGroups: GroupSummary[];
};

export default function Dashboard() {
    const { stats } = usePage<PageProps & { stats: Stats }>().props;

    return (
        <>
            <Head title="Dashboard" />
            <div className="space-y-6">
                <div className="grid gap-4 md:grid-cols-4">
                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between pb-2">
                            <CardTitle className="text-sm font-medium text-muted-foreground">Estudiantes</CardTitle>
                            <Users className="h-4 w-4 text-muted-foreground" />
                        </CardHeader>
                        <CardContent>
                            <p className="text-2xl font-bold">{stats.students_count}</p>
                            <p className="text-xs text-muted-foreground">registrados</p>
                        </CardContent>
                    </Card>
                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between pb-2">
                            <CardTitle className="text-sm font-medium text-muted-foreground">Docentes</CardTitle>
                            <School className="h-4 w-4 text-muted-foreground" />
                        </CardHeader>
                        <CardContent>
                            <p className="text-2xl font-bold">{stats.teachers_count}</p>
                            <p className="text-xs text-muted-foreground">activos</p>
                        </CardContent>
                    </Card>
                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between pb-2">
                            <CardTitle className="text-sm font-medium text-muted-foreground">Grupos Activos</CardTitle>
                            <GraduationCap className="h-4 w-4 text-muted-foreground" />
                        </CardHeader>
                        <CardContent>
                            <p className="text-2xl font-bold">{stats.active_groups_count}</p>
                            <p className="text-xs text-muted-foreground">de {stats.groups_count} en total</p>
                        </CardContent>
                    </Card>
                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between pb-2">
                            <CardTitle className="text-sm font-medium text-muted-foreground">Cursos</CardTitle>
                            <BookOpen className="h-4 w-4 text-muted-foreground" />
                        </CardHeader>
                        <CardContent>
                            <p className="text-2xl font-bold">{stats.courses_count}</p>
                            <p className="text-xs text-muted-foreground">activos</p>
                        </CardContent>
                    </Card>
                </div>

                <Card>
                    <CardHeader>
                        <CardTitle className="text-base">Grupos Recientes</CardTitle>
                    </CardHeader>
                    <CardContent>
                        {stats.recentGroups.length === 0 ? (
                            <p className="text-sm text-muted-foreground text-center py-8">No hay grupos registrados.</p>
                        ) : (
                            <div className="overflow-x-auto">
                                <table className="w-full">
                                    <thead>
                                        <tr className="border-b border-border">
                                            <th className="text-left py-2 px-3 text-xs font-medium uppercase text-muted-foreground">Codigo</th>
                                            <th className="text-left py-2 px-3 text-xs font-medium uppercase text-muted-foreground">Curso</th>
                                            <th className="text-left py-2 px-3 text-xs font-medium uppercase text-muted-foreground">Docente</th>
                                            <th className="text-left py-2 px-3 text-xs font-medium uppercase text-muted-foreground">Horario</th>
                                            <th className="text-center py-2 px-3 text-xs font-medium uppercase text-muted-foreground">Cupos</th>
                                            <th className="text-center py-2 px-3 text-xs font-medium uppercase text-muted-foreground">Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {stats.recentGroups.map((group) => (
                                            <tr key={group.id} className="border-b border-border/50">
                                                <td className="py-2 px-3 text-sm font-medium font-mono">{group.codigo}</td>
                                                <td className="py-2 px-3 text-sm">{group.course.nombre}</td>
                                                <td className="py-2 px-3 text-sm text-muted-foreground">{group.teacher?.user?.name || group.teacher?.especialidad}</td>
                                                <td className="py-2 px-3 text-sm text-muted-foreground">{group.horario}</td>
                                                <td className="py-2 px-3 text-sm text-center">{group.enrolled_count}/{group.cupos}</td>
                                                <td className="py-2 px-3 text-center">
                                                    <span className="inline-flex items-center rounded-full bg-secondary px-2 py-0.5 text-xs font-medium capitalize">{group.estado.replace('_', ' ')}</span>
                                                </td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        )}
                    </CardContent>
                </Card>
            </div>
        </>
    );
}

Dashboard.layout = {
    breadcrumbs: [
        {
            title: 'Dashboard',
            href: dashboard(),
        },
    ],
};
