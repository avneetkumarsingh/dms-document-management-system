## 6. Core Routes and Route Groups

---


### Dashboard

- `/dashboard` — entry point after login
- Admin dashboard shows overall metrics
- Regular users see assigned projects, own docs, and time log summaries

### Profile

- `/profile` — view/update/delete personal profile

### User Routes

- `/user/documentations` — documentation CRUD for users
- `/user/documentations/upload-image` — image upload endpoint
- `/user/documentations/import-readme` — README import for users
- `/user/projects` — project access for assigned users
- `/projects/{project}/documentations/{documentation}/comments` — comment creation
- `/user/time-logs` — create and delete user time logs

### Admin Routes

- `/admin/projects` — full project management
- `/admin/documentations` — admin documentation management
- `/admin/documentations/import-readme` — README import for admins
- `/admin/users` — admin user management



> [Back to DMS Project Overview](/docs/1.0/dms/dms-project-overview/introduction)
