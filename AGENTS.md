# Repository Agent Rules

## Completion workflow

After completing any task that changes files:

1. Audit changed files against user requirements and repository conventions.
2. Inspect `git status`, `git diff`, and `git diff --check`.
3. Run project validation commands documented in `code-standards.md` and relevant package scripts when tooling is available.
4. Fix validation failures before staging.
5. Stage only files belonging to current task. Do not stage unrelated user changes, generated files, secrets, or credentials.
6. Review staged changes with `git diff --cached`.
7. Commit with a concise message matching the change.
8. Report commit hash and validation result.

## Git restrictions

- Never push, force-push, merge, reset, or stash unless user explicitly asks.
- Never commit secrets, environment files, credentials, private keys, or unrelated changes.
- Do not amend an existing commit unless user explicitly asks.
- Ask for confirmation before destructive Git operations.

## UI and branding audit

For UI changes, verify rendered text, page titles, metadata, navigation, footer credits, light mode, dark mode, and mobile layout. Preserve internal namespaces, identifiers, routes, API endpoints, dependency names, comments, file paths, Docker images, and protocol values unless user explicitly asks otherwise.

## Validation fallback

If required tools are unavailable, state exact commands and tool errors. Do not claim build, cache clear, lint, typecheck, or runtime verification passed without running them.
