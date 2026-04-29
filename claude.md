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

### First-time setup

For a new developer (or future you on a fresh machine). Prerequisites: Node 18+, npm, WP Local, git, and the GreenSock npm token (kept in the team password manager — see "GSAP token" under "Notes on Current State").

1. Clone the repo:
   ```
   git clone git@github.com:Wonderful-Digital/ophir-website.git ~/git/ophir-website
   ```
2. Set up a WP Local site for this project. The instructions below assume the path `~/Local Sites/ophir-2024/`; adjust if yours differs.
3. From Local, do a **database-only** pull from WP Engine staging or production to seed content. **Do not pull files** — see "Refreshing Local from WP Engine" for why.
4. Symlink the repo into Local's theme directory (steps under "How the repo connects to WP Local").
5. Drop the GreenSock token into your local copy of `ophir/.npmrc`, replacing the `YOUR_GSAP_TOKEN_HERE` placeholder. **Do not commit this change** — the placeholder stays in source control so the registry config is shared without leaking the token. (This is the current convention; an env-var refactor that removes the manual edit is in "Next Actions".)
6. Install dependencies and build:
   ```
   cd ~/git/ophir-website/ophir
   npm ci
   npm run build
   ```
7. Visit your Local site in a browser. If the theme renders, you're set up.

For day-to-day work, keep `npm run watch` running in `ophir/` so SCSS/JS rebuild on save.

### Day-to-day workflow

1. Develop in `~/git/ophir-website`. Edits show up in Local immediately via the symlink.
2. When ACF field groups change, save them in the local WP admin and ACF writes JSON into `acf-json/`. Commit those JSON changes alongside the related code.
3. Commit on the `staging` branch.
4. Push to GitHub — Actions deploys to WP Engine staging automatically.
5. Verify on `https://ophirstg.wpengine.com`.
6. When staging looks good, merge `staging` → `main` and push — Actions deploys to production.

### How the repo connects to WP Local

WP Local installs WordPress under `~/Local Sites/<site>/app/public/`. The theme lives at `wp-content/themes/ophir/` inside that tree, but our git repo lives separately at `~/git/ophir-website/`. To bridge the two without copying files, the Local theme directory is a symlink to the repo:

```
~/Local Sites/ophir-2024/app/public/wp-content/themes/ophir -> ~/git/ophir-website
```

Edits made in the repo are instantly live in Local, and ACF JSON saves write straight into `acf-json/` in the repo (which is what the field-sync workflow expects).

To set this up on a new machine, or to restore the link if a Local operation removed it:

1. Move any existing theme directory aside so the symlink can take its name:
   ```
   mv ~/Local\ Sites/ophir-2024/app/public/wp-content/themes/ophir ~/Local\ Sites/ophir-2024/app/public/wp-content/themes/ophir.bak
   ```
2. Create the symlink:
   ```
   ln -s ~/git/ophir-website ~/Local\ Sites/ophir-2024/app/public/wp-content/themes/ophir
   ```
3. Verify Local renders the site as expected, then delete the `.bak`.

### Refreshing Local from WP Engine

Local's *Pull from Provider* feature can refresh the local copy from staging or production. The two modes differ in how they interact with the symlink:

- **Database only** — safe. Only the WP database is replaced; `wp-content/` is untouched, the symlink is fine. Use this for content/config refreshes (the common case).
- **Files** (or "Files + Database") — risky. Local extracts files into `wp-content/`, which can either delete the symlink and replace it with the pulled directory, or write through the symlink into the git repo. Avoid pulling files unless you specifically need things outside the theme (e.g. `uploads/`, plugins).

If you do need to pull files:

1. Replace the symlink with an empty directory before pulling so writes can't reach the repo: `rm <symlink-path> && mkdir <symlink-path>`.
2. Run the file pull.
3. Inspect what was pulled into `wp-content/themes/ophir/`. The git repo is the source of truth for theme code, so anything new there is either drift to investigate or noise to discard.
4. Delete the pulled `ophir/` directory and re-create the symlink (see steps above).

The default rule: **only pull database from Local**, and treat the git repo as the single source of truth for theme code.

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

### GSAP token

The theme depends on Club GreenSock's paid npm tier (`@gsap/shockingly`), which only resolves through GreenSock's private registry at `npm.greensock.com`. Authentication is via an `_authToken` in `ophir/.npmrc`. The committed file carries a placeholder (`YOUR_GSAP_TOKEN_HERE`) — the real token lives in the team password manager. CI receives it as a GitHub Actions secret (`GSAP_NPM_TOKEN`) and writes it into `.npmrc` at build time; locally, devs overwrite the placeholder in their working copy without committing. Without the token, `npm install` fails on `@gsap/*` packages.

## Open Questions

- What is the exact WP Engine SSH user/host pattern and theme deploy path? (Likely `ophirstg@ophirstg.ssh.wpengine.net:sites/ophirstg/wp-content/themes/ophir/` for staging, but to confirm in WP Engine User Portal.)
- How should plugin or environment-specific settings be managed outside the theme?
- Should the repository eventually include any custom mu-plugins or must-use customizations if they are needed by the site?

## Decisions

- **Build location:** built in GitHub Actions, not on WP Engine and not committed to git. CI runs `npm ci && npm run build` in `ophir/` and rsyncs the resulting tree to WP Engine. `ophir/build/` stays gitignored.
- **Deploy method:** GitHub Actions + SSH/rsync, not WP Engine Git Push. Reason: CI eliminates the "remember to build before pushing" failure mode, and the rsync exclude list keeps the deploy lean (no `node_modules`, no source SCSS/JS, no twig sandbox).
- **Local dev model:** WP Local with the repo symlinked into `wp-content/themes/ophir/`. Hard rule: only ever pull *database* from Local, never files — see "Refreshing Local from WP Engine".

## Next Actions

1. ~~Clean `.gitignore`.~~ Done.
2. ~~Track `acf-json/` for field definition sync.~~ Done.
3. ~~Local dev workflow (symlink + DB-only-pull rule), documented.~~ Done.
4. Generate SSH keypair for GitHub Actions → WP Engine deploys; upload public key to WP Engine User Portal SSH Gateway.
5. Add GitHub Actions secrets: `WPE_SSH_PRIVATE_KEY`, `GSAP_NPM_TOKEN`.
6. Add GitHub Actions workflows: `.github/workflows/deploy-staging.yml` (push to `staging`), then `deploy-production.yml` (push to `main`) once staging is verified.
7. Refactor `ophir/.npmrc` to use env-var interpolation (`_authToken=${NPM_GSAP_TOKEN}`) so neither CI nor local devs have to edit the file. Eliminates the "edit but don't commit" convention in step 5 of "First-time setup".
8. Once production deploy is verified, archive the old `Wonderful-Digital/Ophir-wp` repo to avoid confusion.
