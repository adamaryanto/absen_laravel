# Absenku project notes

Laravel 12 + Livewire 3 + Tailwind CSS 4 app for HR, attendance, and payroll.

## Commands

- Install: `composer install` then `npm install`
- Dev: `npm run dev` and `php artisan serve`
- Build assets: `npm run build`
- Test: `php artisan test`
- Reset database with the single admin account: `php artisan migrate:fresh --seed`
- Lint PHP: `./vendor/bin/pint`

## UI direction

Read `DESIGN.md` before UI work. The design system lives in `resources/css/app.css`
(component classes such as `.card`, `.btn`, `.input`, `.data-table`, `.badge`,
`.stat`, `.empty`) and shared Blade components in `resources/views/components/`.
Prefer those over one-off utility stacks.

<!-- antislop:start -->
## antislop
For UI, copy, people, mobile layout, or code comments work, read `antislop.md` (core) and then the skill for the task:
- Core: `.opencode/skills/antislop/SKILL.md`
- UI / visual: `.opencode/skills/antislop-ui/SKILL.md`
- Copy & text: `.opencode/skills/antislop-copywriting/SKILL.md`
- People: `.opencode/skills/antislop-human/SKILL.md`
- Mobile / responsive: `.opencode/skills/antislop-layoutmobile/SKILL.md`
- Code comments: `.opencode/skills/antislop-code/SKILL.md`

Before starting, follow the core's "Two Usage Modes" section in strict order: explicit session instruction first, then global preference, then ask. A session instruction always wins. For a resolved mode, say `antislop active: <mode> (session override).` or `antislop active: <mode> (global preference).` once before presenting findings or making edits, using the actual mode and source. Acknowledging the user's request without naming the source does not replace this notice.
Only an explicit choice of antislop during or after selects a session mode. A request to review, audit, or avoid file edits does not select a mode; read the global preference in that case. Another skill's mode does not select antislop's mode.
If the mode is unresolved, ask during/after and end the response; wait for the answer before any UI review, planning, or concept. For read-only tasks, put the active-mode notice only at the start of the final answer, never in progress messages. For editing tasks, announce before the first edit and omit it from the final answer.
To update antislop later: run `npx antislop-ai --update`, or pull the repository and replace the folders in `.opencode/skills/`.
<!-- antislop:end -->
