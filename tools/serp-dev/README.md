# Serper.dev Rank Checker

Cek ranking organik `sozoskinclinic.com` di Google Indonesia halaman 1 (posisi 1–10) via Serper.dev (`/search`).

## Aturan Penilaian
- **Target domain:** `sozoskinclinic.com` (termasuk subdomain seperti `www.sozoskinclinic.com`)
- **Lokasi:** Indonesia (`gl=id`, `hl=id`, tanpa spesifik kota/kecamatan)
- **Cakupan ranking:** posisi 1–10 di halaman 1 (`page=1`, `num=10`). Jika berada di halaman 2 atau tidak muncul di halaman 1, tercatat `not ranked`.
- **Output URL:** URL halaman `sozoskinclinic.com` yang masuk ranking di halaman 1 (kosong jika `not ranked`).

## Setup
1. Pastikan Python 3.10+ terpasang beserta dependency:
   ```powershell
   pip install -r tools/serp-dev/requirements.txt
   ```
2. Isi API key di `tools/serp-dev/.env`:
   ```env
   SERPER_API_KEY=api_key_serper_anda
   ```
   File `.env` dan folder `output/` sudah masuk `.gitignore`.

## Format `keywords.csv`
Isi daftar keyword di `tools/serp-dev/keywords.csv` dengan kolom `#` dan `keywords` (mendukung delimiter koma `,`, titik koma `;` dari Excel Indonesia, atau tab):

```csv
#,keywords
1,klinik kecantikan terdekat
2,hair treatment
3,treatment jerawat
```

## Menjalankan
Cek validasi CSV dan estimasi credit (tanpa memanggil API):
```powershell
python tools/serp-dev/check_rank.py --dry-run
```

Jalankan cek ranking:
```powershell
python tools/serp-dev/check_rank.py
```

Opsi tambahan:
- `-i path/ke/file.csv` — pakai file CSV lain
- `-o path/ke/hasil.csv` — tentukan lokasi file output
- `--workers 5` — ubah jumlah request paralel (default: 5)
- `--no-raw` — lewati penyimpanan file JSON mentah

Setiap run otomatis menghasilkan 3 file di `tools/serp-dev/output/`:
1. `rank-YYYY-MM-DD.csv` — ringkasan ranking `sozoskinclinic.com` (`#,keywords,rank,url`)
2. `rank-YYYY-MM-DD-serp-top10.csv` — semua hasil page 1 termasuk kompetitor (`#,keywords,position,domain,is_sozo,title,url,snippet`)
3. `rank-YYYY-MM-DD-raw.json` — respons JSON lengkap dari Serper.dev (termasuk `peopleAlsoAsk`, `relatedSearches`, dll)

## Konsumsi Credit
1 keyword unik = 1 credit Serper (`num=10`, `page=1`). Keyword duplikat di CSV memakai cache hasil run yang sama tanpa memotong credit tambahan.
