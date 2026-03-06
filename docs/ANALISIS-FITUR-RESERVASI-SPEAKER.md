# Analisis Fitur Reservasi Speaker – IDSpeaker

Dokumen ini memetakan **keadaan saat ini** fitur reservasi speaker dan **rekomendasi ideal** untuk pengembangan ke depan.

---

## 0. Alur Ideal vs Saat Ini (Ringkas)

### Alur ideal (yang diinginkan)

```
[USER]
   │
   ├─► Dari halaman Speaker: "Undang pembicara" 
   │      → Event Planner terbuka dengan speaker + harga dari DB sudah terisi
   │
   ├─► Dari halaman Paket Program: "Pilih Paket"
   │      → Konfirmasi "Ganti draft?" / "Pakai paket ini?"
   │      → Event Planner terisi penuh (nama acara, jadwal, speaker, harga)
   │
   └─► Langsung: Event Planner (rancang dari nol)
   
   ▼
   Isi form (nama acara, kategori, deskripsi, poster, per sesi: jadwal, lokasi, topik, pilih speaker)
   ▼
   Submit → Event dibuat, status = REQUESTED
   ▼
   Email ke user + admin
   ▼
[ADMIN]
   Tinjau → ubah status: ON_PROCESS → WAITING_FOR_PAYMENT (kirim quotation/link bayar ke user)
   ▼
[USER]
   Upload bukti transfer (atau bayar via gateway)
   ▼
   Status → TRANSFERED (otomatis jika upload bukti) atau PAID (jika gateway/webhook)
   ▼
[ADMIN]
   Konfirmasi pembayaran → PAID → (setelah acara) COMPLETED
   ▼
[USER]
   "Reservasi Saya" → list jelas, filter, lihat detail, ubah hanya jika status < WAITING_FOR_PAYMENT
```

- **Ideal:** Satu sumber kebenaran status, harga speaker dari master, prefill konsisten dari Speaker/Paket, guest (jika dipakai) punya link cek reservasi, admin hanya mengubah Event (termasuk status).

### Apakah saat ini sudah ideal?

**Belum sepenuhnya.** Ringkasannya:

| Aspek | Ideal | Saat ini |
|-------|--------|----------|
| **Alur status** | Jelas: requested → … → completed / cancelled | ✅ Sudah ada; status dari DB. ❌ Belum ada state machine terdokumentasi; paid/completed di-set manual dari dashboard. |
| **Entry Speaker** | Prefill speaker + harga dari DB | ❌ Harga hardcode (950000); prefill speaker tidak seragam. |
| **Entry Paket** | Prefill penuh paket; tanya konflik draft | ⚠️ Bisa ke Event Planner dengan paket, tapi integrasi draft vs paket perlu dicek. |
| **Reservasi Saya** | List + filter + ubah hanya jika boleh | ✅ Ada. ❌ Bug: filter "Berlangsung" salah (typo di array status). |
| **Pembayaran** | Upload bukti → transfered; konfirmasi → paid | ✅ Upload bukti → transfered. ❌ Konfirmasi paid/completed dari dashboard belum jelas/otomatis. |
| **Dashboard admin** | Edit hanya Event (termasuk status) | ❌ Edit reservasi pakai model `Reservation` lama (Title_en, body…), tidak selaras dengan Event. |
| **Harga speaker** | Satu master (DB) | ❌ Belum terpusat; ada hardcode di view. |
| **Guest** | Login only, atau guest + link cek reservasi | ⚠️ Guest bisa submit; tidak ada halaman "cek reservasi" untuk guest. |

**Kesimpulan singkat:** Fondasi (Event, Schedule, ScheduleSpeaker, status, upload bukti, quotation) sudah ada dan bisa dipakai. Yang belum ideal: **prefill & harga dari master**, **perbaikan bug filter**, **dashboard edit reservasi pakai Event**, dan **alur konfirmasi pembayaran** yang jelas. Setelah itu dirapikan, flow bisa dianggap mendekati ideal.

---

### Implementasi yang sudah dilakukan (relayout & perbaikan)

- **Bug filter status "Berlangsung"** diperbaiki di `UserProfile.php` (array `ongoing`).
- **Dashboard Reservations** edit/update sekarang hanya mengubah `Event` (event_name, description, event_category_id, status_id); form edit disederhanakan; store redirect ke index dengan pesan info.
- **Harga speaker** di halaman Speaker diambil dari `Speaker.base_price` (tidak lagi hardcode 950000); tombol booking mengirim harga ke Event Planner.
- **Paket program**: prefill jadwal paket menambahkan `date` (dan fallback waktu); teks modal konfirmasi draft diperjelas ("Draft akan digantikan dengan data paket").
- **Relayout & UX**: (1) Di "Reservasi Saya" ditambah **alur reservasi** (hint singkat). (2) Di **Detail reservasi** ditambah teks "Langkah berikutnya" dan tombol aksi (Ubah, Pembayaran/Upload bukti, Lihat bukti, Hubungi admin) diperjelas; `payment_method` dikirim ke view agar tombol bukti/quotation tampil benar. (3) Di **Event Planner** ditambah hint "Langkah 1: Rancang acara → Submit → Cek di Reservasi Saya".

---

## 1. Ringkasan Fitur Saat Ini

Fitur reservasi di IDSpeaker mengelola **pemesanan acara (event)** yang bisa berisi **speaker** dan **jadwal**. Sumber reservasi ada dua: (1) **Rancang acara sendiri** (Event Planner – pilih speaker + jadwal), (2) **Pilih paket program** (dari halaman Package Program – template acara jadi).

### 1.1 Alur Utama (User Side)

| Tahap | Deskripsi |
|-------|-----------|
| **Entry point** | • Halaman Speaker → tombol "Undang pembicara ini" / "Booking untuk Seminar" → Event Planner<br>• Halaman Package Program → "Pilih Paket" → (opsi) Event Planner dengan data paket<br>• Langsung: `/event-planner` (Rancang Acara / Diskusi Event) |
| **Input** | Event Planner: nama acara, kategori, deskripsi, poster; per sesi: nama sesi, tanggal, waktu, offline/online, alamat, topik, **pembicara** (dengan prioritas & harga). Guest bisa isi data diri (modal) lalu submit. |
| **Submit** | `POST /store` (EventPlanner@store) → buat `Event` + `Schedule` + `ScheduleSpeaker`, status awal = **requested**, kirim email ke user & admin. |
| **Setelah submit** | User login: "Reservasi Saya" (`/my-reservation`) → list reservasi dengan filter (keyword, kategori, tanggal, status). Klik "Lihat Detail" atau "Ubah Reservasi" (jika status masih boleh diubah). |
| **Detail reservasi** | `/reservation-detail/{eventId}` → tampil info event, jadwal per sesi, speaker, total harga, status. Jika status sudah **waiting_for_payment** ke atas → ada aksi upload bukti transfer / lihat quotation. |
| **Pembayaran** | Upload bukti transfer → Payment controller → buat/update `Payment` + `PaymentReceipt`, status event → **transfered**. Quotation/PDF tersedia. |

### 1.2 Status Reservasi (dari `tbl_status` via StatusService)

Status dikonfigurasi di runtime dari database (`config('system.status.*')`). Alur bisnis yang terlihat di kode:

- **requested** – Reservasi baru, menunggu tinjauan admin  
- **on_process** – Sedang diproses  
- **waiting_for_payment** – Menunggu pembayaran (user bisa upload bukti)  
- **transfered** – Sudah transfer (bukti diupload)  
- **paid** – Sudah dikonfirmasi bayar  
- **completed** – Selesai  
- **cancelled** – Dibatalkan  

Logic ubah reservasi: hanya jika `status_id < waiting_for_payment` (UserProfile & reservation-item).

### 1.3 Komponen Teknis Penting

| Area | Komponen |
|------|----------|
| **Routes** | `event-planner.index`, `event-planner.validate`, `event-planner.store`, `event-planner.save-update`, `user.reservation`, `user.reservation-detail`, `user.update-reservation` |
| **Controller** | `EventPlanner` (form, validasi, store, saveUpdate), `UserProfile` (myReservation, reservationDetail, updateReservation), `Payment` (transferMethod, uploadPayment, quotation) |
| **Model** | `Event`, `Schedule`, `ScheduleSpeaker`, `ViewEvents`, `Status`, `Payment`, `PaymentReceipt`, `Guest` |
| **View** | Event Planner form, my-reservation (list + filter), reservation-item (card), reservation-detail, update-reservation (form edit), Payment (transfer, quotation) |
| **Dashboard** | `Dashboard\Reservations` – list reservasi (filter status, tanggal), export CSV, edit (form ubah status), delete. Ada inkonsistensi: `update()`/`store()` masih pakai model `Reservation` (Title_en, body, dll) yang tidak selaras dengan `Event`. |

### 1.4 Kelebihan yang Sudah Ada

- Satu model **Event** dipakai untuk kedua sumber: rancang sendiri dan paket program (`is_package_program`).
- Status terpusat di `tbl_status` + `StatusService`, mudah dipakai di banyak controller.
- User bisa filter dan lihat ringkasan (berlangsung, selesai, dibatalkan, total investasi).
- Email notifikasi ke user dan admin saat reservasi baru.
- Upload bukti transfer dan generate quotation/PDF.
- View `ViewEvents` mempermudah tampilan list/detail (agregasi event + schedule + speaker).

---

## 2. Masalah & Kesenjangan Saat Ini

### 2.1 Alur dan UX

- **Entry dari Speaker**: tombol "Undang pembicara ini" bisa redirect ke Event Planner kosong atau ke update-reservation; integrasi dengan **harga speaker** dan **prefill speaker** di form belum seragam (mis. harga masih hardcode 950000 di blade).
- **Entry dari Paket**: "Pilih Paket" membuka Event Planner; perlu dipastikan data paket (jadwal, speaker, harga) ter-prefill dengan benar dan tidak bentrok dengan draft dari localStorage.
- **Guest vs User**: Guest bisa submit reservasi; setelah itu tidak ada halaman "cek reservasi" untuk guest (no login), sehingga tracking untuk guest terbatas.
- **Konfirmasi pembayaran**: Status **paid** dan **completed** sepertinya di-set dari dashboard/admin; tidak ada alur otomatis (webhook payment gateway) yang terdokumentasi di kode.

### 2.2 Dashboard Admin

- **Reservations controller**: `index` dan `edit` pakai `Event`; `store` dan `update` pakai model `Reservation` dengan field lama (Title_en, body_id, dll). Ini tidak konsisten dan berisiko error saat admin mengubah status reservasi dari form edit.
- **Ubah status**: Perlu dipastikan form edit reservasi di dashboard benar-benar mengupdate `Event.status_id` (dan relasi yang perlu), bukan entity lain.

### 2.3 Data dan Validasi

- **Harga speaker**: Sumber harga (per speaker per sesi) tidak jelas seragam; ada yang dari form, ada yang hardcode di view.
- **Duplikasi logic**: Filter reservasi (keyword, kategori, tanggal, status) dan mapping status → warna ada di controller; bisa diekstrak ke service atau scope.
- **Typo di UserProfile**: Di `myReservation`, mapping status `ongoing` ada concat salah: `$status['waiting_for_payment'].$status['transfered']` (tanpa koma) sehingga filter "Berlangsung" bisa salah.

### 2.4 Keamanan dan Konsistensi

- **eventId**: Dipakai encrypted (`Crypt::encrypt`) di URL; perlu konsisten di semua link (reservation-detail, update-reservation, payment).
- **Authorization**: Route reservasi pakai middleware `customRole:user`; pastikan guest flow (jika tetap dipakai) tidak mengakses halaman yang membutuhkan login.

---

## 3. Rekomendasi Ideal

### 3.1 Arsitektur dan Alur

1. **Satu alur status yang jelas**  
   - Definisikan state machine status (requested → on_process → waiting_for_payment → transfered → paid → completed; serta cancelled).  
   - Sediakan helper atau enum/constant agar kode tidak bergantung pada magic number/id.

2. **Entry point yang konsisten**  
   - **Dari Speaker**: Tombol "Undang pembicara ini" → Event Planner dengan **speaker dan harga** ter-prefill (ambil dari DB/master harga), tanpa hardcode.  
   - **Dari Paket**: "Pilih Paket" → Event Planner dengan **seluruh data paket** (event_name, kategori, jadwal, speaker, harga) ter-prefill; jika user sudah punya draft, tanya "Ganti draft?" atau "Tambahkan ke draft?".

3. **Guest reservation**  
   - Pilih salah satu: (a) Hanya user login yang boleh reservasi, atau (b) Guest boleh submit dengan token/link unik untuk "lihat status reservasi" (tanpa login). Jika (b), perlu halaman dan route khusus + email berisi link.

4. **Konfirmasi pembayaran**  
   - Dashboard: tombol/aksi "Konfirmasi Pembayaran" yang mengubah status ke **paid** lalu (optional) ke **completed** setelah acara.  
   - (Opsional) Integrasi payment gateway (Midtrans/Xendit dll) dengan webhook untuk update status otomatis.

### 3.2 Fitur yang Diinginkan (Prioritas)

| Prioritas | Fitur | Deskripsi |
|-----------|--------|-----------|
| Tinggi | Perbaikan dashboard reservasi | Edit reservasi admin hanya mengubah `Event` (dan status); hapus referensi ke model `Reservation` lama di store/update. |
| Tinggi | Perbaikan bug filter status | Perbaiki array `ongoing` di UserProfile (tambah koma antara waiting_for_payment dan transfered). |
| Tinggi | Harga speaker terpusat | Master harga per speaker (dan per topik/jenis acara jika ada) di DB; form Event Planner baca dari sana, tidak hardcode di view. |
| Sedang | Prefill dari Speaker & Paket | Pastikan Event Planner menerima query/state untuk prefill dari halaman speaker dan dari "Pilih Paket". |
| Sedang | Notifikasi & reminder | Email/SMS reminder "Menunggu pembayaran", "Pembayaran diterima", "Acara akan dimulai". |
| Sedang | Riwayat status | Log status per reservasi (siapa, kapan, dari apa ke apa) untuk audit. |
| Rendah | Kalender ketersediaan speaker | Tampilkan jadwal sibuk speaker agar user tidak pilih slot yang bentrok (butuh data availability). |
| Rendah | Kontrak / surat perjanjian | Generate dokumen PDF per reservasi untuk tanda tangan (opsional). |

### 3.3 Struktur Data yang Jelas

- **Event**: Tetap sebagai inti; pastikan `user_reservation_id` (atau guest_id) dan `is_package_program` terisi benar.  
- **Schedule + ScheduleSpeaker**: Satu arah saja: Event → Schedule → ScheduleSpeaker; hindari duplikasi logic harga di banyak tempat.  
- **Status**: Tetap pakai `tbl_status`; di kode pakai config atau constant dari status_name/system_code agar bisa dirawat dari DB.

### 3.4 Keamanan dan Maintenance

- Selalu pakai **encrypted event id** di URL untuk detail/update/payment.  
- Semua aksi yang mengubah Event/Reservation harus **authorization**: cek ownership (user_id) atau role admin.  
- Validasi input di backend (EventPlanner validate + Event model rules) sudah ada; pertahankan dan perluas jika ada field baru.

---

## 4. Kesimpulan

Fitur reservasi speaker saat ini **sudah fungsional** (create event + schedule + speaker, list, detail, update, upload bukti bayar, quotation, dashboard list reservasi) dengan **satu sumber kebenaran** (Event + Schedule + ScheduleSpeaker). Yang perlu diperkuat:

1. **Perbaikan bug** (filter status, dashboard store/update pakai Event).  
2. **Konsistensi entry point** (prefill speaker & paket, harga dari master).  
3. **Alur status dan notifikasi** yang jelas.  
4. **Kemudahan admin** (ubah status, konfirmasi pembayaran, riwayat).

Dengan itu, fitur reservasi speaker bisa lebih mudah dirawat dan siap dikembangkan (payment gateway, availability, kontrak) ke depan.
