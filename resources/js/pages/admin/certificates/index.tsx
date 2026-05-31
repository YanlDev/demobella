import { Head, Link, usePage } from '@inertiajs/react';
import { Award, Download, Eye, FileText, Plus } from 'lucide-react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';

export default function CertificatesIndex() {
    const { certificates } = usePage<{ certificates: any }>().props;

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
            <Head title="Certificados" />

            <div className="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-2xl font-bold">Certificados</h1>
                        <p className="text-muted-foreground text-sm">
                            Gestión de certificados emitidos
                        </p>
                    </div>
                    <Button asChild>
                        <Link href="/certificates/create">
                            <Plus className="mr-2 h-4 w-4" />
                            Emitir Certificado
                        </Link>
                    </Button>
                </div>

                {certificates.data.length === 0 ? (
                    <Card>
                        <CardContent className="flex flex-col items-center justify-center py-12">
                            <Award className="h-12 w-12 text-muted-foreground mb-4" />
                            <p className="text-muted-foreground">
                                No hay certificados emitidos aún
                            </p>
                        </CardContent>
                    </Card>
                ) : (
                    <Card>
                        <CardHeader>
                            <CardTitle className="flex items-center gap-2">
                                <FileText className="h-5 w-5" />
                                Lista de Certificados ({certificates.total})
                            </CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div className="overflow-x-auto">
                                <table className="w-full text-sm">
                                    <thead>
                                        <tr className="border-b">
                                            <th className="text-left py-3 px-4 font-medium">Código</th>
                                            <th className="text-left py-3 px-4 font-medium">Estudiante</th>
                                            <th className="text-left py-3 px-4 font-medium">Curso</th>
                                            <th className="text-left py-3 px-4 font-medium">Tipo</th>
                                            <th className="text-left py-3 px-4 font-medium">Fecha Emisión</th>
                                            <th className="text-right py-3 px-4 font-medium">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {certificates.data.map((cert: any) => (
                                            <tr key={cert.id} className="border-b hover:bg-muted/50">
                                                <td className="py-3 px-4 font-mono text-sm">
                                                    {cert.codigo}
                                                </td>
                                                <td className="py-3 px-4">
                                                    {cert.enrollment?.student?.nombres} {cert.enrollment?.student?.apellidos}
                                                </td>
                                                <td className="py-3 px-4">
                                                    {cert.enrollment?.group?.course?.nombre}
                                                </td>
                                                <td className="py-3 px-4">
                                                    <Badge variant={getTypeBadgeVariant(cert.tipo)}>
                                                        {getTypeLabel(cert.tipo)}
                                                    </Badge>
                                                </td>
                                                <td className="py-3 px-4">
                                                    {new Date(cert.fecha_emision).toLocaleDateString('es-ES')}
                                                </td>
                                                <td className="py-3 px-4">
                                                    <div className="flex items-center justify-end gap-2">
                                                        <Button variant="ghost" size="sm" asChild>
                                                            <Link href={`/certificates/${cert.id}`}>
                                                                <Eye className="h-4 w-4" />
                                                            </Link>
                                                        </Button>
                                                        <Button variant="ghost" size="sm" asChild>
                                                            <a href={`/certificates/${cert.id}/download`} target="_blank">
                                                                <Download className="h-4 w-4" />
                                                            </a>
                                                        </Button>
                                                    </div>
                                                </td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>

                            {certificates.last_page > 1 && (
                                <div className="mt-4 flex items-center justify-between">
                                    <p className="text-sm text-muted-foreground">
                                        Mostrando {certificates.from} a {certificates.to} de {certificates.total} resultados
                                    </p>
                                    <div className="flex gap-2">
                                        {certificates.current_page > 1 && (
                                            <Button variant="outline" size="sm" asChild>
                                                <Link href={certificates.prev_page_url}>
                                                    Anterior
                                                </Link>
                                            </Button>
                                        )}
                                        {certificates.current_page < certificates.last_page && (
                                            <Button variant="outline" size="sm" asChild>
                                                <Link href={certificates.next_page_url}>
                                                    Siguiente
                                                </Link>
                                            </Button>
                                        )}
                                    </div>
                                </div>
                            )}
                        </CardContent>
                    </Card>
                )}
            </div>
        </>
    );
}