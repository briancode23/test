1. Visual Theme & Style Guide
Framework: Tailwind CSS (Primary) / Bootstrap 5 (Secondary).
Color Palette:
Primary: #1E293B (Slate-900) - Sidebar & Header.
Success: #10B981 (Emerald-500) - Available Slots.
Danger: #EF4444 (Red-500) - Occupied Slots.
Accent: #3B82F6 (Blue-500) - Primary Buttons.
Layout: Responsive Dashboard dengan Sidebar (Desktop) dan Bottom Navigation (Mobile).
2. Component Specifications
A. Dashboard Overview Admin (Main View)
Status Cards: 4 kolom grid.
Card 1: "Total User" (Icon: ID Card, Color: Green).
Card 2: "Jumlah Area Parkir" (Icon: Area Parkir, Color: Indigo).
Card 3: "Grafik Parkir" (Type: Grafik Garis, Color: Blue).
Card 4: "Status Area Parkir" 
Live Slot Grid: Visualisasi 20 kotak (A1-A10, B1-B10).
Kondisi: Jika status == 'occupied', kotak berwarna merah dengan icon mobil. Jika empty, kotak berwarna abu-abu dengan label nomor slot.

B. Dashboard Petugas
Status Cards: 3 kolom grid.
Card 1: "Kendaraan Masuk Hari Ini" (Icon: cari icon yang cocok, Color: cari warna yang cocok).
Card 2: "Total Kendaraan Keluar Hari Ini" (Icon: cari yang cocok, Color: Green).
Card 3: "Status Area Parkir" (Type: Grafik batang horizontal [Area 1, Area 2], Color: cari yang cocok).
Live Slot Grid: Visualisasi 20 kotak (A1-A10, B1-B10).
Kondisi: Jika status area == 'hampir penuh/kurang dari 50%', kotak berwarna kuning dengan icon area parkir. Jika penuh, kotak berwarna abu-abu dengan label [bebas].

C. Dashboard Owner
Status Card: 2 kolom grid.
Card 1: "Pendapatan (Bulanan)" (Icon cari yang cocok, Color: Blue).
Card 2: "Pendapatan (Tahunan)" (Icon cari yang cocok, Color: Green)

D. Transaction Interface (Operator View)
Entry Form (Modal/Page):
Input: Plate Number (Uppercase auto-transform).
Dropdown/Toggle: Vehicle Type (Motorcycle, Car, Truck).
Action: Button "Generate Ticket & Print".
Exit Process:
Search Bar: "Cari Plat Nomor atau Scan QR".
Summary Card (Pop-up): Menampilkan Waktu Masuk, Durasi (Jam/Menit), dan Total Tagihan yang terhitung otomatis.
Action: Button "Selesaikan Pembayaran".

E. Data Table (Admin View)
Table dengan fitur Search dan Filter (Status: Parked/Selesai).
Kolom: No, Plat, Jenis, Jam Masuk, Jam Keluar, Biaya, Aksi.
3. Interaction Logic (For AI Coder)
Real-time Clock: Tampilkan jam digital yang terus berjalan di header.
Auto-Calculation: Logika tarif:
Mobil: Rp 5.000 (Jam pertama) + Rp 3.000 (Jam berikutnya).
Motor: Rp 2.000 (Flat).
Form Validation: Jangan izinkan plat nomor kosong atau slot ganda.