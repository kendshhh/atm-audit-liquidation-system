---
name: VaultLedger
description: Scoped ATM account audit and liquidation workspace.
colors:
  ink: "#1A2722"
  muted: "#5F6D67"
  paper: "#F3F6F4"
  ledger-white: "#FFFFFF"
  surface-soft: "#EDF3F0"
  forest-deep: "#10362D"
  forest: "#164A3C"
  emerald: "#167657"
  emerald-soft: "#E0F1E9"
  copper: "#B66B32"
  line: "#D8E1DC"
  line-strong: "#B9C8C0"
  warning: "#84520B"
  danger: "#A33232"
  success: "#1F6A49"
  neutral: "#E7ECE9"
typography:
  display:
    fontFamily: "system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, sans-serif"
    fontSize: "43px"
    fontWeight: 760
    lineHeight: 1.1
    letterSpacing: "-0.05em"
  headline:
    fontFamily: "system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, sans-serif"
    fontSize: "25px"
    fontWeight: 740
    lineHeight: 1.2
    letterSpacing: "-0.035em"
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
    fontSize: "10px"
    fontWeight: 750
    lineHeight: 1.4
    letterSpacing: "0.12em"
rounded:
  sm: "6px"
  md: "10px"
spacing:
  xs: "8px"
  sm: "12px"
  md: "16px"
  lg: "24px"
  xl: "32px"
components:
  button-primary:
    backgroundColor: "{colors.emerald}"
    textColor: "{colors.ledger-white}"
    rounded: "{rounded.sm}"
    padding: "8px 13px"
    size: "13px"
    height: "40px"
  button-secondary:
    backgroundColor: "{colors.ledger-white}"
    textColor: "{colors.ink}"
    rounded: "{rounded.sm}"
    padding: "8px 13px"
    size: "13px"
    height: "40px"
  card:
    backgroundColor: "{colors.ledger-white}"
    textColor: "{colors.ink}"
    rounded: "{rounded.md}"
    padding: "22px"
  form-control:
    backgroundColor: "{colors.ledger-white}"
    textColor: "{colors.ink}"
    rounded: "{rounded.sm}"
    padding: "9px 12px"
    size: "14px"
    height: "42px"
  scope-chip:
    backgroundColor: "{colors.emerald-soft}"
    textColor: "{colors.emerald}"
    rounded: "{rounded.sm}"
    padding: "6px 11px"
    size: "12px"
    height: "40px"
  navigation-active:
    backgroundColor: "{colors.forest}"
    textColor: "{colors.ledger-white}"
    rounded: "{rounded.sm}"
    padding: "9px 11px"
    size: "13px"
    height: "42px"
  account-row:
    backgroundColor: "{colors.ledger-white}"
    textColor: "{colors.ink}"
    padding: "11px 12px"
    size: "12px"
---

# Design System: VaultLedger

## Overview

**Creative North Star: "The Security Engraving"**

VaultLedger treats each balance and movement as a record that can be checked. The interface uses fine engraved rules, aligned figures and deliberate marks to make a comparison feel exact. Linework frames the information and stays out of its way.

Use the same account language throughout the dashboard, ledgers, reports and settings. Admins compare all accounts in their scope; staff work within their assigned account. The central visual signature is a fine-line account mark paired with tabular monetary figures.

**Key Characteristics:**
- Engraved line detail with restrained use around balances and section boundaries
- Cool ledger white, ink, emerald and copper
- Flat surfaces, direct labels and aligned amounts
- Clear all-account scope for admins and assigned-account scope for staff

## Colors

The palette combines cool ledger surfaces with dark ink and emerald account marks; copper calls attention to exceptions.

### Primary
- **Emerald** (#167657): Primary actions, account marks and balance emphasis.
- **Deep forest** (#10362D): Navigation and the dashboard overview field.

### Secondary
- **Copper** (#B66B32): Exception marks and small accents.

### Neutral
- **Ink** (#1A2722): Main text and financial figures.
- **Ledger white** (#FFFFFF): Cards, forms and table surfaces.
- **Paper** (#F3F6F4): Page ground.
- **Soft surface** (#EDF3F0): Quiet metric and selected-row surfaces.
- **Rule** (#D8E1DC): Borders and ledger dividers.
- **Strong rule** (#B9C8C0): Input outlines and structural boundaries.
- **Muted** (#5F6D67): Secondary labels and supporting copy.
- **Success, warning and danger** (#1F6A49, #84520B and #A33232): Explicit status text and exception marks.

**The Marked Figure Rule.** Tabular figures carry the financial information; a line or status mark adds meaning only when it has a defined role.

## Typography

**Display / Body / Label Fonts:** System UI stack. Amounts use tabular numerals so columns remain easy to compare.

### Hierarchy
- **Display** (760, 30–43px, tight tracking): Combined balance and key account totals.
- **Headline** (740, 20–25px): Page titles and major sections.
- **Title** (720, 15–18px): Card and account names.
- **Body** (400–650, 12–16px, 1.5 line height): Instructions, table values and controls.
- **Label** (650–750, 10–12px, tracked): Scope, table heads and compact metadata.

## Layout

The desktop shell uses a 250px navigation rail and a fluid work area. The rail can collapse to 82px. Main content grows to 1680px and uses 8px-based spacing. Account comparisons stay in a readable ledger table with horizontal overflow on narrow screens. At 991px the navigation becomes a drawer; at 640px cards and actions stack. Reduced width keeps the same order: scope, balance, deposits, payments, transfers, then supporting records.

## Elevation & Depth

Cards use one restrained ambient shadow (0 12px 32px rgba(20, 48, 38, 0.07)) over the paper ground. Tables and forms rely on tonal surfaces and 1px rules. The dashboard overview uses a dark forest field and low-contrast linework to distinguish it from the ledger tables.

## Shapes

Cards use a 10px radius; fields and buttons use 6px. Tables use square edges inside a 7px clipped frame. Borders stay thin and structural. Status pills use a small 4px radius so their label reads like a stamped state.

## Components

### Buttons
Primary actions use a solid emerald fill with white text; secondary actions use ledger white with a rule border. Hover darkens the primary fill or tints the secondary surface. Focus-visible uses a 3px emerald ring. Disabled controls keep their place and reduce contrast.

### Chips
Scope chips identify the data the current user can see. Status chips use distinct text and a tinted background for balanced, pending, paid, transferred and exception states.

### Cards
Cards are flat ledger-white surfaces with a thin rule and 10px radius. The dashboard summary is the one dark forest surface; fine concentric lines sit behind its balance and never cross text.

### Inputs
Inputs use a ledger-white surface, 1px rule and 6px radius. Focus changes the border to emerald and adds a visible ring. Invalid fields use the danger state; disabled fields use the soft surface.

### Navigation
The deep forest rail groups routes by overview, money movement and audit. Active routes keep their labels and use a pale left rule. On narrow screens the rail opens as a drawer.

### Account comparison
The account comparison is a compact ledger table: each account occupies one row, money columns use tabular figures and direct links open deposits, payables or reconciliation.

## Do's and Don'ts

### Do:
- **Do** use emerald for the primary action and account marks.
- **Do** align monetary figures with tabular numerals.
- **Do** keep account scope visible in the global header.
- **Do** use engraved line detail to frame a real balance or account grouping.

### Don't:
- **Don't** place decorative linework behind text or controls.
- **Don't** use glass blur on cards, navigation or modal surfaces.
- **Don't** encode a financial status with color alone.
- **Don't** reveal another account in a staff view.
