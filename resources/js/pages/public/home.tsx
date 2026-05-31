import { Head, Link, usePage } from '@inertiajs/react';
import { CourseGrid } from '@/components/public/course-grid';
import { PublicFooter } from '@/components/public/public-footer';
import { PublicNavbar } from '@/components/public/public-navbar';
import { ArrowRight, Award, BookOpen, Clock, GraduationCap, Sparkles, Star, Users } from 'lucide-react';
import { Button } from '@/components/ui/button';

const HERO_IMAGE = 'https://images.unsplash.com/photo-1560066984-138dadb4c035?w=1920&q=80';
const MID_IMAGE = 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=1200&q=80';

export default function Home() {
    const { featuredCourses } = usePage<{ featuredCourses: any[] }>().props;

    return (
        <>
            <Head>
                <title>Bella Barbara Escuela de Belleza</title>
                <meta name="description" content="Academia de estetica y cosmetria. Cursos especializados en belleza, skincare y cosmetria. Certificados reconocidos en el sector." />
                <meta property="og:title" content="Bella Barbara Escuela de Belleza" />
            </Head>

            <div className="min-h-screen flex flex-col">
                <PublicNavbar />

                <main className="flex-1 -mt-16">
                    {/* Hero */}
                    <section className="relative min-h-screen flex items-center overflow-hidden">
                        <div
                            className="absolute inset-0 bg-cover bg-center bg-no-repeat"
                            style={{ backgroundImage: `url(${HERO_IMAGE})` }}
                        />
                        <div className="absolute inset-0 bg-black/65" />
                        <div className="absolute inset-0 bg-gradient-to-t from-black via-black/40 to-transparent" />

                        <div className="relative container mx-auto px-4 pt-32 pb-32">
                            <div className="max-w-3xl">
                                <div className="flex items-center gap-3 mb-6">
                                    <div className="h-px w-12 bg-gold/60" />
                                    <p className="text-xs font-medium uppercase tracking-[0.3em] text-gold-light">
                                        Academia de Estetica y Cosmetria
                                    </p>
                                </div>

                                <h1 className="font-heading text-4xl md:text-6xl lg:text-7xl font-light tracking-tight mb-6 leading-tight text-white">
                                    Transforma tu pasion por la belleza{' '}
                                    <span className="bg-gradient-to-r from-amber-300 via-yellow-400 to-amber-500 bg-clip-text text-transparent font-normal italic">
                                        en tu profesion
                                    </span>
                                </h1>

                                <p className="text-base md:text-lg text-zinc-300 mb-10 max-w-xl leading-relaxed">
                                    Aprende tecnicas profesionales de estetica, cosmetria y skincare
                                    con docentes expertos. Obten tu certificado reconocido en el sector.
                                </p>

                                <div className="flex flex-col sm:flex-row items-start gap-4">
                                    <Link href="/cursos">
                                        <Button size="lg" className="gap-2 uppercase tracking-wider text-xs bg-gold hover:bg-gold-dark text-black font-medium">
                                            Ver Cursos
                                            <ArrowRight className="h-4 w-4" />
                                        </Button>
                                    </Link>
                                    <Link href="/verificar-certificado">
                                        <Button variant="outline" size="lg" className="gap-2 uppercase tracking-wider text-xs border-white/30 text-white hover:bg-white/10 hover:border-white/50">
                                            <Award className="h-4 w-4" />
                                            Verificar Certificado
                                        </Button>
                                    </Link>
                                </div>

                                <div className="grid grid-cols-3 gap-8 mt-20 pt-8 border-t border-white/10">
                                    {[
                                        { value: '500+', label: 'Egresadas' },
                                        { value: '15+', label: 'Docentes' },
                                        { value: '98%', label: 'Empleabilidad' },
                                    ].map((stat, i) => (
                                        <div key={i}>
                                            <div className="font-heading text-3xl font-semibold text-gold-light">{stat.value}</div>
                                            <div className="text-xs uppercase tracking-wider text-zinc-500 mt-1">{stat.label}</div>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </div>
                    </section>

                    {/* Cursos Destacados */}
                    <section className="py-24 bg-black">
                        <div className="container mx-auto px-4">
                            <div className="flex items-end justify-between mb-12">
                                <div>
                                    <div className="flex items-center gap-3 mb-3">
                                        <div className="h-px w-8 bg-gold/50" />
                                        <p className="text-xs font-medium uppercase tracking-[0.25em] text-gold-light">Formacion</p>
                                    </div>
                                    <h2 className="font-heading text-3xl md:text-4xl font-semibold tracking-tight text-white">
                                        Nuestros Cursos
                                    </h2>
                                </div>
                                <Link href="/cursos" className="hidden md:block">
                                    <Button variant="ghost" className="gap-2 uppercase tracking-wider text-xs text-zinc-400 hover:text-gold-light">
                                        Ver Todos
                                        <ArrowRight className="h-4 w-4" />
                                    </Button>
                                </Link>
                            </div>

                            {featuredCourses && featuredCourses.length > 0 ? (
                                <CourseGrid courses={featuredCourses} />
                            ) : (
                                <div className="py-16 text-center bg-white/5 rounded-lg border border-white/10">
                                    <GraduationCap className="h-12 w-12 text-gold/30 mx-auto mb-4" />
                                    <p className="font-heading text-lg text-zinc-400 mb-2">
                                        Nuevos cursos proximamente
                                    </p>
                                    <p className="text-sm text-zinc-500">
                                        Estamos preparando especializaciones unicas para ti
                                    </p>
                                </div>
                            )}

                            <div className="mt-8 text-center md:hidden">
                                <Link href="/cursos">
                                    <Button variant="outline" className="gap-2 uppercase tracking-wider text-xs border-white/20 text-white hover:bg-white/5">
                                        Ver Todos los Cursos
                                        <ArrowRight className="h-4 w-4" />
                                    </Button>
                                </Link>
                            </div>
                        </div>
                    </section>

                    {/* Parallax image + quote */}
                    <section className="relative h-80 md:h-96 overflow-hidden">
                        <div
                            className="absolute inset-0 bg-cover bg-center bg-fixed bg-no-repeat"
                            style={{ backgroundImage: `url(${MID_IMAGE})` }}
                        />
                        <div className="absolute inset-0 bg-black/55" />
                        <div className="relative h-full flex items-center justify-center">
                            <div className="text-center px-4">
                                <Sparkles className="h-8 w-8 text-gold-light mx-auto mb-4" />
                                <p className="font-heading text-2xl md:text-3xl text-white font-light italic tracking-wide">
                                    &ldquo;La belleza comienza en el momento en que decides ser tu misma&rdquo;
                                </p>
                                <p className="text-xs uppercase tracking-[0.3em] text-gold-light mt-4">Coco Chanel</p>
                            </div>
                        </div>
                    </section>

                    {/* Por que elegirnos */}
                    <section className="py-24 bg-zinc-950">
                        <div className="container mx-auto px-4">
                            <div className="text-center mb-16">
                                <div className="flex items-center justify-center gap-3 mb-3">
                                    <div className="h-px w-8 bg-gold/50" />
                                    <p className="text-xs font-medium uppercase tracking-[0.25em] text-gold-light">Excelencia</p>
                                    <div className="h-px w-8 bg-gold/50" />
                                </div>
                                <h2 className="font-heading text-3xl md:text-4xl font-semibold tracking-tight text-white mb-4">
                                    Por que elegirnos
                                </h2>
                                <p className="text-zinc-400 max-w-2xl mx-auto leading-relaxed">
                                    Somos la academia de referencia en estetica y cosmetria, formando profesionales
                                    exitosos en el sector belleza.
                                </p>
                            </div>

                            <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                                {[
                                    {
                                        icon: Award,
                                        title: 'Certificados Oficiales',
                                        description: 'Certificaciones con codigo unico de verificacion oficial.',
                                    },
                                    {
                                        icon: Users,
                                        title: 'Grupos Reducidos',
                                        description: 'Atencion personalizada para un aprendizaje efectivo.',
                                    },
                                    {
                                        icon: BookOpen,
                                        title: 'Curricula Actualizada',
                                        description: 'Tecnicas y productos de ultima generacion.',
                                    },
                                    {
                                        icon: Clock,
                                        title: 'Horarios Flexibles',
                                        description: 'Adaptamos tu formacion a tu ritmo de vida.',
                                    },
                                ].map((item, index) => (
                                    <div
                                        key={index}
                                        className="group bg-black rounded-lg p-8 border border-white/10 hover:border-gold/30 transition-all duration-300 hover:shadow-lg hover:shadow-gold/5"
                                    >
                                        <div className="w-14 h-14 bg-gold/15 flex items-center justify-center mb-5 group-hover:bg-gold/25 transition-colors duration-300">
                                            <item.icon className="h-7 w-7 text-gold-light" />
                                        </div>
                                        <h3 className="font-heading font-semibold text-lg text-white mb-2">{item.title}</h3>
                                        <p className="text-sm text-zinc-400 leading-relaxed">{item.description}</p>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </section>

                    {/* Testimonios */}
                    <section className="py-24 bg-black">
                        <div className="container mx-auto px-4">
                            <div className="text-center mb-16">
                                <div className="flex items-center justify-center gap-3 mb-3">
                                    <div className="h-px w-8 bg-gold/50" />
                                    <p className="text-xs font-medium uppercase tracking-[0.25em] text-gold-light">Testimonios</p>
                                    <div className="h-px w-8 bg-gold/50" />
                                </div>
                                <h2 className="font-heading text-3xl md:text-4xl font-semibold tracking-tight text-white">
                                    Lo que dicen nuestras egresadas
                                </h2>
                            </div>

                            <div className="grid md:grid-cols-3 gap-6">
                                {[
                                    {
                                        name: 'Maria Fernandez',
                                        role: 'Egresada Cosmetria',
                                        text: 'Excelente formacion. Aprendi tecnicas actuales que me permiten trabajar en los mejores spas de la ciudad.',
                                        avatar: 'MF',
                                    },
                                    {
                                        name: 'Carmen Reyes',
                                        role: 'Egresada Estetica Facial',
                                        text: 'Los docentes son profesionales con experiencia real. Ya tengo mi propio consultorio.',
                                        avatar: 'CR',
                                    },
                                    {
                                        name: 'Lucia Mendoza',
                                        role: 'Egresada Skincare',
                                        text: 'El certificado me abrio muchas puertas. Muy recomendado para quienes buscan profesionalizarse.',
                                        avatar: 'LM',
                                    },
                                ].map((testimonial, index) => (
                                    <div
                                        key={index}
                                        className="bg-zinc-950 rounded-lg p-8 border border-white/5 hover:border-gold/20 transition-all duration-300"
                                    >
                                        <div className="flex items-center gap-1 mb-5">
                                            {[...Array(5)].map((_, i) => (
                                                <Star key={i} className="h-4 w-4 fill-gold text-gold" />
                                            ))}
                                        </div>
                                        <p className="text-zinc-400 mb-6 italic leading-relaxed">&ldquo;{testimonial.text}&rdquo;</p>
                                        <div className="flex items-center gap-3 pt-4 border-t border-white/10">
                                            <div className="w-11 h-11 bg-gold/20 flex items-center justify-center text-gold-light font-semibold text-sm">
                                                {testimonial.avatar}
                                            </div>
                                            <div>
                                                <p className="font-heading font-semibold text-white">{testimonial.name}</p>
                                                <p className="text-xs uppercase tracking-wider text-zinc-500">{testimonial.role}</p>
                                            </div>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </section>

                    {/* CTA Final */}
                    <section className="relative py-32 bg-zinc-950 overflow-hidden">
                        <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-gold/15 via-transparent to-transparent" />
                        <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_bottom_left,_var(--tw-gradient-stops))] from-gold/8 via-transparent to-transparent" />
                        <div className="relative container mx-auto px-4 text-center">
                            <div className="flex items-center justify-center gap-3 mb-4">
                                <div className="h-px w-8 bg-gold/40" />
                                <p className="text-xs font-medium uppercase tracking-[0.25em] text-gold-light">Comienza hoy</p>
                                <div className="h-px w-8 bg-gold/40" />
                            </div>
                            <h2 className="font-heading text-3xl md:text-5xl font-semibold text-white mb-4">
                                Lista para comenzar tu{' '}
                                <span className="bg-gradient-to-r from-amber-300 via-yellow-400 to-amber-500 bg-clip-text text-transparent italic">
                                    carrera en belleza
                                </span>
                                ?
                            </h2>
                            <p className="text-zinc-400 mb-10 max-w-2xl mx-auto leading-relaxed">
                                Unete a nuestra comunidad de profesionales y transforma tu pasion en tu profesion.
                            </p>
                            <div className="flex flex-col sm:flex-row items-center justify-center gap-4">
                                <Link href="/cursos">
                                    <Button size="lg" className="gap-2 uppercase tracking-wider text-xs bg-gold hover:bg-gold-dark text-black font-medium">
                                        Ver Cursos
                                        <ArrowRight className="h-4 w-4" />
                                    </Button>
                                </Link>
                                <Link href="/register">
                                    <Button size="lg" variant="outline" className="gap-2 uppercase tracking-wider text-xs border-white/30 text-white hover:bg-white/10 hover:border-white/50">
                                        Registrarme
                                    </Button>
                                </Link>
                            </div>
                        </div>
                    </section>
                </main>

                <PublicFooter />
            </div>
        </>
    );
}
