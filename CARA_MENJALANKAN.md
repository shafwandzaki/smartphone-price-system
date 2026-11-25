# Cara menjalankan sistem (RF + CNN + Fuzzy)

## Setup sekali saja (per layanan, di CMD)
```cmd
cd ai-services\random-forest-regression
python -m venv venv & venv\Scripts\activate.bat & pip install -r requirements.txt & python train.py

cd ..\cnn
python -m venv venv & venv\Scripts\activate.bat
pip install torch torchvision --index-url https://download.pytorch.org/whl/cpu
pip install -r requirements.txt

cd ..\fuzzy-mamdani
python -m venv venv & venv\Scripts\activate.bat & pip install -r requirements.txt
```
RF membutuhkan `dataset\dataset_harga.csv` dan sudah dilatih (`python train.py`). CNN membutuhkan `models\best_model.pth`.

## Menjalankan
1. Klik dua kali **start_all.bat** (tiga jendela terbuka; tunggu "Application startup complete").
2. Klik dua kali **run_pipeline.bat**, lalu jawab pertanyaan (merek, model, storage, masa pakai, garansi, ... dan path foto).
   Untuk mengisi path foto: seret file foto ke jendelanya lalu Enter.

Tanpa interaksi: `run_pipeline.bat --brand Apple --model "iPhone 15 Pro" --storage 256 --service-life 6 --garansi Ya --completeness Ya --accessories Tidak --foto "C:\foto\hp.jpg"`

## Alamat uji manual per layanan
| Layanan | Alamat |
|---|---|
| Random Forest | http://127.0.0.1:8001/docs |
| CNN | http://127.0.0.1:8002/docs |
| Fuzzy | http://127.0.0.1:8003/docs |

## Jika ada masalah
| Gejala | Solusi |
|---|---|
| "layanan ... tidak aktif" | Jendela layanan itu belum jalan atau error. Lihat jendelanya. |
| RF: "Model belum tersedia" | `python train.py` di folder RF, lalu restart layanannya. |
| CNN: "File model tidak ditemukan" | Pastikan `ai-services\cnn\models\best_model.pth` ada. |
| "Address already in use" | Port dipakai program lain; tutup jendela lama atau ganti `--port`. |
| 422 dari RF | Model/storage belum ada di katalog data latih; pilih dari daftar. |
