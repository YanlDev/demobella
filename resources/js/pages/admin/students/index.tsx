import { Head, usePage, router } from '@inertiajs/react';
import { useState } from 'react';
import { Pencil, Plus, Search, Trash2, Users } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader } from '@/components/ui/card';
import { Dialog, DialogContent, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useForm } from '@inertiajs/react';
import type { PageProps } from '@/types';
import students from '@/routes/admin/students';

type StudentType = {
    id: number;
    dni: string;
    nombres: string;
    apellidos: string;
    celular: string;
    direccion: string | null;
    fecha_nacimiento: string | null;
    foto: string | null;
    apoderado_nombre: string | null;
    apoderado_celular: string | null;
    enrollments_count: number;
};

type PageData = {
    students: {
        data: StudentType[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
        from: number;
        to: number;
    };
    filters: {
        search: string;
        per_page: number;
    };
};

export default function StudentsIndex() {
    const { students: studentsData, filters } = usePage<PageProps & PageData>().props;
    const [search, setSearch] = useState(filters.search);
    const [isDialogOpen, setIsDialogOpen] = useState(false);
    const [editingStudent, setEditingStudent] = useState<StudentType | null>(null);
    const [deleteStudent, setDeleteStudent] = useState<StudentType | null>(null);

    const { data, setData, post, put, processing, errors } = useForm({
        dni: '',
        nombres: '',
        apellidos: '',
        celular: '',
        direccion: '',
        fecha_nacimiento: '',
        apoderado_nombre: '',
        apoderado_celular: '',
        observaciones: '',
    });

    const handleSearch = (e: React.FormEvent) => {
        e.preventDefault();
        window.location.href = students.index.url({ query: { search: search || undefined } });
    };

    const openCreateDialog = () => {
        setEditingStudent(null);
        setData({
            dni: '',
            nombres: '',
            apellidos: '',
            celular: '',
            direccion: '',
            fecha_nacimiento: '',
            apoderado_nombre: '',
            apoderado_celular: '',
            observaciones: '',
        });
        setIsDialogOpen(true);
    };

    const openEditDialog = (student: StudentType) => {
        setEditingStudent(student);
        setData({
            dni: student.dni,
            nombres: student.nombres,
            apellidos: student.apellidos,
            celular: student.celular,
            direccion: student.direccion || '',
            fecha_nacimiento: student.fecha_nacimiento || '',
            apoderado_nombre: student.apoderado_nombre || '',
            apoderado_celular: student.apoderado_celular || '',
            observaciones: '',
        });
        setIsDialogOpen(true);
    };

    const handleSubmit = () => {
        if (editingStudent) {
            put(students.update.url({ student: editingStudent.id }), {
                onSuccess: () => setIsDialogOpen(false),
            });
        } else {
            post(students.store.url(), {
                onSuccess: () => setIsDialogOpen(false),
            });
        }
    };

    const handleDelete = () => {
        if (!deleteStudent) return;
        router.delete(students.destroy.url({ student: deleteStudent.id }), {
            onSuccess: () => setDeleteStudent(null),
        });
    };

    return (
        <>
            <Head title="Estudiantes" />

            <div className="space-y-6">
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-2xl font-semibold tracking-tight">Estudiantes</h1>
                        <p className="text-sm text-muted-foreground">
                            {studentsData.total} estudiante{studentsData.total !== 1 ? 's' : ''} registrado{studentsData.total !== 1 ? 's' : ''}
                        </p>
                    </div>
                    <Button onClick={openCreateDialog} className="gap-2">
                        <Plus className="h-4 w-4" />
                        Nuevo Estudiante
                    </Button>
                </div>

                <Card>
                    <CardHeader className="pb-4">
                        <form onSubmit={handleSearch} className="flex items-center gap-2">
                            <div className="relative flex-1 max-w-md">
                                <Search className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                <Input
                                    placeholder="Buscar por nombre, apellido o DNI..."
                                    value={search}
                                    onChange={(e) => setSearch(e.target.value)}
                                    className="pl-9"
                                />
                            </div>
                            <Button type="submit" variant="secondary">Buscar</Button>
                            {filters.search && (
                                <Button
                                    type="button"
                                    variant="ghost"
                                    size="sm"
                                    onClick={() => window.location.href = students.index.url()}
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
                                        <th className="text-left py-3 px-4 text-xs font-medium uppercase tracking-wider text-muted-foreground">DNI</th>
                                        <th className="text-left py-3 px-4 text-xs font-medium uppercase tracking-wider text-muted-foreground">Nombre Completo</th>
                                        <th className="text-left py-3 px-4 text-xs font-medium uppercase tracking-wider text-muted-foreground">Celular</th>
                                        <th className="text-left py-3 px-4 text-xs font-medium uppercase tracking-wider text-muted-foreground">Apoderado</th>
                                        <th className="text-center py-3 px-4 text-xs font-medium uppercase tracking-wider text-muted-foreground">Matriculas</th>
                                        <th className="text-right py-3 px-4 text-xs font-medium uppercase tracking-wider text-muted-foreground">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {studentsData.data.length === 0 ? (
                                        <tr>
                                            <td colSpan={6} className="text-center py-12 text-muted-foreground">
                                                <Users className="h-12 w-12 mx-auto mb-4 opacity-30" />
                                                <p>No se encontraron estudiantes</p>
                                            </td>
                                        </tr>
                                    ) : (
                                        studentsData.data.map((student) => (
                                            <tr key={student.id} className="border-b border-border/50 hover:bg-muted/50 transition-colors">
                                                <td className="py-3 px-4 font-mono text-sm">{student.dni}</td>
                                                <td className="py-3 px-4 font-medium">{student.nombres} {student.apellidos}</td>
                                                <td className="py-3 px-4 text-sm">{student.celular}</td>
                                                <td className="py-3 px-4 text-sm">
                                                    {student.apoderado_nombre ? (
                                                        <div>
                                                            <div>{student.apoderado_nombre}</div>
                                                            <div className="text-xs text-muted-foreground">{student.apoderado_celular}</div>
                                                        </div>
                                                    ) : (
                                                        <span className="text-xs text-muted-foreground">Sin apoderado</span>
                                                    )}
                                                </td>
                                                <td className="py-3 px-4 text-center">
                                                    <span className="inline-flex items-center rounded-full bg-secondary px-2 py-0.5 text-xs font-medium">
                                                        {student.enrollments_count}
                                                    </span>
                                                </td>
                                                <td className="py-3 px-4 text-right">
                                                    <div className="flex items-center justify-end gap-1">
                                                        <Button
                                                            variant="ghost"
                                                            size="icon"
                                                            className="h-8 w-8"
                                                            onClick={() => openEditDialog(student)}
                                                        >
                                                            <Pencil className="h-4 w-4" />
                                                        </Button>
                                                        <Button
                                                            variant="ghost"
                                                            size="icon"
                                                            className="h-8 w-8 text-destructive/70 hover:text-destructive"
                                                            onClick={(e) => { e.stopPropagation(); setDeleteStudent(student); }}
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

                        {studentsData.last_page > 1 && (
                            <div className="flex items-center justify-between pt-4 border-t border-border">
                                <p className="text-sm text-muted-foreground">
                                    Mostrando {studentsData.from} a {studentsData.to} de {studentsData.total}
                                </p>
                                <div className="flex gap-2">
                                    {studentsData.current_page > 1 && (
                                        <Button
                                            variant="outline"
                                            size="sm"
                                            onClick={() => window.location.href = students.index.url({ query: { page: studentsData.current_page - 1, search: filters.search || undefined } })}
                                        >
                                            Anterior
                                        </Button>
                                    )}
                                    {studentsData.current_page < studentsData.last_page && (
                                        <Button
                                            variant="outline"
                                            size="sm"
                                            onClick={() => window.location.href = students.index.url({ query: { page: studentsData.current_page + 1, search: filters.search || undefined } })}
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
                            {editingStudent ? 'Editar Estudiante' : 'Nuevo Estudiante'}
                        </DialogTitle>
                    </DialogHeader>

                    <form onSubmit={(e) => { e.preventDefault(); handleSubmit(); }} className="space-y-6">
                        <div className="grid gap-4 sm:grid-cols-2">
                            <div className="space-y-2">
                                <Label htmlFor="dni">DNI *</Label>
                                <Input
                                    id="dni"
                                    value={data.dni}
                                    onChange={(e) => setData('dni', e.target.value)}
                                    placeholder="12345678"
                                    required
                                />
                                {errors.dni && <p className="text-sm text-destructive">{errors.dni}</p>}
                            </div>
                            <div className="space-y-2">
                                <Label htmlFor="celular">Celular *</Label>
                                <Input
                                    id="celular"
                                    value={data.celular}
                                    onChange={(e) => setData('celular', e.target.value)}
                                    placeholder="999 999 999"
                                    required
                                />
                                {errors.celular && <p className="text-sm text-destructive">{errors.celular}</p>}
                            </div>
                        </div>

                        <div className="grid gap-4 sm:grid-cols-2">
                            <div className="space-y-2">
                                <Label htmlFor="nombres">Nombres *</Label>
                                <Input
                                    id="nombres"
                                    value={data.nombres}
                                    onChange={(e) => setData('nombres', e.target.value)}
                                    placeholder="Maria Jose"
                                    required
                                />
                                {errors.nombres && <p className="text-sm text-destructive">{errors.nombres}</p>}
                            </div>
                            <div className="space-y-2">
                                <Label htmlFor="apellidos">Apellidos *</Label>
                                <Input
                                    id="apellidos"
                                    value={data.apellidos}
                                    onChange={(e) => setData('apellidos', e.target.value)}
                                    placeholder="Garcia Lopez"
                                    required
                                />
                                {errors.apellidos && <p className="text-sm text-destructive">{errors.apellidos}</p>}
                            </div>
                        </div>

                        <div className="grid gap-4 sm:grid-cols-2">
                            <div className="space-y-2">
                                <Label htmlFor="direccion">Direccion</Label>
                                <Input
                                    id="direccion"
                                    value={data.direccion}
                                    onChange={(e) => setData('direccion', e.target.value)}
                                    placeholder="Av. Peru 123, Juliaca"
                                />
                            </div>
                            <div className="space-y-2">
                                <Label htmlFor="fecha_nacimiento">Fecha de Nacimiento</Label>
                                <Input
                                    id="fecha_nacimiento"
                                    type="date"
                                    value={data.fecha_nacimiento}
                                    onChange={(e) => setData('fecha_nacimiento', e.target.value)}
                                />
                            </div>
                        </div>

                        <div className="border-t border-border pt-4">
                            <h3 className="text-sm font-medium mb-3">Datos del Apoderado</h3>
                            <div className="grid gap-4 sm:grid-cols-2">
                                <div className="space-y-2">
                                    <Label htmlFor="apoderado_nombre">Nombre del Apoderado</Label>
                                    <Input
                                        id="apoderado_nombre"
                                        value={data.apoderado_nombre}
                                        onChange={(e) => setData('apoderado_nombre', e.target.value)}
                                        placeholder="Juan Garcia"
                                    />
                                </div>
                                <div className="space-y-2">
                                    <Label htmlFor="apoderado_celular">Celular del Apoderado</Label>
                                    <Input
                                        id="apoderado_celular"
                                        value={data.apoderado_celular}
                                        onChange={(e) => setData('apoderado_celular', e.target.value)}
                                        placeholder="999 888 777"
                                    />
                                </div>
                            </div>
                        </div>

                        <DialogFooter>
                            <Button type="button" variant="outline" onClick={() => setIsDialogOpen(false)}>
                                Cancelar
                            </Button>
                            <Button type="submit" disabled={processing}>
                                {editingStudent ? 'Actualizar' : 'Crear Estudiante'}
                            </Button>
                        </DialogFooter>
                    </form>
                </DialogContent>
            </Dialog>

            <Dialog open={!!deleteStudent} onOpenChange={(open) => !open && setDeleteStudent(null)}>
                <DialogContent className="max-w-md">
                    <DialogHeader>
                        <DialogTitle>Eliminar Estudiante</DialogTitle>
                    </DialogHeader>
                    <p className="text-sm text-muted-foreground">
                        ¿Estás seguro de eliminar a <strong>{deleteStudent?.nombres} {deleteStudent?.apellidos}</strong>? Esta acción no se puede deshacer.
                    </p>
                    <DialogFooter>
                        <Button variant="outline" onClick={() => setDeleteStudent(null)}>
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

StudentsIndex.layout = {
    breadcrumbs: [
        { title: 'Dashboard', href: '/' },
        { title: 'Estudiantes', href: students.index.url() },
    ],
};
