# Deploy Website KPI

Alamat: `https://10.7.42.209:8446`, hanya dari jaringan kantor yang diizinkan. Berlaku sampai 29 Januari 2027.

## Alur
1. Buat branch, lalu pull request. Pemeriksaan `image` harus hijau.
2. Setelah merge ke `main`, buat tag versi:
   ```
   git tag v1.0.0
   git push origin v1.0.0
   ```
3. Tunggu GitHub Actions selesai menerbitkan image.
4. Pasang, Senin-Kamis pukul 08.00-15.00 WIB:
   ```
   ssh deploy-kpi@10.7.42.209 "deploy v1.0.0"
   ```

Perintah lain: `status`, `logs`, `rollback`. Selain itu ditolak dan dicatat.

- Bila versi baru tidak sehat, versi lama dinyalakan lagi otomatis. Database **tidak** ikut dimundurkan.
- Deploy pertama dan deploy yang mengubah database dijalankan PO.

## Aturan image
- HTTP di port 8080, `GET /up` menjawab 200, berjalan sebagai UID 10001.
- Filesystem hanya-baca. Berkas unggahan masuk ke `storage/app`; sisanya hilang saat container diganti.
- Konfigurasi dari environment. Jangan commit `.env` atau kata sandi.
- Server tidak punya akses internet. Ukuran image maksimal 1,5 GB, unggahan maksimal 10 MB per berkas.

Cek di komputer sendiri (perlu Docker):
```
docker build -t kpi . && bash deploy/periksa-image.sh kpi
```

## Akun dan data awal
Database kosong diisi PO sekali saja, lewat `php artisan db:seed --class=DataAwalSeeder --force`. Kata sandi dibuat acak dan
hanya ditampilkan sekali; tidak ada kata sandi bawaan di kode. Di komputer sendiri, jalankan perintah yang sama tanpa `--force`.

- Berkas bukti dibuka lewat `/storage/...` setelah login, dan Unit hanya bisa membuka miliknya. **Jangan** jalankan `php artisan storage:link`.
- Login salah dibatasi 5 kali per menit untuk tiap akun.
- Server memakai Linux: huruf besar dan kecil pada nama view harus sama persis dengan nama foldernya.

## Belum selesai
- [ ] `Unit.submissions.index` dipakai `/Unit/submissions`, tetapi berkas view-nya tidak ada.
- [ ] Periode hanya sampai Triwulan IV 2026. Triwulan I 2027 perlu ditambahkan.
- [ ] Belum ada halaman untuk mengganti kata sandi.
- [ ] `/riwayatKpi/{id}` dan `/detailKpi` masih memakai data contoh.

Catatan: halaman memakai Tailwind, font, dan ikon dari CDN, jadi komputer pengguna perlu internet.
`resources/js/echo.js` memakai paket yang tidak ada di `package.json`; Vite belum dipakai halaman mana pun.
