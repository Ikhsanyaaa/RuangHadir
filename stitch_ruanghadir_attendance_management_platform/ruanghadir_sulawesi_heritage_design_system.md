---
name: "RuangHadir — Sulawesi Heritage"
description: "Warm, modern workplace attendance design system blending South Sulawesi Lipa Sabbe geometry and Pinisi heritage with a refined light canvas."
---

## Overview

RuangHadir is a modern employee attendance and workforce management platform built for Indonesian small-to-medium companies (under 50 employees). The **Sulawesi Heritage – Warm Canvas** direction balances editorial warmth with operational clarity: a sun-warmed cream canvas, crisp ivory cards, deep Heritage Maroon for primary actions, and Terracotta and Olive Sage accents that keep daily check-ins, GPS verification, and admin monitoring calm and effortless.

Subtle cultural touches—geometric Lipa Sabbe silk-weaving motifs from Sengkang and delicate Pinisi sail silhouettes—appear only in quiet structural moments (login backdrops, empty states, and brand headers) so the workspace stays clean, legible, and unmistakably professional.

## Colors

The palette preserves the exact **Sulawesi Heritage – Warm Canvas** brand colors and pairs them with accessible tonal companions for high-legibility text, status badges, and surface hierarchy.

- **Canvas Cream (`#F5EFE5`):** Primary application background across mobile and desktop.
- **Ivory White (`#FFFCF7`):** Elevated card, modal, and table surface.
- **Heritage Maroon (`#642F3B`):** Primary brand color for main CTAs, active navigation items, and key brand moments.
- **Terracotta (`#B65F45`):** Secondary warm accent for highlights, secondary actions, and shift indicators.
- **Sand Beige (`#D8B99D`):** Hairline borders, dividers, and subtle Lipa Sabbe geometric accents.
- **Olive Sage (`#747A62`):** Positive attendance indicators, verified geofence states, and on-time badges.
- **Charcoal Brown (`#342D2B`):** Primary body and heading typography.
- **Muted Gray (`#89817A`):** Secondary metadata, icons, and subdued labels (paired with darker `on-surface-variant` `#655C5A` where 4.5:1 text contrast is required).

```yaml
colors:
  canvas-cream: "#F5EFE5"
  ivory-white: "#FFFCF7"
  heritage-maroon: "#642F3B"
  terracotta: "#B65F45"
  sand-beige: "#D8B99D"
  olive-sage: "#747A62"
  charcoal-brown: "#342D2B"
  muted-gray: "#89817A"
  primary: "#642F3B"
  on-primary: "#FFFFFF"
  primary-container: "#FFECEE"
  on-primary-container: "#51202C"
  secondary: "#97472F"
  on-secondary: "#FFFFFF"
  secondary-container: "#FFEDE8"
  on-secondary-container: "#5B1A06"
  surface: "#F5EFE5"
  surface-container-low: "#FBEEEA"
  surface-container-lowest: "#FFFCF7"
  surface-container: "#EDE0DC"
  on-surface: "#342D2B"
  on-surface-variant: "#655C5A"
  outline: "#89817A"
  outline-variant: "#D8B99D"
  success: "#434934"
  on-success: "#FFFFFF"
  success-container: "#EEF4D6"
  on-success-container: "#2D331F"
  warning: "#92400E"
  on-warning: "#FFFFFF"
  warning-container: "#FEF3C7"
  on-warning-container: "#78350F"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
  error-container: "#FFDAD6"
  on-error-container: "#410002"
```

## Typography

Headings use **Plus Jakarta Sans** for geometric clarity and modern Indonesian SaaS warmth. Body copy, table cells, and form controls use **Instrument Sans** for high legibility at small sizes. Monospace **Source Code Pro** is reserved for live digital clocks, GPS coordinates, and employee IDs with `tabular-nums`.

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 40px
    fontWeight: 700
    lineHeight: 48px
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
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.2px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: -0.1px
  title-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 22px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Instrument Sans"
    fontSize: 15px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  body-md:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Instrument Sans"
    fontSize: 11px
    fontWeight: 500
    lineHeight: 14px
    letterSpacing: 0.3px
  mono-lg:
    fontFamily: "Source Code Pro"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 34px
    letterSpacing: -0.5px
  mono-sm:
    fontFamily: "Source Code Pro"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0px
```

## Layout & Spacing

Mobile PWA screens (`390px`) use a single-column fluid grid with `16px` horizontal page padding, `16px` vertical rhythm between cards, and a fixed `72px` bottom navigation bar. Desktop admin screens (`1280px+`) use a persistent `256px` left sidebar paired with a fluid 12-column content grid (`24px` gutters, `32px` page padding). All spacing follows a strict `4px` / `8px` scale.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 32px
  page-margin: 16px
```

## Elevation & Depth

Hierarchy relies on tonal contrast between **Canvas Cream** (`#F5EFE5`) and **Ivory White** (`#FFFCF7`) surfaces, reinforced by thin `1px` **Sand Beige** (`#D8B99D`) borders at soft opacity. Cards use subtle warm ambient shadows (`0 2px 10px rgba(52, 45, 43, 0.05)`) rather than heavy drop shadows. Glassmorphism, backdrop blurs, and saturated gradients are strictly avoided.

## Shapes

Cards and primary containers use generous `14px` to `18px` corner radii (`md: 14px`, `lg: 16px`, `xl: 18px`) to keep the warm canvas approachable. Buttons and form inputs use `12px` (`DEFAULT: 12px`), while status badges and avatars use `full: 9999px`.

```yaml
rounded:
  sm: 8px
  DEFAULT: 12px
  md: 14px
  lg: 16px
  xl: 18px
  full: 9999px
```

## Motion & Micro-interaction

Interactions are crisp, calm, and purposeful. Button presses and tab switches respond in `120ms`, while step transitions and modal sheets enter smoothly over `220ms` with deceleration easing. Nothing loops purely for decoration.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

All UI copy uses natural, polite, professional **Bahasa Indonesia** suitable for an everyday workplace:
- **Tone:** Warm, clear, and trustworthy (*"Selamat pagi, Andi Pratama"*, *"Lokasi kantor terverifikasi"*).
- **Action Labels:** Use specific verb-object phrases (*"Masuk Kerja"*, *"Konfirmasi Kehadiran"*, *"Ajukan Izin"*), never generic *"Submit"* or *"OK"*.
- **Dates & Times:** Use 24-hour WIB/WITA format (`08:02 WITA`) and Indonesian day/month names (`Senin, 5 Desember 2026`).
- **Error & Empty States:** Always explain what happened and the immediate next step (*"Anda berada di luar radius kantor (145 m). Silakan mendekat ke area kantor atau hubungi HRD."*).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
