# Contributing to SchoolERP

Thank you for contributing to SchoolERP! Please follow these simple steps to keep the repo clean and safe.

## 1. Use branches
- Always create a feature branch from `main`.
- Example:
  - `git checkout main`
  - `git pull --rebase origin main`
  - `git checkout -b feature/your-change`

## 2. Commit clearly
- Commit small changes with descriptive messages.
- Example: `git commit -m "Add student payment validation"`

## 3. Push your branch
- Use:
  - `git push -u origin feature/your-change`

## 4. Open a pull request
- Create a PR from your branch into `main`.
- Review your own diff and confirm tests or local checks pass.

## 5. Avoid forcing `main`
- Do not use `git push --force origin main` unless absolutely required.
- Prefer branch-based development and PR review.
