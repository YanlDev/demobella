import { Head, usePage } from '@inertiajs/react';
import { Award, Search, XCircle } from 'lucide-react';
import { useState } from 'react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { PublicFooter } from '@/components/public/public-footer';
import { PublicNavbar } from '@/components/public/public-navbar';

export default function VerifyCertificate() {
    const { codigo } = usePage<{ codigo?: string }>().props;
    const [searchCode, setSearchCode] = useState('');
    const [error, setError] = useState('');

    const handleSearch = (e: React.FormEvent) => {
        e.preventDefault();
        const code = searchCode.trim().toUpperCase();

        if (!code) {
            setError('Por favor ingresa un código de certificado.');
            return;
        }

        if (code.length < 6) {
            setError('El código debe tener al menos 6 caracteres.');
            return;
        }

        setError('');
        window.location.href = `/verificar-certificado/${code}`;
    };

    return (
        <>
            <Head>
                <title>Verificar Certificado - Bella Bárbara</title>
                <meta name="description" content="Verifica la autenticidad de un certificado emitido por Bella Bárbara Escuela de Belleza." />
            </Head>

            <div className="min-h-screen flex flex-col">
                <PublicNavbar />

                <main className="flex-1 py-12">
                    <div className="container mx-auto px-4">
                        <div className="mx-auto max-w-md">
                            <div className="mb-8 text-center">
                                <div className="mx-auto mb-4 flex h-16 w-16 items-center justify-center bg-gold/10">
                                    <Award className="h-8 w-8 text-gold" />
                                </div>
                                <h1 className="font-heading text-3xl font-semibold">Verificar Certificado</h1>
                                <p className="text-xs uppercase tracking-wider text-muted-foreground mt-2">
                                    Bella Bárbara Escuela de Belleza
                                </p>
                            </div>

                            <Card className="rounded-sm">
                                <CardHeader>
                                    <CardTitle className="font-heading text-lg text-center">
                                        Ingresa el código de tu certificado
                                    </CardTitle>
                                </CardHeader>
                                <CardContent>
                                    <form onSubmit={handleSearch} className="space-y-4">
                                        <div className="space-y-2">
                                            <Label htmlFor="codigo" className="text-xs uppercase tracking-wider">Código de Certificado</Label>
                                            <div className="flex gap-2">
                                                <Input
                                                    id="codigo"
                                                    type="text"
                                                    placeholder="Ej: ABC123XYZ"
                                                    value={searchCode}
                                                    onChange={(e) => setSearchCode(e.target.value.toUpperCase())}
                                                    className="font-mono text-lg tracking-wider"
                                                    maxLength={20}
                                                />
                                            </div>
                                            {error && (
                                                <p className="text-sm text-destructive flex items-center gap-1">
                                                    <XCircle className="h-4 w-4" />
                                                    {error}
                                                </p>
                                            )}
                                            <p className="text-xs text-muted-foreground leading-relaxed">
                                                El código aparece en tu certificado o en el código QR.
                                            </p>
                                        </div>

                                        <Button type="submit" className="w-full gap-2 uppercase tracking-wider text-xs" size="lg">
                                            <Search className="h-4 w-4" />
                                            Verificar
                                        </Button>
                                    </form>
                                </CardContent>
                            </Card>

                            <div className="mt-8 text-center space-y-2">
                                <p className="text-sm text-muted-foreground leading-relaxed">
                                    ¿No tienes el código? Revisa tu certificado físico o digital.
                                </p>
                                <p className="text-sm text-muted-foreground leading-relaxed">
                                    También puedes escanear el código QR en tu certificado.
                                </p>
                            </div>
                        </div>
                    </div>
                </main>

                <PublicFooter />
            </div>
        </>
    );
}