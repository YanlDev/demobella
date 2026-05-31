import { Award, Mail, MapPin, Phone, Clock } from 'lucide-react';
import { Link } from '@inertiajs/react';

export function PublicFooter() {
    return (
        <footer className="bg-black border-t border-white/10">
            <div className="container mx-auto px-4 py-16">
                <div className="grid gap-10 md:grid-cols-4">
                    <div className="space-y-4">
                        <div className="flex items-center gap-2">
                            <Award className="h-8 w-8 text-gold-light" />
                            <span className="text-xl font-heading font-semibold text-white">
                                Bella Barbara
                            </span>
                        </div>
                        <p className="text-sm text-zinc-400 leading-relaxed">
                            Escuela de belleza. Formacion profesional en estetica, cosmetria y belleza.
                        </p>
                    </div>

                    <div>
                        <h4 className="text-xs font-medium uppercase tracking-widest text-gold-light mb-5">Contacto</h4>
                        <ul className="space-y-3 text-sm text-zinc-400">
                            <li className="flex items-center gap-2">
                                <MapPin className="h-4 w-4 text-zinc-500" />
                                <span>Jr. Bolivar 128, Juliaca</span>
                            </li>
                            <li className="flex items-center gap-2">
                                <Phone className="h-4 w-4 text-zinc-500" />
                                <span>914 331 708</span>
                            </li>
                            <li className="flex items-center gap-2">
                                <Mail className="h-4 w-4 text-zinc-500" />
                                <span>info@bellabarbara.edu.pe</span>
                            </li>
                        </ul>
                    </div>

                    <div>
                        <h4 className="text-xs font-medium uppercase tracking-widest text-gold-light mb-5">Horarios</h4>
                        <ul className="space-y-2 text-sm text-zinc-400">
                            <li className="flex items-center gap-2">
                                <Clock className="h-4 w-4 text-zinc-500" />
                                <span>Lun - Vie: 8:00 - 20:00</span>
                            </li>
                            <li className="flex items-center gap-2">
                                <Clock className="h-4 w-4 text-zinc-500" />
                                <span>Sabados: 9:00 - 14:00</span>
                            </li>
                            <li className="flex items-center gap-2">
                                <Clock className="h-4 w-4 text-zinc-500" />
                                <span>Domingos: Cerrado</span>
                            </li>
                        </ul>
                    </div>

                    <div>
                        <h4 className="text-xs font-medium uppercase tracking-widest text-gold-light mb-5">Enlaces</h4>
                        <ul className="space-y-2 text-sm text-zinc-400">
                            <li>
                                <Link href="/cursos" className="hover:text-white transition-colors">
                                    Cursos
                                </Link>
                            </li>
                            <li>
                                <Link href="/verificar-certificado" className="hover:text-white transition-colors">
                                    Verificar Certificado
                                </Link>
                            </li>
                            <li>
                                <Link href="/login" className="hover:text-white transition-colors">
                                    Iniciar Sesion
                                </Link>
                            </li>
                        </ul>
                    </div>
                </div>

                <div className="my-10 h-px bg-gradient-to-r from-transparent via-gold/30 to-transparent" />

                <div className="flex flex-col items-center justify-between gap-4 text-xs text-zinc-500 md:flex-row">
                    <p>2026 Bella Barbara Escuela de Belleza. Todos los derechos reservados.</p>
                    <div className="flex gap-4">
                        <a href="#" className="hover:text-gold-light transition-colors uppercase tracking-wider">
                            Terminos
                        </a>
                        <a href="#" className="hover:text-gold-light transition-colors uppercase tracking-wider">
                            Privacidad
                        </a>
                    </div>
                </div>
            </div>
        </footer>
    );
}
