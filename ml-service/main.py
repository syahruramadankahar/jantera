import os
import json
from typing import Any
import joblib
import pandas as pd
from fastapi import FastAPI, HTTPException
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel, ConfigDict, Field

app = FastAPI(
    title="JANTERA Machine Learning Inference API",
    description="Microservice inferensi machine learning untuk penapisan risiko antrean triase poli jantung JANTERA.",
    version="1.0.0"
)

# Izinkan CORS jika diperlukan
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# ── Pydantic Schema: 13 Fitur Klinis Input ──────────────────────────────────
class ClinicalData(BaseModel):
    age: int = Field(..., ge=1, le=120, description="Usia pasien (tahun)")
    sex: int = Field(..., ge=0, le=1, description="Jenis kelamin (1 = Laki-laki, 0 = Perempuan)")
    cp: int = Field(..., ge=0, le=4, description="Tipe nyeri dada (1: Typical, 2: Atypical, 3: Non-anginal, 4: Asymptomatic)")
    trestbps: int = Field(..., ge=50, le=300, description="Tekanan darah istirahat (mm Hg)")
    chol: int = Field(..., ge=50, le=600, description="Kadar kolesterol serum (mg/dl)")
    fbs: int = Field(..., ge=0, le=1, description="Gula darah puasa > 120 mg/dl (1 = Benar, 0 = Salah)")
    restecg: int = Field(..., ge=0, le=2, description="Hasil elektrokardiogram istirahat (0, 1, 2)")
    thalach: int = Field(..., ge=40, le=250, description="Detak jantung maksimum yang dicapai (bpm)")
    exang: int = Field(..., ge=0, le=1, description="Angina akibat latihan fisik (1 = Ya, 0 = Tidak)")
    oldpeak: float = Field(..., ge=0.0, le=10.0, description="Depresi ST akibat latihan relatif thd istirahat (mm)")
    slope: int = Field(..., ge=0, le=3, description="Kemiringan puncak segmen ST latihan (1: Upsloping, 2: Flat, 3: Downsloping)")
    ca: float = Field(..., ge=0.0, le=3.0, description="Jumlah pembuluh darah utama (0-3) diwarnai fluoroskopi")
    thal: int = Field(..., ge=0, le=7, description="Thallium stress test (3: Normal, 6: Fixed defect, 7: Reversible defect)")

class FactorContribution(BaseModel):
    feature: str = Field(..., description="Nama kolom atribut asli")
    label: str = Field(..., description="Nama atribut dalam Bahasa Indonesia")
    patient_value: str = Field(..., description="Nilai aktual pasien yang mudah dibaca")
    contribution: float = Field(..., description="Nilai kontribusi matematis lokal (4 desimal)")
    direction: str = Field(..., description="Arah kontribusi: 'prioritas', 'reguler', atau 'netral'")

class PredictionResponse(BaseModel):
    probability: float = Field(..., description="Probabilitas risiko matematis (0.0 - 1.0)")
    class_: int = Field(..., alias="class", description="Kelas biner (1 = Prioritas, 0 = Reguler)")
    queue_category: str = Field(..., description="Kategori antrean operasional triase ('Prioritas' atau 'Reguler')")
    top_factors: list[FactorContribution] = Field(default_factory=list, description="3 faktor kontribusi teratas (kompatibilitas)")
    all_factors: list[FactorContribution] = Field(default_factory=list, description="Seluruh 13 atribut klinis terurut berdasarkan |kontribusi| terbesar")

    model_config = ConfigDict(populate_by_name=True)

# ── Pemuatan Model Pipeline & Data Komparasi ─────────────────────────────────
MODEL_PATH = os.path.join(os.path.dirname(__file__), "model.pkl")
COMPARISON_PATH = os.path.join(os.path.dirname(__file__), "model_comparison.json")
pipeline: Any = None

try:
    if os.path.exists(MODEL_PATH):
        pipeline = joblib.load(MODEL_PATH)
        print(f"[*] Berhasil memuat model terbaik dari: {MODEL_PATH}")
    else:
        print(f"[!] File model.pkl belum ada di {MODEL_PATH}. Mode fallback aktif.")
except Exception as e:
    print(f"[!] Gagal memuat model.pkl ({e}). Mode fallback aktif.")
    pipeline = None

def load_comparison_data():
    if os.path.exists(COMPARISON_PATH):
        try:
            with open(COMPARISON_PATH, "r", encoding="utf-8") as f:
                return json.load(f)
        except Exception as e:
            print(f"[!] Gagal membaca model_comparison.json: {e}")
    return None

# ── Endpoints ────────────────────────────────────────────────────────────────
@app.get("/")
def read_root():
    comp = load_comparison_data()
    best_name = comp["best_model"]["display_name"] if comp and "best_model" in comp else "Regresi Logistik (Logistic Regression)"
    return {
        "service": "JANTERA Machine Learning Inference API",
        "status": "online",
        "version": "1.0.0",
        "model_loaded": pipeline is not None,
        "active_best_model": best_name
    }

@app.get("/health")
def health_check():
    comp = load_comparison_data()
    return {
        "status": "healthy",
        "model_available": pipeline is not None,
        "best_model_name": comp.get("best_model_name", "Regresi Logistik (Logistic Regression)") if comp else None,
        "comparison_available": comp is not None
    }

@app.get("/model-info")
@app.get("/metrics")
def get_model_info():
    """
    Mengembalikan data dokumentasi model machine learning yang aktif,
    tabel komparasi ke-5 model kandidat, confusion matrix masing-masing,
    serta faktor pemeriksaan paling berpengaruh (feature importance / koefisien).
    """
    data = load_comparison_data()
    if not data:
        raise HTTPException(
            status_code=404,
            detail="Data komparasi model belum tersedia. Jalankan train_model.py terlebih dahulu."
        )
    return data

# ── Metadata 13 Atribut Klinis untuk Penjelasan Kontribusi Lokal ──────────────
CLINICAL_FEATURE_ORDER = [
    'age', 'sex', 'cp', 'trestbps', 'chol', 'fbs', 'restecg',
    'thalach', 'exang', 'oldpeak', 'slope', 'ca', 'thal'
]

CLINICAL_FEATURE_LABELS = {
    'age': 'Usia Pasien',
    'sex': 'Jenis Kelamin',
    'cp': 'Tipe Nyeri Dada',
    'trestbps': 'Tekanan Darah Istirahat',
    'chol': 'Kadar Kolesterol Serum',
    'fbs': 'Gula Darah Puasa (> 120 mg/dL)',
    'restecg': 'Hasil EKG Istirahat',
    'thalach': 'Denyut Jantung Maksimum',
    'exang': 'Angina Akibat Aktivitas Fisik',
    'oldpeak': 'Depresi Segmen ST (Oldpeak)',
    'slope': 'Kemiringan Puncak Segmen ST',
    'ca': 'Jumlah Pembuluh Darah Utama',
    'thal': 'Hasil Uji Thallium',
}

def format_patient_value(feature: str, value: Any) -> str:
    if feature == 'age':
        return f"{int(round(float(value)))} tahun"
    if feature == 'sex':
        return "Laki-laki" if int(round(float(value))) == 1 else "Perempuan"
    if feature == 'cp':
        cp_map = {
            0: "Angina Tipikal",
            1: "Angina Tipikal",
            2: "Angina Atipikal",
            3: "Nyeri Non-Anginal",
            4: "Asimtomatik",
        }
        return cp_map.get(int(round(float(value))), f"Tipe {value}")
    if feature == 'trestbps':
        return f"{int(round(float(value)))} mmHg"
    if feature == 'chol':
        return f"{int(round(float(value)))} mg/dL"
    if feature == 'fbs':
        return "> 120 mg/dL (Ya)" if int(round(float(value))) == 1 else "≤ 120 mg/dL (Tidak)"
    if feature == 'restecg':
        ecg_map = {
            0: "Normal",
            1: "Abnormalitas Gelombang ST-T",
            2: "Hipertrofi Ventrikel Kiri",
        }
        return ecg_map.get(int(round(float(value))), f"Kategori {value}")
    if feature == 'thalach':
        return f"{int(round(float(value)))} bpm"
    if feature == 'exang':
        return "Ya (Ada Angina)" if int(round(float(value))) == 1 else "Tidak"
    if feature == 'oldpeak':
        return f"{float(value):.1f} mm"
    if feature == 'slope':
        slope_map = {
            0: "Naik (Upsloping)",
            1: "Naik (Upsloping)",
            2: "Datar (Flat)",
            3: "Menurun (Downsloping)",
        }
        return slope_map.get(int(round(float(value))), f"Tipe {value}")
    if feature == 'ca':
        return f"{int(round(float(value)))} pembuluh"
    if feature == 'thal':
        thal_map = {
            1: "Defek Tetap (Fixed)",
            2: "Normal",
            3: "Normal",
            6: "Defek Tetap (Fixed)",
            7: "Defek Reversibel",
        }
        return thal_map.get(int(round(float(value))), f"Skala {value}")
    return str(value)

def build_factor_item(feature: str, raw_value: Any, raw_contrib: float) -> dict[str, Any]:
    contrib = round(float(raw_contrib), 4)
    if abs(contrib) < 1e-9:
        contrib = 0.0
        direction = "netral"
    elif contrib > 0:
        direction = "prioritas"
    else:
        direction = "reguler"

    return {
        "feature": feature,
        "label": CLINICAL_FEATURE_LABELS.get(feature, feature),
        "patient_value": format_patient_value(feature, raw_value),
        "contribution": contrib,
        "direction": direction,
    }

def compute_pipeline_contributions(pipe: Any, df: pd.DataFrame, data: ClinicalData) -> list[dict[str, Any]]:
    preprocessor = pipe.named_steps['preprocessor']
    classifier = pipe.named_steps['classifier']

    transformed_row = preprocessor.transform(df)[0]
    feature_names_out = list(preprocessor.get_feature_names_out())
    coefs = classifier.coef_[0]

    contributions = {feat: 0.0 for feat in CLINICAL_FEATURE_ORDER}
    for name, val, coef in zip(feature_names_out, transformed_row, coefs):
        prod = float(val) * float(coef)
        if name.startswith("numerik__"):
            feat = name.replace("numerik__", "", 1)
            if feat in contributions:
                contributions[feat] += prod
        elif name.startswith("kategorikal__"):
            rest = name.replace("kategorikal__", "", 1)
            for feat in CLINICAL_FEATURE_ORDER:
                if rest.startswith(f"{feat}_"):
                    contributions[feat] += prod
                    break

    factors = [
        build_factor_item(feat, getattr(data, feat), contributions[feat])
        for feat in CLINICAL_FEATURE_ORDER
    ]
    factors.sort(key=lambda item: abs(item["contribution"]), reverse=True)
    return factors

def compute_fallback_contributions(data: ClinicalData) -> list[dict[str, Any]]:
    fallback_weights = {
        'ca': 0.9211 if data.ca >= 1 else -1.5476,
        'cp': 1.1712 if data.cp == 4 else (-0.5997 if data.cp == 3 else (-0.7005 if data.cp in (0, 1) else 0.1232)),
        'thal': 0.8026 if data.thal == 7 else (-0.3518 if data.thal == 6 else -0.4566),
        'sex': 0.6635 if data.sex == 1 else -0.6692,
        'slope': 0.5388 if data.slope == 2 else (-0.0668 if data.slope == 3 else -0.4777),
        'oldpeak': ((data.oldpeak - 1.039604) / 1.159157) * 0.4559,
        'thalach': ((data.thalach - 149.607261) / 22.837225) * -0.3909,
        'trestbps': ((data.trestbps - 131.689769) / 17.570681) * 0.3907,
        'exang': 0.3383 if data.exang == 1 else -0.3440,
        'restecg': 0.1692 if data.restecg == 2 else (0.0814 if data.restecg == 1 else -0.2563),
        'chol': ((data.chol - 246.693069) / 51.691406) * 0.1918,
        'age': ((data.age - 54.438944) / 9.023735) * -0.1444,
        'fbs': -0.1439 if data.fbs == 1 else 0.1382,
    }
    factors = [
        build_factor_item(feat, getattr(data, feat), fallback_weights[feat])
        for feat in CLINICAL_FEATURE_ORDER
    ]
    factors.sort(key=lambda item: abs(item["contribution"]), reverse=True)
    return factors

@app.post("/predict", response_model=PredictionResponse)
def predict(data: ClinicalData):
    """
    Evaluasi 13 atribut klinis pasien dan kembalikan Kategori Antrean.
    PENTING: Hanya mengembalikan kategori antrean triase operasional, bukan diagnosis medis.
    """
    global pipeline
    
    # 1. Jika model Scikit-Learn tersedia, jalankan inferensi
    if pipeline is not None:
        try:
            # Konversi input ke DataFrame
            input_dict = {
                'age': [data.age],
                'sex': [data.sex],
                'cp': [data.cp],
                'trestbps': [data.trestbps],
                'chol': [data.chol],
                'fbs': [data.fbs],
                'restecg': [data.restecg],
                'thalach': [data.thalach],
                'exang': [data.exang],
                'oldpeak': [data.oldpeak],
                'slope': [data.slope],
                'ca': [data.ca],
                'thal': [data.thal],
            }
            df = pd.DataFrame(input_dict)
            
            # Prediksi probabilitas
            probas = pipeline.predict_proba(df)[0]
            # probas[1] adalah probabilitas risiko kelas 1
            probability = float(probas[1]) if len(probas) > 1 else float(probas[0])
            
            # Ambang batas keputusan 0.50
            predicted_class = 1 if probability >= 0.50 else 0
            queue_cat = "Prioritas" if predicted_class == 1 else "Reguler"

            # Hitung kontribusi matematis lokal untuk seluruh 13 atribut klinis
            all_factors = compute_pipeline_contributions(pipeline, df, data)

            return PredictionResponse.model_validate({
                "probability": round(probability, 4),
                "class": predicted_class,
                "queue_category": queue_cat,
                "top_factors": all_factors[:3],
                "all_factors": all_factors,
            })
        except Exception as err:
            print(f"[!] Terjadi kesalahan inferensi pipeline: {err}. Menggunakan fallback.")

    # 2. Logika Fallback / Heuristik jika pipeline gagal atau belum dimuat
    score = 0
    if data.oldpeak >= 2.0: score += 2
    if data.cp >= 3: score += 2
    if data.ca >= 1: score += 2
    if data.exang == 1: score += 1
    if data.thalach < 130: score += 1
    if data.trestbps > 140: score += 1
    if data.chol > 250: score += 1
    if data.age > 55: score += 1

    if score >= 4:
        probability = 0.8520
        predicted_class = 1
        queue_cat = "Prioritas"
    elif score >= 2:
        probability = 0.5120
        predicted_class = 1
        queue_cat = "Prioritas"
    else:
        probability = 0.2150
        predicted_class = 0
        queue_cat = "Reguler"

    all_factors = compute_fallback_contributions(data)

    return PredictionResponse.model_validate({
        "probability": round(probability, 4),
        "class": predicted_class,
        "queue_category": queue_cat,
        "top_factors": all_factors[:3],
        "all_factors": all_factors,
    })

