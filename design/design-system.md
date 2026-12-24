---
name: "Pusat Inovasi & HKI Poliban"
description: "Institutional vocational higher-education web portal design system for Pusat Inovasi dan HKI Politeknik Negeri Banjarmasin."
---

## Overview

Pusat Inovasi & HKI Poliban is an institutional vocational higher-education web portal for Politeknik Negeri Banjarmasin. The aesthetic is **Corporate / Modern** — trustworthy, structured, and authoritative, balancing deep academic navy with crisp white surfaces and warm amber accents for key calls to action. Every screen prioritizes scannable hierarchy, clear intellectual property (HKI) status communication, and responsive clarity across desktop (1366px) and mobile (360px) viewports.

## Colors

The palette anchors on Poliban's institutional **Deep Navy** (`#0B2545`) and **Royal Blue** (`#134074`), paired with **Accent Amber** (`#D97706`) for high-priority calls to action and highlights. Content sits on crisp `#FFFFFF` cards over a cool `#F8FAFC` slate-tinted canvas with `#E2E8F0` subtle borders.

- **Primary (Deep Navy):** Institutional authority, hero gradients, primary navigation, and footer.
- **Secondary (Royal Blue):** Interactive links, secondary accents, and active navigation states.
- **Accent Amber:** Primary CTA highlights, "Penting" announcement indicators, and key metrics.
- **Semantic HKI Status:** Distinct, accessible badge pairs for Granted (green), Terdaftar (blue), Diajukan (amber), Draft (slate), and Ditolak (red).

```yaml
colors:
  deep-navy: "#0B2545"
  royal-blue: "#134074"
  accent-amber: "#D97706"
  accent-amber-soft: "#FEF3C7"
  on-accent-amber-soft: "#92400E"
  border-subtle: "#E2E8F0"
  status-granted-bg: "#DCFCE7"
  status-granted-text: "#166534"
  status-terdaftar-bg: "#DBEAFE"
  status-terdaftar-text: "#1E40AF"
  status-diajukan-bg: "#FEF3C7"
  status-diajukan-text: "#92400E"
  status-draft-bg: "#F1F5F9"
  status-draft-text: "#475569"
  status-ditolak-bg: "#FEE2E2"
  status-ditolak-text: "#991B1B"
  light:
    primary: "#0B2545"
    on-primary: "#FFFFFF"
    primary-container: "#134074"
    on-primary-container: "#FFFFFF"
    secondary: "#134074"
    on-secondary: "#FFFFFF"
    secondary-container: "#D5E3FF"
    on-secondary-container: "#0B2545"
    tertiary: "#B45309"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#FEF3C7"
    on-tertiary-container: "#92400E"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FEE2E2"
    on-error-container: "#991B1B"
    background: "#F8FAFC"
    on-background: "#0F172A"
    surface: "#FFFFFF"
    on-surface: "#0F172A"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F8FAFC"
    surface-container: "#F1F5F9"
    surface-container-high: "#E2E8F0"
    surface-container-highest: "#CBD5E1"
    on-surface-variant: "#475569"
    outline: "#64748B"
    outline-variant: "#E2E8F0"
    inverse-surface: "#0B2545"
    inverse-on-surface: "#F8FAFC"
  dark:
    primary: "#B1C7F0"
    on-primary: "#0B2545"
    primary-container: "#134074"
    on-primary-container: "#D5E3FF"
    secondary: "#A7C8FF"
    on-secondary: "#003060"
    secondary-container: "#1D477C"
    on-secondary-container: "#D5E3FF"
    tertiary: "#FFB77D"
    on-tertiary: "#4D2600"
    tertiary-container: "#6E3900"
    on-tertiary-container: "#FFDCC3"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#0B1120"
    on-background: "#F1F5F9"
    surface: "#111827"
    on-surface: "#F1F5F9"
    surface-container-lowest: "#0B1120"
    surface-container-low: "#1E293B"
    surface-container: "#1E293B"
    surface-container-high: "#334155"
    surface-container-highest: "#475569"
    on-surface-variant: "#CBD5E1"
    outline: "#94A3B8"
    outline-variant: "#334155"
    inverse-surface: "#F1F5F9"
    inverse-on-surface: "#0B2545"
```

## Typography

**Plus Jakarta Sans** leads all display headings and section titles with geometric clarity and institutional warmth, paired with **Be Vietnam Pro** for highly legible body copy, table cells, and metadata. **Fragment Mono** renders HKI registration numbers, dates, and tabular identifiers.

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 22px
    fontWeight: 700
    lineHeight: 30px
    letterSpacing: 0px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Be Vietnam Pro"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-md:
    fontFamily: "Be Vietnam Pro"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Be Vietnam Pro"
    fontSize: 12px
    fontWeight: 400
    lineHeight: 18px
    letterSpacing: 0.1px
  label-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0px
  label-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 14px
    letterSpacing: 0.3px
  mono-md:
    fontFamily: "Fragment Mono"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

The portal uses a **12-column responsive grid** on desktop (`max-w-7xl`, 1280px–1366px viewport) with 24px horizontal padding, collapsing cleanly to a **single-column fluid layout** on mobile (360px–390px) with 16px horizontal padding and zero horizontal overflow. A strict 4px/8px spacing scale governs all internal component padding and section rhythm.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 48px
  page-margin: 24px
```

## Elevation & Depth

Surfaces rely on crisp `1px` borders (`border-subtle` / `#E2E8F0`) and clean background contrast (`#FFFFFF` cards on `#F8FAFC` canvas) paired with subtle ambient shadows (`shadow-sm`). Heavy drop shadows, neon glows, and backdrop-blur glassmorphism are avoided to preserve an institutional, high-trust academic aesthetic.

## Shapes

Cards and primary containers use `rounded-xl` (`12px`) corners, while buttons, form inputs, and table action controls use `rounded-lg` (`8px`). Status badges and IP category tags use `rounded-full` (`9999px`) pills.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 8px
  lg: 12px
  xl: 12px
  full: 9999px
```

## Motion & Micro-interaction

Transitions are understated and immediate: interactive buttons, links, and cards respond within 150ms using `ease-out` on color, border, and subtle elevation changes. Layout-shifting animations are avoided, and `prefers-reduced-motion` is respected.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

All visible UI copy, navigation items, headings, buttons, status badges, and sample data are written in formal yet approachable **Bahasa Indonesia** appropriate for a state polytechnic institution:

- **Tone:** Credible, informative, and encouraging of applied vocational research.
- **Capitalisation:** Title Case for navigation items, headings, and card titles; Sentence Case for descriptions and helper text.
- **Actions:** Verb-led Bahasa Indonesia labels (`Jelajahi Katalog Inovasi`, `Masuk ke Dashboard`, `Tambah Inovasi`).
- **Numbers & Dates:** Tabular numerals (`tabular-nums`) for all KPI counts, years, and HKI registration numbers (e.g., `P00202401842`, `EC00202451209`), and Indonesian date format (`18 Des 2026`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
