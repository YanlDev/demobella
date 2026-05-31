import { Head, usePage } from '@inertiajs/react';
import { router } from '@inertiajs/react';
import { useState } from 'react';
import { ArrowLeft, CalendarDays, GraduationCap, Pencil, Plus, Search, UserMinus, Users } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogContent, DialogFooter, DialogHeader, DialogTitle, DialogTrigger } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useForm } from '@inertiajs/react';
import { Link } from '@inertiajs/react';
import type { PageProps } from '@/types';
import groups from '@/routes/admin/groups';
import enrollments from '@/routes/admin/enrollments';

type Student = {
    id: number;
    dni: string;
    nombres: string;
    apellidos: string;
    celular: string;
};

type Enrollment = {
    id: number;
    precio_acordado: string;
    estado: string;
    fecha_inscripcion: string;
    student: Student;
};

type Group = {
    id: number;
    codigo: string;
    aula: string;
    cupos: number;
    horario: string;
    fecha_inicio: string;
    fecha_fin: string;
    sesiones_previstas: number;
    estado: string;
    enrolled_count: number;
    course: { id: number; nombre: string };
    teacher: { id: number; especialidad: string; user?: { name: string } };
    enrollments: Enrollment[];
};

type PageData = {
    group: Group;
    availableStudents: Student[];
};

const ESTADO_COLORS: Record<string, string> = {
    activo: 'bg-green-500/20 text-green-400 border-green-500/30',
    retirado: 'bg-red-500/20 text-red-400 border-red-500/30',
    graduado: 'bg-blue-500/20 text-blue-400 border-blue-500/30',
};

export default function GroupEnrollments() {
    const { group, availableStudents } = usePage<PageProps& PageData>().props;
    const [isDialogOpen, setIsDialogOpen] = useState(false);
    const [isEditDialogOpen, setIsEditDialogOpen] = useState(false);
    const [search, setSearch] = useState('');

    const { data, setData, post, processing, errors } = useForm({
        estudiante_id: '' as string,
        grupo_id: group.id.toString(),
        precio_acordado: '',
    });

    const editForm = useForm({
        codigo: group.codigo,
        aula: group.aula,
        cupos: group.cupos,
        horario: group.horario,
        fecha_inicio: group.fecha_inicio || '',
        fecha_fin: group.fecha_fin || '',
        sesiones_previstas: group.sesiones_previstas,
        estado: group.estado,
        observaciones: group.observaciones || '',
    });

    const filteredStudents = availableStudents.filter((s) =>
        `${s.nombres} ${s.apellidos} ${s.dni}`.toLowerCase().includes(search.toLowerCase())
    );

    const handleSubmit = () => {
        post(groups.enrollments.store.url({ group: group.id }), {
            onSuccess: () => {
                setIsDialogOpen(false);
                setData({
                    estudiante_id: '' as string,
                    grupo_id: group.id.toString(),
                    precio_acordado: '',
                });
            },
        });
    };

    const handleRemove = (enrollmentId: number) => {
        if (confirm('Estas seguro de desmatricular a este estudiante?')) {
            router.delete(enrollments.destroy.url({ enrollment: enrollmentId }));
        }
    };

    return (
        <>
            <Head title={`Matriculas - ${group.codigo}`} />

            <div className="space-y-6">
                <div className="flex items-center justify-between">
                    <div className="flex items-center gap-4">
                        <Link href={groups.index.url()}>
                            <Button variant="ghost" size="icon" className="h-8 w-8">
                                <ArrowLeft className="h-4 w-4" />
                            </Button>
                        </Link>
                        <div>
                            <h1 className="text-2xl font-semibold tracking-tight">
                                {group.codigo}
                            </h1>
                            <p className="text-sm text-muted-foreground">
                                {group.course.nombre} — {group.teacher?.user?.name || group.teacher?.especialidad}
</p>
                        </div>
                    </div>
                    <div className="flex items-center gap-2">
                        <span className="text-sm text-muted-foreground">
                            {group.enrolled_count}/{group.cupos} matriculados
                        </span>
                        <Dialog open={isDialogOpen} onOpenChange={setIsDialogOpen}>
                            <DialogTrigger asChild>
                                <Button
                                    size="sm"
                                    className="gap-2"
                                    disabled={group.enrolled_count >= group.cupos}
                                >
                                    <Plus className="h-4 w-4" />
                                    Matricular
                                </Button>
                            </DialogTrigger>
                            <DialogContent className="max-w-lg">
                                <DialogHeader>
                                    <DialogTitle>Matricular Estudiante</DialogTitle>
                                </DialogHeader>
                                <form onSubmit={(e) => { e.preventDefault(); handleSubmit(); }} className="space-y-4">
                                    <div className="space-y-2">
                                        <Label>Buscar estudiante</Label>
                                        <Input
                                            placeholder="Buscar por nombre o DNI..."
                                            value={search}
                                            onChange={(e) => setSearch(e.target.value)}
                                        />
                                    </div>
                                    <div className="space-y-2">
                                        <Label htmlFor="estudiante_id">Estudiante *</Label>
                                        <select
                                            id="estudiante_id"
                                            value={data.estudiante_id}
                                            onChange={(e) => setData('estudiante_id', e.target.value)}
                                            className="w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                                            required
                                        >
                                            <option value="">Seleccionar estudiante...</option>
                                            {filteredStudents.map((s) => (
                                                <option key={s.id} value={s.id}>
                                                    {s.apellidos}, {s.nombres} ({s.dni})
                                                </option>
                                            ))}
                                        </select>
                                        {errors.estudiante_id && <p className="text-sm text-destructive">{errors.estudiante_id}</p>}
                                    </div>
                                    <div className="space-y-2">
                                        <Label htmlFor="precio_acordado">Precio Acordado (S/) *</Label>
                                        <Input
                                            id="precio_acordado"
                                            type="number"
                                            step="0.01"
                                            min="0"
                                            value={data.precio_acordado}
                                            onChange={(e) => setData('precio_acordado', e.target.value)}
                                            placeholder="0.00"
                                            required
                                        />
                                    </div>
                                    <DialogFooter>
                                        <Button type="button" variant="outline" onClick={() => setIsDialogOpen(false)}>
                                            Cancelar
                                        </Button>
                                        <Button type="submit" disabled={processing}>
                                            Matricular
                                        </Button>
                                    </DialogFooter>
                                </form>
                            </DialogContent>
                        </Dialog>
                    </div>
                </div>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between pb-2">
                        <CardTitle className="text-base">Datos del Grupo</CardTitle>
                        <Button variant="outline" size="sm" className="gap-2" onClick={() => setIsEditDialogOpen(true)}>
                            <Pencil className="h-4 w-4" />
                            Editar Grupo
                        </Button>
                    </CardHeader>
                    <CardContent>
                        <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            <div>
                                <span className="text-xs text-muted-foreground">Curso</span>
                                <p className="text-sm font-medium">{group.course.nombre}</p>
                            </div>
                            <div>
                                <span className="text-xs text-muted-foreground">Docente</span>
                                <p className="text-sm font-medium">{group.teacher?.user?.name || group.teacher?.especialidad}</p>
                            </div>
                            <div>
                                <span className="text-xs text-muted-foreground">Aula</span>
                                <p className="text-sm font-medium">{group.aula}</p>
                            </div>
                            <div>
                                <span className="text-xs text-muted-foreground">Horario</span>
                                <p className="text-sm font-medium">{group.horario}</p>
                            </div>
                            <div>
                                <span className="text-xs text-muted-foreground">Fechas</span>
                                <p className="text-sm font-medium">{group.fecha_inicio} — {group.fecha_fin}</p>
                            </div>
                            <div>
                                <span className="text-xs text-muted-foreground">Sesiones Previstas</span>
                                <p className="text-sm font-medium">{group.sesiones_previstas}</p>
                            </div>
                            <div>
                                <span className="text-xs text-muted-foreground">Estado</span>
                                <span className={`inline-flex items-center rounded-full border px-2 py-0.5 text-xs font-medium ${ESTADO_COLORS[group.estado] || ''}`}>
                                    {group.estado}
                                </span>
                            </div>
                            {group.observaciones && (
                                <div className="sm:col-span-2">
                                    <span className="text-xs text-muted-foreground">Observaciones</span>
                                    <p className="text-sm">{group.observaciones}</p>
                                </div>
                            )}
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle className="text-base">Estudiantes Matriculados</CardTitle>
                    </CardHeader>
                    <CardContent>
                        {group.enrollments.length === 0 ? (
                            <div className="text-center py-12 text-muted-foreground">
                                <Users className="h-12 w-12 mx-auto mb-4 opacity-30" />
                                <p>No hay estudiantes matriculados en este grupo.</p>
                            </div>
                        ) : (
                            <div className="space-y-3">
                                {group.enrollments.map((enrollment) => (
                                    <div
                                        key={enrollment.id}
                                        className="flex items-center justify-between rounded-lg border p-4"
                                    >
                                        <div className="flex items-center gap-3">
                                            <div className="flex h-10 w-10 items-center justify-center rounded-full bg-secondary text-sm font-medium">
                                                {enrollment.student.nombres[0]}{enrollment.student.apellidos[0]}
                                            </div>
                                            <div>
                                                <p className="font-medium">
                                                    {enrollment.student.apellidos}, {enrollment.student.nombres}
                                                </p>
                                                <p className="text-xs text-muted-foreground">
                                                    DNI: {enrollment.student.dni} | {enrollment.student.celular}
                                                </p>
                                            </div>
                                        </div>
                                        <div className="flex items-center gap-4">
                                            <div className="text-right">
                                                <p className="text-sm font-medium">S/ {parseFloat(enrollment.precio_acordado).toFixed(2)}</p>
                                                <p className="text-xs text-muted-foreground">
                                                    Inscrito: {enrollment.fecha_inscripcion}
                                                </p>
                                            </div>
                                            <span className={`inline-flex items-center rounded-full border px-2 py-0.5 text-xs font-medium ${ESTADO_COLORS[enrollment.estado] || ''}`}>
                                                {enrollment.estado}
                                            </span>
                                            <Button
                                                variant="ghost"
                                                size="icon"
                                                className="h-8 w-8 text-destructive/70 hover:text-destructive"
                                                onClick={() => handleRemove(enrollment.id)}
                                            >
                                                <UserMinus className="h-4 w-4" />
                                            </Button>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        )}
                    </CardContent>
                </Card>
            </div>

            <Dialog open={isEditDialogOpen} onOpenChange={setIsEditDialogOpen}>
                <DialogContent className="max-w-2xl max-h-[90vh] overflow-y-auto">
                    <DialogHeader>
                        <DialogTitle>Editar Grupo</DialogTitle>
                    </DialogHeader>
                    <form onSubmit={(e) => { e.preventDefault(); editForm.put(groups.update.url({ group: group.id }), { onSuccess: () => setIsEditDialogOpen(false) }); }} className="space-y-6">
                        <div className="grid gap-4 sm:grid-cols-2">
                            <div className="space-y-2">
                                <Label htmlFor="edit-codigo">Codigo</Label>
                                <Input id="edit-codigo" value={editForm.data.codigo} onChange={(e) => editForm.setData('codigo', e.target.value)} required />
                            </div>
                            <div className="space-y-2">
                                <Label htmlFor="edit-aula">Aula</Label>
                                <Input id="edit-aula" value={editForm.data.aula} onChange={(e) => editForm.setData('aula', e.target.value)} required />
                            </div>
                        </div>
                        <div className="grid gap-4 sm:grid-cols-2">
                            <div className="space-y-2">
                                <Label htmlFor="edit-horario">Horario</Label>
                                <Input id="edit-horario" value={editForm.data.horario} onChange={(e) => editForm.setData('horario', e.target.value)} required />
                            </div>
                            <div className="space-y-2">
                                <Label htmlFor="edit-cupos">Cupos</Label>
                                <Input id="edit-cupos" type="number" min="1" max="100" value={editForm.data.cupos} onChange={(e) => editForm.setData('cupos', parseInt(e.target.value) || 0)} required />
                            </div>
                        </div>
                        <div className="grid gap-4 sm:grid-cols-3">
                            <div className="space-y-2">
                                <Label htmlFor="edit-fecha_inicio">Fecha Inicio</Label>
                                <Input id="edit-fecha_inicio" type="date" value={editForm.data.fecha_inicio} onChange={(e) => editForm.setData('fecha_inicio', e.target.value)} required />
                            </div>
                            <div className="space-y-2">
                                <Label htmlFor="edit-fecha_fin">Fecha Fin</Label>
                                <Input id="edit-fecha_fin" type="date" value={editForm.data.fecha_fin} onChange={(e) => editForm.setData('fecha_fin', e.target.value)} required />
                            </div>
                            <div className="space-y-2">
                                <Label htmlFor="edit-sesiones_previstas">Sesiones</Label>
                                <Input id="edit-sesiones_previstas" type="number" min="1" value={editForm.data.sesiones_previstas} onChange={(e) => editForm.setData('sesiones_previstas', parseInt(e.target.value) || 0)} required />
                            </div>
                        </div>
                        <div className="grid gap-4 sm:grid-cols-2">
                            <div className="space-y-2">
                                <Label htmlFor="edit-estado">Estado</Label>
                                <select
                                    id="edit-estado"
                                    value={editForm.data.estado}
                                    onChange={(e) => editForm.setData('estado', e.target.value)}
                                    className="w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                                    required
                                >
                                    <option value="inscripcion">Inscripcion</option>
                                    <option value="en_curso">En Curso</option>
                                    <option value="finalizado">Finalizado</option>
                                    <option value="cancelado">Cancelado</option>
                                </select>
                            </div>
                            <div className="space-y-2">
                                <Label htmlFor="edit-observaciones">Observaciones</Label>
                                <Input id="edit-observaciones" value={editForm.data.observaciones} onChange={(e) => editForm.setData('observaciones', e.target.value)} />
                            </div>
                        </div>
                        <DialogFooter>
                            <Button type="button" variant="outline" onClick={() => setIsEditDialogOpen(false)}>Cancelar</Button>
                            <Button type="submit" disabled={editForm.processing}>Guardar Cambios</Button>
                        </DialogFooter>
                    </form>
                </DialogContent>
            </Dialog>
        </>
    );
}

GroupEnrollments.layout = ({ group }: { group: Group }) => ({
    breadcrumbs: [
        { title: 'Dashboard', href: '/' },
        { title: 'Grupos', href: groups.index.url() },
        { title: 'Matriculas', href: groups.enrollments.url({ group: group.id }) },
    ],
});
