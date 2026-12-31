## Agent skills

### Issue tracker

Issues live in this repo's GitHub Issues, operated via the `gh` CLI. See `docs/agents/issue-tracker.md`.

### Triage labels

Default labels: `needs-triage`, `needs-info`, `ready-for-agent`, `ready-for-human`, `wontfix`. See `docs/agents/triage-labels.md`.

### Milestones

Every open issue and PR belongs to a milestone. See `docs/agents/milestones.md`.

### Domain docs

Single-context: `CONTEXT.md` + `docs/adr/` at the repo root. See `docs/agents/domain.md`.

### Releasing

Releases are developer-initiated, never agent-launched. Prepare the PR and leave the merge to the developer; after the merge you may tag and publish the GitHub Release. See `docs/agents/releasing.md`.

### Housekeeping

Recurring maintenance is listed in `docs/refactoring/housekeeping.md`; the open `housekeeping`-labelled GitHub issue (milestone: Later) collects findings as comments. See `docs/agents/issue-tracker.md`, **Housekeeping**.

**Findings.** When you notice something housekeeping-worthy while doing other work (a possible refactoring, an outdated dependency, a stale doc, a deprecated API, TLD drift), post it yourself as a comment on the open Housekeeping ticket, without asking first: where it is, what would change, and why. One comment per finding. Leave out what a ticket names already or the human turned down, closed tickets included. Bugs, security weaknesses and credentials do not go there: tell the human. Tell the human about every new comment, with its link. When two Housekeeping tickets are open, use the younger one.

### Backward compatibility

The public API follows the BC promise in `docs/bc-promise.md`. Read it before changing anything it covers; a breaking change is deprecated in a minor release and removed in the next major only.

## Git workflow

Never commit on `main`. Always create a new feature branch for the work and commit there; leave `main` untouched.

PRs on GitHub must always be written in English (title and body).

## Development environment

PHP runs **only** inside the Docker dev container — never invoke `php`, `composer`, or `vendor/bin/*` on the host. Docker is required for `make qa`. Use the Makefile:

- `make qa` — full check (phpunit + phpstan + phpmd + rector (dry-run) + codestyle + 100% code coverage gate); installs dependencies on first run
- `make install` / `make composer ARGS="install"` — install Composer dependencies
- `make phpunit` / `make phpstan` / `make phpmd` / `make codestyle` / `make rector` / `make coverage`
- `make shell` — interactive shell inside the container

The dev container runs the lowest supported PHP version (PHP 8.3); the cross-version matrix (8.3–8.7, with 8.7 still un-released and running as a CI-only canary) runs in GitHub Actions. See `docs/dev-environment.md` for the full reference.
