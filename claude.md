# Claude Notes for Ophir Website

## Purpose

This document captures the current development and deployment plan for the Ophir website. It is intended as a working reference for the solo developer taking over maintenance.

## Repository Scope

- This repo contains only the theme code from `wp-content/themes/ophir`.
- It does not include the full WordPress install, uploads, or external plugins.
- The repo is intended to be the single source of truth for theme code and ACF field definitions.

## Branch Strategy

- `staging` branch
  - For development and testing
  - Deploys to WP Engine staging environment first
  - Use this branch for feature work and integration testing before production

- `main` branch
  - For production-ready code
  - Deploys to WP Engine production environment
  - Only merge changes into `main` once staging is verified

## Deployment Model

Deployment will use GitHub Actions + SSH.

### Key objectives

- Code changes pushed to `staging` should deploy to WP Engine staging.
- After testing, merge `staging` into `main` for production deployment.
- Keep deployment focused on theme files only.
- Build assets on deploy or in workflow, not by committing generated files.

### Suggested GitHub Actions flow

- `staging` push triggers staging deploy
- `main` push triggers production deploy
- Deploy step should:
  - SSH into WP Engine environment
  - Sync theme files into the appropriate theme directory
  - Install dependencies if needed
  - Run build scripts (`npm install` / `npm run build` or `gulp build`)

## Local Development Workflow

### Starting point

- You have a fresh WP Local pull of the production site and database.
- Use that fresh local copy to develop against the actual current production code and content.

### Recommended local workflow

1. Develop in `~/git/ophir-website`.
2. Keep WP Local copies separate from the repo. The repo should store only source code and ACF definitions.
3. When making changes to the theme, commit them in `staging`.
4. Push `staging` to GitHub and verify staging deployment.
5. Once staging is confirmed, merge to `main` and deploy to production.

## ACF Field Sync Strategy

The current theme already includes `acf-json/` exports. That is the best practice for ACF field structure sync.

### Recommended policy

- Commit all ACF JSON files in `acf-json/`.
- When field groups or layouts change, save them in the local WP admin and allow ACF to write JSON.
- Commit those JSON changes immediately.
- Use the JSON files to sync field structure between environments.

### What about content and values?

- `acf-json/` handles field definitions, not content.
- Content and field values remain in the WP database.
- For staging and local, you should continue using WP Local database pulls from production or staging as needed.
- Database pushes for content changes should be handled separately from code deployment.

### Practical workflow

- Change ACF field definitions locally.
- Export/save them to `acf-json/` automatically.
- Commit `acf-json/` changes.
- Deploy the theme update.
- If staging or production is missing the latest ACF definitions, ACF will import from JSON automatically when the theme is active.

## Notes on Current State

- The original `.drone.yml` is legacy and was tied to the previous developer's server.
- The current WP Engine sites (`ophiram.com.au` and `ophirstg.wpengine.com`) are the active environments.
- A fresh start with a new repo is appropriate.
- The existing GitHub repo `Wonderful-Digital/Ophir-wp` is effectively an old CI test repository and not a usable codebase.
- The old repo should be cleaned up or archived later to avoid confusion.

## Open Questions

- What is the exact WP Engine staging deployment path and SSH user?
- Should the workflow include a pre-deploy build step or should build artifacts be deployed directly?
- How should plugin or environment-specific settings be managed outside the theme?
- Should the repository eventually include any custom mu-plugins or must-use customizations if they are needed by the site?

## Next Actions

1. Create a clean `.gitignore` for the theme repo.
2. Add GitHub Actions workflows for staging and production deploys.
3. Confirm WP Engine SSH deployment details.
4. Confirm whether built assets should be generated in Actions or by WP Engine after deploy.
5. Keep `acf-json/` tracked and use it for field definition sync.
