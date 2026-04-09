## 7. LaRecipe Documentation Integration

---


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



> [Back to DMS Project Overview](/docs/1.0/dms/dms-project-overview/introduction)
