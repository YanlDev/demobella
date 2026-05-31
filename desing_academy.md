# Design System — Bella Bárbara Escuela de Belleza

> **Filosofía:** "Lujo accesible" — negro cálido + oro que brilla. Una identidad que eleva sin intimidar.

---

## Tipografía

| Rol | Fuente | Peso | Tamaño | Uso |
|-----|--------|------|--------|-----|
| Display | Cormorant Garamond | Light 300 | 32–48px | Hero, titulares principales |
| Heading | Cormorant Garamond | SemiBold 600 | 22–28px | Títulos de sección, nombres de cursos |
| Eyebrow | Jost | Medium 500 | 11px | Categorías, etiquetas, subtítulos (letter-spacing: 0.25em, uppercase) |
| Body | Jost | Light 300 | 14–16px | Texto corrido, descripciones (line-height: 1.7) |
| UI / Label | Jost | Regular 400 | 12–13px | Formularios, navegación, metadatos |
| Caption | Jost | Regular 400 | 11–12px | Notas, datos de contacto, fechas |

```css
/* Google Fonts import */
@import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300&family=Jost:wght@300;400;500;600&display=swap');

--font-display: 'Cormorant Garamond', serif;
--font-body:    'Jost', sans-serif;
```

---

## Paleta de Colores

### Tokens principales

```css
:root {
  /* Oro */
  --color-gold:        #C9A227;  /* Primario — CTAs, acentos */
  --color-gold-light:  #EDD98A;  /* Hover, acentos suaves */
  --color-gold-dark:   #8C6E1A;  /* Active, énfasis fuerte */

  /* Neutros cálidos — Modo Claro */
  --color-ebony:       #1A1209;  /* Texto principal, headings */
  --color-brown:       #4A3C28;  /* Texto secundario */
  --color-cream:       #FFFBF2;  /* Fondo principal */
  --color-parchment:   #F5EDD8;  /* Superficies, cards */
  --color-sand:        #D4C9A8;  /* Bordes, divisores */

  /* Modo Oscuro */
  --color-dark-base:   #0D0A04;  /* Fondo base absoluto */
  --color-dark-bg:     #1A1209;  /* Fondo principal oscuro */
  --color-dark-surface:#231A09;  /* Cards, superficies */
  --color-dark-border: #3D2E14;  /* Bordes en oscuro */
  --color-dark-muted:  #A89060;  /* Texto secundario oscuro */
  --color-dark-text:   #E8D5A0;  /* Texto principal oscuro */

  /* Radios */
  --radius-sharp:   0px;   /* Botones, inputs */
  --radius-card:    4px;   /* Cards internas */
  --radius-section: 8px;   /* Cards de sección */
  --radius-pill:    50px;  /* Badges, tags */

  /* Espaciado */
  --space-xs:  4px;
  --space-sm:  8px;
  --space-md:  16px;
  --space-lg:  24px;
  --space-xl:  40px;
  --space-2xl: 64px;
}
```

### Swatches — Modo Claro

| Token | Hex | Uso |
|-------|-----|-----|
| `--color-gold` | `#C9A227` | Botones primarios, íconos activos, badges |
| `--color-gold-light` | `#EDD98A` | Hover states, fondos de highlight |
| `--color-gold-dark` | `#8C6E1A` | Active states, texto sobre fondo dorado |
| `--color-ebony` | `#1A1209` | H1, H2, texto de peso |
| `--color-brown` | `#4A3C28` | Párrafos, labels |
| `--color-cream` | `#FFFBF2` | Background `<body>` |
| `--color-parchment` | `#F5EDD8` | Cards, sidebars, secciones alternadas |
| `--color-sand` | `#D4C9A8` | `border`, `<hr>`, divisores |

### Swatches — Modo Oscuro

| Token | Hex | Uso |
|-------|-----|-----|
| `--color-gold` | `#C9A227` | Igual — el oro no cambia |
| `--color-gold-light` | `#EDD98A` | Acentos y hover en oscuro |
| `--color-dark-base` | `#0D0A04` | Fondo `<body>` |
| `--color-dark-bg` | `#1A1209` | Contenedores principales |
| `--color-dark-surface` | `#231A09` | Cards, modales |
| `--color-dark-border` | `#3D2E14` | Bordes |
| `--color-dark-muted` | `#A89060` | Texto secundario |
| `--color-dark-text` | `#E8D5A0` | Texto principal |

---

## Componentes

### Botones

```css
/* Primario */
.btn-primary {
  background: var(--color-gold);
  color: #ffffff;
  font-family: var(--font-body);
  font-size: 13px;
  font-weight: 500;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  padding: 10px 24px;
  border-radius: var(--radius-sharp);
  border: none;
  cursor: pointer;
  transition: background 0.2s;
}
.btn-primary:hover { background: var(--color-gold-dark); }
.btn-primary:active { background: var(--color-gold-dark); transform: scale(0.98); }

/* Outline — Modo Claro */
.btn-outline {
  background: transparent;
  color: var(--color-gold);
  border: 1px solid var(--color-gold);
  font-family: var(--font-body);
  font-size: 13px;
  font-weight: 500;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  padding: 10px 24px;
  border-radius: var(--radius-sharp);
  cursor: pointer;
  transition: all 0.2s;
}
.btn-outline:hover {
  background: var(--color-gold);
  color: #fff;
}

/* Ghost — Modo Oscuro */
.btn-ghost-dark {
  background: transparent;
  color: var(--color-gold-light);
  border: 1px solid var(--color-dark-border);
  /* mismos valores de font/padding que .btn-outline */
}
```

### Cards

```css
/* Card — Modo Claro */
.card {
  background: #ffffff;
  border: 0.5px solid var(--color-sand);
  border-radius: var(--radius-card);
  padding: 20px 24px;
}

/* Card — Modo Oscuro */
.card-dark {
  background: var(--color-dark-surface);
  border: 0.5px solid var(--color-dark-border);
  border-radius: var(--radius-card);
  padding: 20px 24px;
}
```

### Inputs

```css
/* Input — Modo Claro */
.input {
  width: 100%;
  padding: 10px 14px;
  border-radius: var(--radius-sharp);
  border: 1px solid var(--color-sand);
  background: var(--color-cream);
  font-family: var(--font-body);
  font-size: 14px;
  color: var(--color-ebony);
  outline: none;
  transition: border-color 0.2s;
}
.input:focus { border-color: var(--color-gold); }

/* Label */
.input-label {
  font-family: var(--font-body);
  font-size: 11px;
  font-weight: 500;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  color: var(--color-brown);
  display: block;
  margin-bottom: 6px;
}
```

### Badges / Tags

```css
.badge-gold {
  display: inline-block;
  background: var(--color-gold);
  color: #ffffff;
  font-family: var(--font-body);
  font-size: 10px;
  font-weight: 600;
  letter-spacing: 0.15em;
  text-transform: uppercase;
  padding: 3px 10px;
  border-radius: var(--radius-sharp);
}

.badge-outline {
  display: inline-block;
  border: 1px solid var(--color-gold);
  color: var(--color-gold);
  background: transparent;
  /* mismos valores de font que .badge-gold */
}
```

### Divisor decorativo (línea dorada)

```css
.divider-gold {
  height: 1px;
  background: linear-gradient(to right, transparent, var(--color-gold), transparent);
  opacity: 0.5;
  margin: 12px 0;
}
```

---

## Escala de Espaciado

| Token | Valor | Uso típico |
|-------|-------|-----------|
| `--space-xs` | 4px | Gap entre icono y texto |
| `--space-sm` | 8px | Gap entre elementos internos de card |
| `--space-md` | 16px | Padding interno de cards, gap de grid |
| `--space-lg` | 24px | Separación entre secciones menores |
| `--space-xl` | 40px | Separación entre secciones mayores |
| `--space-2xl` | 64px | Padding de hero, márgenes de página |

---

## Radios de Borde

| Token | Valor | Cuándo usarlo |
|-------|-------|--------------|
| `--radius-sharp` | 0px | Botones, inputs, headers — da carácter editorial |
| `--radius-card` | 4px | Cards internas, thumbnails |
| `--radius-section` | 8px | Cards de sección, modales |
| `--radius-pill` | 50px | Badges, tags pequeños |

> **Regla de oro:** Los botones y campos de texto siempre van con `border-radius: 0` (sharp). Solo las cards y contenedores llevan radio suave. Esto diferencia la marca de un diseño genérico.

---

## Modo Oscuro — Estrategia

El modo oscuro **no es una simple inversión**. Sigue estas reglas:

1. **El negro es cálido** — usar `#0D0A04` y `#1A1209`, nunca `#000000` puro.
2. **El oro no cambia** — `#C9A227` funciona igual en ambos modos. En oscuro se puede usar `#EDD98A` como variante más luminosa para texto sobre fondos muy oscuros.
3. **El texto principal en oscuro** es `#E8D5A0` (marfil cálido), no blanco.
4. **Las superficies escalan en capas:**
   - Fondo base → `#0D0A04`
   - Fondo de página → `#1A1209`
   - Cards → `#231A09`
   - Elementos elevados → `#2E2210`

```css
@media (prefers-color-scheme: dark) {
  :root {
    --color-bg:      #1A1209;
    --color-surface: #231A09;
    --color-border:  #3D2E14;
    --color-text:    #E8D5A0;
    --color-muted:   #A89060;
  }
}
```

---

## Do's & Don'ts

### ✅ Hacer
- Usar Cormorant Garamond para todos los nombres de cursos y titulares
- Mantener botones con `border-radius: 0` (sharp, editorial)
- Usar la línea divisora dorada (`divider-gold`) para separar secciones de contenido
- Combinar eyebrow en Jost uppercase + heading en Cormorant para jerarquía clara
- En modo oscuro, usar fondos café-negro cálidos, nunca negro frío

### ❌ No hacer
- No usar fuentes genéricas como Inter, Roboto, Arial
- No usar negro puro `#000000` — quiebra la calidez de la marca
- No usar más de 2 colores primarios por componente (oro + neutro)
- No mezclar radios en el mismo componente (o sharp o redondeado, no ambos)
- No usar sombras pesadas — la marca es plana y limpia

---

## Recursos

- **Fuentes:** [Google Fonts — Cormorant Garamond](https://fonts.google.com/specimen/Cormorant+Garamond) + [Jost](https://fonts.google.com/specimen/Jost)
- **Íconos recomendados:** [Tabler Icons](https://tabler.io/icons) (outline, trazo fino)
- **WhatsApp:** 914 331 708
- **Dirección:** Jr. Bolívar 128, Juliaca

---

*Bella Bárbara Escuela de Belleza — Design System v1.0*