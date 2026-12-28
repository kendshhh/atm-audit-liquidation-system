---
version: 1
slug: "pages-dashboard-php"
primary_target: "pages/dashboard.php"
related_targets: ["pages/accounts.php","pages/deposits.php","pages/allocations.php","pages/transactions.php","pages/transfers.php","pages/reports.php","pages/reconciliation.php","pages/settings.php","includes/header.php","includes/sidebar.php","assets/css/style.css"]
---

# Surface brief

- Scope: VaultLedger dashboard, cross-account comparison, ledger pages, shared navigation, forms and account settings.
- Mode: Operate.
- Audience: Admins compare all ATM accounts; staff operate only their assigned account.
- Job: Make deposits, payments and transfers easy to compare, inspect and record across the permitted account scope.
- Proof: The overview shows real account totals and recent ledger activity, with direct paths into each account's records.
- Constraints: Preserve financial calculations, permission checks, CSRF handling, modal actions, print/export, accessible controls and existing route behavior. Staff data remains scoped by the current server-side access rules.
- Open decisions: None.

## Direction contract

### THESIS
Every account's money movement reads like a verified record: distinct totals, precise lines and a clear audit trail.

### OWN-WORLD
Use ink black, cool ledger white, deep emerald and a small copper signal for exceptions. Fine guilloché lines and engraved corner marks frame key balances and account dividers. Use a workhorse sans for labels and tabular numerals for amounts; keep linework away from text and controls.

### STORY
An admin sees every account, then compares deposits, payments, transfers and balances before opening the record that needs attention. A staff member gets the same task flow within their assigned account. The primary action is adding a deposit; account rows lead to deposits, payables and reconciliation.

### FIRST VIEWPORT
Place the page title and account-scope label at the top. On the dashboard, show combined balance followed by prominent deposit, payment and transfer totals, then a full-width account comparison with one row per accessible account. Keep the add-deposit action beside the summary. Staff see one account row and its scoped totals. Use a plain, light work surface with fine engraved rules and compact status marks.

### FORM
The Security Engraving, Impeccable's Pick (top-ranked grounded candidate); seed:77101481ddf5ef9e.

### FINISH
"unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance"
