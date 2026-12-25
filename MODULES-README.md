# CRM module folders

| Module | Routes | Controller | Admin pages |
| --- | --- | --- | --- |
| Lead Management | `routes/modules/lead.php` | `app/Http/Controllers/Admin/Lead` | `resources/views/admin/lead-management` |
| Inventory | `routes/modules/inventory.php` | `app/Http/Controllers/Admin/Inventory` | `resources/views/admin/inventory` |
| Sales | `routes/modules/sales.php` | `app/Http/Controllers/Admin/Sales` | `resources/views/admin/sales` |
| Rental | `routes/modules/rental.php` | `app/Http/Controllers/Admin/Rental` | `resources/views/admin/rental` |
| Outreach | `routes/modules/outreach.php` | `app/Http/Controllers/Admin/Outreach` | `resources/views/admin/outreach` |

`routes/web.php` loads the five route files. Keep shared models under `app/Models` and migrations under `database/migrations`, where Laravel expects them.

Lead Management has two page files: `dashboard.blade.php` and `index.blade.php` (All Leads). The All Leads file also handles create/edit and import preview modes.

Inventory has two page files: `dashboard.blade.php` for the dashboard and `screens.blade.php` for All Screens, Add Stock, edit/view details and stock movements. The sidebar stays in `resources/views/layouts/admin.blade.php`. The reusable module content wrapper is `resources/views/layouts/admin-panel.blade.php`, outside the Inventory folder.

The active Outreach dashboard also has two main page files: `index.blade.php` for the dashboard and lists, and `form.blade.php` for screen, campaign and advertisement forms. Older entry and revenue pages are stored under `resources/views/admin/legacy/outreach`.

Controller section comments describe the purpose of each part. Keep them short and update them when the code changes.
