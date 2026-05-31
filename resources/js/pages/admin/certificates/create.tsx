import { Form, Head, usePage } from '@inertiajs/react';
import { Award, ArrowLeft, CheckCircle } from 'lucide-react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import InputError from '@/components/input-error';

export default function CertificatesCreate() {
    const { enrollments, certificateTypes } = usePage<{
        enrollments: any[];
        certificateTypes: { value: string; name: string }[];
    }>().props;

    const getTypeLabel = (tipo: string) => {
        switch (tipo) {
            case 'participacion':
                return 'Participación';
            case 'aprobacion':
                return 'Aprobación';
            case 'excelencia':
                return 'Excelencia';
            default:
                return tipo;
        }
    };

    return (
        <>
            <Head title="Emitir Certificado" />

            <div className="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
                <div className="flex items-center gap-4">
                    <Button variant="ghost" size="sm" asChild>
                        <a href="/certificates">
                            <ArrowLeft className="mr-2 h-4 w-4" />
                            Volver
                        </a>
                    </Button>
                    <div>
                        <h1 className="text-2xl font-bold">Emitir Certificado</h1>
                        <p className="text-muted-foreground text-sm">
                            Generar un nuevo certificado para un estudiante
                        </p>
                    </div>
                </div>

                <Card>
                    <CardHeader>
                        <CardTitle className="flex items-center gap-2">
                            <Award className="h-5 w-5" />
                            Datos del Certificado
                        </CardTitle>
                    </CardHeader>
                    <CardContent>
                        <Form
                            action="/certificates"
                            method="post"
                            className="flex flex-col gap-6"
                        >
                            {({ errors }) => (
                                <>
                                    <div className="grid gap-6 md:grid-cols-2">
                                        <div className="flex flex-col gap-2">
                                            <Label htmlFor="matricula_id">
                                                Estudiante Graduado *
                                            </Label>
                                            <select
                                                id="matricula_id"
                                                name="matricula_id"
                                                required
                                                className="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                                            >
                                                <option value="">Seleccionar estudiante...</option>
                                                {enrollments.map((enrollment: any) => (
                                                    <option key={enrollment.id} value={enrollment.id}>
                                                        {enrollment.student?.nombres} {enrollment.student?.apellidos}
                                                        {' - '}
                                                        {enrollment.group?.course?.nombre}
                                                        {' ('}
                                                        {enrollment.group?.codigo}
                                                        {')'}
                                                    </option>
                                                ))}
                                            </select>
                                            <InputError message={errors.matricula_id} />
                                            {enrollments.length === 0 && (
                                                <p className="text-xs text-muted-foreground">
                                                    No hay estudiantes graduados con todos los requisitos cumplidos
                                                </p>
                                            )}
                                        </div>

                                        <div className="flex flex-col gap-2">
                                            <Label htmlFor="tipo">
                                                Tipo de Certificado *
                                            </Label>
                                            <select
                                                id="tipo"
                                                name="tipo"
                                                required
                                                className="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                                            >
                                                <option value="">Seleccionar tipo...</option>
                                                {certificateTypes.map((type: any) => (
                                                    <option key={type.value} value={type.value}>
                                                        {getTypeLabel(type.value)}
                                                    </option>
                                                ))}
                                            </select>
                                            <InputError message={errors.tipo} />
                                        </div>
                                    </div>

                                    <div className="flex flex-col gap-2">
                                        <Label htmlFor="notas">
                                            Notas (opcional)
                                        </Label>
                                        <textarea
                                            id="notas"
                                            name="notas"
                                            rows={3}
                                            maxLength={500}
                                            placeholder="Observaciones o felicitaciones especiales..."
                                            className="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                                        />
                                        <InputError message={errors.notas} />
                                    </div>

                                    <div className="flex flex-col gap-2 md:w-1/2">
                                        <Label htmlFor="fecha_vencimiento">
                                            Fecha de Vencimiento (opcional)
                                        </Label>
                                        <input
                                            type="date"
                                            id="fecha_vencimiento"
                                            name="fecha_vencimiento"
                                            min={new Date().toISOString().split('T')[0]}
                                            className="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                                        />
                                        <InputError message={errors.fecha_vencimiento} />
                                        <p className="text-xs text-muted-foreground">
                                            Dejar en blanco si no tiene vencimiento
                                        </p>
                                    </div>

                                    <div className="rounded-lg border bg-muted/50 p-4">
                                        <h4 className="font-medium mb-2 flex items-center gap-2">
                                            <CheckCircle className="h-4 w-4 text-green-600" />
                                            Requisitos para emitir certificado:
                                        </h4>
                                        <ul className="text-sm text-muted-foreground space-y-1">
                                            <li>• Estudiante con estado "graduado"</li>
                                            <li>• Sin pagos pendientes</li>
                                            <li>• Grupo con al menos 80% de sesiones completadas</li>
                                        </ul>
                                    </div>

                                    <div className="flex justify-end gap-4">
                                        <Button variant="outline" asChild>
                                            <a href="/certificates">Cancelar</a>
                                        </Button>
                                        <Button type="submit">
                                            <Award className="mr-2 h-4 w-4" />
                                            Emitir Certificado
                                        </Button>
                                    </div>
                                </>
                            )}
                        </Form>
                    </CardContent>
                </Card>
            </div>
        </>
    );
}