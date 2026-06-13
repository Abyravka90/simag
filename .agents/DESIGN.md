---
name: Academic Excellence System
colors:
  surface: '#fbf8ff'
  surface-dim: '#dad9e3'
  surface-bright: '#fbf8ff'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f4f2fc'
  surface-container: '#eeedf7'
  surface-container-high: '#e8e7f1'
  surface-container-highest: '#e3e1eb'
  on-surface: '#1a1b22'
  on-surface-variant: '#444653'
  inverse-surface: '#2f3037'
  inverse-on-surface: '#f1f0fa'
  outline: '#757684'
  outline-variant: '#c4c5d5'
  surface-tint: '#3755c3'
  primary: '#00288e'
  on-primary: '#ffffff'
  primary-container: '#1e40af'
  on-primary-container: '#a8b8ff'
  inverse-primary: '#b8c4ff'
  secondary: '#006a61'
  on-secondary: '#ffffff'
  secondary-container: '#86f2e4'
  on-secondary-container: '#006f66'
  tertiary: '#611e00'
  on-tertiary: '#ffffff'
  tertiary-container: '#872d00'
  on-tertiary-container: '#ffa583'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#dde1ff'
  primary-fixed-dim: '#b8c4ff'
  on-primary-fixed: '#001453'
  on-primary-fixed-variant: '#173bab'
  secondary-fixed: '#89f5e7'
  secondary-fixed-dim: '#6bd8cb'
  on-secondary-fixed: '#00201d'
  on-secondary-fixed-variant: '#005049'
  tertiary-fixed: '#ffdbce'
  tertiary-fixed-dim: '#ffb59a'
  on-tertiary-fixed: '#380d00'
  on-tertiary-fixed-variant: '#802a00'
  background: '#fbf8ff'
  on-background: '#1a1b22'
  surface-variant: '#e3e1eb'
typography:
  headline-xl:
    fontSize: 36px
    fontWeight: '700'
    lineHeight: 44px
    letterSpacing: -0.02em
  headline-lg:
    fontSize: 28px
    fontWeight: '600'
    lineHeight: 36px
    letterSpacing: -0.01em
  headline-md:
    fontSize: 20px
    fontWeight: '600'
    lineHeight: 28px
  body-lg:
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-md:
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  body-sm:
    fontSize: 13px
    fontWeight: '400'
    lineHeight: 18px
  label-md:
    fontSize: 12px
    fontWeight: '600'
    lineHeight: 16px
    letterSpacing: 0.05em
  headline-lg-mobile:
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  base: 4px
  xs: 4px
  sm: 8px
  md: 16px
  lg: 24px
  xl: 32px
  gutter: 24px
  margin: '12'
  columns: '12'
---

## Brand & Style

The design system is engineered for SMP Negeri environments, where clarity, reliability, and speed of information processing are paramount. The brand personality is **authoritative yet accessible**, aiming to reduce the cognitive load on administrators and teachers who manage high volumes of student data.

The visual style follows a **Modern Corporate** aesthetic with a lean toward **Functional Minimalism**. It prioritizes data density and legibility through a structured hierarchy, generous whitespace, and a disciplined color application. The emotional response should be one of "controlled efficiency"—the user should feel that the system is stable, organized, and professional.

## Colors

The palette is rooted in **Education Blue**, a deep, trustworthy hue that signals institutional stability. **Professional Teal** is utilized for secondary actions and subtle accentuation, providing a fresh contrast that prevents the UI from feeling overly stagnant.

- **Primary (Education Blue):** Used for main navigation, primary buttons, and active states.
- **Secondary (Professional Teal):** Used for highlighting specialized tools, search filters, or success-oriented metrics.
- **Neutral Grays:** A slate-based neutral scale is used for text, borders, and backgrounds to maintain a clean, "blue-tinted" professional atmosphere.
- **Semantic Colors:** Reserved strictly for status indicators (attendance, grading thresholds, system alerts) to ensure they stand out against the blue/teal primary palette.

## Typography

The design system utilizes **Inter** for all roles. Inter’s tall x-height and excellent kerning make it the ideal choice for data-heavy administrative tables and complex forms.

- **Headlines:** Use Bold and Semi-Bold weights to create clear section boundaries.
- **Body Text:** The standard reading size is 14px (`body-md`) to allow for high data density without sacrificing legibility. 16px is reserved for long-form content or instructions.
- **Labels:** Small, uppercase labels with slightly increased letter spacing are used for table headers and form input captions to distinguish them from user-entered data.

## Layout & Spacing

This design system employs a **Fixed Grid** model based on Bootstrap 5 principles. The layout is structured around a 12-column grid with a maximum container width for desktop to ensure line lengths remain readable.

- **Breakpoints:** Mobile (0-767px), Tablet (768-1199px), Desktop (1200px+).
- **Gutter & Margins:** A 24px gutter is maintained between columns to prevent data overcrowding.
- **Sidebar:** On desktop, a fixed left-hand navigation sidebar (280px) provides consistent access to modules like Students, Grades, and Finance.
- **Spacing Rhythm:** All spacing (padding, margins) follows a 4px base unit to ensure mathematical harmony across the UI.

## Elevation & Depth

To maintain a clean and professional look, depth is communicated through **Tonal Layering** and **Subtle Shadows**. 

- **Level 0 (Canvas):** The background layer (`#f8fafc`).
- **Level 1 (Surface):** White containers for cards, tables, and form sections. Use a 1px border in `#e2e8f0` to define edges.
- **Level 2 (Interaction):** Subtle, soft shadows (Y: 2px, Blur: 4px, Opacity: 0.05) are applied to cards to lift them slightly from the canvas. 
- **Level 3 (Overlay):** Used for modals and dropdowns. Shadows are more pronounced (Y: 8px, Blur: 16px, Opacity: 0.1) to focus user attention and imply physical proximity.

## Shapes

The shape language is **Rounded** (8px default) to soften the "institutional" feel of the system, making it feel more modern and user-friendly.

- **Buttons & Inputs:** 8px (`rounded-md`) provides a balanced, professional look.
- **Cards & Modals:** 16px (`rounded-lg`) is used for larger containers to clearly group related information.
- **Badges/Chips:** Pill-shaped (fully rounded) to distinguish them from clickable buttons.

## Components

### Buttons
- **Primary:** Education Blue background with white text. High contrast for "Save" or "Submit."
- **Secondary:** Transparent background with Professional Teal border and text. Used for "Add New" or "Filter."
- **Ghost:** No border or background. Used for "Cancel" or "Go Back."

### Data Tables
- **Header:** Light gray background (`#f1f5f9`) with uppercase labels.
- **Rows:** Alternating "Zebra" striping is discouraged; instead, use thin 1px bottom borders. High-density padding (12px vertical) for maximum record visibility.
- **Status Badges:** Use semantic colors with a 10% opacity background and 100% opacity text for high legibility (e.g., "Present" is Green, "Absent" is Red).

### Form Inputs
- Standardized 40px height for desktop.
- 1px border in neutral gray that transitions to Education Blue on focus.
- Error states must include a red border and a small helper icon for accessibility.

### Sidebar Navigation
- Dark-themed sidebar using Education Blue (900/800 scale).
- Active menu items utilize a teal left-indicator bar and a slightly lighter background tint.

### Cards
- Used for high-level stats (e.g., "Total Students," "Today's Attendance").
- Top-aligned icons in Professional Teal to aid in visual scanning.