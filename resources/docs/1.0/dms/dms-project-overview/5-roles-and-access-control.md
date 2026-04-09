## 5. Roles and Access Control

---


The app uses `users.role` to control permissions. Common roles in the project include:

- `admin` — full administrative access
- `developer` — documentation creation and editing rights
- `sales` — commenting and limited project access

Access rules are enforced through:

- route middleware (`auth`, `admin`)
- controller-level checks
- LaRecipe middleware for per-user doc export and visibility



> [Back to DMS Project Overview](/docs/1.0/dms/dms-project-overview/introduction)
