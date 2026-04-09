## 4. Key Models and Relationships

---


### User

- `App\Models\User`
- Attributes: `name`, `email`, `password`, `role`, `status`, `profile_picture`
- Relationships:
 - `projects()` - many-to-many via `project_user`
 - `ownedProjects()` - hasMany projects where a user is owner
 - `timeLogs()` - hasMany time log records
 - `documentations()` - hasMany authored documentation
- Roles are enforced in routes and controllers, with admin users having full control.

### Project

- `App\Models\Project`
- Attributes: `name`, `slug`, `description`, `owner_id`, `start_date`, `end_date`, `status`
- Relationships:
 - `owner()` - belongsTo User
 - `users()` - belongsToMany User via `project_user`
 - `documentations()` - hasMany Documentation
 - `timeLogs()` - hasMany TimeLog

### Documentation

- `App\Models\Documentation`
- Attributes: `project_id`, `title`, `slug`, `content`, `status`, `created_by`, `version`
- Relationships:
 - `project()` - belongsTo Project
 - `creator()` - belongsTo User via `created_by`
 - `comments()` - hasMany DocumentationComment
- Lifecycle hooks auto-sync published docs to LaRecipe and remove deleted docs from LaRecipe.



> [Back to DMS Project Overview](/docs/1.0/dms/dms-project-overview/introduction)
