import { Head, usePage, router } from '@inertiajs/react';
import { useState } from 'react';
import { Briefcase, Pencil, Plus, Search, Trash2, Users } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader } from '@/components/ui/card';
import { Dialog, DialogContent, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { useForm } from '@inertiajs/react';
import type { PageProps } from '@/types';
import teachers from '@/routes/admin/teachers';

type TeacherType = {
    id: number;
    user_id: number;
    especialidad: string;
    bio: string | null;
    experiencia: string | null;
    activo: boolean;
    groups_count: number;
    user: { id: number; name: string; email: string };
};

type User = { id: number; name: string; email: string };

type PageData = {
    teachers: {
        data: TeacherType[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
        from: number;
        to: number;
    };
    users: User[];
    filters: {
        search: string;
        activo: string;
        per_page: number;
    };
};

const ACTIVO_COLORS: Record<string, string> = {
    'true': 'bg-green-500/20 text-green-400 border-green-500/30',
    'false': 'bg-red-500/20 text-red-400 border-red-500/30',
};

const ACTIVO_LABELS: Record<string, string> = {
    'true': 'Activo',
    'false': 'Inactivo',
};

export default function TeachersIndex() {
    const { teachers: teachersData, users, filters } = usePage<PageProps & PageData>().props;
    const [search, setSearch] = useState(filters.search);
    const [activo, setActivo] = useState(filters.activo);
    const [isDialogOpen, setIsDialogOpen] = useState(false);
    const [editingTeacher, setEditingTeacher] = useState<TeacherType | null>(null);
    const [deleteTeacher, setDeleteTeacher] = useState<TeacherType | null>(null);

    const { data, setData, post, put, processing, errors } = useForm({
        user_id: '' as string,
        especialidad: '',
        bio: '',
        experiencia: '',
        activo: true,
    });

    const handleSearch = (e: React.FormEvent) => {
        e.preventDefault();
        window.location.href = teachers.index.url({ query: { search: search || undefined, activo: activo || undefined } });
    };

    const openCreateDialog = () => {
        setEditingTeacher(null);
        setData({
            user_id: users[0]?.id?.toString() || '',
            especialidad: '',
            bio: '',
            experiencia: '',
            activo: true,
        });
        setIsDialogOpen(true);
    };

    const openEditDialog = (teacher: TeacherType) => {
        setEditingTeacher(teacher);
        setData({
            user_id: teacher.user_id.toString(),
            especialidad: teacher.especialidad,
            bio: teacher.bio || '',
            experiencia: teacher.experiencia || '',
            activo: teacher.activo,
        });
        setIsDialogOpen(true);
    };

    const handleSubmit = () => {
        const payload = {
            ...data,
            user_id: parseInt(data.user_id),
            activo: Boolean(data.activo),
        };
        if (editingTeacher) {
            put(teachers.update.url({ teacher: editingTeacher.id }), {
                data: payload,
                onSuccess: () => setIsDialogOpen(false),
            });
        } else {
            post(teachers.store.url(), {
                data: payload,
                onSuccess: () => setIsDialogOpen(false),
            });
        }
    };

    const handleDelete = () => {
        if (!deleteTeacher) return;
        router.delete(teachers.destroy.url({ teacher: deleteTeacher.id }), {
            onSuccess: () => setDeleteTeacher(null),
        });
    };

    return (
        <>
            <Head title="Docentes" />

            <div className="space-y-6">
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-2xl font-semibold tracking-tight">Docentes</h1>
                        <p className="text-sm text-muted-foreground">
                            {teachersData.total} docente{teachersData.total !== 1 ? 's' : ''} registrado{teachersData.total !== 1 ? 's' : ''}
                        </p>
                    </div>
                    <Button onClick={openCreateDialog} className="gap-2">
                        <Plus className="h-4 w-4" />
                        Nuevo Docente
                    </Button>
                </div>

                <Card>
                    <CardHeader className="pb-4">
                        <form onSubmit={handleSearch} className="flex items-end gap-2 flex-wrap">
                            <div className="relative flex-1 min-w-[200px] max-w-md">
                                <Search className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                <Input
                                    placeholder="Buscar por nombre o especialidad..."
                                    value={search}
                                    onChange={(e) => setSearch(e.target.value)}
                                    className="pl-9"
                                />
                            </div>
                            <div className="w-40">
                                <Select value={activo || 'all'} onValueChange={(v) => setActivo(v === 'all' ? '' : v)}>
                                    <SelectTrigger>
                                        <SelectValue placeholder="Estado" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="all">Todos</SelectItem>
                                        <SelectItem value="true">Activo</SelectItem>
                                        <SelectItem value="false">Inactivo</SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>
                            <Button type="submit" variant="secondary">Buscar</Button>
                            {filters.search && (
                                <Button
                                    type="button"
                                    variant="ghost"
                                    size="sm"
                                    onClick={() => window.location.href = teachers.index.url()}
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
                                        <th className="text-left py-3 px-4 text-xs font-medium uppercase tracking-wider text-muted-foreground">Nombre</th>
                                        <th className="text-left py-3 px-4 text-xs font-medium uppercase tracking-wider text-muted-foreground">Especialidad</th>
                                        <th className="text-left py-3 px-4 text-xs font-medium uppercase tracking-wider text-muted-foreground">Experiencia</th>
                                        <th className="text-center py-3 px-4 text-xs font-medium uppercase tracking-wider text-muted-foreground">Grupos</th>
                                        <th className="text-center py-3 px-4 text-xs font-medium uppercase tracking-wider text-muted-foreground">Estado</th>
                                        <th className="text-right py-3 px-4 text-xs font-medium uppercase tracking-wider text-muted-foreground">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {teachersData.data.length === 0 ? (
                                        <tr>
                                            <td colSpan={6} className="text-center py-12 text-muted-foreground">
                                                <Users className="h-12 w-12 mx-auto mb-4 opacity-30" />
                                                <p>No se encontraron docentes</p>
                                            </td>
                                        </tr>
                                    ) : (
                                        teachersData.data.map((teacher) => (
                                            <tr key={teacher.id} className="border-b border-border/50 hover:bg-muted/50 transition-colors">
                                                <td className="py-3 px-4 font-medium">{teacher.user?.name || 'Sin usuario'}</td>
                                                <td className="py-3 px-4 text-sm">
                                                    <div className="flex items-center gap-2">
                                                        <Briefcase className="h-4 w-4 text-muted-foreground" />
                                                        {teacher.especialidad}
                                                    </div>
                                                </td>
                                                <td className="py-3 px-4 text-sm text-muted-foreground">
                                                    {teacher.experiencia ? (
                                                        <span className="line-clamp-1">{teacher.experiencia}</span>
                                                    ) : (
                                                        <span className="text-xs">Sin experiencia registrada</span>
                                                    )}
                                                </td>
                                                <td className="py-3 px-4 text-center">
                                                    <span className="inline-flex items-center rounded-full bg-secondary px-2 py-0.5 text-xs font-medium">
                                                        {teacher.groups_count}
                                                    </span>
                                                </td>
                                                <td className="py-3 px-4 text-center">
                                                    <span className={`inline-flex items-center rounded-full border px-2 py-0.5 text-xs font-medium ${ACTIVO_COLORS[teacher.activo.toString()] || ''}`}>
                                                        {ACTIVO_LABELS[teacher.activo.toString()] || (teacher.activo ? 'Activo' : 'Inactivo')}
                                                    </span>
                                                </td>
                                                <td className="py-3 px-4 text-right">
                                                    <div className="flex items-center justify-end gap-1">
                                                        <Button
                                                            variant="ghost"
                                                            size="icon"
                                                            className="h-8 w-8"
                                                            onClick={() => openEditDialog(teacher)}
                                                        >
                                                            <Pencil className="h-4 w-4" />
                                                        </Button>
                                                        <Button
                                                            variant="ghost"
                                                            size="icon"
                                                            className="h-8 w-8 text-destructive/70 hover:text-destructive"
                                                            onClick={(e) => { e.stopPropagation(); setDeleteTeacher(teacher); }}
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

                        {teachersData.last_page > 1 && (
                            <div className="flex items-center justify-between pt-4 border-t border-border">
                                <p className="text-sm text-muted-foreground">
                                    Mostrando {teachersData.from} a {teachersData.to} de {teachersData.total}
                                </p>
                                <div className="flex gap-2">
                                    {teachersData.current_page > 1 && (
                                        <Button
                                            variant="outline"
                                            size="sm"
                                            onClick={() => window.location.href = teachers.index.url({ query: { page: teachersData.current_page - 1, search: filters.search || undefined, activo: filters.activo || undefined } })}
                                        >
                                            Anterior
                                        </Button>
                                    )}
                                    {teachersData.current_page < teachersData.last_page && (
                                        <Button
                                            variant="outline"
                                            size="sm"
                                            onClick={() => window.location.href = teachers.index.url({ query: { page: teachersData.current_page + 1, search: filters.search || undefined, activo: filters.activo || undefined } })}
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
                            {editingTeacher ? 'Editar Docente' : 'Nuevo Docente'}
                        </DialogTitle>
                    </DialogHeader>

                    <form onSubmit={(e) => { e.preventDefault(); handleSubmit(); }} className="space-y-6">
                        <div className="grid gap-4 sm:grid-cols-2">
                            {!editingTeacher && (
                                <div className="space-y-2">
                                    <Label htmlFor="user_id">Usuario *</Label>
                                    <Select value={data.user_id} onValueChange={(v) => setData('user_id', v)}>
                                        <SelectTrigger>
                                            <SelectValue placeholder="Seleccionar usuario" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            {users.map((user) => (
                                                <SelectItem key={user.id} value={user.id.toString()}>
                                                    {user.name}
                                                </SelectItem>
                                            ))}
                                        </SelectContent>
                                    </Select>
                                    {errors.user_id && <p className="text-sm text-destructive">{errors.user_id}</p>}
                                </div>
                            )}
                            <div className="space-y-2">
                                <Label htmlFor="especialidad">Especialidad *</Label>
                                <Input
                                    id="especialidad"
                                    value={data.especialidad}
                                    onChange={(e) => setData('especialidad', e.target.value)}
                                    placeholder="Estetica Facial"
                                    required
                                />
                                {errors.especialidad && <p className="text-sm text-destructive">{errors.especialidad}</p>}
                            </div>
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="bio">Biografia</Label>
                            <Input
                                id="bio"
                                value={data.bio}
                                onChange={(e) => setData('bio', e.target.value)}
                                placeholder="Breve biografia profesional..."
                            />
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="experiencia">Experiencia</Label>
                            <Input
                                id="experiencia"
                                value={data.experiencia}
                                onChange={(e) => setData('experiencia', e.target.value)}
                                placeholder="Anios de experiencia, certificaciones..."
                            />
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="activo">Estado *</Label>
                            <Select value={data.activo.toString()} onValueChange={(v) => setData('activo', v === 'true')}>
                                <SelectTrigger>
                                    <SelectValue placeholder="Estado" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="true">Activo</SelectItem>
                                    <SelectItem value="false">Inactivo</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>

                        <DialogFooter>
                            <Button type="button" variant="outline" onClick={() => setIsDialogOpen(false)}>
                                Cancelar
                            </Button>
                            <Button type="submit" disabled={processing}>
                                {editingTeacher ? 'Actualizar' : 'Crear Docente'}
                            </Button>
                        </DialogFooter>
                    </form>
                </DialogContent>
            </Dialog>

            <Dialog open={!!deleteTeacher} onOpenChange={(open) => !open && setDeleteTeacher(null)}>
                <DialogContent className="max-w-md">
                    <DialogHeader>
                        <DialogTitle>Eliminar Docente</DialogTitle>
                    </DialogHeader>
                    <p className="text-sm text-muted-foreground">
                        ¿Estás seguro de eliminar a <strong>{deleteTeacher?.user?.name}</strong>? Esta acción no se puede deshacer.
                    </p>
                    <DialogFooter>
                        <Button variant="outline" onClick={() => setDeleteTeacher(null)}>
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

TeachersIndex.layout = {
    breadcrumbs: [
        { title: 'Dashboard', href: '/' },
        { title: 'Docentes', href: teachers.index.url() },
    ],
};
