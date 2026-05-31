import { Link } from '@inertiajs/react';
import { Award, Menu } from 'lucide-react';
import { useLayoutEffect, useState } from 'react';
import { Button } from '@/components/ui/button';
import { Sheet, SheetContent, SheetTrigger } from '@/components/ui/sheet';

export function PublicNavbar() {
    const [isOpen, setIsOpen] = useState(false);
    const [scrolled, setScrolled] = useState(false);

    useLayoutEffect(() => {
        const onScroll = () => setScrolled(window.scrollY > 20);
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
        return () => window.removeEventListener('scroll', onScroll);
    }, []);

    const navItems = [
        { title: 'Inicio', href: '/' },
        { title: 'Cursos', href: '/cursos' },
        { title: 'Verificar Certificado', href: '/verificar-certificado' },
    ];

    return (
        <header
            className={`fixed top-0 z-50 w-full transition-all duration-300 ${
                scrolled
                    ? 'bg-black/95 backdrop-blur border-b border-white/10 shadow-lg shadow-black/50'
                    : 'bg-transparent'
            }`}
        >
            <div className="container mx-auto flex h-16 items-center justify-between px-4">
                <Link href="/" className="flex items-center gap-2.5">
                    <Award className="h-7 w-7 text-gold-light" />
                    <span className="text-lg font-heading font-semibold tracking-tight text-white">
                        Bella Barbara
                    </span>
                </Link>

                <nav className="hidden md:flex items-center gap-8">
                    {navItems.map((item) => (
                        <Link
                            key={item.href}
                            href={item.href}
                            className="text-xs font-medium uppercase tracking-widest text-zinc-400 hover:text-gold-light transition-colors"
                        >
                            {item.title}
                        </Link>
                    ))}
                </nav>

                <div className="hidden md:flex items-center gap-3">
                    <Link href="/login">
                        <Button variant="ghost" size="sm" className="text-xs uppercase tracking-widest text-zinc-400 hover:text-white hover:bg-white/5">
                            Iniciar Sesion
                        </Button>
                    </Link>
                    <Link href="/register">
                        <Button size="sm" className="text-xs uppercase tracking-widest bg-gold hover:bg-gold-dark text-black font-medium">
                            Registrarse
                        </Button>
                    </Link>
                </div>

                <Sheet open={isOpen} onOpenChange={setIsOpen}>
                    <SheetTrigger asChild className="md:hidden">
                        <Button variant="ghost" size="icon" className="text-white">
                            <Menu className="h-5 w-5" />
                            <span className="sr-only">Abrir menu</span>
                        </Button>
                    </SheetTrigger>
                    <SheetContent side="right" className="w-72 bg-black border-white/10">
                        <div className="flex flex-col gap-6 mt-8">
                            <div className="flex items-center gap-2">
                                <Award className="h-6 w-6 text-gold-light" />
                                <span className="font-heading font-semibold text-lg text-white">Bella Barbara</span>
                            </div>

                            <nav className="flex flex-col gap-4">
                                {navItems.map((item) => (
                                    <Link
                                        key={item.href}
                                        href={item.href}
                                        onClick={() => setIsOpen(false)}
                                        className="text-xs font-medium uppercase tracking-widest text-zinc-400 hover:text-gold-light transition-colors"
                                    >
                                        {item.title}
                                    </Link>
                                ))}
                            </nav>

                            <hr className="my-2 border-white/10" />

                            <div className="flex flex-col gap-3">
                                <Link href="/login" onClick={() => setIsOpen(false)}>
                                    <Button variant="outline" className="w-full text-xs uppercase tracking-widest border-white/20 text-white hover:bg-white/5">
                                        Iniciar Sesion
                                    </Button>
                                </Link>
                                <Link href="/register" onClick={() => setIsOpen(false)}>
                                    <Button className="w-full text-xs uppercase tracking-widest bg-gold hover:bg-gold-dark text-black font-medium">
                                        Registrarse
                                    </Button>
                                </Link>
                            </div>
                        </div>
                    </SheetContent>
                </Sheet>
            </div>
        </header>
    );
}
