# PRD-REDESIGN.md — SNode (Pelican Panel) Visual Rebuild

## 0. Stack facts (verified from repo, don't assume React/Vue)
- Laravel + **Filament v4** admin panel (Blade + Livewire + Alpine), NOT a React/Next.js SPA.
- Styling entry: `resources/css/app.css` (Tailwind v4, `@theme inline`, OKLCH tokens, already shadcn-style). Console styles: `resources/css/console.css`.
- Current theme vars are 0-chroma grayscale (pure gray, no hue) in both `:root` and `.dark` — this is the "warna acak/kurang rapi" root cause: no single accent, so Filament's default component colors (primary/success/danger/warning) leak through inconsistently per-component.
- Views already touched: `resources/views/filament/components/server-console*.blade.php`, `server-small-data-block.blade.php`, `livewire/server-entry*.blade.php`, `filament/layouts/footer.blade.php`, `filament/pages/health.blade.php`.
- **Do not touch**: PHP classes under `app/`, Livewire component logic, routes, migrations, Filament resource/page PHP files' data logic. Only `resources/css/*`, `resources/views/**/*.blade.php` markup/classes, and Filament theme/color registration (`AdminPanelProvider` colors, `tailwind.config` if present).
- Fonts currently loaded: Inter (sans) + JetBrains Mono — keep both, add one display/serif face only.

## 1. Typography (max 3 families)
- `--font-sans`: Inter (UI body, nav, buttons, tables, forms) — unchanged.
- `--font-mono`: JetBrains Mono (console, logs, code, IDs, file paths) — unchanged.
- `--font-display`: add **one** serif-italic face (e.g. `Instrument Serif` or `Newsreader`, italic variant) via `fonts.bunny.net`, used ONLY for page H1 titles, in the split style the user wants:
  ```html
  <h1 class="flex items-baseline gap-1.5">
    <span class="font-sans font-semibold tracking-tight text-foreground">Server</span>
    <span class="font-display italic text-muted-foreground/80">Console</span>
  </h1>
  ```
- Scale (replace current density vars): `text-[13px]` body, `text-xs` meta/labels, `text-[22px] leading-tight` page H1, `text-sm font-medium` card titles. No default browser heading sizes anywhere.

## 2. Color system (single accent, OKLCH, light+dark)
Add real chroma. Recommended accent: **amber/lime** (matches ref #2 energy, reads well on near-black) — swap if agent prefers but MUST stay one hue only, used sparingly (primary buttons, active nav item, focus ring, key stat, links). Everything else stays neutral.

```css
.dark {
  --background: oklch(0.16 0.004 285);      /* near-black, not pure gray */
  --card: oklch(0.205 0.006 285);
  --border: oklch(1 0 0 / 8%);
  --primary: oklch(0.83 0.17 95);           /* amber accent */
  --primary-foreground: oklch(0.18 0.02 95);
  --success: oklch(0.72 0.17 145);          /* delta-up green */
  --destructive: oklch(0.68 0.19 25);       /* delta-down red */
  --muted-foreground: oklch(0.63 0.01 285);
}
```
Rules:
- Status/delta colors (success green, destructive red) are the ONLY other hues allowed, used exclusively for trend badges (+/− %), status dots (online/offline), and alerts — never decorative.
- Replace every hardcoded Filament default color class (`text-primary-600`, `bg-success-50`, etc.) found in touched views with the CSS var equivalents so nothing reverts to Filament's rainbow defaults.
- Borders: `1px solid var(--border)` at low opacity, no drop-shadows on cards (flat, bordered — matches refs #1/#2/#4). Reserve shadow only for popovers/modals.

## 3. Spacing / density scale (compact, replace `--density-*`)
| token | desktop | mobile |
|---|---|---|
| card padding | `p-4` | `p-3` |
| card gap (grid) | `gap-3` | `gap-2` |
| row (table/list) padding | `py-2.5 px-3` | `py-2 px-2.5` |
| control height | `h-8` | `h-8` |
| icon size | `16px` | `16px` |
| sidebar item gap | `gap-0.5` | — |
| radius | `rounded-lg` cards, `rounded-md` buttons/inputs, `rounded-full` pills/avatars/badges |

No component should use default Filament spacing (`p-6`, `gap-6`) — audit every touched blade file and force the scale above.

## 4. Layout reflow (concrete relocations, not just CSS)
1. **Topbar/header**: title + breadcrumb left, primary action button(s) right-aligned in a single row (ref #1/#4 pattern). Fix console header (img 7/8) which currently overflows on mobile — Start/Restart/Stop must collapse into a compact segmented control or icon-only row that never exceeds viewport width.
2. **Stat/data blocks** (`server-small-data-block.blade.php`): merge label + value + trend badge into one compact card like refs #1/#2 — label+icon top row (text-xs muted), big number (text-xl font-semibold), small delta pill top-right (not stacked below).
3. **Sidebar nav**: group under uppercase `text-[11px] tracking-wide text-muted-foreground` section labels (ref #1 "Platform"/"System"), 1 active-state pill (accent-tinted bg, not full accent fill), icons 16px, consistent left padding.
4. **Server list / cards** (`server-entry.blade.php`, `server-entry-placeholder.blade.php`): align status dot + name + specs in one dense row on mobile instead of wrapping into separate stacked blocks; combine adjacent metric columns (CPU/RAM/Disk) into one inline cluster instead of separate boxes.
5. **File manager / tables**: tighten column padding, right-align numeric/byte columns, merge action buttons into a single trailing icon-button group (kebab or inline icons) instead of spread-out labeled buttons.
6. **Console panel**: header stats (Name/Status/Address/CPU/Memory/Disk) → compact single-row grid on desktop, 2-col grid on mobile (currently 2-col already but oversized paddings — tighten per §3).

## 5. Component checklist (must be edited individually, not just via global CSS)
- [ ] Buttons: one visual style per intent (primary=accent fill, secondary=bordered neutral, destructive=red-tinted outline, ghost=icon-only). No default Filament gray-500 buttons left anywhere touched.
- [ ] Badges/pills: `rounded-full px-2 py-0.5 text-xs font-medium`, bg at 12–15% opacity of its color + full-opacity text of same color.
- [ ] Status dot: 6px circle, accent/green/red/gray per state, used consistently (sidebar won't have one; server list/console must).
- [ ] Progress/usage bars: `h-1.5 rounded-full`, track = `bg-muted`, fill = accent or semantic color by threshold.
- [ ] Tables: sticky header `bg-card`, row hover `bg-accent/40`, no zebra striping.
- [ ] Forms/inputs: `h-8 rounded-md border-border bg-background`, focus ring = accent at 2px.
- [ ] Empty/offline states (e.g. "SBot-Test (Offline)"): icon + message centered, muted, not just red-bordered card with nothing else.

## 6. Non-negotiables
- No new JS framework, no shadcn React install — this is Blade/Tailwind only.
- Don't break Livewire `wire:*` bindings, Alpine `x-*` directives, or any PHP-rendered dynamic attributes while editing class lists.
- Every edited blade file must stay valid Blade syntax; test with `npm run build` after each batch.
- Keep brand footer "by Nelsen Creative" and SNode name/logo untouched.
