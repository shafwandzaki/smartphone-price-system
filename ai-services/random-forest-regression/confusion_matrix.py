"""Confusion matrix (heatmap) untuk Random Forest.  Jalankan:  python confusion_matrix.py

Harga (angka) dikelompokkan ke kategori, lalu kategori harga aktual dibandingkan
dengan kategori harga prediksi pada data uji yang sama dengan train.py.
"""
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
import numpy as np
from sklearn.ensemble import RandomForestRegressor
from sklearn.metrics import ConfusionMatrixDisplay, confusion_matrix
from sklearn.model_selection import train_test_split

import config as C
from data_utils import active_features, clean_dataframe, load_dataset
from train import make_model, metrics

BATAS = [5e6, 10e6, 20e6]
LABEL = ["< 5 juta", "5 - <10 juta", "10 - <20 juta", ">= 20 juta"]

df, _ = clean_dataframe(load_dataset(C.DATA_PATH))
num, cat = active_features(df)
X, y = df[num + cat].copy(), df[C.TARGET]
for c in cat:
    X[c] = X[c].astype(object).where(X[c].notna(), np.nan)
tr, te = train_test_split(np.arange(len(df)), test_size=C.TEST_SIZE, random_state=C.RANDOM_STATE)

# hyperparameter terbaik hasil train.py
rf = make_model(num, cat, RandomForestRegressor(
    n_estimators=100, max_depth=None, min_samples_leaf=1, max_features=1.0,
    random_state=C.RANDOM_STATE))
pred = rf.fit(X.iloc[tr], y.iloc[tr]).predict(X.iloc[te])
aktual = y.iloc[te].to_numpy()
print("Cek metrik:", {k: round(v, 2) for k, v in metrics(y.iloc[te], pred).items()})

a, p = np.digitize(aktual, BATAS), np.digitize(pred, BATAS)
cm = confusion_matrix(a, p, labels=range(4))
print(cm)
print(f"Data uji: {len(a)} | kategori tepat: {(a == p).sum()} ({(a == p).mean():.2%})")

fig, ax = plt.subplots(figsize=(6.4, 5.4))
ConfusionMatrixDisplay(cm, display_labels=LABEL).plot(ax=ax, cmap="Blues", values_format="d")
ax.set_xlabel("Kategori harga prediksi")
ax.set_ylabel("Kategori harga aktual")
ax.set_title("Confusion Matrix Random Forest (data uji)")
plt.setp(ax.get_xticklabels(), rotation=20, ha="right")
fig.tight_layout()
C.REPORT_DIR.mkdir(exist_ok=True)
fig.savefig(C.REPORT_DIR / "confusion_matrix.png", dpi=150)
print("Gambar:", C.REPORT_DIR / "confusion_matrix.png")