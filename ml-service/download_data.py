"""Unduh dataset UCI Heart Disease (Cleveland), periksa, dan simpan sebagai CSV.

Sumber : https://archive.ics.uci.edu/dataset/45/heart-disease
Lisensi: CC BY 4.0
Cara pakai (dari folder ml-service):
    pip install ucimlrepo pandas
    python download_data.py
"""
from pathlib import Path

from ucimlrepo import fetch_ucirepo

OUT = Path(__file__).parent / "data" / "heart_cleveland.csv"
OUT.parent.mkdir(exist_ok=True)

heart = fetch_ucirepo(id=45)
df = heart.data.features.copy()
df["num"] = heart.data.targets["num"]  # target asli: 0-4

print("Jumlah baris, kolom :", df.shape)
print("\nNilai hilang per kolom:")
print(df.isna().sum()[df.isna().sum() > 0])
print("\nDistribusi target asli (0-4):")
print(df["num"].value_counts().sort_index())

# Target biner: 0 = tidak ada penyakit, 1 = ada penyakit (nilai 1-4)
df["target"] = (df["num"] > 0).astype(int)
print("\nDistribusi target biner:")
print(df["target"].value_counts())

df.to_csv(OUT, index=False)
print("\nTersimpan di:", OUT)