"""API klasifikasi kondisi fisik smartphone dari foto (port 8002) - versi teman (multi foto)."""
import io
import os
from datetime import datetime
from typing import List

import torch
from fastapi import FastAPI, File, HTTPException, UploadFile
from PIL import Image, ImageOps, UnidentifiedImageError
from torchvision import transforms

import predict as P          # kode teman Anda (tidak diubah)

MAX_UPLOAD_MB = 8
MAX_BATCH_FILES = 10          # batas atas API; form website membatasi lebih ketat (mis. 6)
SPREAD_WARN_POINTS = 30      # selisih skor antar foto yang dianggap mencurigakan
ALLOWED_TYPES = {"image/jpeg", "image/png", "image/webp"}
MIN_SIDE_PX = 200
THRESHOLD = 0.5              # sama dengan predict.py
UNCERTAIN_MARGIN = 0.10
KEYS = {"Multi fissure": "multi_fissure", "fissure": "fissure", "impact": "impact"}
SCOPE_NOTE = ("Model dilatih pada foto retak/benturan layar. Goresan halus, bodi belakang, "
              "bingkai, baterai, dan kerusakan internal tidak dinilai.")

app = FastAPI(title="API Klasifikasi Kondisi Fisik Smartphone", version="cnn-api-1.2.0")

DEVICE = torch.device("cuda" if torch.cuda.is_available() else "cpu")
MODEL, LOAD_ERROR, MODEL_VERSION = None, None, None
TRANSFORM = transforms.Compose([
    transforms.Resize((224, 224)), transforms.ToTensor(),
    transforms.Normalize(mean=[0.485, 0.456, 0.406], std=[0.229, 0.224, 0.225])])

try:
    if os.path.exists(P.MODEL_PATH):
        MODEL = P.load_model(DEVICE)
        MODEL_VERSION = "cnn-" + datetime.fromtimestamp(os.path.getmtime(P.MODEL_PATH)).strftime("%Y%m%d%H%M")
    else:
        LOAD_ERROR = f"File model tidak ditemukan: {P.MODEL_PATH}"
except Exception as e:                      # checkpoint rusak / arsitektur tidak cocok
    LOAD_ERROR = str(e)

MAX_BYTES = MAX_UPLOAD_MB * 1024 * 1024


def _score_cliff() -> float:
    c = P.RAW_CLASSES[0]
    zero = {k: 0.0 for k in P.RAW_CLASSES}
    a = P.calculate_condition_score({**zero, c: THRESHOLD - 0.01})[0]
    b = P.calculate_condition_score({**zero, c: THRESHOLD})[0]
    return abs(a - b)


def _evaluate_single_file(file: UploadFile) -> dict:
    """Helper validasi dan inferensi untuk 1 file gambar."""
    if file.content_type not in ALLOWED_TYPES:
        raise HTTPException(422, f"Tipe file '{file.content_type}' pada '{file.filename}' tidak didukung. "
                                 "Gunakan JPEG, PNG, atau WebP (foto HEIC dari iPhone: ekspor dulu ke JPEG).")
    data = file.file.read(MAX_BYTES + 1)
    if len(data) > MAX_BYTES:
        raise HTTPException(413, f"Ukuran file '{file.filename}' melebihi {MAX_UPLOAD_MB} MB.")
    try:
        img = ImageOps.exif_transpose(Image.open(io.BytesIO(data))).convert("RGB")
    except (UnidentifiedImageError, OSError, ValueError):
        raise HTTPException(422, f"File '{file.filename}' bukan gambar yang valid atau rusak.")

    with torch.inference_mode():
        x = TRANSFORM(img).unsqueeze(0).to(DEVICE)
        probs = torch.sigmoid(MODEL(x)).squeeze(0).cpu().numpy()
    probs_dict = {c: float(probs[i]) for i, c in enumerate(P.RAW_CLASSES)}
    detected = [c for c, p in probs_dict.items() if p >= THRESHOLD]
    score, category = P.calculate_condition_score(probs_dict)

    warnings = []
    w, h = img.size
    if min(w, h) < MIN_SIDE_PX:
        warnings.append(f"Resolusi foto rendah ({w}x{h}px); hasil kurang andal.")
    ragu = [KEYS[c] for c, p in probs_dict.items() if abs(p - THRESHOLD) < UNCERTAIN_MARGIN]
    if ragu:
        warnings.append(f"Model ragu pada: {ragu} (probabilitas dekat ambang {THRESHOLD}); "
                        "skor bisa berubah drastis. Coba foto yang lebih jelas.")
    return {
        "skor_kondisi": score,
        "kategori_kualitas": category,
        "probabilitas": {KEYS[c]: round(p, 4) for c, p in probs_dict.items()},
        "kerusakan_terdeteksi": [P.LABEL_ID[c] for c in detected],
        "peringatan": warnings,
        "cakupan": SCOPE_NOTE,
        "model_version": MODEL_VERSION,
    }


@app.get("/health")
def health():
    if MODEL is None:
        return {"status": "ok", "model_loaded": False, "error": LOAD_ERROR}
    warnings = ["Model telah divalidasi pada 120 data uji (F1-Score micro avg: 71%, macro avg: 69%, subset accuracy: 38.33%). Kelas 'impact' memiliki recall rendah (47%) sehingga benturan kecil berisiko terlewat.", SCOPE_NOTE]
    cliff = _score_cliff()
    if cliff > 5:
        warnings.append(f"Rumus skor di predict.py melompat {cliff:.1f} poin di ambang {THRESHOLD}; "
                        "skor bisa berubah drastis untuk perubahan probabilitas yang kecil.")
    return {"status": "ok", "model_loaded": True, "model_version": MODEL_VERSION, "device": str(DEVICE),
            "classes": [KEYS[c] for c in P.RAW_CLASSES], "peringatan_model": warnings}


@app.post("/predict-image")
def predict_image(file: UploadFile = File(...)):
    if MODEL is None:
        raise HTTPException(503, f"Model belum tersedia. {LOAD_ERROR or ''}".strip())
    return _evaluate_single_file(file)


# openapi_extra dipertahankan dari versi sebelumnya: memaksa Swagger UI (/docs) menampilkan pemilih file
# per item (format: binary). Tidak memengaruhi cara API menerima unggahan.
@app.post(
    "/predict-images",
    openapi_extra={
        "requestBody": {
            "content": {
                "multipart/form-data": {
                    "schema": {
                        "type": "object",
                        "required": ["files"],
                        "properties": {
                            "files": {"type": "array", "items": {"type": "string", "format": "binary"}}
                        },
                    }
                }
            }
        }
    },
)
def predict_images(files: List[UploadFile] = File(...)):
    if MODEL is None:
        raise HTTPException(503, f"Model belum tersedia. {LOAD_ERROR or ''}".strip())
    if not files:
        raise HTTPException(422, "Minimal unggah 1 file foto.")
    if len(files) > MAX_BATCH_FILES:
        raise HTTPException(422, f"Maksimal {MAX_BATCH_FILES} foto per sekali unggah.")

    per_image = []
    for i, f in enumerate(files):
        res = _evaluate_single_file(f)
        res["index"] = i                      # urutan unggah (0,1,2,...): kunci pemetaan yang pasti
        res["filename"] = f.filename          # hanya informasi; nama file bisa kembar
        per_image.append(res)

    scores = [item["skor_kondisi"] for item in per_image]
    worst_item = min(per_image, key=lambda item: item["skor_kondisi"])
    all_detected = sorted({d for item in per_image for d in item["kerusakan_terdeteksi"]})
    all_warnings = [f"[foto {item['index'] + 1}: {item['filename']}] {w}" for item in per_image for w in item["peringatan"]]

    spread = round(max(scores) - min(scores), 2)
    if len(per_image) > 1 and spread > SPREAD_WARN_POINTS:
        all_warnings.append(
            f"Skor antar foto berbeda jauh ({spread} poin). Pastikan semua foto menampilkan layar depan; "
            "foto non-layar (mis. bagian belakang) dapat menurunkan skor keseluruhan.")

    return {
        "skor_kondisi": worst_item["skor_kondisi"],              # = skor terburuk -> siap masuk ke modul Fuzzy
        "kategori_kualitas": worst_item["kategori_kualitas"],
        "agregasi": "minimum",
        "skor_rata_rata": round(sum(scores) / len(scores), 2),   # informasi pembanding
        "skor_tertinggi": max(scores),
        "selisih_skor": spread,
        "kerusakan_terdeteksi": all_detected,
        "jumlah_foto": len(per_image),
        "indeks_foto_terburuk": worst_item["index"],
        "foto_kondisi_terburuk": worst_item["filename"],
        "detail_per_foto": per_image,
        "peringatan": all_warnings,
        "cakupan": SCOPE_NOTE,
        "model_version": MODEL_VERSION,
    }
