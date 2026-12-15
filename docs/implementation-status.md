# Implementation status against SRS v1.1

This package is a functional first implementation and codebase foundation, not a certified acceptance-test pass.

## Implemented in this build
- Single-user setup/login/logout, password hashing, session regeneration and login throttling.
- PDO connection with native prepared statements; CSRF helpers; output escaping; localhost guard and security headers.
- Database schema and core entities (`users`, `projects`, `tasks`, `task_history`).
- Dashboard KPI queries and focus list; task create/edit/view, filtering, archive/restore, status history.
- Five-column Kanban UI and JSON status endpoint with client rollback.
- Project creation, archive/reactivate and deletion guard.
- Date-range report, CSV export formula neutralization and printable report.
- Profile/timezone and password settings; backup/restore commands.

## Remaining SRS compliance work before production/acceptance sign-off
- Replace the dashboard's CSS bar visualization with the exact accessible inline SVG chart and complete all four separately specified focus lists.
- Add native `<dialog>` quick-create/project/edit/blocked-reason/confirmation workflows and full keyboard/focus handling.
- Complete all tasks search dimensions and date filters in the visible filter UI; implement the exact 12-row pagination parameter preservation in every state.
- Implement the SRS's permanent-delete-vs-soft-archive decision based on history dependencies (current task delete action archives conservatively).
- Add project edit modal and complete all project metadata validation/unique-name behavior.
- Split live report snapshot into distinct pending, blocked (with reasons), and overdue sections; add days-overdue presentation and complete supervisor profile/KPI print summary.
- Finish CSP-compatible styling (remove inline style attributes), responsive container-query stacked tables, and the exact mobile drawer/inert behavior.
- Add comprehensive automated unit/integration/E2E tests, DB backup/restore verification, cross-browser and offline-network audit.
- Review DB least-privilege setup/import workflow and ensure Apache `AllowOverride All` is enabled.

Run the included PHP lint checks and test scripts after configuring the database. Do not expose this localhost-only app to the public internet.
