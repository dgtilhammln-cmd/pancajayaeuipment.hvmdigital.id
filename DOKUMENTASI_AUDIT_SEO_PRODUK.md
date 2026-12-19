# Dokumentasi Audit SEO, Deduplikasi & Penguatan Konten Produk Panca Jaya Equipment

**Tanggal Audit:** 19 Desember 2026  
**Sumber Data:** `database/seeders/PjeProductSeeder.php` (migrasi katalog Indonetwork -> `pancajayaequipment.com`)  
**File Terkait:** `database/seeders/PjeProductSeeder.php`, `routes/web.php`

---

## 1. Ringkasan Eksekutif

- **Total Produk Sebelumnya:** 165 produk (16 kategori)
- **Total Produk Sesudah Cleanup:** 157 produk aktif
- **Produk Dibasmi + 301 Redirect:** 8 produk (duplikat lemah / *thin content* / typo)
- **Produk Unik Dikuatkan (*Enriched Content*):** 16 produk (deskripsi diperkaya agar tidak *thin content*)
- **Produk Dibedakan Judul & `meta_title`:** 3 produk (slug asli tetap dipertahankan)
- **Produk SEO Template (`✔️`):** Seluruh **113 produk** bertanda `✔️` tetap dipertahankan beserta URL slug aslinya karena memiliki konten tebal (600 – 4.382 karakter) dan berpotensi/sudah terindeks di Google.

---

## 2. Daftar Produk yang Dibasmi & 301 Redirect

Semua slug di bawah ini dihapus dari `PjeProductSeeder.php` dan dipasangkan **301 Redirect** di `routes/web.php` (baik `/product/{slug}` maupun `/products/{slug}`) agar trafik/backlink lama dari Indonetwork tidak menjadi 404.

| No | Nama Produk Lama | Slug Lama (301 Redirect Dari) | Karakter | Target Slug Baru (Redirect Ke) | Alasan |
|---|---|---|---|---|---|
| 1 | Daftar Peralatan Bengkel Otomotif | `daftar-peralatan-bengkel-otomotif-7153841` | 818 | `jual-peralatan-bengkel-dan-otomotif-7118227` | Halaman generik lemah (818 karakter, non-SEO) kalah kuat dibanding halaman pilar Peralatan Bengkel Otomotif (3.956 karakter) |
| 2 | Peralatan Bengkel Otomotif Komplit | `peralatan-bengkel-otomotif-komplit-7153844` | 1048 | `jual-peralatan-bengkel-dan-otomotif-7118227` | Halaman generik lemah (1.048 karakter, non-SEO) kanibal terhadap halaman pilar Peralatan Bengkel Otomotif |
| 3 | Peralatan Bengkel Otomotif Hand Tools | `peralatan-bengkel-otomotif-hand-tools-7153838` | 782 | `peralatan-tangan-bengkel-otomotif-7153861` | Halaman generik hand tools lemah (782 karakter) digabung ke Peralatan Tangan Bengkel Otomotif |
| 4 | Tire Changer Truck - Heshon HT-300B | `tire-changer-truck-heshon-ht300b-7409198` | 1840 | `truck-tire-changer-heshbon-ht300-alat-ganti-ban-truk-bus-1356821` | Duplikat konten identik dengan typo merek (Heshon vs Heshbon) dari Truck Tire Changer Heshbon HT-300 |
| 5 | Harga Peralatan Bengkel Otomotif | `harga-peralatan-bengkel-otomotif-7153848` | 1142 | `jual-peralatan-bengkel-dan-otomotif-7118227` | Halaman generik lemah (1.142 karakter, non-SEO) kanibal terhadap halaman pilar Peralatan Bengkel Otomotif |
| 6 | LIFT PERBAIKAN SEPEDA MOTOR (MOTORCYCLE LIFT) | `lift-perbaikan-sepeda-motor-motorcycle-lift-westco-6230152` | 327 | `lift-perbaikan-sepeda-motor-motorcycle-lift-heshbon-hl10m-1356768` | Duplikat thin content (327 karakter, tanpa SEO) dari Lift Sepeda Motor Heshbon HL-10M (2.264 karakter) |
| 7 | TRUCK TIRE CHANGER - GENIUS EE-4408 (ALAT GANTI BAN TRUK / BUS) | `truck-tire-changer-kernel-alat-ganti-ban-truk-bus-4998195` | 287 | `truck-tire-changer-kernel-alat-ganti-ban-truk-bus-4998175` | Duplikat thin content (287 karakter) dengan slug bentrok (bertuliskan kernel) terhadap Truck Tire Changer Kernel (2.838 karakter) |
| 8 | AIR OPERATED OIL SUCTION (PERALATAN OLI MOBIL) | `air-operated-oil-suction-yamataka-alat-sedot-oli-mesin-3629130` | 308 | `air-operated-oil-drain-suction-yamataka-alat-sedot-oli-mesin-3629185` | Duplikat thin content (308 karakter) dari produk sejenis Yamataka Oil Drain & Suction |

---

## 3. Daftar Produk yang Dikuatkan / Diperkaya Kontennya

Produk-produk unik yang sebelumnya *thin content* (< 500 karakter) atau menjadi target penggabungan tetap dipertahankan slug aslinya, dan deskripsinya (`short_desc`, `description`, `meta_desc`) diperkaya dengan keunggulan teknis serta layanan Panca Jaya Equipment.

| No | Nama Produk | Slug | Kategori | Sebelum (Karakter) | Sesudah (Karakter) |
|---|---|---|---|---|---|
| 1 | PART WASHER 40 GALLON (TEMPAT PEMBERSIH PERALATAN & SPAREPART) | `part-washer-40-gallon-6227520` | Peralatan Oil & Grease Pumps | 377 | 833 |
| 2 | MID RISE LIFT (LIFT MOBIL) | `mid-rise-lift-eagle-liftsckb-30-6231692` | Two Post Lift | 278 | 832 |
| 3 | PNEUMATIC TIRE SPREADER (REPAIR BAN & VELG MOBIL) | `pneumatic-tire-spreader-repair-ban-4871892` | Peralatan Perbaikan Ban | 298 | 790 |
| 4 | TIMING LIGHT - OKUDA / JOHSAI (JEPANG) (LAMPU & PERLENGKAPANNYA) | `timing-light-okuda-johsai-jepang-4653591` | Peralatan Tune Up | 247 | 798 |
| 5 | ALAT TAMBAL BAN DALAM LISTRIK | `alat-tambal-ban-dalam-listrik-6231578` | Peralatan Perbaikan Ban | 310 | 779 |
| 6 | Peralatan Tangan Bengkel Otomotif | `peralatan-tangan-bengkel-otomotif-7153861` | Peralatan Bengkel Otomotif | 917 | 1575 |
| 7 | TRAINER OTOMOTIF UNTUK SMK / BLK | `trainer-otomotif-untuk-smk-blk-6230206` | Peralatan Tune Up | 32 | 883 |
| 8 | TUBELESS TRUCK DEMOUNTING TOOLS SET | `tubeless-truck-demounting-tool-set-kernel-6230198` | Peralatan Perbaikan Ban | 466 | 936 |
| 9 | TOUCH SCREEN DIESEL PUMP TEST BENCH (ALAT TEST BOSCH PUMP) TOOLS SET | `touch-screen-diesel-pump-test-bench-alat-test-bosch-pump-4653576` | Peralatan Tune Up | 319 | 863 |
| 10 | BODY FRAME STRAIGHTNER 10 TON (PERALATAN BENGKEL & KAROSERI) | `body-frame-straightner-10-ton-kernel--4181147` | Peralatan Body Repair | 465 | 942 |
| 11 | RADIATOR CUP TESTER SET (TOOLS SET) | `radiator-cup-tester-set-6231544` | Peralatan Tune Up | 326 | 771 |
| 12 | SPOT WELDING AUTO REPAIR MACHINE KERNEL KL-155016A PERALATAN CAT MOBIL | `spot-welding-auto-repair-machine-kernel-kl155016a-3618337` | Peralatan Body Repair | 406 | 923 |
| 13 | CAR WHEEL BALANCING CHANGYOONG (MESIN BALANCING RODA MOBIL) | `car-wheel-balancing-changyoong-balancing-mobil-6227804` | Mesin Balancing / Wheel Balancer | 420 | 897 |
| 14 | AIR OPERATED OIL DRAIN & SUCTION YAMATAKA (ALAT SEDOT OLI MOBIL) | `air-operated-oil-drain-suction-yamataka-alat-sedot-oli-mesin-3629185` | Peralatan Oil & Grease Pumps | 313 | 838 |
| 15 | GREASE PUMPS YAMADA SKR-55 | `grease-pump-yamada-skr55-pompa-gemuk-pakai-angin-3629186` | Peralatan Oil & Grease Pumps | 374 | 888 |
| 16 | CARBON ENGINE CLEANING FOR DIESEL - KERNEL (PERALATAN PEMBERSIH MESIN) | `carbon-engine-cleaning-for-diesel-kernel-1757676` | Peralatan Tune Up | 285 | 860 |

---

## 4. Daftar Produk yang Dibedakan Judul & `meta_title` (Slug Tetap)

Ketiga produk Air Compressor sebelumnya memakai judul identik `AIR COMPRESSOR (KOMPRESOR)`. Judul dan `meta_title` dibedakan per merek tanpa mengubah URL slug:

| No | Judul Lama | Judul Baru | Slug (Tetap) | `meta_title` Baru |
|---|---|---|---|---|
| 1 | AIR COMPRESSOR (KOMPRESOR) | AIR COMPRESSOR KOHANDS (KOMPRESOR UDARA BENGKEL) | `air-compressor-kohands-3629262` | Air Compressor Kohands (Kompresor Udara) | Panca Jaya Equipment |
| 2 | AIR COMPRESSOR (KOMPRESOR) | AIR COMPRESSOR SUPER POWER (KOMPRESOR UDARA BENGKEL) | `air-compressor-super-power-3629263` | Air Compressor Super Power (Kompresor Udara) | Panca Jaya Equipment |
| 3 | AIR COMPRESSOR (KOMPRESOR) | AIR COMPRESSOR PUMA (KOMPRESOR UDARA BENGKEL) | `air-compressor-puma-3629265` | Air Compressor Puma (Kompresor Udara) | Panca Jaya Equipment |

---

## 5. Daftar Lengkap 165 Produk Sebelumnya (Baseline Awal)

| No | Nama Produk | Slug | Kategori | Karakter | SEO `✔️` | Status Akhir |
|---|---|---|---|---|---|---|
| 1 | DIESEL TIMING LIGHT SINCRO DS88 (TACHOMETER) | `diesel-timing-light-sincro-ds88-2019948` | Peralatan Tune Up | 620 | Tidak | Dipertahankan |
| 2 | WHEEL ALIGNMENT 8 SENSOR (WIRELESS) HESHBON HA-710 (MESIN SPOORING 3D) | `spooring-wheel-alignment-8-sensor-wireless-heshbon-ha710-1349468` | Mesin Spooring / Wheel Alignment | 2900 | Ya | Dipertahankan |
| 3 | SPOORING / WHEEL ALIGNMENT 3D HESHBON HA-8000 (MESIN SPOORING 3D) | `spooring-wheel-alignment-8-sensor-wire-heshbon-ha700-6227836` | Mesin Spooring / Wheel Alignment | 2561 | Ya | Dipertahankan |
| 4 | OIL PUMP MANUAL | `oil-pump-manual-yamada-sk77ex-6231564` | Peralatan Oil & Grease Pumps | 2678 | Ya | Dipertahankan |
| 5 | AIR DRYER KERNEL (PERALATAN CAT MOBIL) | `air-dryer-kernel-jd02n-3618336` | Peralatan Body Repair | 1656 | Ya | Dipertahankan |
| 6 | BUBUT DISC BRAKE / ON CAR BRAKE DISC LATHE (TOOLS SET) | `bubut-disc-brake-on-car-brake-lathe-4010766` | Peralatan Perbaikan Ban | 669 | Tidak | Dipertahankan |
| 7 | BRAKE LATHE DISC & DRUM (553 GD) - DISC BRAKES | `brake-lathe-disc-drum-553-gd-disc-brakes-7609246` | Peralatan Bengkel Otomotif | 812 | Tidak | Dipertahankan |
| 8 | CHASSIS ROAD SIMULATOR - LIFT KIT KAKI KAKI MOBIL | `chassis-road-simulator-lift-kit-kaki-kaki-mobil-7608640` | Peralatan Bengkel Otomotif | 869 | Tidak | Dipertahankan |
| 9 | ENERGY BOX - TOUMORI TOOLS SET | `energy-box-toumori-tools-set-7608639` | Air Compressor | 736 | Tidak | Dipertahankan |
| 10 | AIR HOSE REEL - TOOLS SET | `air-hose-reel-tools-set-7608638` | Air Compressor | 704 | Tidak | Dipertahankan |
| 11 | HYDRAULIC STRUT SPRING COMPRESSOR (SPRING KOMPRESOR) | `hidrolis-strut-spring-compressor-buka-per-6230174` | Peralatan Hidrolik | 1384 | Ya | Dipertahankan |
| 12 | HYDRAULIC PRESS (MESIN PRESS HIDROLIK) | `hidrolis-press-kernel-6230168` | Peralatan Hidrolik | 1611 | Ya | Dipertahankan |
| 13 | Oil Suction & Drainer 72 Liter 3197-W | `oil-suction-oil-drain-72-liter-3197-7412035` | Peralatan Oil & Grease Pumps | 1637 | Ya | Dipertahankan |
| 14 | TIRE CHANGER CAR AND MOTOR - MESIN PEMBUKA BAN | `tire-changer-genius-pec23-alat-ganti-ban-mobil-4195440` | Mesin Pembuka Ban / Tyre Changer | 1995 | Ya | Dipertahankan |
| 15 | TWO POST LIFT CLEAR BASE FRAME SBE-40 (LIFT SERVICE KENDARAAN) | `two-post-lift-clear-base-frame-eagle-lift-sbe40-3631276` | Two Post Lift | 1870 | Ya | Dipertahankan |
| 16 | LEAK DETECTOR - HANATECH (TOOLS SET) | `leak-detector-hanatech-1456881` | Peralatan Tune Up | 2320 | Ya | Dipertahankan |
| 17 | SPOORING / WHEEL ALIGNMENT 3D LAWRENCE X-58 (MESIN SPOORING 3D) | `spooring-wheel-alignment-3-d-lawrence-x50-4196978` | Mesin Spooring / Wheel Alignment | 1904 | Ya | Dipertahankan |
| 18 | ENGINE STAND (STAND DUDUKAN MESIN UNTUK OVERHAUL/TOOLS SET) | `engine-stand-stand-dudukan-mesin-untuk-overhaul-3629454` | Peralatan Hidrolik | 2898 | Ya | Dipertahankan |
| 19 | INFRARED LAMP + STAND FOR BODY REPAIR | `infrared-lamp-stand-for-body-repair-6230204` | Peralatan Bengkel Otomotif | 2049 | Ya | Dipertahankan |
| 20 | NITROGEN GENERATOR FS-8000 (POMPA GAS NITROGEN TRUK/BUS) | `nitrogen-generator-fs8000-pompa-nitrogen-trukbus-3618770` | Pompa Nitrogen / Nitrogen Generator | 2505 | Ya | Dipertahankan |
| 21 | TOOLS TROLLEY CABINET | `tools-trolley-cabinet-6230212` | Peralatan Tune Up | 1483 | Ya | Dipertahankan |
| 22 | STEMPEL BAN /TIRE BRANDING (STEMPEL BAN TRUK/MOBIL) | `stempel-ban-tire-branding-4998251` | Peralatan Perbaikan Ban | 1388 | Ya | Dipertahankan |
| 23 | ALAT UJI EMISI GAS BUANG KNDARAAN BERMOTOR 4GAS ANALYZER HESHBON HG520 | `uji-emisi-gas-buang-kendaraan-bermotor-4-gas-analyzer-heshbon-hg520-1353440` | Peralatan Tune Up | 1139 | Tidak | Dipertahankan |
| 24 | NITROGEN GENERATOR FS-4000 (POMPA NITROGEN) | `nitrogen-generator-fs4000-pompa-nitrogen-1990158` | Pompa Nitrogen / Nitrogen Generator | 1994 | Ya | Dipertahankan |
| 25 | ATF EXCHANGER (OLI TRANSMISI MATIC)-KERNEL (PERKAKAS BENGKEL) | `atf-automatic-transmision-fluid-exchangerkernel-4998265` | Peralatan Oil & Grease Pumps | 1857 | Ya | Dipertahankan |
| 26 | TWO POST LIFT BASE FRAME EAGLE LIFT SAE-40 (LIFT MOBIL) | `two-post-lift-base-frame-eagle-lift-sae40-lift-perbaikan-mobil-6227894` | Two Post Lift | 1978 | Ya | Dipertahankan |
| 27 | ENGINE CRANE CAP. 2 TON (TOOLS SET) | `engine-crane-cap-2-ton-3629365` | Peralatan Hidrolik | 1998 | Ya | Dipertahankan |
| 28 | DIGITAL TIRE INFLATOR HESHBON HT-110 (POMPA BAN & VELG MOBIL) | `digital-tire-inflator-heshbon-ht110-pompa-ban-velg-mobil-7215360` | Peralatan Bengkel Otomotif | 1702 | Ya | Dipertahankan |
| 29 | TIRE CHANGER-ALAT BONGKAR PASANG BAN (PERKAKAS BENGKEL) | `tire-changer-for-motorcycle-kernel-103819-alat-buka-ban-motor-4653611` | Mesin Pembuka Ban / Tyre Changer | 1695 | Tidak | Dipertahankan |
| 30 | Engine Cooling System Cleaning DC-600XD - Pembersih sistem pendingin | `engine-cooling-system-cleaning-dc600xd-7415194` | Air Conditioning System | 2248 | Ya | Dipertahankan |
| 31 | ATF Exchanger DT-800XA - Oli Transmisi Matic | `-atf-exchanger-dt800xa-alat-kuras-oli-7411953` | Peralatan Oil & Grease Pumps | 1967 | Ya | Dipertahankan |
| 32 | FINISH BALANCE CEMB L-88 (MESIN BALANCING RODA MOBIL) | `finish-balance-cemb-l88-balancing-mobil-3296551` | Mesin Balancing / Wheel Balancer | 3016 | Ya | Dipertahankan |
| 33 | PART WASHER 40 GALLON (TEMPAT PEMBERSIH PERALATAN & SPAREPART) | `part-washer-40-gallon-6227520` | Peralatan Oil & Grease Pumps | 377 | Tidak | Dipertahankan + Dikuatkan |
| 34 | CAR WHEEL BALANCING CEMB C-71 EVO (MESIN BALANCING RODA MOBIL) | `car-wheel-balancing-cemb-c71-evo-balancing-mobil-3296410` | Mesin Balancing / Wheel Balancer | 2286 | Ya | Dipertahankan |
| 35 | CAMBER CASTER & KINGPIN GAUGE (CCKG) BAN & VELG MOBIL | `camber-caster-kingpin-gauge-cckg-6230180` | Peralatan Perbaikan Ban | 1917 | Ya | Dipertahankan |
| 36 | MID RISE LIFT (LIFT MOBIL) | `mid-rise-lift-eagle-liftsckb-30-6231692` | Two Post Lift | 278 | Tidak | Dipertahankan + Dikuatkan |
| 37 | PNEUMATIC TIRE SPREADER (REPAIR BAN & VELG MOBIL) | `pneumatic-tire-spreader-repair-ban-4871892` | Peralatan Perbaikan Ban | 298 | Tidak | Dipertahankan + Dikuatkan |
| 38 | AIR COMPRESSOR (KOMPRESOR) | `air-compressor-kohands-3629262` | Air Compressor | 2046 | Ya | Dipertahankan + Dibedakan Judul |
| 39 | ALAT UJI EMISI GAS BUANG KNDARAAN BERMOTOR 2GAS ANALYZER HESHBON HG510 | `uji-emisi-gas-buang-kendaraan-bermotor-2-gas-analyzer-heshbon-hg510-6228000` | Peralatan Tune Up | 2271 | Ya | Dipertahankan |
| 40 | DIESEL SMOKE OPACITY HESHBON HD-410 (DETEKTOR GAS BUANG DIESEL) | `diesel-smoke-opacity-heshbon-hd410-alat-ukur-gas-buang-diesel-1757654` | Peralatan Tune Up | 3052 | Ya | Dipertahankan |
| 41 | MINI SCISSOR LIFT HESHBON HL-32X INGROUND (LIFT PERBAIKAN MOBIL) | `mini-scissors-lift-heshbon-hl32x-inground-lift-perbaikan-mobil-3628775` | Scissor Lift | 2255 | Ya | Dipertahankan |
| 42 | Air conditioner inside cleaning of car Greens DK-900XD | `air-conditioner-inside-cleaning-of-car-greens-dk900xd-7415245` | Air Conditioning System | 2331 | Ya | Dipertahankan |
| 43 | Engine Fuel System Cleaning Machine(five-in-one Greens DF-888XD | `engine-fuel-system-cleaning-machinefiveinone-greens-df888xd-7415215` | Peralatan Bengkel Otomotif | 2185 | Ya | Dipertahankan |
| 44 | TIMING LIGHT - OKUDA / JOHSAI (JEPANG) (LAMPU & PERLENGKAPANNYA) | `timing-light-okuda-johsai-jepang-4653591` | Peralatan Tune Up | 247 | Tidak | Dipertahankan + Dikuatkan |
| 45 | CAR WHEEL BALANCING HESHBON HW-113 (BALANCING MOBIL) | `car-wheel-balancing-heshbon-hw113-balancing-mobil-3292930` | Mesin Balancing / Wheel Balancer | 2049 | Ya | Dipertahankan |
| 46 | High Pressure Cleaner CNP | Steam Cleaner | `high-pressure-cleaner-cnp-alat-semprot-untuk-cuci-mobil-4622985` | Peralatan Cuci Mobil Motor | 1462 | Ya | Dipertahankan |
| 47 | Snow Wash Tank Stainless Steel 40L | `snow-wash-tank-stainless-steel-40l-eagle-3628774` | Peralatan Cuci Mobil Motor | 1826 | Tidak | Dipertahankan |
| 48 | NITROGEN GENERATOR FS-6000 (POMPA NITROGEN) | `nitrogen-generator-fs6000-pompa-nitrogen-3618761` | Pompa Nitrogen / Nitrogen Generator | 1874 | Ya | Dipertahankan |
| 49 | IMPACT BEAD BREAKERS (PERALATAN PERBAIKAN BAN & VELG MOBIL) | `impact-bead-breakers-kernel-6230200` | Peralatan Perbaikan Ban | 2386 | Ya | Dipertahankan |
| 50 | SPECIAL TOOLS YAMAHA (SPAREPART MOTOR) | `special-tools-yamaha-kernel-6230186` | Peralatan Bengkel Otomotif | 2088 | Ya | Dipertahankan |
| 51 | SPOT WELDING AUTO REPAIR MACHINE PORTABLE KERNEL KL-155014A(TOOLS SET) | `spot-welding-auto-repair-machine-portable-kernel-kl155014a-6229980` | Peralatan Body Repair | 2451 | Ya | Dipertahankan |
| 52 | ENGINE SUPPORT (TOOLS SET) | `engine-support-kernel-6231588` | Peralatan Hidrolik | 1175 | Tidak | Dipertahankan |
| 53 | Alat alat Bengkel | `alat-alat-bengkel-7344119` | Peralatan Bengkel Otomotif | 3312 | Ya | Dipertahankan |
| 54 | Alat Bengkel Sepeda Motor | `jual-alat-bengkel-sepeda-motor-7118231` | Peralatan Bengkel Otomotif | 3314 | Ya | Dipertahankan |
| 55 | Alat Perbengkelan Surabaya | `jual-alat-perbengkelan-surabaya-7118235` | Peralatan Bengkel Otomotif | 3602 | Ya | Dipertahankan |
| 56 | Daftar Peralatan Bengkel Otomotif | `daftar-peralatan-bengkel-otomotif-7153841` | Peralatan Bengkel Otomotif | 818 | Tidak | Dibasmi + 301 Redirect |
| 57 | ALAT TAMBAL BAN DALAM LISTRIK | `alat-tambal-ban-dalam-listrik-6231578` | Peralatan Perbaikan Ban | 310 | Tidak | Dipertahankan + Dikuatkan |
| 58 | Peralatan Bengkel Otomotif Komplit | `peralatan-bengkel-otomotif-komplit-7153844` | Peralatan Bengkel Otomotif | 1048 | Tidak | Dibasmi + 301 Redirect |
| 59 | Peralatan Tangan Bengkel Otomotif | `peralatan-tangan-bengkel-otomotif-7153861` | Peralatan Bengkel Otomotif | 917 | Tidak | Dipertahankan + Dikuatkan |
| 60 | Peralatan Bengkel Otomotif Hand Tools | `peralatan-bengkel-otomotif-hand-tools-7153838` | Peralatan Bengkel Otomotif | 782 | Tidak | Dibasmi + 301 Redirect |
| 61 | TRAINER OTOMOTIF UNTUK SMK / BLK | `trainer-otomotif-untuk-smk-blk-6230206` | Peralatan Tune Up | 32 | Tidak | Dipertahankan + Dikuatkan |
| 62 | TWO POST LIFT CLEAR BASE HESHBON HL-26K (LIFT PERBAIKAN MOBIL) | `two-post-lift-clear-base-frame-heshbon-hl26k-lift-perbaikan-mobil-1351456` | Two Post Lift | 2693 | Ya | Dipertahankan |
| 63 | TUBELESS TRUCK DEMOUNTING TOOLS SET | `tubeless-truck-demounting-tool-set-kernel-6230198` | Peralatan Perbaikan Ban | 466 | Tidak | Dipertahankan + Dikuatkan |
| 64 | Peralatan Bengkel Otomotif | `jual-peralatan-bengkel-dan-otomotif-7118227` | Peralatan Bengkel Otomotif | 3956 | Ya | Dipertahankan |
| 65 | Peralatan Praktek SMK Otomotif | `jual-peralatan-praktek-smk-otomotif-7118243` | Peralatan Bengkel Otomotif | 3798 | Ya | Dipertahankan |
| 66 | Peralatan Bengkel | `distributor-peralatan-bengkel-7118223` | Peralatan Bengkel Otomotif | 3639 | Ya | Dipertahankan |
| 67 | SCISSOR LIFT-MIRAGE LIFT MS-35 (LIFT PERBAIKAN/SPOORING MOBIL) | `scissors-liftmirage-lift-ms35-lift-perbaikanspooring-mobil-6231668` | Scissor Lift | 2313 | Ya | Dipertahankan |
| 68 | INJECTOR CLEANER & ANALYZER (TOOLS SET) | `injector-cleaner-analyzer-gbl6a-test-injector-4010865` | Peralatan Tune Up | 3284 | Ya | Dipertahankan |
| 69 | RAASM Air Operated Oil Drain & Suction - Alat Sedot Oli | `raasm-air-operated-oil-drain-suction-alat-sedot-oli-7412639` | Peralatan Oil & Grease Pumps | 1470 | Ya | Dipertahankan |
| 70 | RAASM Oil Dispenser Pneumatic Wheel Mounted 33024 - Pompa Oli | `raasm-oil-dispenser-pneumatic-wheel-mounted-33024-pompa-oli-7412176` | Peralatan Oil & Grease Pumps | 1282 | Ya | Dipertahankan |
| 71 | Oil Suction & Oil Drain 72 Liter 3194 - Pompa Oli | `oil-suction-oil-drain-72-liter-3194-pompa-oli-7412000` | Peralatan Oil & Grease Pumps | 1743 | Ya | Dipertahankan |
| 72 | REFRIGERANT RECYCLER HESHBON HR-375 (RECYCLE AC TOOLS SET) | `refrigerant-recycler-heshbon-hr375-recycle-ac-tools-set-7411618` | Air Conditioning System | 2773 | Ya | Dipertahankan |
| 73 | Car Wheel Balancing Cemb ER-60PRO (Mesin Balancing) | `car-wheel-balancing-cemb-er60pro-mesin-balancing-7411580` | Mesin Balancing / Wheel Balancer | 3678 | Ya | Dipertahankan |
| 74 | CAR WHEEL BALANCING HESHBON HW-102B (MESIN BALANCING RODA MOBIL) | `car-wheel-balancing-heshbon-hw102b-mesin-balancing-roda-mobil-7410843` | Mesin Balancing / Wheel Balancer | 1799 | Ya | Dipertahankan |
| 75 | WHEEL ALIGNMENT WIRE HESHBON HA-700 (MESIN SPOORING 3D) | `wheel-alignment-wire-heshbon-ha700-mesin-spooring-3d-7215362` | Mesin Spooring / Wheel Alignment | 2080 | Ya | Dipertahankan |
| 76 | DIGITAL TIRE INFLATOR HESHBON HT-115 (POMPA BAN & VELG MOBIL) | `digital-tire-inflator-heshbon-ht115-pompa-ban-velg-mobil-7215361` | Peralatan Bengkel Otomotif | 2585 | Ya | Dipertahankan |
| 77 | Heshbon Wheel Balancer HW-130B | `heshbon-wheel-balancer-hw130b-7409636` | Mesin Balancing / Wheel Balancer | 1881 | Ya | Dipertahankan |
| 78 | Wheel Balancer B-608 Lawrence | `wheel-balancer-b608-lawrence-7409622` | Mesin Balancing / Wheel Balancer | 1889 | Tidak | Dipertahankan |
| 79 | Medium Rise Mini ScissorLift SCR-6010C | `medium-rise-mini-scissorlift-scr6010c-7409548` | Scissor Lift | 2867 | Ya | Dipertahankan |
| 80 | MINI SCISSOR LIFT | `mini-scissors-lift-eagle-lift-lift-perbaikan-mobil-6231710` | Scissor Lift | 2842 | Ya | Dipertahankan |
| 81 | Scissor Lift SCR-6109 | `scissor-lift-scr6109-7409235` | Scissor Lift | 2633 | Ya | Dipertahankan |
| 82 | Scissor Lift Mirage SCR-6108 | `scissor-lift-mirage-scr6108-7409233` | Scissor Lift | 2633 | Ya | Dipertahankan |
| 83 | FOUR POST LIFT (LIFT MOBIL) | `four-post-lift-eagle-lift-sdw50-3631267` | Four Post Lift | 2217 | Ya | Dipertahankan |
| 84 | FOUR POST LIFT HESHBON HL-3300W (LIFT MOBIL) | `four-post-lift-heshbon-hl3300-lift-perbaikan-mobil-3294136` | Four Post Lift | 2335 | Ya | Dipertahankan |
| 85 | FOUR POST LIFT HESHBON HL-46H (LIFT MOBIL) | `four-post-lift-heshbon-hl46h-lift-perbaikan-mobil-6227922` | Four Post Lift | 2227 | Ya | Dipertahankan |
| 86 | Tire Changer Truck - Heshbon HT-56HB | `tire-changer-truck-heshbon-ht56hb-7409200` | Mesin Pembuka Ban / Tyre Changer | 1917 | Tidak | Dipertahankan |
| 87 | Tire Changer Truck - Heshon HT-300B | `tire-changer-truck-heshon-ht300b-7409198` | Mesin Pembuka Ban / Tyre Changer | 1840 | Tidak | Dibasmi + 301 Redirect |
| 88 | Tire Changer - Alat Pengganti Ban X-102 | `tire-changer-alat-pengganti-ban-x102-7409075` | Mesin Pembuka Ban / Tyre Changer | 2008 | Ya | Dipertahankan |
| 89 | TIRE CHANGER + 2 ASSISTANT - HESHBON HT-230 (ALAT GANTI BAN MOBIL) | `tire-changer-2-assistant-heshbon-ht230-alat-ganti-ban-mobil-6227736` | Mesin Pembuka Ban / Tyre Changer | 2500 | Ya | Dipertahankan |
| 90 | TIRE CHANGER+ASSISTANT-HESHBON HT-220 (ALAT GANTI BAN MOBIL TOOLS SET) | `tire-changer-assistant-heshbon-ht220-alat-ganti-ban-mobil-3618788` | Mesin Pembuka Ban / Tyre Changer | 2307 | Ya | Dipertahankan |
| 91 | TIRE CHANGER HESHBON HT-210 (Mesin Pembuka Ban) | `tire-changer-heshbon-ht210-alat-ganti-ban-mobil-3628777` | Mesin Pembuka Ban / Tyre Changer | 2221 | Ya | Dipertahankan |
| 92 | TIRE CHANGER HESHBON HT-200 | `tire-changer-heshbon-ht200-alat-ganti-ban-mobil-1757701` | Mesin Pembuka Ban / Tyre Changer | 2210 | Ya | Dipertahankan |
| 93 | Digital Tire Inflator Kernel 103880W | `digital-tire-inflator-kernel-103880w-7408942` | Peralatan Bengkel Otomotif | 2005 | Ya | Dipertahankan |
| 94 | HIDROLIS PRESS (MESIN PRESS HIDROLIK) | `hidrolis-press-nagasaki-nsp15-3629361` | Peralatan Hidrolik | 2317 | Ya | Dipertahankan |
| 95 | TRUCK TIRE CHANGER - HESHBON HT-300 (ALAT GANTI BAN TRUK KARGO / BUS) | `truck-tire-changer-heshbon-ht300-alat-ganti-ban-truk-bus-1356821` | Mesin Pembuka Ban / Tyre Changer | 1974 | Tidak | Dipertahankan |
| 96 | ATF HESHBON HO-211/ ALAT GANTI OLI TRANSMISI MATIC TOOLS SET | `atf-heshbon-ho211-alat-ganti-oli-transmisi-matic-3292982` | Peralatan Oil & Grease Pumps | 1996 | Ya | Dipertahankan |
| 97 | AIR COMPRESSOR (KOMPRESOR) | `air-compressor-super-power-3629263` | Air Compressor | 2109 | Ya | Dipertahankan + Dibedakan Judul |
| 98 | TOUCH SCREEN DIESEL PUMP TEST BENCH (ALAT TEST BOSCH PUMP) TOOLS SET | `touch-screen-diesel-pump-test-bench-alat-test-bosch-pump-4653576` | Peralatan Tune Up | 319 | Tidak | Dipertahankan + Dikuatkan |
| 99 | Lift Cuci Mobil | `lift-cuci-mobil-single-post-lift-jack-rotary-model-x-1349935` | Peralatan Cuci Mobil Motor | 1503 | Tidak | Dipertahankan |
| 100 | DONGKRAK BUAYA BODY PANJANG (TOOLS SET) | `dongkrak-buaya-body-panjang-nagasaki-nsg3-nsg5-3629362` | Peralatan Hidrolik | 2465 | Ya | Dipertahankan |
| 101 | Wheel Alignment LS8 | `wheel-alignment-ls8-7408255` | Mesin Spooring / Wheel Alignment | 2826 | Ya | Dipertahankan |
| 102 | TIRE BEAD SEATER - TIRE BAZOKA (ALAT REPAIR BAN) | `tire-bead-seater-tire-bazoka-kernel-6230202` | Peralatan Perbaikan Ban | 2527 | Ya | Dipertahankan |
| 103 | CAR WHEEL BALANCING CEMB K-10 (BALANCING MOBIL 4WD/TOOLS SET) | `car-wheel-balancing-cemb-k10-balancing-mobil-4wd-2020088` | Mesin Balancing / Wheel Balancer | 2695 | Ya | Dipertahankan |
| 104 | TRUCK TIRE CHANGER - KERNEL (ALAT GANTI BAN TRUK KARGO/ BUS) | `truck-tire-changer-kernel-alat-ganti-ban-truk-bus-4998175` | Mesin Pembuka Ban / Tyre Changer | 2838 | Ya | Dipertahankan |
| 105 | DOUBLE BLOWER EXHAUST HESHBON HPB-700 (PERALATAN CAT MOBIL) | `double-blower-heshbon-hpb700-oven-cat-mobil-3618335` | Peralatan Body Repair | 3186 | Ya | Dipertahankan |
| 106 | CAR WHEEL BALANCING CEMB C-73 EVO (MESIN BALANCING RODA MOBIL) | `car-wheel-balancing-cemb-c73-evo-balancing-mobil-3296503` | Mesin Balancing / Wheel Balancer | 3030 | Ya | Dipertahankan |
| 107 | SPOORING / WHEEL ALIGNMENT 3D CEMB DWA-3400 (MESIN SPOORING 3D) | `spooring-wheel-alignment-3-d-cemb-dwa3400-6247660` | Mesin Spooring / Wheel Alignment | 3325 | Ya | Dipertahankan |
| 108 | Automatic Lubricating Oil System Cleaning Machine DL-700XD | `automatic-lubricating-oil-system-cleaning-machine-dl700xd-7415227` | Peralatan Bengkel Otomotif | 2359 | Ya | Dipertahankan |
| 109 | Kompresor | `distributor-kompresor-7346416` | Air Compressor | 2971 | Ya | Dipertahankan |
| 110 | SPOORING / WHEEL ALIGNMENT 3D LAWRENCE RS-6 (Mesin Spooring 3D) | `spooring-wheel-alignment-3-d-lawrence-rs6-2687428` | Mesin Spooring / Wheel Alignment | 634 | Tidak | Dipertahankan |
| 111 | High Pressure Cleaner Densin C-170 (Steam Cleaner) | `high-pressure-cleaner-densin-c170-alat-semprot-untuk-cuci-mobil-6247688` | Peralatan Cuci Mobil Motor | 2104 | Tidak | Dipertahankan |
| 112 | CAR WHEEL BALANCING HESHBON HW-125 (MESIN BALANCING RODA MOBIL) | `car-wheel-balancing-heshbon-hw125-balancing-mobil-3292931` | Mesin Balancing / Wheel Balancer | 1742 | Ya | Dipertahankan |
| 113 | SCISSOR LIFT HESHBON HL 52X (LIFT PERBAIKAN / SPOORING MOBIL) | `scissors-lift-heshbon-hl-52x-lift-perbaikan-spooring-mobil-6227936` | Mesin Spooring / Wheel Alignment | 2811 | Ya | Dipertahankan |
| 114 | SCISSOR LIFT HESHBON HL 51G (LIFT PERBAIKAN / SPOORING MOBIL) | `scissors-lift-heshbon-hl-51g-lift-perbaikan-spooring-mobil-2020160` | Mesin Spooring / Wheel Alignment | 2072 | Ya | Dipertahankan |
| 115 | SCISSOR LIFT HESHBON HL-53X (LIFT PERBAIKAN / SPOORING MOBIL) | `scissors-lift-heshbon-hl-53x-lift-perbaikan-spooring-mobil-6227942` | Mesin Spooring / Wheel Alignment | 2905 | Ya | Dipertahankan |
| 116 | BODY FRAME STRAIGHTNER 10 TON (PERALATAN BENGKEL & KAROSERI) | `body-frame-straightner-10-ton-kernel--4181147` | Peralatan Body Repair | 465 | Tidak | Dipertahankan + Dikuatkan |
| 117 | Alat Ganti Ban Mobil | `alat-ganti-ban-mobil-7345189` | Mesin Pembuka Ban / Tyre Changer | 3183 | Ya | Dipertahankan |
| 118 | LEAK DETECTOR AC (AIR CONDITIONER) | `leak-detector-air-conditioner-6231528` | Air Conditioning System | 903 | Tidak | Dipertahankan |
| 119 | Mesin Balancing | `mesin-balancing-7345262` | Mesin Balancing / Wheel Balancer | 4382 | Ya | Dipertahankan |
| 120 | TRUCK TIRE CHANGER - HESHBON HT-56 (ALAT GANTI BAN TRUK KARGO / BUS) | `truck-tire-changer-heshbon-ht56-alat-ganti-ban-truk-bus-3629128` | Mesin Pembuka Ban / Tyre Changer | 2705 | Ya | Dipertahankan |
| 121 | RADIATOR CUP TESTER SET (TOOLS SET) | `radiator-cup-tester-set-6231544` | Peralatan Tune Up | 326 | Tidak | Dipertahankan + Dikuatkan |
| 122 | SCISSOR LIFT HESHBON HL 52F (LIFT PERBAIKAN / SPOORING MOBIL) | `scissors-lift-heshbon-hl-52f-lift-perbaikan-spooring-mobil-6231612` | Mesin Spooring / Wheel Alignment | 2055 | Ya | Dipertahankan |
| 123 | TRANSMISION JACK STAND TYPE (DONGKRAK TRANSMISI) | `transmision-jack-stand-type-dongkrak-transmisi-3629363` | Peralatan Hidrolik | 2774 | Ya | Dipertahankan |
| 124 | CAR WHEEL BALANCING CEMB ER-80 (BALANCING MOBIL/TOOLS SET) | `car-wheel-balancing-cemb-er80-balancing-mobil-4998144` | Mesin Balancing / Wheel Balancer | 2705 | Ya | Dipertahankan |
| 125 | BRAKE FLUID EXCHANGER (TOOLS SET) | `brake-fluid-exchanger-heshbon-alat-kuras-minyak-rem-4181535` | Peralatan Oil & Grease Pumps | 1369 | Tidak | Dipertahankan |
| 126 | Mesin Pembuka Ban | `mesin-pembuka-ban-7353390` | Mesin Pembuka Ban / Tyre Changer | 2865 | Ya | Dipertahankan |
| 127 | HIGH PRESSURE CLEANER GRUNDFOS (ALAT SEMPROT UNTUK CUCI MOBIL) | `high-pressure-cleaner-grundfos-alat-semprot-untuk-cuci-mobil-3628771` | Peralatan Cuci Mobil Motor | 2170 | Tidak | Dipertahankan |
| 128 | Lift Cuci Mobil (Jack Rotary Model H-Beam) | `lift-cuci-mobil-single-post-lift-jack-rotary-model-hbeam-3629266` | Peralatan Cuci Mobil Motor | 2305 | Tidak | Dipertahankan |
| 129 | TRANSMISSION JACK FLOOR TYPE (DONGKRAK TRANSMISI) | `transmision-jack-floor-type-dongkrak-transmisi-3629364` | Peralatan Hidrolik | 2643 | Ya | Dipertahankan |
| 130 | TWO POST LIFT BASE FRAME HESHBON HL-25H (LIFT MOBIL) | `two-post-lift-base-frame-heshbon-hl25h-lift-perbaikan-mobil-3294117` | Two Post Lift | 2788 | Ya | Dipertahankan |
| 131 | Engine Tune Up (Sparepart Mobil) | `engine-tune-up-okudaea-800-4622975` | Peralatan Tune Up | 3341 | Ya | Dipertahankan |
| 132 | SPOT WELDING AUTO REPAIR MACHINE KERNEL KL-155016A PERALATAN CAT MOBIL | `spot-welding-auto-repair-machine-kernel-kl155016a-3618337` | Peralatan Body Repair | 406 | Tidak | Dipertahankan + Dikuatkan |
| 133 | TWO POST LIFT CLEAR BASE FRAME HESHBON HL-27M (LIFT MOBIL) | `two-post-lift-clear-base-frame-heshbon-hl27m-lift-perbaikan-mobil-6227880` | Two Post Lift | 2112 | Ya | Dipertahankan |
| 134 | BATTERY CHARGER & STARTING (SPAREPART MOBIL) | `battery-charger-starting-dengen-6231598` | Peralatan Tune Up | 2917 | Ya | Dipertahankan |
| 135 | MINI SCISSOR LIFT HESHBON HL-32X ABOVE GROUND (LIFT PERBAIKAN MOBIL) | `mini-scissors-lift-heshbon-hl32x-above-ground-lift-perbaikan-mobil-6227950` | Scissor Lift | 2328 | Ya | Dipertahankan |
| 136 | CAR WHEEL BALANCING HESHBON HW-105 (MESIN BALANCING RODA MOBIL) | `car-wheel-balancing-heshbon-hw105-balancing-mobil-6227748` | Mesin Balancing / Wheel Balancer | 1941 | Ya | Dipertahankan |
| 137 | REFRIGERANT RECYCLER HESHBON HR-371 (RECYCLE AC TOOLS SET) | `refrigerant-recycler-heshbon-hr371-recycle-ac-3292932` | Air Conditioning System | 2552 | Ya | Dipertahankan |
| 138 | Peralatan Cuci Mobil dan Motor | `jual-peralatan-cuci-mobil-dan-motor-7118210` | Peralatan Cuci Mobil Motor | 3373 | Ya | Dipertahankan |
| 139 | Automatic Car Wash | Steam Cleaner | `automatic-car-wash-cuci-mobil-otomatis-2348066` | Peralatan Cuci Mobil Motor | 1741 | Ya | Dipertahankan |
| 140 | SPESIAL TOOLS HONDA | `spesial-tools-honda-kernel-6230190` | Peralatan Bengkel Otomotif | 1661 | Ya | Dipertahankan |
| 141 | SPOORING / WHEEL ALIGNMENT 3D LAWRENCE RS-8 (MESIN SPOORING 3D) | `spooring-wheel-alignment-3-d-lawrence-rs8-6227850` | Mesin Spooring / Wheel Alignment | 1855 | Ya | Dipertahankan |
| 142 | LIFTING GARAGE EQUIPMENT | `lifting-garage-equipment-2020053` | Peralatan Hidrolik | 2034 | Tidak | Dipertahankan |
| 143 | ALL PRODUCT TIRE REPAIR | `all-product-tire-repair-maruni-6238066` | Peralatan Perbaikan Ban | 1506 | Tidak | Dipertahankan |
| 144 | Lift Motor - Motocycle Wash Lift | `lift-cuci-motor-motorcycle-wash-lift-5834812` | Peralatan Cuci Mobil Motor | 2241 | Tidak | Dipertahankan |
| 145 | Harga Peralatan Bengkel Otomotif | `harga-peralatan-bengkel-otomotif-7153848` | Peralatan Bengkel Otomotif | 1142 | Tidak | Dibasmi + 301 Redirect |
| 146 | AIR COMPRESSOR (KOMPRESOR) | `air-compressor-puma-3629265` | Air Compressor | 2371 | Ya | Dipertahankan + Dibedakan Judul |
| 147 | LIFT PERBAIKAN SEPEDA MOTOR (MOTORCYCLE LIFT/LIFT MOTOR) | `lift-perbaikan-sepeda-motor-motorcycle-lift-heshbon-hl10m-1356768` | Peralatan Bengkel Otomotif | 2264 | Ya | Dipertahankan |
| 148 | OIL PUMP & GREASE PUMPS MANUAL | `oil-pump-grease-pump-manual-6230182` | Peralatan Oil & Grease Pumps | 1354 | Ya | Dipertahankan |
| 149 | BODY REPAIR KIT 10 TON  (TOOLS SET) | `body-repair-kit-10-ton-kernel-6230160` | Peralatan Body Repair | 2184 | Ya | Dipertahankan |
| 150 | ULTRASCOPE (DIGITAL COUNTER) | `ultrascope-hanatech-alat-osiloscope-4181146` | Peralatan Tune Up | 2731 | Ya | Dipertahankan |
| 151 | SPECIAL TOOLS SUZUKI (SPAREPART MOTOR) | `special-tools-suzuki-kernel-6230192` | Peralatan Bengkel Otomotif | 2240 | Ya | Dipertahankan |
| 152 | SCANNER MOTORCYCLE UNIVERSAL | `scanner-motorcycle-universal-6238048` | Peralatan Bengkel Otomotif | 1434 | Tidak | Dipertahankan |
| 153 | SCANNER MOTORCYCLE HONDA | `scanner-motorcycle-honda-6238040` | Peralatan Bengkel Otomotif | 3690 | Ya | Dipertahankan |
| 154 | CAR WHEEL BALANCING CHANGYOONG (MESIN BALANCING RODA MOBIL) | `car-wheel-balancing-changyoong-balancing-mobil-6227804` | Mesin Balancing / Wheel Balancer | 420 | Tidak | Dipertahankan + Dikuatkan |
| 155 | HIGH PRESSURE CLEANER DENSIN C-200 (STEAM CLEANER) | `high-pressure-cleaner-densin-c200-alat-semprot-untuk-cuci-mobil-6247696` | Peralatan Cuci Mobil Motor | 2437 | Tidak | Dipertahankan |
| 156 | High Pressure Cleaner - Densin C-110 (Steam Cleaner) | `high-pressure-cleaner-densin-c110-alat-semprot-untuk-cuci-mobil-3629261` | Peralatan Cuci Mobil Motor | 2123 | Tidak | Dipertahankan |
| 157 | Two Post Lift | `jual-two-post-lift-7353416` | Two Post Lift | 2025 | Ya | Dipertahankan |
| 158 | LIFT PERBAIKAN SEPEDA MOTOR (MOTORCYCLE LIFT) | `lift-perbaikan-sepeda-motor-motorcycle-lift-westco-6230152` | Scissor Lift | 327 | Tidak | Dibasmi + 301 Redirect |
| 159 | AIR OPERATED OIL DRAIN & SUCTION YAMATAKA (ALAT SEDOT OLI MOBIL) | `air-operated-oil-drain-suction-yamataka-alat-sedot-oli-mesin-3629185` | Peralatan Oil & Grease Pumps | 313 | Tidak | Dipertahankan + Dikuatkan |
| 160 | GREASE PUMPS YAMADA SKR-55 | `grease-pump-yamada-skr55-pompa-gemuk-pakai-angin-3629186` | Peralatan Oil & Grease Pumps | 374 | Tidak | Dipertahankan + Dikuatkan |
| 161 | TRUCK TIRE CHANGER - GENIUS EE-4408 (ALAT GANTI BAN TRUK / BUS) | `truck-tire-changer-kernel-alat-ganti-ban-truk-bus-4998195` | Mesin Pembuka Ban / Tyre Changer | 287 | Tidak | Dibasmi + 301 Redirect |
| 162 | AIR OPERATED OIL SUCTION (PERALATAN OLI MOBIL) | `air-operated-oil-suction-yamataka-alat-sedot-oli-mesin-3629130` | Peralatan Oil & Grease Pumps | 308 | Tidak | Dibasmi + 301 Redirect |
| 163 | REFRIGERANT IDENTIFIER PLUS (SPAREPART MOBIL) | `refrigerant-identifier-plus-robin-air--4010798` | Air Conditioning System | 776 | Tidak | Dipertahankan |
| 164 | LIFT CUCI MOBIL (SINGLE POST LIFT) | `lift-cuci-mobil-single-post-lift-ford-smith-model-x-3293812` | Peralatan Cuci Mobil Motor | 1367 | Tidak | Dipertahankan |
| 165 | CARBON ENGINE CLEANING FOR DIESEL - KERNEL (PERALATAN PEMBERSIH MESIN) | `carbon-engine-cleaning-for-diesel-kernel-1757676` | Peralatan Tune Up | 285 | Tidak | Dipertahankan + Dikuatkan |

---

## 6. Filter Tampilan `/product` Khusus Katalog Resmi (`PRODUK KATALOG PJE A5.pdf`)

Agar pengunjung halaman `/product` dan `/k/{slug}` hanya melihat daftar produk resmi yang rapi tanpa duplikasi atau judul custom SEO:
- Ditambahkan kolom `show_in_catalog` pada tabel `services` melalui migrasi `2026_12_19_000001_add_show_in_catalog_to_services_table.php`.
- **76 produk** yang sesuai dengan `PRODUK KATALOG PJE A5.pdf` ditandai `show_in_catalog = true` (tampil di `/product` dan `/k/{slug}`).
- **81 produk** custom/SEO Indonetwork lainnya ditandai `show_in_catalog = false` (disembunyikan dari `/product`, namun tetap aktif di `/product/{slug}` dan `sitemap.xml` untuk menjaga peringkat SEO Google).
- **76 foto produk HD transparan (`900×900` PNG)** diekstrak dan dikonversi sesuai foto masing-masing unit pada `PRODUK KATALOG PJE A5.pdf` ke `public/images/catalog/{slug}.png`, dan diprioritaskan otomatis oleh `Service::getHdStudioPngPath()`.
