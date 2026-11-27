# Catatan Sesi 11 - CSS Framework (Bootstrap 11C & Tailwind 11D)

## Konsep inti
Framework **tidak menggantikan CSS**; ia hanya cara lain MENULIS dan MENGOMPOSISIKAN aturan CSS.

| Pendekatan | Contoh | Cara berpikir |
|---|---|---|
| CSS native | `.card { padding:16px; }` | Buat selector + aturan sendiri |
| Bootstrap | `class="card p-3"` | Pakai **komponen** siap pakai (component-oriented) |
| Tailwind | `class="p-4 rounded-xl bg-white"` | Susun **utility** kecil (utility-first) |

Keduanya tetap bicara soal: spacing, color, border, flex, grid, responsive, state.

## Mobile-first
Class tanpa prefix = berlaku di semua ukuran (dasar). Prefix `sm/md/lg` = berlaku **mulai** breakpoint itu ke atas, bukan "khusus HP".

| Bootstrap | Tailwind | Arti |
|---|---|---|
| `col-6 col-lg-3` | `grid-cols-2 lg:grid-cols-4` | HP: 2 per baris, desktop: 4 per baris |
| `navbar-expand-lg` | `hidden lg:flex` / `lg:hidden` | Hamburger di bawah 992/1024px, menu penuh di atasnya |
| `flex-column flex-md-row` | `flex-col md:flex-row` | Susun vertikal di HP, horizontal mulai md |

## Padanan di halaman CRUD Media (jawaban "jelaskan minimal 5 class")
| Tujuan | Bootstrap | Tailwind | CSS native |
|---|---|---|---|
| Layout fleksibel | `d-flex` | `flex` | `display:flex` |
| Dorong ke kiri-kanan | `justify-content-between` | `justify-between` | `justify-content:space-between` |
| Sejajar vertikal | `align-items-center` | `items-center` | `align-items:center` |
| Jarak antar item | `gap-3` | `gap-4` | `gap:...` |
| Padding | `p-3`, `py-4` | `p-5`, `py-8` | `padding` |
| Sudut membulat | `rounded` | `rounded-xl` | `border-radius` |
| Bayangan | `shadow-sm` | `shadow-sm` | `box-shadow` |
| Tabel scroll di HP | `table-responsive` | `overflow-x-auto` | `overflow-x:auto` |
| Efek hover | `table-hover`, `.stat-card:hover` (custom) | `hover:bg-slate-50` | `:hover` |
| Fokus input | (bawaan `form-control`) | `focus:ring-2` | `:focus` |
| Grid | `row` + `col-*` (flexbox 12 kolom) | `grid grid-cols-*` (CSS Grid) | `display:grid` |
| Thumbnail 64px | `.table-photo` (custom CSS) | `size-16 object-cover` | `width/height/object-fit` |

## Komponen vs utility
- Bootstrap: `card` = komponen; `shadow-sm`, `h-100`, `mb-4` = utility.
- Tailwind: tidak ada komponen siap pakai; `card` dirakit dari `bg-white p-5 rounded-xl shadow-sm border`.

## Peran JavaScript
- Bootstrap: navbar collapse, modal, dst. butuh **Bootstrap JS Bundle** (`data-bs-toggle`, `data-bs-target`).
- Tailwind: murni CSS. Hamburger di `navbar_tailwind.php` memakai JS biasa yang menambah/menghapus class `hidden`.
- Logic proyek (`media.js`: search, confirm hapus) tidak berubah; ia hanya butuh id/class hook yang tetap ada: `#searchMedia`, `#mediaTable`, `.media-delete-form`.

## Kapan custom CSS masih perlu (Bootstrap)
`assets/css/custom.css`: efek hover card (`transform` + `transition`) dan ukuran thumbnail tetap. Di Tailwind keduanya bisa ditulis sebagai utility.

## Catatan produksi
- Bootstrap CDN aman dipakai. **Tailwind Play CDN hanya untuk belajar**; production memakai build step (Tailwind CLI/Vite) yang menghasilkan CSS dari utility di source.
- `assets/css/style.css` (CSS native lama) sengaja TIDAK dimuat di halaman Bootstrap/Tailwind karena menimpa selector global `button`, `nav`, `section`.

## Eksperimen wajib (checklist untuk dicoba di browser)
Bootstrap: hapus `btn btn-primary` dari satu tombol; matikan link CSS CDN; matikan JS Bundle lalu uji hamburger; inspect `d-flex` dan `p-3` di DevTools > Styles/Computed.
Tailwind: hapus script Play CDN; hapus class `flex` di header; ubah `grid-cols-2` jadi `grid-cols-1`; hapus `lg:` pada grid; inspect `p-5`/`flex`/`rounded-xl`.
