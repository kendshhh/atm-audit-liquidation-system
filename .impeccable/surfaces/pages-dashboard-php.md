---
version: 1
slug: "pages-dashboard-php"
primary_target: "pages/dashboard.php"
related_targets: []
---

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
VaultLedger is a relief map of money movement: raised bands make account differences visible before someone opens a ledger.

### OWN-WORLD
Use a deep ink-navy shell, chalk surfaces, and committed turquoise, coral and saffron fields. Give the total-balance surface layered contour bands with measured soft shadows; reserve color for account grouping, deposits, payments, transfers, selection and status. Use sturdy sans-serif labels and tabular financial figures. Controls stay familiar and direct.

### STORY
Admins scan the combined balance, deposits, payments and transfers, then compare accessible accounts in one table. Staff see only their assigned account and its activity. A deposit remains the main creation action, and account links lead to the underlying ledgers.

### FIRST VIEWPORT
Keep a full-height navy navigation rail beside a chalk workspace. Show the title and access scope in the top bar. The dashboard opens with a dimensional navy balance panel: total balance on a layered contour field, deposit/payment/transfer figures in three distinct color planes and the add-deposit action in reach. Follow with a wide account comparison table that keeps monetary columns aligned. Account pages echo the same layered balance treatment; all other ledger pages use the palette on real states and section hierarchy.

### FORM
Relief Atlas, the user's selected direction: layered contour bands in navy, turquoise, coral and saffron; balances and account movement gain dimensional emphasis while the ledger stays readable. The direction roll assigned grounded candidate 5; seed:7cc920f6ff7fb378.

### FINISH
"unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance"
