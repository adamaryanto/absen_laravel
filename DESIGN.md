# Absenku: Design Direction

Absenku is an HR operations app for Indonesian companies: attendance, leave,
overtime, payroll, and employee data in one place. The people using it are HR
staff, branch managers, owners, and employees checking in from a phone.

The interface should feel like a calm place to get work done. It is a tool
people open every morning, so it has to be legible, predictable, and quick,
not loud. Trust matters more than novelty.

## Dials

- ENERGY 2: present and confident, but no spectacle. One clear focal point per screen.
- RHYTHM 2: consistent structure with a few deliberate breaks, not an identical stack of cards.
- MOTION 1: hover and focus transitions only. Respect `prefers-reduced-motion`.

## Palette

Soft, slightly cool neutrals with one indigo primary and a small set of status colors.

- Background: `#F4F6FB`, a soft cool white that separates the surface from the page.
- Surface: `#FFFFFF`.
- Ink: `#17203A` for primary text, `#5B6478` for secondary text.
- Border: `#E2E6F0`, strong border `#CBD2E1`.
- Primary: `#4353C7` (indigo). Used for the main action and active navigation.
- Accent: `#0E8C74` (teal). Used only for positive states: present, approved, delivered.
- Status: warning `#A8650A`, danger `#B42318`.

Only indigo and teal act as identity colors. Warning and danger are functional, not decorative.

### Sidebar gradient

The sidebar uses a single vertical gradient from `#232E4D` to `#343F68`. Purpose: it
separates the navigation rail from the working area and gives the product a stable
visual anchor. It is the only large gradient in the app. No glow, no glass.

### Topbar blur

The topbar has a light backdrop blur so content stays readable while scrolling under it.
This is the single glass accent allowed; the sidebar, cards, and modals stay solid.

## Typography

- UI: Plus Jakarta Sans. Humanist, open counters, reads well at the small sizes dense
  HR tables need. Not the generic Inter default.
- Numbers and times: IBM Plex Mono with tabular figures, so columns of money and
  minutes line up.

## Shape and depth

- Radius: 16px for cards and panels, 10px for inputs and buttons, 8px for small controls.
  Not pill-shaped everywhere; pills are reserved for status chips.
- Shadow: one very soft card shadow (`0 1px 2px`) plus a lifted shadow for popovers.
  Elevation marks the topbar and the user menu, nothing else floats.

## Logo

The wordmark "Absenku" is text. The small geometric mark beside it (a clock ring with a
check) is a placeholder, not a finished brand asset. Replace it when a real logo exists.

## Reasons for major decisions

- Indigo primary: professional and calm, distinct from the generic blue SaaS default.
- Teal accent used sparingly: positive states need to read instantly in attendance tables.
- Sidebar gradient: gives a repeated-use tool a stable identity without decoration.
- Card radius 16px with soft border: groups dense data without heavy shadows.
- Clustered sidebar groups: 15 modules are too many for one flat list, so they are grouped
  by the job they serve.

## Honesty rules for this product

- Module pages that do not have a backend yet are real pages that say "Segera hadir" and
  list the planned capabilities. No dead menu items.
- No invented statistics, testimonials, or compliance claims. Numbers come from the database.
- Demo accounts and demo company data are not shipped. The app starts empty.
