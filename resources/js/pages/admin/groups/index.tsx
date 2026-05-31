import { Head, usePage, router } from '@inertiajs/react';
import { useState } from 'react';
import { CalendarDays, GraduationCap, Pencil, Plus, Search, Trash2, Users } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader } from '@/components/ui/card';
import { Dialog, DialogContent, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { useForm } from '@inertiajs/react';
import type { PageProps } from '@/types';
import groups from '@/routes/admin/groups';

type GroupType = {
    id: number;
    codigo: string;
    aula: string;
    cupos: number;
    horario: string;
    fecha_inicio: string;
    fecha_fin: string;
    sesiones_previstas: number;
    estado: string;
    observaciones: string | null;
    enrolled_count: number;
    course: { id: number; nombre: string };
    teacher: { id: number; user_id: number; especialidad: string; user?: { name: string } };
};

type Course = { id: number; nombre: string };
type Teacher = { id: number; user_id: number; especialidad: string; user?: { name: string } };

type PageData = {
    groups: {
        data: GroupType[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
        from: number;
        to: number;
    };
    courses: Course[];
    teachers: Teacher[];
    filters: {
        search: string;
        estado: string;
        per_page: number;
    };
};

const ESTADO_COLORS: Record<string, string> = {
    inscripcion: 'bg-blue-500/20 text-blue-400 border-blue-500/30',
    en_curso: 'bg-green-500/20 text-green-400 border-green-500/30',
    finalizado: 'bg-zinc-500/20 text-zinc-400 border-zinc-500/30',
    cancelado: 'bg-red-500/20 text-red-400 border-red-500/30',
};

const ESTADO_LABELS: Record<string, string> = {
    inscripcion: 'Inscripcion',
    en_curso: 'En Curso',
    finalizado: 'Finalizado',
    cancelado: 'Cancelado',
};

export default function GroupsIndex() {
    const { groups: groupsData, courses, teachers: teacherOpts, filters } = usePage<PageProps& PageData>().props;
    const [search, setSearch] = useState(filters.search);
    const [estado, setEstado] = useState(filters.estado);
    const [isDialogOpen, setIsDialogOpen] = useState(false);
    const [editingGroup, setEditingGroup] = useState<GroupType | null>(null);
    const [deleteGroup, setDeleteGroup] = useState<GroupType | null>(null);

    const { data, setData, post, put, processing, errors } = useForm({
        curso_id: '' as string,
        docente_id: '' as string,
        codigo: '',
        aula: '',
        cupos: 20,
        horario: '',
        fecha_inicio: '',
        fecha_fin: '',
        sesiones_previstas: 0,
        estado: 'inscripcion',
        observaciones: '',
    });

    const handleSearch = (e: React.FormEvent) => {
        e.preventDefault();
        window.location.href = groups.index.url({ query: { search: search || undefined, estado: estado || undefined } });
    };

    const openCreateDialog = () => {
        setEditingGroup(null);
        setData({
            curso_id: courses[0]?.id?.toString() || '',
            docente_id: teacherOpts[0]?.id?.toString() || '',
            codigo: '',
            aula: '',
            cupos: 20,
            horario: '',
            fecha_inicio: '',
            fecha_fin: '',
            sesiones_previstas: 0,
            estado: 'inscripcion',
            observaciones: '',
        });
        setIsDialogOpen(true);
    };

    const openEditDialog = (group: GroupType) => {
        setEditingGroup(group);
        setData({
            curso_id: group.course.id.toString(),
            docente_id: group.teacher.id.toString(),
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
        setIsDialogOpen(true);
    };

    const handleSubmit = () => {
        if (editingGroup) {
            put(groups.update.url({ group: editingGroup.id }), {
                onSuccess: () => setIsDialogOpen(false),
            });
        } else {
            post(groups.store.url(), {
                onSuccess: () => setIsDialogOpen(false),
            });
        }
    };

    const handleDelete = () => {
        if (!deleteGroup) return;
        router.delete(groups.destroy.url({ group: deleteGroup.id }), {
            onSuccess: () => setDeleteGroup(null),
        });
    };

    return (
        <>
            <Head title="Grupos" />

            <div className="space-y-6">
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-2xl font-semibold tracking-tight">Grupos</h1>
                        <p className="text-sm text-muted-foreground">
                            {groupsData.total} grupo{groupsData.total !== 1 ? 's' : ''} registrado{groupsData.total !== 1 ? 's' : ''}
                        </p>
                    </div>
                    <Button onClick={openCreateDialog} className="gap-2">
                        <Plus className="h-4 w-4" />
                        Nuevo Grupo
                    </Button>
                </div>

                <Card>
                    <CardHeader className="pb-4">
                        <form onSubmit={handleSearch} className="flex items-end gap-2 flex-wrap">
                            <div className="relative flex-1 min-w-[200px] max-w-md">
                                <Search className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                <Input
                                    placeholder="Buscar por codigo..."
                                    value={search}
                                    onChange={(e) => setSearch(e.target.value)}
                                    className="pl-9"
                                />
                            </div>
                            <div className="w-40">
                                <Select value={estado || 'all'} onValueChange={(v) => setEstado(v === 'all' ? '' : v)}>
                                    <SelectTrigger>
                                        <SelectValue placeholder="Estado" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="all">Todos</SelectItem>
                                        <SelectItem value="inscripcion">Inscripcion</SelectItem>
                                        <SelectItem value="en_curso">En Curso</SelectItem>
                                        <SelectItem value="finalizado">Finalizado</SelectItem>
                                        <SelectItem value="cancelado">Cancelado</SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>
                            <Button type="submit" variant="secondary">Buscar</Button>
                            {filters.search && (
                                <Button
                                    type="button"
                                    variant="ghost"
                                    size="sm"
                                    onClick={() => window.location.href = groups.index.url()}
                                >
                                    Limpiar
                                </Button>
                            )}
                        </form>
                    </CardHeader>
                    <CardContent>
                        <div className="overflow-x-auto">
                            <table className="w-full">
                                <thead>
                                    <tr className="border-b border-border">
                                        <th className="text-left py-3 px-4 text-xs font-medium uppercase tracking-wider text-muted-foreground">Codigo</th>
                                        <th className="text-left py-3 px-4 text-xs font-medium uppercase tracking-wider text-muted-foreground">Curso</th>
                                        <th className="text-left py-3 px-4 text-xs font-medium uppercase tracking-wider text-muted-foreground">Docente</th>
                                        <th className="text-left py-3 px-4 text-xs font-medium uppercase tracking-wider text-muted-foreground">Horario</th>
                                        <th className="text-center py-3 px-4 text-xs font-medium uppercase tracking-wider text-muted-foreground">Cupos</th>
                                        <th className="text-center py-3 px-4 text-xs font-medium uppercase tracking-wider text-muted-foreground">Estado</th>
                                        <th className="text-right py-3 px-4 text-xs font-medium uppercase tracking-wider text-muted-foreground">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {groupsData.data.length === 0 ? (
                                        <tr>
                                            <td colSpan={7} className="text-center py-12 text-muted-foreground">
                                                <Users className="h-12 w-12 mx-auto mb-4 opacity-30" />
                                                <p>No se encontraron grupos</p>
                                            </td>
                                        </tr>
                                    ) : (
                                        groupsData.data.map((group) => (
                                             <tr
                                            key={group.id}
                                            className="border-b border-border/50 hover:bg-muted/50 transition-colors cursor-pointer"
                                            onClick={() => router.get(groups.enrollments.url({ group: group.id }))}
                                        >
                                            <td className="py-3 px-4 font-mono text-sm font-medium">{group.codigo}</td>
                                                <td className="py-3 px-4 text-sm">
                                                    <div className="flex items-center gap-2">
                                                        <GraduationCap className="h-4 w-4 text-muted-foreground" />
                                                        {group.course.nombre}
                                                    </div>
                                                    <div className="text-xs text-muted-foreground flex items-center gap-1 mt-0.5">
                                                        <CalendarDays className="h-3 w-3" />
                                                        {group.fecha_inicio} - {group.fecha_fin}
                                                    </div>
                                                </td>
                                                <td className="py-3 px-4 text-sm">
                                                    {group.teacher?.user?.name || group.teacher?.especialidad || 'Sin asignar'}
                                                </td>
                                                <td className="py-3 px-4 text-sm">{group.horario}</td>
                                                <td className="py-3 px-4 text-center">
                                                    <span className="inline-flex items-center rounded-full bg-secondary px-2 py-0.5 text-xs font-medium">
                                                        {group.enrolled_count}/{group.cupos}
                                                    </span>
                                                </td>
                                                <td className="py-3 px-4 text-center">
                                                    <span className={`inline-flex items-center rounded-full border px-2 py-0.5 text-xs font-medium ${ESTADO_COLORS[group.estado] || ''}`}>
                                                        {ESTADO_LABELS[group.estado] || group.estado}
                                                    </span>
                                                </td>
                                                <td className="py-3 px-4 text-right">
                                                    <div className="flex items-center justify-end gap-1">
                                                        <Button
                                                            variant="ghost"
                                                            size="icon"
                                                            className="h-8 w-8"
                                                            onClick={() => openEditDialog(group)}
                                                        >
                                                            <Pencil className="h-4 w-4" />
                                                        </Button>
                                                        <Button
                                                            variant="ghost"
                                                            size="icon"
                                                            className="h-8 w-8 text-destructive/70 hover:text-destructive"
                                                            onClick={(e) => { e.stopPropagation(); setDeleteGroup(group); }}
                                                        >
                                                            <Trash2 className="h-4 w-4" />
                                                        </Button>
                                                    </div>
                                                </td>
                                            </tr>
                                        ))
                                    )}
                                </tbody>
                            </table>
                        </div>

                        {groupsData.last_page > 1 && (
                            <div className="flex items-center justify-between pt-4 border-t border-border">
                                <p className="text-sm text-muted-foreground">
                                    Mostrando {groupsData.from} a {groupsData.to} de {groupsData.total}
                                </p>
                                <div className="flex gap-2">
                                    {groupsData.current_page > 1 && (
                                        <Button
                                            variant="outline"
                                            size="sm"
                                            onClick={() => window.location.href = groups.index.url({ query: { page: groupsData.current_page - 1, search: filters.search || undefined, estado: filters.estado || undefined } })}
                                        >
                                            Anterior
                                        </Button>
                                    )}
                                    {groupsData.current_page < groupsData.last_page && (
                                        <Button
                                            variant="outline"
                                            size="sm"
                                            onClick={() => window.location.href = groups.index.url({ query: { page: groupsData.current_page + 1, search: filters.search || undefined, estado: filters.estado || undefined } })}
                                        >
                                            Siguiente
                                        </Button>
                                    )}
                                </div>
                            </div>
                        )}
                    </CardContent>
                </Card>
            </div>

            <Dialog open={isDialogOpen} onOpenChange={setIsDialogOpen}>
                <DialogContent className="max-w-2xl max-h-[90vh] overflow-y-auto">
                    <DialogHeader>
                        <DialogTitle>
                            {editingGroup ? 'Editar Grupo' : 'Nuevo Grupo'}
                        </DialogTitle>
                    </DialogHeader>

                    <form onSubmit={(e) => { e.preventDefault(); handleSubmit(); }} className="space-y-6">
                        <div className="grid gap-4 sm:grid-cols-2">
                            <div className="space-y-2">
                                <Label htmlFor="codigo">Codigo *</Label>
                                <Input
                                    id="codigo"
                                    value={data.codigo}
                                    onChange={(e) => setData('codigo', e.target.value)}
                                    placeholder="BAR-2026-01"
                                    required
                                />
                                {errors.codigo && <p className="text-sm text-destructive">{errors.codigo}</p>}
                            </div>
                            <div className="space-y-2">
                                <Label htmlFor="aula">Aula *</Label>
                                <Input
                                    id="aula"
                                    value={data.aula}
                                    onChange={(e) => setData('aula', e.target.value)}
                                    placeholder="A-101"
                                    required
                                />
                            </div>
                        </div>

                        <div className="grid gap-4 sm:grid-cols-2">
                            <div className="space-y-2">
                                <Label htmlFor="curso_id">Curso *</Label>
                                <Select value={data.curso_id} onValueChange={(v) => setData('curso_id', v)}>
                                    <SelectTrigger>
                                        <SelectValue placeholder="Seleccionar curso" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        {courses.map((course) => (
                                            <SelectItem key={course.id} value={course.id.toString()}>
                                                {course.nombre}
                                            </SelectItem>
                                        ))}
                                    </SelectContent>
                                </Select>
                                {errors.curso_id && <p className="text-sm text-destructive">{errors.curso_id}</p>}
                            </div>
                            <div className="space-y-2">
                                <Label htmlFor="docente_id">Docente *</Label>
                                <Select value={data.docente_id} onValueChange={(v) => setData('docente_id', v)}>
                                    <SelectTrigger>
                                        <SelectValue placeholder="Seleccionar docente" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        {teacherOpts.map((teacher) => (
                                            <SelectItem key={teacher.id} value={teacher.id.toString()}>
                                                {teacher.user?.name || teacher.especialidad}
                                            </SelectItem>
                                        ))}
                                    </SelectContent>
                                </Select>
                                {errors.docente_id && <p className="text-sm text-destructive">{errors.docente_id}</p>}
                            </div>
                        </div>

                        <div className="grid gap-4 sm:grid-cols-2">
                            <div className="space-y-2">
                                <Label htmlFor="horario">Horario *</Label>
                                <Input
                                    id="horario"
                                    value={data.horario}
                                    onChange={(e) => setData('horario', e.target.value)}
                                    placeholder="Lun y Mie 14:00 - 18:00"
                                    required
                                />
                            </div>
                            <div className="space-y-2">
                                <Label htmlFor="cupos">Cupos *</Label>
                                <Input
                                    id="cupos"
                                    type="number"
                                    min="1"
                                    max="100"
                                    value={data.cupos}
                                    onChange={(e) => setData('cupos', parseInt(e.target.value) || 0)}
                                    required
                                />
                            </div>
                        </div>

                        <div className="grid gap-4 sm:grid-cols-3">
                            <div className="space-y-2">
                                <Label htmlFor="fecha_inicio">Fecha Inicio *</Label>
                                <Input
                                    id="fecha_inicio"
                                    type="date"
                                    value={data.fecha_inicio}
                                    onChange={(e) => setData('fecha_inicio', e.target.value)}
                                    required
                                />
                            </div>
                            <div className="space-y-2">
                                <Label htmlFor="fecha_fin">Fecha Fin *</Label>
                                <Input
                                    id="fecha_fin"
                                    type="date"
                                    value={data.fecha_fin}
                                    onChange={(e) => setData('fecha_fin', e.target.value)}
                                    required
                                />
                            </div>
                            <div className="space-y-2">
                                <Label htmlFor="sesiones_previstas">Sesiones *</Label>
                                <Input
                                    id="sesiones_previstas"
                                    type="number"
                                    min="1"
                                    value={data.sesiones_previstas}
                                    onChange={(e) => setData('sesiones_previstas', parseInt(e.target.value) || 0)}
                                    required
                                />
                            </div>
                        </div>

                        <div className="grid gap-4 sm:grid-cols-2">
                            <div className="space-y-2">
                                <Label htmlFor="estado">Estado *</Label>
                                <Select value={data.estado} onValueChange={(v) => setData('estado', v)}>
                                    <SelectTrigger>
                                        <SelectValue placeholder="Estado" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="inscripcion">Inscripcion</SelectItem>
                                        <SelectItem value="en_curso">En Curso</SelectItem>
                                        <SelectItem value="finalizado">Finalizado</SelectItem>
                                        <SelectItem value="cancelado">Cancelado</SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>
                            <div className="space-y-2">
                                <Label htmlFor="observaciones">Observaciones</Label>
                                <Input
                                    id="observaciones"
                                    value={data.observaciones}
                                    onChange={(e) => setData('observaciones', e.target.value)}
                                    placeholder="Notas adicionales..."
                                />
                            </div>
                        </div>

                        <DialogFooter>
                            <Button type="button" variant="outline" onClick={() => setIsDialogOpen(false)}>
                                Cancelar
                            </Button>
                            <Button type="submit" disabled={processing}>
                                {editingGroup ? 'Actualizar' : 'Crear Grupo'}
                            </Button>
                        </DialogFooter>
                    </form>
                </DialogContent>
            </Dialog>

            <Dialog open={!!deleteGroup} onOpenChange={(open) => !open && setDeleteGroup(null)}>
                <DialogContent className="max-w-md">
                    <DialogHeader>
                        <DialogTitle>Eliminar Grupo</DialogTitle>
                    </DialogHeader>
                    <p className="text-sm text-muted-foreground">
                        ¿Estás seguro de eliminar el grupo <strong>{deleteGroup?.codigo}</strong>? Esta acción no se puede deshacer.
                    </p>
                    <DialogFooter>
                        <Button variant="outline" onClick={() => setDeleteGroup(null)}>
                            Cancelar
                        </Button>
                        <Button variant="destructive" onClick={handleDelete} disabled={processing}>
                            Eliminar
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
        </>
    );
}

GroupsIndex.layout = {
    breadcrumbs: [
        { title: 'Dashboard', href: '/' },
        { title: 'Grupos', href: groups.index.url() },
    ],
};
