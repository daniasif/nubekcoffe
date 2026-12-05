---
name: "Nubek Coffee — Gen-Z Botanical & Ink Brand System"
description: "An expressive, relaxed yet aesthetic design system built from Nubek Coffee's brand identity: Nubek Forest Green, crisp Ink Black, fresh off-white surfaces, League Spartan geometric headings, and Schoolbell handwritten accents."
---

## Overview

Nubek Coffee is a tucked-in, home-based coffee corner in Gg. Sari Bunga No.7, Sanur Kaja, frequented by Gen-Z creatives, students, and remote workers (WFC). Moving away from stiff corporate layouts, the system pairs **bold Nubek Green (`#0E5A08`)** and **Ink Black (`#191D17`)** with **fresh off-white (`#F7FBF2`)** and **mint-sage (`#DCE6D4`)** surfaces.

**League Spartan** anchors punchy, modern headlines; **Schoolbell** adds playful, handwritten sticker notes and casual warmth; **Lato** keeps menus, tables, and admin workflows effortless to scan.

## Colors

- **Primary (Nubek Botanical Green `#285A19`):** Signature brand green from Nubek Coffee's identity, driving primary CTAs, hero canvas, and active states, paired with warm cream `#EEEBDD` text.
- **Secondary (Deep Ink `#1A1A16`):** Warm charcoal-ink used for crisp `2px` editorial borders, hard zine shadows, active filter pills, and marquee strips.
- **Surface (Warm Oat Cream `#EEEBDD` & `#F7F5EC`):** Light, airy, eye-friendly warm cream canvas (`#EEEBDD`) with `#F7F5EC` card surfaces and `#5B5A50` muted olive-grey secondary text.
- **Error (Warm Terracotta `#B3402A`):** Reserved strictly for "Sold Out" / "Habis" states and destructive actions.

```yaml
colors:
  light:
    primary: "#285A19"
    on-primary: "#EEEBDD"
    primary-container: "#285A19"
    on-primary-container: "#EEEBDD"
    secondary: "#1A1A16"
    on-secondary: "#EEEBDD"
    secondary-container: "#DCE6CE"
    on-secondary-container: "#1A2E12"
    tertiary: "#3A6B29"
    on-tertiary: "#EEEBDD"
    tertiary-container: "#E5E2D2"
    on-tertiary-container: "#1A1A16"
    error: "#B3402A"
    on-error: "#FFFFFF"
    error-container: "#F9DDD6"
    on-error-container: "#7A2212"
    background: "#EEEBDD"
    on-background: "#1A1A16"
    surface: "#EEEBDD"
    surface-dim: "#E2DEC9"
    surface-bright: "#F7F5EC"
    surface-container-lowest: "#F7F5EC"
    surface-container-low: "#F3F0E4"
    surface-container: "#E9E5D5"
    surface-container-high: "#E1DDD0"
    surface-container-highest: "#D8D4C5"
    on-surface: "#1A1A16"
    surface-variant: "#E3DFCF"
    on-surface-variant: "#5B5A50"
    outline: "#7A786B"
    outline-variant: "#C9C5B5"
    inverse-surface: "#1A1A16"
    inverse-on-surface: "#EEEBDD"
    inverse-primary: "#8DD97A"
  dark:
    primary: "#8DD97A"
    on-primary: "#14160F"
    primary-container: "#2F6A1E"
    on-primary-container: "#EEEBDD"
    secondary: "#EEEBDD"
    on-secondary: "#14160F"
    secondary-container: "#2D322C"
    on-secondary-container: "#EEEBDD"
    tertiary: "#A8F693"
    on-tertiary: "#14160F"
    tertiary-container: "#2F6A1E"
    on-tertiary-container: "#EEEBDD"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#14160F"
    on-background: "#EEEBDD"
    surface: "#14160F"
    surface-dim: "#14160F"
    surface-bright: "#262A1E"
    surface-container-lowest: "#10120C"
    surface-container-low: "#1D2016"
    surface-container: "#23261C"
    surface-container-high: "#2C3024"
    surface-container-highest: "#363A2C"
    on-surface: "#EEEBDD"
    surface-variant: "#363A2C"
    on-surface-variant: "#A9A796"
    outline: "#8A8879"
    outline-variant: "#363A2C"
    inverse-surface: "#EEEBDD"
    inverse-on-surface: "#14160F"
    inverse-primary: "#285A19"
```

## Typography

- **Schoolbell** (handwritten display from Nubek Coffee's brand kit) anchors section headings (`Menu`, `About`, `Gallery`, `Location`), hero taglines, and sticker notes.
- **League Spartan** (from Nubek Coffee's brand kit) drives body copy, uppercase menu items, card titles, navigation, and buttons for crisp Gen-Z legibility.
- **Source Code Pro** keeps Rupiah prices, timestamps, and metrics tabular.

```yaml
typography:
  display-lg:
    fontFamily: "Schoolbell"
    fontSize: 54px
    fontWeight: 400
    lineHeight: 58px
    letterSpacing: 0px
  display-lg-mobile:
    fontFamily: "Schoolbell"
    fontSize: 36px
    fontWeight: 400
    lineHeight: 40px
    letterSpacing: 0px
  headline-lg:
    fontFamily: "Schoolbell"
    fontSize: 44px
    fontWeight: 400
    lineHeight: 48px
    letterSpacing: 0px
  headline-lg-mobile:
    fontFamily: "Schoolbell"
    fontSize: 32px
    fontWeight: 400
    lineHeight: 36px
    letterSpacing: 0px
  headline-md:
    fontFamily: "Schoolbell"
    fontSize: 28px
    fontWeight: 400
    lineHeight: 34px
    letterSpacing: 0px
  title-lg:
    fontFamily: "League Spartan"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "League Spartan"
    fontSize: 17px
    fontWeight: 700
    lineHeight: 22px
    letterSpacing: 0px
  accent-md:
    fontFamily: "Schoolbell"
    fontSize: 20px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0.2px
  accent-sm:
    fontFamily: "Schoolbell"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0.2px
  body-lg:
    fontFamily: "League Spartan"
    fontSize: 18px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "League Spartan"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0.1px
  body-sm:
    fontFamily: "League Spartan"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0.1px
  label-lg:
    fontFamily: "League Spartan"
    fontSize: 15px
    fontWeight: 700
    lineHeight: 20px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "League Spartan"
    fontSize: 12px
    fontWeight: 700
    lineHeight: 16px
    letterSpacing: 0.3px
  mono-md:
    fontFamily: "Source Code Pro"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0px
```

## Layout & Spacing

The public landing page uses a **Fixed-Max-Width Grid** (`1152px` / `max-w-6xl`) with relaxed bento-style photo collages and generous whitespace, collapsing cleanly to single-column fluid stacks on mobile (`390px`).

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  page-margin: 24px
```

## Elevation & Depth

Hierarchy pairs clean **tonal surface layering** (`surface` → `surface-container-low` → `surface-container-lowest`) with crisp `1px` `outline-variant` or `on-surface` ink borders for a tactile, Gen-Z editorial zine feel without heavy blurry shadows.

## Shapes

Generous, friendly radii (`16px`–`24px`) for cards and photo frames paired with full pill (`9999px`) buttons, filter tabs, and status badges.

```yaml
rounded:
  sm: 6px
  DEFAULT: 12px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Snappy, playful `150ms` hover and tab transitions (`ease-out`), plus subtle card lift on hover. Honour `prefers-reduced-motion` and animate only `transform`, `opacity`, and color.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 280ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 180ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Tone of voice:** Santai, ramah, Gen-Z & WFC-friendly (*"Your Cozy Corner in Sanur Kaja"*, *"ngopi santai tanpa bising"*, *"wfc-ready"*).
- **Capitalisation:** Title Case for headings and buttons; Sentence case for descriptions and casual handwritten `Schoolbell` notes.
- **Numbers & Currency:** Indonesian Rupiah formatted as `Rp 25.000` with `tabular-nums`.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html`: `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html`: `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html`: `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Tabs** → `@components/tabs.html`: `tabs-horizontal`, `tabs-with-icon`
