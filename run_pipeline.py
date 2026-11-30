"""Menjalankan seluruh alur sekaligus: spesifikasi + foto -> RF -> CNN -> Fuzzy -> harga rekomendasi.

Mode interaktif (tinggal jawab pertanyaan):
    python run_pipeline.py
Mode argumen:
    python run_pipeline.py --brand Apple --model "iPhone 15 Pro" --storage 256 --service-life 6 ^
        --garansi Ya --completeness Ya --accessories Tidak --foto "C:\\foto\\hp.jpg"

Syarat: layanan RF (8001), CNN (8002), dan Fuzzy (8003) sudah berjalan (jalankan start_all.bat).
Hanya butuh library httpx (sudah ada di venv setiap layanan).
"""
import argparse
import json
import mimetypes
import re
import sys
from pathlib import Path

import httpx

SERVICES = {"RF": ("Random Forest", 8001, "ai-services\\random-forest-regression"),
            "CNN": ("CNN", 8002, "ai-services\\cnn"),
            "FUZZY": ("Fuzzy Mamdani", 8003, "ai-services\\fuzzy-mamdani")}


def rp(v):
    return "Rp" + f"{int(round(v)):,}".replace(",", ".")


def call(key, base, method, path, **kw):
    name, port, folder = SERVICES[key]
    try:
        r = httpx.request(method, base + path, timeout=120, **kw)
    except httpx.ConnectError:
        sys.exit(f"\nERROR: layanan {name} (port {port}) tidak aktif.\n"
                 f"Jalankan start_all.bat, atau manual:  cd {folder}  lalu  uvicorn main:app --port {port}")
    except httpx.TimeoutException:
        sys.exit(f"\nERROR: layanan {name} tidak merespons (timeout).")
    if r.status_code >= 400:
        try:
            detail = r.json().get("detail", r.text)
        except ValueError:
            detail = r.text
        sys.exit(f"\nERROR dari {name} (HTTP {r.status_code}): {detail}")
    return r.json()


def ask_choice(title, options):
    print(f"\n{title}")
    for i, o in enumerate(options, 1):
        print(f"  [{i}] {o}")
    while True:
        s = input("Pilih nomor: ").strip()
        if s.isdigit() and 1 <= int(s) <= len(options):
            return options[int(s) - 1]
        print("  Masukkan angka yang sesuai.")


def ask_yes_no(label):
    while True:
        s = input(f"{label} (Ya/Tidak): ").strip()
        if s:
            return s
        print("  Wajib diisi.")


def ask_number(label, cast=int, optional=False, lo=0, hi=None):
    while True:
        s = input(f"{label}{' (Enter = lewati)' if optional else ''}: ").strip()
        if optional and not s:
            return None
        try:
            v = cast(s.replace(",", "."))
            if v < lo or (hi is not None and v > hi):
                raise ValueError
            return v
        except ValueError:
            print("  Masukkan angka yang valid.")


def parse_paths(text):
    """Memecah path foto yang diseret ke terminal (boleh banyak; yang berspasi otomatis diberi tanda kutip)."""
    return [a or b for a, b in re.findall(r'"([^"]+)"|(\S+)', text)]


def interactive(rf_url):
    cat = call("RF", rf_url, "GET", "/catalog")["brands"]
    brand = ask_choice("Merek:", [b["brand"] for b in cat])
    models = next(b for b in cat if b["brand"] == brand)["models"]
    model = ask_choice("Model:", [m["model"] for m in models])
    storages = next(m for m in models if m["model"] == model)["storages"]
    storage = int(ask_choice("Storage (GB):", [str(s) for s in storages]))
    return {
        "brand": brand, "model": model, "storage": storage,
        "service_life": ask_number("Masa pakai (BULAN)", int, lo=0, hi=240),
        "battery_health": ask_number("Kesehatan baterai % ", float, optional=True, hi=100),
        "garansi": ask_yes_no("Garansi"), "completeness": ask_yes_no("Kelengkapan (dus/dokumen)"),
        "accessories": ask_yes_no("Aksesoris bawaan"),
    }, parse_paths(input("\nPath foto (boleh lebih dari satu; seret semua file ke jendela ini lalu Enter): "))


def main():
    ap = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    ap.add_argument("--brand"); ap.add_argument("--model"); ap.add_argument("--storage", type=int)
    ap.add_argument("--service-life", type=int, help="masa pakai dalam bulan")
    ap.add_argument("--battery-health", type=float)
    ap.add_argument("--garansi"); ap.add_argument("--completeness"); ap.add_argument("--accessories")
    ap.add_argument("--foto", nargs="+", help="satu atau lebih path foto layar depan")
    ap.add_argument("--json", action="store_true", help="cetak hasil gabungan sebagai JSON")
    ap.add_argument("--rf", default="http://127.0.0.1:8001"); ap.add_argument("--cnn", default="http://127.0.0.1:8002")
    ap.add_argument("--fuzzy", default="http://127.0.0.1:8003")
    a = ap.parse_args()

    if a.brand and a.model and a.storage and a.foto:
        spec = {"brand": a.brand, "model": a.model, "storage": a.storage, "service_life": a.service_life,
                "battery_health": a.battery_health, "garansi": a.garansi,
                "completeness": a.completeness, "accessories": a.accessories}
        foto = a.foto
    else:
        spec, foto = interactive(a.rf)
    spec = {k: v for k, v in spec.items() if v is not None}

    foto_paths = [Path(f) for f in foto]
    if not foto_paths:
        sys.exit("\nERROR: minimal satu foto diperlukan.")
    for fp in foto_paths:
        if not fp.is_file():
            sys.exit(f"\nERROR: file foto tidak ditemukan: {fp}")

    rf = call("RF", a.rf, "POST", "/predict", json=spec)
    def _mime(p):
        return mimetypes.guess_type(p.name)[0] or "image/jpeg"
    if len(foto_paths) == 1:
        fp = foto_paths[0]
        cnn = call("CNN", a.cnn, "POST", "/predict-image", files={"file": (fp.name, fp.read_bytes(), _mime(fp))})
    else:   # banyak foto: field harus bernama "files" (diulang), skor keseluruhan = skor terburuk
        cnn = call("CNN", a.cnn, "POST", "/predict-images",
                   files=[("files", (fp.name, fp.read_bytes(), _mime(fp))) for fp in foto_paths])
    fz = call("FUZZY", a.fuzzy, "POST", "/recommend", json={
        "estimasi_harga_pasar": rf["estimasi_harga_pasar"], "skor_kondisi": cnn["skor_kondisi"],
        "rentang_estimasi": rf.get("rentang_estimasi")})

    if a.json:
        print(json.dumps({"rf": rf, "cnn": cnn, "fuzzy": fz}, indent=2, ensure_ascii=False))
        return
    line = "=" * 64
    print(f"\n{line}\n HASIL REKOMENDASI HARGA JUAL\n{line}")
    print(f" Perangkat            : {spec['brand']} {spec['model']} {spec['storage']} GB")
    r = rf.get("rentang_estimasi")
    print(f"\n [1] Random Forest    : estimasi harga pasar {rp(rf['estimasi_harga_pasar'])}"
          + (f"  (rentang {rp(r['bawah'])} - {rp(r['atas'])})" if r else ""))
    print(f" [2] CNN              : skor kondisi {cnn['skor_kondisi']} / 100 (100 = terbaik)  ->  {cnn['kategori_kualitas']}")
    print(f"                        kerusakan: {', '.join(cnn['kerusakan_terdeteksi']) or 'tidak ada terdeteksi'}")
    if "detail_per_foto" in cnn:
        print(f"                        {cnn['jumlah_foto']} foto, skor keseluruhan = yang terburuk (rata-rata {cnn['skor_rata_rata']}):")
        for d in cnn["detail_per_foto"]:
            print(f"                          - foto {d['index'] + 1} ({d['filename']}): {d['skor_kondisi']}")
    print(f" [3] Fuzzy Mamdani    : {fz['faktor_harga_persen']}% dari estimasi pasar")
    print(f"\n >>> REKOMENDASI HARGA JUAL : {rp(fz['harga_rekomendasi'])}", end="")
    fr = fz.get("rentang_rekomendasi")
    print(f"   (rentang {rp(fr['bawah'])} - {rp(fr['atas'])})" if fr else "")
    print("\n Aturan fuzzy yang aktif:")
    for ar in fz["aturan_aktif"]:
        print(f"   - {ar['aturan']}  (kekuatan {ar['kekuatan']})")
    warns = [("RF", w) for w in rf.get("peringatan", [])] + [("CNN", w) for w in cnn.get("peringatan", [])] \
        + [("Fuzzy", w) for w in fz.get("peringatan", [])]
    if warns:
        print("\n Peringatan:")
        for s, w in warns:
            print(f"   ! [{s}] {w}")
    print("\n Catatan: hasil ini hanya sebaik model RF dan CNN yang melatihinya; parameter Fuzzy masih awal.")
    print(line)


if __name__ == "__main__":
    main()
