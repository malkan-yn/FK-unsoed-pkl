# Visual Direction & Page Layout Plan — SIMRU FK UNSOED

**Creative Concept:** *Medical Institutional Editorial*
A synthesis of contemporary university architectural monographs, Swiss grid precision, botanical-medical linework, and the institutional palette of Fakultas Kedokteran Universitas Jenderal Soedirman (UNSOED).

---

## 1. Brand Identity & Color System

| Token | Hex | Role |
| :--- | :--- | :--- |
| **Deep Forest Green** | `#153D32` | Primary institutional ink, dark architectural panels, primary actions, Admin workspace outer frame |
| **Botanical Green** | `#285B47` | Secondary interactive states, hover surfaces, available slot highlights, structural accents |
| **UNSOED Yellow** | `#FFDF16` | Restrained high-contrast accent (featured focal metric highlight, active step markers, status pin) |
| **Warm Ivory** | `#F6F4EC` | Editorial page canvas for public, catalog, room detail, and booking flows |
| **Charcoal** | `#20251F` | Primary body copy and sharp editorial borders |
| **Pure White** | `#FFFFFF` | Elevated cards, form surfaces, Admin workspace main canvas |

---

## 2. Typography System

- **Editorial Display (`font-serif`):** `DM Serif Display` — oversized hero headlines (`56px–96px`), room titles, section numerals, and admin workspace page headings with tight leading (`0.98–1.08`).
- **Interface & Technical Sans (`font-sans`):** `Manrope` — crisp Swiss-inspired navigation, uppercase micro-eyebrows (`tracking-[0.18em]`), time-slot grids, data tables, and tabular numerals (`tabular-nums`).

---

## 3. Architectural & Medical Graphic Language

- **Scientific Grid Pattern:** Fine `1px` architectural/coordinate grid lines (`rgba(21,61,50,0.06)`) on hero and fallback room canvases.
- **Botanical & Anatomical Linework:** Custom minimalist SVG contour motifs (botanical leaf veins / anatomical rib-arch geometry / UNSOED-inspired faceted diamond geometry) used strictly as subtle background/emblem accents — never fake official seals or generic stock hospital photos.
- **Asymmetric Framing:** Architectural arch/oval image masks (inspired by editorial monograph layouts) paired with 12-column Swiss grids.

---

## 4. Page-by-Page Layout Plan

### A. User Editorial Layout (`layouts/editorial.blade.php`)
- **Desktop:** Minimal 3-zone top navigation bar (Left: menu drawer trigger + institutional wordmark `FK UNSOED · SIMRU`; Center: clean horizontal links `Katalog`, `Kalender`, `Riwayat`; Right: notification bell + user menu / `Ajukan Ruang` pill CTA).
- **Mobile:** Deliberately designed bottom navigation dock (`Beranda`, `Ruangan`, `Booking`, `Kalender`, `Akun`) + clean slide-over menu drawer so mobile users never deal with a squished desktop sidebar.

### B. User Homepage (`home.blade.php` & `dashboard/user.blade.php`)
1. **Asymmetric Photographic/Editorial Hero:** Warm Ivory (`#F6F4EC`) surface with oversized `"Find Your Space.\nMake Your Moment."` headline in `DM Serif Display`, centered architectural arch frame showcasing institutional space / botanical-architectural illustration, supporting text `"Discover and reserve academic spaces across the Faculty of Medicine, Universitas Jenderal Soedirman."`
2. **Integrated Room Search Panel:** Overlapping ivory/white floating bar to search by keyword, building, room type, or date directly into the catalog.
3. **Featured Spaces (Editorial Bento):** Asymmetric proportions (1 large 2-col featured space + 2 stacked architectural cards) showing real rooms from MySQL.
4. **Live Availability Preview:** Real-time preview of today's active `time_slots` across sample rooms with status pills.
5. **User Personal Activity Strip (when authenticated):** Upcoming approved/pending bookings and quick access to booking history.
6. **Institutional Footer:** Deep Forest Green (`#153D32`) editorial footer with faculty unit details and quick links.

### C. Room Catalog (`rooms/catalog.blade.php`)
- Editorial magazine-style asymmetric grid: alternating wide featured card (`col-span-7` + `aspect-[16/10]`), tall portrait card (`col-span-5` + `aspect-[4/5]`), and structured 3-column architectural cards, each displaying room code, building, floor, capacity, facility tags, live availability badge, and hover reveal CTA.

### D. Room Detail (`rooms/show.blade.php`)
- Split 12-column composition: Left 7 columns feature large architectural photography / fallback illustration, room specifications table, facility matrix, and upcoming maintenance notices; Right 5 columns house a sticky interactive date picker, live slot availability grid, and direct booking summary action.

### E. 5-Step Booking Experience (`bookings/create.blade.php`)
- Refined 5-step interactive flow powered by Alpine.js with progress stepper:
  - **Step 1:** Select Date (calendar date input + quick date chips + faculty date window indicator)
  - **Step 2:** Select Room (filter by building + visual room cards with capacity)
  - **Step 3:** Select Available Time Slots (interactive tactile blocks with `Available`, `Selected`, `Unavailable/Maintenance`, and `Pending` states)
  - **Step 4:** Enter Activity Information (activity name, participant count with real-time capacity guard, purpose, notes)
  - **Step 5:** Review & Submit (full verification summary before atomic transaction submission)

### F. Admin Editorial Workspace (`layouts/admin.blade.php` & `dashboard/admin.blade.php`)
- Visually distinct from the public editorial homepage while preserving brand unity (inspired by clean botanical-forest workspace framing):
  - **Outer Shell:** Deep Forest Green (`#153D32`) frame with compact left icon-rail navigation + secondary collapsible institutional drawer on mobile/tablet.
  - **Main White Canvas (`rounded-2xl bg-white`):** Large editorial serif heading (`DM Serif Display`), inline pill search/quick action bar, and **NO generic 4-stat-card top grid**.
  - **Central Workspace (Left 8 Cols):** Interactive **Weekly/Daily Room Schedule Calendar Workspace** right at the center, paired with a compact **Single UNSOED Yellow Highlight Metric** + **Segmented Utilization Gauge** + **Rooms Currently In Use**.
  - **Approval Queue & Activity Timeline Panel (Right 4 Cols):** Dedicated high-priority Pending Approval Queue with one-click inspect/approve/reject actions and chronological activity log timeline.

### G. Admin Sub-Modules & Shared Pages
- **Buildings, Rooms, Facilities, Time Slots, Maintenance, Users, Settings:** Refined editorial headers (`DM Serif Display`), clean Swiss tables with generous row breathing room, and slide/modal forms.
- **Calendar, Booking Detail/History, Notifications, Reports (HTML + PDF):** Unified typography, color tokens (`#153D32`, `#285B47`, `#FFDF16`, `#F6F4EC`), and clear contextual actions.
