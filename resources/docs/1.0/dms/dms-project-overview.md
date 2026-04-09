# DMS Project Overview

---

## 1. Project Summary

This repository is a Laravel-based Document Management System (DMS) built with Laravel 12.x and integrated with the BinaryTorch LaRecipe documentation package. The application manages projects, project documentation, user roles, comments, and time logs, with a special focus on publishing documentation to an embedded LaRecipe docs experience.

## 2. Purpose

The DMS app enables organizations to:

- create and manage projects
- author and publish documentation items per project
- import README files as documentation
- upload images and media for docs
- comment on documentation entries
- track time logs per user/project
- expose documentation through LaRecipe with role-aware access control

## 3. Technology Stack

- PHP 8 / Laravel 12
- Eloquent ORM for database models
- Blade views for server-side rendering
- BinaryTorch LaRecipe for documentation UI
- public storage for image uploads and documentation assets
- database migrations and seeders for persistence

## 4. Key Models and Relationships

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

## 5. Roles and Access Control

The app uses `users.role` to control permissions. Common roles in the project include:

- `admin` — full administrative access
- `developer` — documentation creation and editing rights
- `sales` — commenting and limited project access

Access rules are enforced through:

- route middleware (`auth`, `admin`)
- controller-level checks
- LaRecipe middleware for per-user doc export and visibility

## 6. Core Routes and Route Groups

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

## 7. LaRecipe Documentation Integration

### Purpose

The app exports published documentation into `resources/docs/1.0` and serves it via LaRecipe.

### Export service

- `App\Services\LaRecipeExportService` handles export logic
- `App\Console\Commands\LaRecipeSyncDocumentation` triggers full export
- `App\Http\Middleware\LaRecipeUserDocsMiddleware` exports docs based on the current user

### LaRecipe behavior

- Admin users see all published docs
- Regular users only see assigned projects and docs they created
- Documentation markdown is generated from HTML content
- Uploaded images are expected to be served from `/storage/` paths

### Navigation

- Dynamic navigation is rebuilt from database projects and published docs
- `resources/docs/1.0/index.md` and `overview.md` are generated for LaRecipe

## 8. Important Services and Helpers

### HtmlToMarkdownService

- `App\Services\HtmlToMarkdownService` converts rich HTML content to markdown
- It normalizes image URLs and converts tags like ``, `
`, ``, and list elements to markdown format

### LaRecipeExportService

- exports all or user-specific docs
- creates project overview pages
- creates root navigation and version index

## 9. Data Storage and Uploads

- Documentation images are stored in `storage/app/public` and served via Laravel public storage link
- README imports are handled by admin and user controllers
- Project and docs metadata are persisted in the database via migrations

## 10. Important Files and Directories

- `app/Models/` — core Eloquent models
- `app/Http/Controllers/` — request handling and business logic
- `app/Services/` — conversion and export utilities
- `app/Console/Commands/` — artisan commands such as LaRecipe sync
- `routes/web.php` — all public, user, and admin routes
- `resources/views/` — Blade views for dashboard, profile, projects, docs, and LaRecipe overrides
- `config/larecipe.php` — LaRecipe package configuration
- `resources/docs/` — generated LaRecipe markdown documentation

## 11. Current Project Focus and Behavior

Based on recent updates, this DMS is focused on:

- role-based documentation access
- publishing docs through LaRecipe
- README imports and image handling
- comment workflows on documentation
- admin controls for users, projects, and docs

## 12. Notes for an AI Agent

This file is intended to give a complete architectural overview. To understand the system fully, inspect the following entry points next:

- `routes/web.php` for routing and authorization flow
- `app/Models/Documentation.php` for auto-export hooks
- `app/Services/LaRecipeExportService.php` for documentation export logic
- `app/Http/Controllers/Admin/DocumentationController.php` for admin doc creation and README import
- `config/larecipe.php` for docs configuration and middleware

Any AI agent reading this file should be able to navigate the repo and understand the main features, responsibilities, and integration points without needing other documentation.

> **Created:** April 8, 2026
> **Last Updated:** April 8, 2026
