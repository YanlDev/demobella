import { Link } from '@inertiajs/react';
import { ArrowRight, Award, Clock, Users } from 'lucide-react';
import { Button } from '@/components/ui/button';

export function Hero() {
    return (
        <section className="relative overflow-hidden bg-gradient-to-b from-slate-50 to-white py-20 md:py-32">
            <div className="container mx-auto px-4">
                <div className="mx-auto max-w-3xl text-center">
                    <h1 className="mb-6 text-4xl font-bold tracking-tight sm:text-5xl md:text-6xl">
                        Transforma tu pasión por la estética en una{' '}
                        <span className="text-primary">profesión certificada</span>
                    </h1>
                    <p className="mb-8 text-lg text-muted-foreground sm:text-xl">
                        Cursos especializados en estética, belleza y bienestar. Aprende de
                        expertos y obtén certificados reconocidos en el sector.
                    </p>
                    <div className="flex flex-col items-center justify-center gap-4 sm:flex-row">
                        <Link href="/cursos">
                            <Button size="lg" className="gap-2">
                                Ver Cursos
                                <ArrowRight className="h-4 w-4" />
                            </Button>
                        </Link>
                        <Link href="/verificar-certificado/test">
                            <Button variant="outline" size="lg" className="gap-2">
                                Verificar Certificado
                            </Button>
                        </Link>
                    </div>
                </div>

                <div className="mt-16 grid gap-8 sm:grid-cols-3">
                    <div className="flex flex-col items-center text-center">
                        <div className="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-primary/10">
                            <Award className="h-7 w-7 text-primary" />
                        </div>
                        <h3 className="mb-2 text-lg font-semibold">Certificados Reconocidos</h3>
                        <p className="text-sm text-muted-foreground">
                            Obtén certificaciones válidas para trabajar en el sector estético
                        </p>
                    </div>
                    <div className="flex flex-col items-center text-center">
                        <div className="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-primary/10">
                            <Users className="h-7 w-7 text-primary" />
                        </div>
                        <h3 className="mb-2 text-lg font-semibold">Docentes Expertos</h3>
                        <p className="text-sm text-muted-foreground">
                            Aprende de profesionales con años de experiencia en el sector
                        </p>
                    </div>
                    <div className="flex flex-col items-center text-center">
                        <div className="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-primary/10">
                            <Clock className="h-7 w-7 text-primary" />
                        </div>
                        <h3 className="mb-2 text-lg font-semibold">Horarios Flexibles</h3>
                        <p className="text-sm text-muted-foreground">
                            Adapta tu aprendizaje a tu ritmo con horarios flexibles
                        </p>
                    </div>
                </div>
            </div>
        </section>
    );
}