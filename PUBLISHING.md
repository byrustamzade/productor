# GitHub Publishing Checklist

Use this checklist before making the repository public or sharing it with external collaborators.

## 1) Repository Hygiene

- Confirm `.env` and all env variants remain ignored.
- Keep `node_modules/` and `vendor/` out of version control.
- Ensure local IDE/cache files are not tracked.
- Review `git status` and commit only source/config/docs intended for sharing.

## 2) Security Review

- Verify no secrets/tokens/passwords are present in tracked files.
- Rotate any credentials that were ever committed in history before publishing.
- Configure repository security alerts in GitHub settings (Dependabot + secret scanning).

## 3) GitHub Repository Setup

- Configure repository description and topics.
- Set and document your default branch (`main` or `master`).
- Enable branch protection for the default branch (require PR + CI checks).
- Add collaborators/teams with least-privilege access.

## 4) CI/CD and Runtime Parity

- Ensure GitHub Actions passes on your default branch.
- Keep PHP version in CI aligned with project requirements (`8.2+`).
- Document deployment variables in `.env.example` only, never real values.

## 5) First Public Release Flow

1. Tag a stable release: `git tag -a v1.0.0 -m "Initial public release"`.
2. Push branch and tag: `git push origin <default-branch> --tags`.
3. Create a GitHub Release from the tag with release notes.
4. Include known limitations and required infrastructure dependencies in the release notes.
