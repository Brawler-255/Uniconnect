# UniConnect — Full Rebuild Summary

This document lists everything that was fixed and built across the Student,
CR, Admin, and Stationary modules, plus the system-wide issues you flagged.

## How to deploy

1. Unzip this over your existing project folder (or use it as-is).
2. Run `sql/schema_updates_ALL.sql` once against your existing database.
   It only ADDS/MODIFIES columns — no existing data is touched or deleted.
3. Make sure the web server user can write to `uploads/` (it will be
   created automatically the first time someone uploads a file, but the
   parent folder must be writable).

---

## System-wide issues (your list)

1. **CSS** — `student_dashboard.css` and `admin.css` had duplicated,
   conflicting selectors (`.brand`, `.feedback-form input`, `.alert`).
   Rebuilt/cleaned into organized, single-source stylesheets. `cr.css` and
   the new `stationary.css` follow the same pattern.
2. **JS** — Every page across Student, Admin, and the root login/register
   pages referenced `js/alert.js` (doesn't exist) instead of `js/alerts.js`,
   and many pages used paths without the `../` needed for their folder
   depth. Every reference was audited programmatically and fixed.
3. **Authentication / path bugs** — A full automated audit resolved every
   `header("Location: ...")` redirect, every `require`/`include`, and every
   form `action=` and asset `href`/`src` in the codebase against the real
   filesystem. ~30+ genuine broken paths were found and fixed, including:
   - `login_handler.php` checking for role `"stationary"` when the database
     enum actually stores `"stationery"` — stationary logins never worked.
   - Case-mismatched folder references (`student/` vs `Student/`, etc.)
     that only "worked" on Windows/XAMPP and would 404 on Linux hosting.
   - Handlers nested in `php/admin/`, `php/cr/`, `php/stationary/` using
     the wrong number of `../` to reach their target.
   - `payment_action.php`'s `db_con.php` require path pointed completely
     outside the project.
4. **90-second inactivity timeout** — Built as a shared, reusable pair:
   `includes/session_timeout.php` (server-side) and
   `js/session_timeout.js` (client-side heartbeat). Wired into all four
   auth guards (`student_auth.php`, `cr_auth.php`, `admin_auth.php`, and
   the newly-created `stationary_auth.php`).
5. **Schema** — No data was touched. `sql/schema_updates_ALL.sql` adds:
   - `print_orders.group_members`, `print_orders.instructions`
   - `print_orders.cr_id` (nullable) + `student_id` made nullable, so CRs
     can submit print jobs
   - `announcements.attachment_path`, `announcements.attachment_type`

---

## Student module

- Fixed printing form: was sending work types that don't exist in your
  DB enum, and the handler inserted an invalid status value. Both fixed;
  form now correctly offers **Individual / Group**, with a dynamic
  member roster for Group jobs (feeds the Stationary cover page).
- Notes: added file-type badges and working Download buttons.
- Announcements: now displays image/file attachments.
- Dashboard, timetable already read real DB values — confirmed working,
  paths fixed.

## CR module

- **Dashboard** was 100% hardcoded to zero — now reads real counts
  (students, announcements, notes, feedback, printing) from the DB.
- **Students list** showed *every* active student system-wide instead
  of the CR's own class — fixed, with a payment-status column added.
- **Reports page removed** and merged into Announcements (with file
  attachment support), per your instruction.
- **Notes upload** — built from scratch (`Cr/notes.php` +
  `php/cr/create_note.php`), restricted to modules in the CR's class
  programme.
- **Announcements** — built from scratch, supports image/document
  attachments, visible alongside admin announcements.
- **Feedback** — was previously an admin-style page showing *all*
  students' feedback (wrong role entirely). Rebuilt as a CR → Admin
  channel, matching the student experience.
- **Profile** — was view-only; now has an editable form for
  registration number (stored in `class_crs`) and phone.
- **Printing** — didn't exist at all; built from scratch, including the
  group-member roster for cover pages. Required a schema change since
  `print_orders` only supported students before.
- Removed the invalid "Sunday" option from the timetable form/query —
  your DB's `day_of_week` enum only allows Monday–Saturday.

## Admin module

- **Printing queue** used an `INNER JOIN` on `students`, which silently
  hid every CR-submitted print job. Fixed to `LEFT JOIN`.
- **Lecturers / Modules** — stripped the "Add" forms per your
  instruction; both are now view-only listings.
- **Announcements** — rebuilt to support image/document attachments.
- **Sidebar** was missing links to Classes, Timetable, Notes,
  Announcements, and Printing even though those pages existed and
  worked — added all five.
- **Payments** — the "record new payment" form posted to a handler that
  didn't exist (`php/create_payment.php`); built it. Approve/reject flow
  (`payment_action.php`) had a broken database-connection path — fixed.
- **Feedback** — correctly reflects that both students and CRs can
  submit; sender's role is now shown.
- CR account creation (`add_crs.php` / `create_crs.php`) — reviewed in
  full, already solid; only its broken redirect paths needed fixing.

## Stationary module

Built from scratch — there was previously no auth guard, no sidebar, no
CSS, and an empty dashboard file:

- `includes/stationary_auth.php` — role check against the correct DB
  enum value (`stationery`), with the shared inactivity timeout.
- `Stationary/stationary_dashboard.php` — printing queue pulling jobs
  from **both** students and CRs, live stats, filter tabs
  (Active/All/Delivered/Rejected), inline status-update form (with
  price and rejection-reason fields).
- `Stationary/cover_page.php` — the cover page generator. Auto-fetches
  module name/code, facilitator (via `module_lecturers`), and programme
  name from the request — nothing is manually re-typed. Renders an
  **Individual** format (name + reg no) or a **Group** format (adds the
  name / reg no / signature table from your sample images).
- `php/stationary/update_print_status.php` — the status-update handler.

---

## What I'd still recommend reviewing

- **`Admin/register.php`** creates new admin accounts and currently has
  no invite-code or restriction — worth deciding whether to lock this
  down or remove it before going live, since anyone who finds the URL
  can create an admin account.
- No PHP interpreter was available in this environment, so all fixes
  were verified by careful manual review, brace/quote balance checks,
  and a full automated path-resolution audit (every redirect, include,
  form action, and asset reference was checked against the real
  filesystem) — but a real run-through on your XAMPP/live server is
  still worth doing, especially the printing → stationary → cover page
  flow end to end.

---

## Follow-up additions

### CR Module page
- `Cr/modules.php` + `php/cr/create_module.php` — CRs can now add the
  modules they're studying (code, name, semester); it saves against
  their own programme automatically and lists everything added so far.

### Admin Stationary account creation
- `Admin/add_stationary.php` + `php/admin/create_stationary.php` —
  mirrors the existing "Add CR" flow. Creates a `users` row with
  `role = 'stationery'` (the DB spelling), so the account can log in
  immediately through the shared login page.

### Venue Directory (block → venue → direction, clickable from timetables)
Discussed and scoped together, then built as:

- **New `venues` table** (block, name, direction) managed only by
  Admin — `Admin/venues.php` + `php/admin/create_venue.php` /
  `delete_venue.php`.
- **`timetables.venue_id`** (nullable FK to `venues`) added alongside
  the existing `room` text column, so old entries are untouched and
  keep displaying as plain text.
- CR's and Admin's timetable forms now offer a **Venue dropdown**
  (grouped by block, pulled from the Admin-managed list) instead of a
  free-text Room field, so the link is always guaranteed correct —
  with a free-text fallback still available if a venue isn't in the
  list yet.
- Wherever a venue-linked room appears — **Student**, **CR**, and
  **Admin** timetable pages — the room name is now a clickable link
  that opens a popup showing **Block**, **Venue**, and **Direction**.
  Uses the existing `js/modal.js` + `.modal` CSS pattern already in
  `admin.css`; the same pattern was added to `cr.css` and
  `student_dashboard.css`.
- Migration: `sql/schema_updates_phase3_venues.sql` (also folded into
  `sql/schema_updates_ALL.sql`).
