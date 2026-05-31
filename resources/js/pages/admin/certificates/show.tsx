import { Form, Head, usePage } from '@inertiajs/react';
import { ArrowLeft, Award, CheckCircle, Download, QrCode, RefreshCw, ShieldCheck } from 'lucide-react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';

export default function CertificatesShow() {
    const { certificate } = usePage<{ certificate: any }>().props;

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

    const getTypeBadgeVariant = (tipo: string) => {
        switch (tipo) {
            case 'excelencia':
                return 'default';
            case 'aprobacion':
                return 'secondary';
            default:
                return 'outline';
        }
    };

    return (
        <>
            <Head title={`Certificado ${certificate.codigo}`} />

            <div className="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
                <div className="flex items-center justify-between">
                    <div className="flex items-center gap-4">
                        <Button variant="ghost" size="sm" asChild>
                            <a href="/certificates">
                                <ArrowLeft className="mr-2 h-4 w-4" />
                                Volver
                            </a>
                        </Button>
                        <div>
                            <h1 className="text-2xl font-bold">
                                Certificado {certificate.codigo}
                            </h1>
                            <p className="text-muted-foreground text-sm">
                                Detalle del certificado emitido
                            </p>
                        </div>
                    </div>
                    <div className="flex gap-2">
                        <Button variant="outline" asChild>
                            <a href={`/certificates/${certificate.id}/download`} target="_blank">
                                <Download className="mr-2 h-4 w-4" />
                                Descargar PDF
                            </a>
                        </Button>
                        <Form action={`/certificates/${certificate.id}/regenerate`} method="post">
                            <Button variant="outline" type="submit">
                                <RefreshCw className="mr-2 h-4 w-4" />
                                Regenerar PDF
                            </Button>
                        </Form>
                    </div>
                </div>

                <div className="grid gap-6 md:grid-cols-2">
                    <Card>
                        <CardHeader>
                            <CardTitle className="flex items-center gap-2">
                                <Award className="h-5 w-5" />
                                Información del Certificado
                            </CardTitle>
                        </CardHeader>
                        <CardContent className="space-y-4">
                            <div className="flex items-center justify-between">
                                <span className="text-muted-foreground">Código:</span>
                                <span className="font-mono font-medium">{certificate.codigo}</span>
                            </div>
                            <div className="flex items-center justify-between">
                                <span className="text-muted-foreground">Tipo:</span>
                                <Badge variant={getTypeBadgeVariant(certificate.tipo)}>
                                    {getTypeLabel(certificate.tipo)}
                                </Badge>
                            </div>
                            <div className="flex items-center justify-between">
                                <span className="text-muted-foreground">Fecha de Emisión:</span>
                                <span>{new Date(certificate.fecha_emision).toLocaleDateString('es-ES')}</span>
                            </div>
                            {certificate.fecha_vencimiento && (
                                <div className="flex items-center justify-between">
                                    <span className="text-muted-foreground">Válido hasta:</span>
                                    <span>{new Date(certificate.fecha_vencimiento).toLocaleDateString('es-ES')}</span>
                                </div>
                            )}
                            {certificate.notas && (
                                <div className="rounded-lg border bg-muted/50 p-3">
                                    <p className="text-sm italic">"{certificate.notas}"</p>
                                </div>
                            )}
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle className="flex items-center gap-2">
                                <ShieldCheck className="h-5 w-5" />
                                Verificación
                            </CardTitle>
                        </CardHeader>
                        <CardContent className="space-y-4">
                            <div className="flex items-center gap-3 p-4 rounded-lg border bg-green-50 dark:bg-green-950/20 border-green-200 dark:border-green-900">
                                <CheckCircle className="h-8 w-8 text-green-600" />
                                <div>
                                    <p className="font-medium text-green-800 dark:text-green-400">
                                        Certificado Válido
                                    </p>
                                    <p className="text-sm text-green-600 dark:text-green-500">
                                        Este certificado ha sido emitido oficialmente
                                    </p>
                                </div>
                            </div>

                            <div className="flex flex-col items-center p-4 border rounded-lg">
                                <QrCode className="h-16 w-16 text-muted-foreground mb-2" />
                                <p className="text-sm text-muted-foreground mb-2">
                                    Verificación pública
                                </p>
                                <a
                                    href={`/verificar-certificado/${certificate.codigo}`}
                                    target="_blank"
                                    className="text-sm text-primary hover:underline break-all"
                                >
                                    {certificate.verification_url || `/verificar-certificado/${certificate.codigo}`}
                                </a>
                            </div>
                        </CardContent>
                    </Card>
                </div>

                <Card>
                    <CardHeader>
                        <CardTitle>Estudiante y Curso</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div className="grid gap-6 md:grid-cols-2">
                            <div className="space-y-3">
                                <h4 className="font-medium text-sm text-muted-foreground">ESTUDIANTE</h4>
                                <div className="flex items-center gap-3">
                                    <div className="h-12 w-12 rounded-full bg-muted flex items-center justify-center">
                                        <span className="text-lg font-medium">
                                            {certificate.enrollment?.student?.nombres?.[0]}
                                            {certificate.enrollment?.student?.apellidos?.[0]}
                                        </span>
                                    </div>
                                    <div>
                                        <p className="font-medium">
                                            {certificate.enrollment?.student?.nombres} {certificate.enrollment?.student?.apellidos}
                                        </p>
                                        <p className="text-sm text-muted-foreground">
                                            DNI: {certificate.enrollment?.student?.dni}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div className="space-y-3">
                                <h4 className="font-medium text-sm text-muted-foreground">CURSO</h4>
                                <div>
                                    <p className="font-medium">{certificate.enrollment?.group?.course?.nombre}</p>
                                    <p className="text-sm text-muted-foreground">
                                        Grupo: {certificate.enrollment?.group?.codigo} | Horario: {certificate.enrollment?.group?.horario}
                                    </p>
                                </div>
                            </div>

                            <div className="space-y-3">
                                <h4 className="font-medium text-sm text-muted-foreground">DOCENTE</h4>
                                <div>
                                    <p className="font-medium">
                                        {certificate.enrollment?.group?.teacher?.user?.name || certificate.enrollment?.group?.teacher?.especialidad}
                                    </p>
                                </div>
                            </div>

                            <div className="space-y-3">
                                <h4 className="font-medium text-sm text-muted-foreground">MATRÍCULA</h4>
                                <div>
                                    <p className="font-medium">#{certificate.enrollment?.id}</p>
                                    <p className="text-sm text-muted-foreground">
                                        Fecha: {new Date(certificate.enrollment?.fecha_inscripcion).toLocaleDateString('es-ES')}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </>
    );
}