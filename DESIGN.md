---
name: VaultLedger
description: A scoped ATM account comparison and ledger workspace.
colors:
  ink: "#17243B"
  muted: "#526078"
  paper: "#EBE8DF"
  chalk: "#FBFAF6"
  surface-raised: "#FFFFFF"
  surface-soft: "#F0EEE7"
  navy: "#10213E"
  navy-mid: "#244875"
  turquoise: "#087F83"
  turquoise-soft: "#D8ECE8"
  coral: "#C75642"
  coral-soft: "#F3DED7"
  saffron: "#E2AD37"
  saffron-soft: "#F6EBC9"
  line: "#D5D2C8"
  line-strong: "#AAB1B8"
  warning: "#70500D"
  danger: "#A23E3B"
  success: "#126D67"
typography:
  display:
    fontFamily: "system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, sans-serif"
    fontSize: "50px"
    fontWeight: 760
    lineHeight: 1.08
    letterSpacing: "-0.035em"
    fontFeature: "tnum"
  headline:
    fontFamily: "system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, sans-serif"
    fontSize: "25px"
    fontWeight: 740
    lineHeight: 1.2
    letterSpacing: "-0.025em"
  title:
    fontFamily: "system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, sans-serif"
    fontSize: "18px"
    fontWeight: 720
    lineHeight: 1.35
  body:
    fontFamily: "system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, sans-serif"
    fontSize: "16px"
    fontWeight: 400
    lineHeight: 1.5
  label:
    fontFamily: "system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, sans-serif"
    fontSize: "11px"
    fontWeight: 700
    lineHeight: 1.4
    letterSpacing: "0.08em"
rounded:
  sm: "8px"
  md: "14px"
  lg: "16px"
spacing:
  xs: "8px"
  sm: "12px"
  md: "16px"
  lg: "24px"
  xl: "32px"
components:
  button-primary:
    backgroundColor: "{colors.turquoise}"
    textColor: "#FFFFFF"
    rounded: "{rounded.sm}"
    padding: "8px 13px"
    size: "13px"
    height: "40px"
  button-secondary:
    backgroundColor: "{colors.chalk}"
    textColor: "{colors.ink}"
    rounded: "{rounded.sm}"
    padding: "8px 13px"
    size: "13px"
    height: "40px"
  scope-chip:
    backgroundColor: "{colors.turquoise-soft}"
    textColor: "#075F64"
    rounded: "999px"
    padding: "9px 12px"
    size: "12px"
    height: "40px"
  card:
    backgroundColor: "{colors.chalk}"
    textColor: "{colors.ink}"
    rounded: "{rounded.md}"
    padding: "24px"
  form-control:
    backgroundColor: "#FFFFFF"
    textColor: "{colors.ink}"
    rounded: "{rounded.sm}"
    padding: "9px 12px"
    size: "14px"
    height: "42px"
  navigation-active:
    backgroundColor: "#244B70"
    textColor: "#FFFFFF"
    rounded: "{rounded.sm}"
    padding: "9px 11px"
    size: "13px"
    height: "42px"
  account-row:
    backgroundColor: "{colors.chalk}"
    textColor: "{colors.ink}"
    padding: "11px 12px"
    size: "12px"
  summary-plane:
    backgroundColor: "{colors.turquoise-soft}"
    textColor: "{colors.ink}"
    rounded: "10px"
    padding: "13px 14px"
---

# Design System: VaultLedger

## Overview

**Creative North Star: "Relief Atlas"**

VaultLedger maps money movement across accounts as raised layers. An admin sees the shared balance and the deposits, payments and transfers that shape it, then follows a comparison row into the account record. Staff get the same clear surface inside their assigned scope. The relief treatment marks important totals and category groupings; the ledger itself stays direct and easy to scan.

**Key Characteristics:**
- Deep navy navigation beside chalk work surfaces.
- Turquoise, coral and saffron identify activity, selection and status.
- Layered contour artwork frames the combined balance without crossing its label or figures.
- Financial amounts align with tabular numerals; ordinary controls retain familiar behavior.

## Colors

The palette uses a deep navy shell and warm chalk ground, with three saturated fields to separate money movement.

### Primary
- **Navy** (#10213E): Navigation and the combined balance surface.
- **Turquoise** (#087F83): Primary actions, deposits and completed states.

### Secondary
- **Coral** (#C75642): Payment figures and review exceptions.
- **Saffron** (#E2AD37): Transfer figures and pending states.

### Neutral
- **Ink** (#17243B): Main text and financial values.
- **Chalk** (#FBFAF6): Cards, forms and ledger surfaces.
- **Paper** (#EBE8DF): Workspace ground.
- **Muted** (#526078): Secondary labels.
- **Rule** (#D5D2C8): Ledger boundaries; strong rule (#AAB1B8) for inputs and table framing.

**The Marked Movement Rule.** Color gives deposits, payments and transfers distinct visual lanes; status meaning always includes a readable label.

## Typography

**Display / Body / Label Fonts:** System UI stack. Amounts use tabular numerals so balance columns remain aligned.

### Hierarchy
- **Display** (760, 34–50px, compact line-height): Combined and account balances.
- **Headline** (740, 20–25px): Page titles and main sections.
- **Title** (720, 15–18px): Cards and account names.
- **Body** (400–650, 12–16px, 1.5 line-height): Ledger content, instructions and controls.
- **Label** (650–750, 10–12px, tracked): Scope, table heads and compact metadata.

## Layout

A 250px navigation rail sits beside a fluid work area that grows to 1680px. The dashboard gives the combined balance and the three main movement totals the first visual tier, followed by a wide, aligned account comparison table. The AI assistant follows that comparison. Account and staff views share the same structure while server-side scoping determines visible records. At 991px the navigation becomes a drawer; at 640px content and actions stack, and wide ledgers scroll horizontally.

## Elevation & Depth

Chalk cards lift from the paper ground with a soft, two-step shadow (`0 18px 38px rgba(19, 36, 61, 0.13), 0 3px 8px rgba(19, 36, 61, 0.07)`). The combined balance panel uses a stronger navy shadow; the three movement planes use smaller shadows to show their different levels. Tables use an outlined frame and tonal row changes without card shadows.

## Shapes

Cards use a 14px radius; the balance panel uses 16px, and buttons and inputs use 8px. The account scope is a pill. Table corners stay restrained so rows and numeric columns remain the main structure.

## Components

### Buttons
Primary actions use turquoise with white labels and a soft lift. Secondary actions use chalk with an outlined edge. Hover darkens the primary fill; focus-visible keeps a clear 3px ring.

### Chips
The scope chip uses a pale turquoise field and explicit account-scope text. Status chips pair a tinted semantic color with a readable state label.

### Cards
Work cards use chalk and an ambient shadow. The balance panel is a deep navy field with separate contour artwork and three tinted movement planes.

### Inputs
Inputs use a chalk-white surface and a strong rule. Focus changes the border to turquoise and adds a visible ring; invalid fields use the danger role.

### Navigation
The navy rail groups routes by overview, money movement and audit. The active item uses a full turquoise-navy surface and a shadow. At narrow widths the rail becomes a drawer.

### Account comparison
Each account occupies one row. Balance, deposits, payments, transfers and remaining due stay in separate aligned columns, with a direct link into account records.

## Do's and Don'ts

### Do:
- **Do** use the turquoise, coral and saffron planes for movement categories consistently.
- **Do** align financial values with tabular numerals.
- **Do** keep account scope visible in the global header.
- **Do** keep contour artwork clear of labels and controls.

### Don't:
- **Don't** show another account in a staff view.
- **Don't** encode a ledger status by color alone.
- **Don't** put contour lines behind text or controls.
- **Don't** use color for a button or status without a clear task or meaning.
