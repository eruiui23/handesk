#   Kondisi Kode Sebelum Refactoring

## 1\. Kondisi Kode Sebelum Refactoring

### 1.1 Ruang Lingkup dan Metode Identifikasi

Analisis dilakukan secara read-only terhadap branch dev (commit 4981485\) menggunakan:

* pembacaan kode dan penelusuran dependensi antar-kelas,  
* pengukuran LOC/jumlah file,  
* perbandingan file dengan diff untuk mengukur duplikasi,  
* estimasi cyclomatic complexity (CC) dengan pemindaian token keputusan (if, elseif, case, &&, \|\|, foreach, dll.),  
* php artisan route:list untuk memeriksa integritas konfigurasi rute,

penelusuran TODO, dd(), kode terkomentar, dan file yang tidak semestinya masuk repositori.  
Catatan baseline: working tree saat ini memiliki 2 perubahan lokal yang belum di-commit: app/User.php (parent::boot()) dan app/Filters/TicketFilters.php (kualifikasi tickets.). Untuk demo “pre-refactoring”, gunakan commit HEAD atau dokumentasikan dua perbaikan ini sebagai bagian dari kondisi awal.

### 1.2 Profil Kode

* Metrik  
* File PHP di app/  
* Controller  
* Model  
* View Blade  
* Migrasi  
* File test / method test  
* Test di-skip

File yang di-track Git  
Struktur utama: Laravel 8 \+ Eloquent, admin UI memakai paket badchoice/thrust, API JSON di app/Http/Controllers/Api, dan lapisan repository hanya dipakai sebagian.

### 1.3 Ringkasan Temuan

| No | Kategori | File | Deskripsi |
| ----- | ----- | ----- | ----- |
| 1 | Duplikasi kode | TicketAssigned.php vs TicketCreated.php | via() identik; hanya 14 dari 81 baris berbeda (±83% identik) |
| 2 | Masalah struktur & God Class | app/Ticket.php | 385 LOC, 5 trait; addComment() menangani eskalasi, status, signature, komentar, notifikasi, dan event sekaligus |
| 3 | Hidden dependency & coupling tinggi | TicketEvent::make() (app/TicketEvent.php:7-15) | Memanggil auth()-\>user() langsung, sehingga sulit diuji tanpa bootstrap Laravel |
| 4 | Magic number & stringly-typed data | TicketsRepository.php:16 | whereStatus(100) dipakai sebagai “tidak ada hasil” |
| 5 | Dead code & higiene repositori | TicketsController.php:17-24 | Implementasi index lama yang dikomentari |
| 6 | Test smell | TicketsRepositoryTest | 7 dari 7 test di-skip (markTestSkipped) |
| 7 | Keamanan & integritas konfigurasi | routes/web.php:78 | Merujuk TeamController@delete yang tidak ada (seharusnya TeamsController@destroy); php artisan route:list gagal total |

### 1.5 Dampak terhadap Kualitas

| Aspek | Kategori terkait | Dampak |
| ----- | ----- | ----- |
| Maintainability | 1, 2, 4, 5 | Perubahan satu aturan (mis. channel notifikasi) harus diulang di banyak kelas karena duplikasi. Ticket.php (385 LOC) menampung terlalu banyak tanggung jawab, angka seperti whereStatus(100) tidak bermakna, dan kode terkomentar menambah kebingungan. |
| Testability | 2, 3, 6 | Model dan event bergantung pada auth() (mis. TicketEvent::make()) sehingga sulit diuji tanpa bootstrap Laravel penuh. Seluruh 7 test TicketsRepositoryTest di-skip, sehingga refactoring minim jaring pengaman. |
| Reliability | 1, 7 | Duplikasi bisa menyebarkan bug yang sama ke banyak tempat. Rute rusak di routes/web.php:78 membuat php artisan route:list gagal total, yang juga menggagalkan route:cache dan pipeline CI. |
| Security | 7 | Otorisasi tidak konsisten (mis. LeadsController@update tidak memanggil authorize, padahal show memanggil) membuka celah akses yang tidak terkontrol. |
| Performance | 3 | Introspeksi skema Schema::getColumnListing(‘tickets’) berjalan di setiap request sehingga menambah beban query yang sebenarnya tidak perlu. |
| Onboarding | 2, 5 | Logika tersebar di satu God Class dan banyak jalur, ditambah dead code serta file artefak (\_ide\_helper.php 394 KB) yang ikut ter-track, sehingga pemahaman awal lebih berat. |

## 2\. Strategi Refactoring

### 2.1 Prinsip dan Pendekatan

Refactoring dijalankan berlandaskan sejumlah asas utama:

Behavior-preserving: setiap penyempurnaan murni mentransformasi susunan internal program tanpa mengubah ekspektasi perilaku pada UI maupun antarmuka API. Hal ini selaras dengan kriteria demonstrasi, di mana tampilan sebelum dan sesudah proses wajib identik.

Test-first: pengujian yang diskipped dipulihkan kembali dan characterization test ditambahkan pada area target sebelum eksekusi perubahan.

Langkah kecil: menerapkan satu pola per komit, dilanjutkan verifikasi seluruh unit test pada tiap tingkatan.

Bertahap dari sederhana ke kompleks: penanganan item berisiko minim (pembersihan kode mati, introduksi konstanta, ekstraksi metode) didahulukan. Pola arsitektural yang lebih dalam (seperti ekstraksi servis) baru dieksekusi usai jaring pengaman pengujian siap.

Bug fix dipisah dari refactoring: koreksi terhadap cacat program (misalnya rute yang terputus atau ReopenedKpi) diisolasi dalam komit terpisah. Strategi ini menjaga validitas klaim preservasi perilaku sepanjang riwayat perubahan.

Titik acuan awal ditetapkan pada commit 4981485\. Dua modifikasi lokal pada app/User.php serta app/Filters/TicketFilters.php yang belum di-commit dicatat sebagai bagian dari kondisi baseline.

### 2.2 Strategi per Kategori Code Smell

| No | Kategori | Teknik refactoring | Target utama & Alasan pemilihan |
| ----- | ----- | ----- | ----- |
| 1 | Duplikasi kode | Extract Superclass, Pull Up Method, Parameterize Method | Menyatukan 10 kelas notifikasi (pada via() dan toSlack()) ke dalam BaseNotification serta mengonsolidasi tiga pengendali tag. Memangkas duplikasi tinggi (±83% serupa) secara aman agar perubahan saluran kabar terpusat pada satu titik saja. |
| 2 | Masalah struktur & God Class | Extract Method, Extract Class, Move Method, Extract Validation ke FormRequest | Membongkar alur Ticket::addComment() dan memisahkan logika notifikasi maupun penanganan status. Mengurai ketatnya keterkaitan pada Ticket.php (385 LOC) serta memindahkan validasi tersebar menuju kelas FormRequest tersendiri. |
| 3 | Hidden dependency & coupling tinggi | Introduce Parameter (dependency injection), Replace Runtime Introspection dengan daftar eksplisit | Mengganti panggilan auth()-\>user() langsung dengan injeksi parameter serta menggantikan Schema::getColumnListing() memakai deklarasi properti eksplisit \$filterable untuk menekan overhead kueri. |
| 4 | Magic number & stringly-typed data | Replace Magic Number with Symbolic Constant, Replace Type Code with Class Constant, Extract Query Scope | Mengodekan status numerik mentah dan teks keras menjadi konstanta simbolis bertipe. Pengecekan kondisi dibungkus ke dalam scope agar pembacaan maksud kode menjadi jauh lebih jernih. |
| 5 | Dead code & higiene repositori | Remove Dead Code, Remove from Tracking, Update .gitignore | Membersihkan timbunan komentar usang pada pengendali, menghapus berkas hampa serta file artefak yang teridentifikasi ikut terawasi versi kontrol untuk meminimalkan gangguan visual. |
| 6 | Test smell | Characterization Test, Extract Method pada test (helper/trait), Remove Skip | Mengaktifkan ulang tujuh pengujian terabaikan pada repositori serta menyusun trait pembantu. Langkah awal mendasar demi menjamin keberadaan jaring keamanan saat modifikasi berlangsung. |
| 7 | Keamanan & integritas konfigurasi | Perbaikan rute (bug fix terpisah), Add Missing Authorization, Replace Loose Comparison | Membetulkan rute bermasalah ke penanganan aksi yang tepat, memasang otorisasi terlupakan pada pengendali leads, serta menerapkan pembandingan aman hash\_equals pada validasi API. |

### 

### 2.3 Urutan Pelaksanaan

| Tahap | Fokus & Kategori | Alasan urutan |
| ----- | ----- | ----- |
| 0 | Baseline dan jaring pengaman (6, 7 rute) | Konfigurasi pemetaan rute dibetulkan agar pengujian otomatis serta baris perintah route:list dapat berjalan lancar. Seluruh tes diaktifkan beserta pembuatan characterization test. |
| 1 | Pembersihan aman (5, 4\) | Memiliki taraf risiko paling rendah, cocok dijadikan tahap awal untuk mereduksi kompleksitas visual program tanpa mengubah alur logika. |
| 2 | Hilangkan duplikasi (1) | Memberikan dampak pembenahan terbesar. Rangkaian pengujian dari Tahap 0 menjamin fungsi notifikasi serta kontroler tetap konsisten. |
| 3 | Lepaskan hidden dependency (3) | Menjadi fondasi penting sebelum pemecahan modul utama, guna mencegah kelas hasil ekstraksi membawa panggatan tersembunyi ke fungsi otentikasi maupun konfigurasi global. |
| 4 | Pecah God Class dan satukan validasi (2) | Bagian paling rumit, ditempatkan di fase akhir setelah seluruh peranti perlindungan dan pengujian siap sepenuhnya. |
| 5 | Konsistensi otorisasi (7) | Dipisahkan sebagai komit perbaikan khusus mengingat tindakannya berpotensi menyesuaikan perilaku akses pengguna. |

# 3\. Aktivitas Refactoring

# 4\. Testing dan Validasi

# 5\. Kesimpulan dan Rekomendasi