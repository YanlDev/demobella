import { Head, Link, usePage } from '@inertiajs/react';
import { Award, ArrowLeft, CheckCircle, XCircle } from 'lucide-react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { PublicFooter } from '@/components/public/public-footer';
import { PublicNavbar } from '@/components/public/public-navbar';

export default function VerifyCertificateResult() {
    const { certificate, codigo } = usePage<{
        certificate: any;
        codigo: string;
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
            <Head>
                <title>Certificado {codigo} - Bella Bárbara</title>
                <meta name="description" content={`Verificación del certificado ${codigo} de Bella Bárbara Escuela de Belleza.`} />
            </Head>

            <div className="min-h-screen flex flex-col">
                <PublicNavbar />

                <main className="flex-1 py-12">
                    <div className="container mx-auto px-4">
                        <div className="mx-auto max-w-2xl">
                            <div className="mb-6">
                                <Link
                                    href="/verificar-certificado"
                                    className="inline-flex items-center gap-2 text-xs uppercase tracking-wider text-muted-foreground hover:text-gold transition-colors"
                                >
                                    <ArrowLeft className="h-4 w-4" />
                                    Buscar otro certificado
                                </Link>
                            </div>

                            {certificate ? (
                                <Card className="rounded-sm">
                                    <CardHeader>
                                        <CardTitle className="font-heading flex items-center justify-between">
                                            <span>Certificado Encontrado</span>
                                            <Badge variant="default" className="gap-1 uppercase tracking-wider text-[10px]">
                                                <CheckCircle className="h-3 w-3" />
                                                Válido
                                            </Badge>
                                        </CardTitle>
                                    </CardHeader>
                                    <CardContent className="space-y-6">
                                        <div className="p-6 text-center bg-gold/5" style={{ border: '0.5px solid #C9A227' }}>
                                            <CheckCircle className="mx-auto h-12 w-12 text-gold mb-3" />
                                            <p className="font-heading font-semibold text-lg text-gold-dark">
                                                Certificado Auténtico
                                            </p>
                                            <p className="text-sm text-muted-foreground mt-1 leading-relaxed">
                                                Este certificado fue emitido oficialmente por Bella Bárbara Escuela de Belleza.
                                            </p>
                                        </div>

                                        <div className="space-y-3">
                                            <div className="flex justify-between py-2" style={{ borderBottom: '0.5px solid var(--border)' }}>
                                                <span className="text-xs uppercase tracking-wider text-muted-foreground">Código</span>
                                                <span className="font-mono font-medium">{certificate.codigo}</span>
                                            </div>
                                            <div className="flex justify-between py-2" style={{ borderBottom: '0.5px solid var(--border)' }}>
                                                <span className="text-xs uppercase tracking-wider text-muted-foreground">Tipo</span>
                                                <span>{getTypeLabel(certificate.tipo)}</span>
                                            </div>
                                            <div className="flex justify-between py-2" style={{ borderBottom: '0.5px solid var(--border)' }}>
                                                <span className="text-xs uppercase tracking-wider text-muted-foreground">Estudiante</span>
                                                <span className="font-medium">
                                                    {certificate.enrollment?.student?.nombres} {certificate.enrollment?.student?.apellidos}
                                                </span>
                                            </div>
                                            <div className="flex justify-between py-2" style={{ borderBottom: '0.5px solid var(--border)' }}>
                                                <span className="text-xs uppercase tracking-wider text-muted-foreground">Curso</span>
                                                <span>{certificate.enrollment?.group?.course?.nombre}</span>
                                            </div>
                                            <div className="flex justify-between py-2" style={{ borderBottom: '0.5px solid var(--border)' }}>
                                                <span className="text-xs uppercase tracking-wider text-muted-foreground">Fecha de Emisión</span>
                                                <span>{new Date(certificate.fecha_emision).toLocaleDateString('es-ES')}</span>
                                            </div>
                                            {certificate.fecha_vencimiento && (
                                                <div className="flex justify-between py-2" style={{ borderBottom: '0.5px solid var(--border)' }}>
                                                    <span className="text-xs uppercase tracking-wider text-muted-foreground">Válido hasta</span>
                                                    <span>{new Date(certificate.fecha_vencimiento).toLocaleDateString('es-ES')}</span>
                                                </div>
                                            )}
                                            <div className="flex justify-between py-2">
                                                <span className="text-xs uppercase tracking-wider text-muted-foreground">Docente</span>
                                                <span>
                                                    {certificate.enrollment?.group?.teacher?.user?.name || certificate.enrollment?.group?.teacher?.especialidad}
                                                </span>
                                            </div>
                                        </div>

                                        {certificate.notas && (
                                            <div className="p-4 bg-secondary/50 text-center">
                                                <p className="italic text-muted-foreground leading-relaxed">"{certificate.notas}"</p>
                                            </div>
                                        )}
                                    </CardContent>
                                </Card>
                            ) : (
                                <Card className="rounded-sm">
                                    <CardContent className="py-12">
                                        <div className="text-center">
                                            <XCircle className="mx-auto h-16 w-16 text-destructive mb-4" />
                                            <h2 className="font-heading text-xl font-semibold text-destructive mb-2">
                                                Certificado No Encontrado
                                            </h2>
                                            <p className="text-muted-foreground mb-4 leading-relaxed">
                                                El código <span className="font-mono font-medium">{codigo}</span> no corresponde a ningún certificado registrado.
                                            </p>
                                            <p className="text-sm text-muted-foreground mb-6 leading-relaxed">
                                                Si crees que esto es un error, por favor contacta a Bella Bárbara Escuela de Belleza.
                                            </p>
                                            <Link
                                                href="/verificar-certificado"
                                                className="inline-flex items-center gap-2 text-xs uppercase tracking-wider text-gold hover:text-gold-dark transition-colors"
                                            >
                                                <ArrowLeft className="h-4 w-4" />
                                                Buscar otro certificado
                                            </Link>
                                        </div>
                                    </CardContent>
                                </Card>
                            )}
                        </div>
                    </div>
                </main>

                <PublicFooter />
            </div>
        </>
    );
}