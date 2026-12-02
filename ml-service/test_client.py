import sys
from fastapi.testclient import TestClient
from main import app

client = TestClient(app)

def test_health():
    res = client.get("/health")
    print("Health response:", res.status_code, res.json())
    assert res.status_code == 200
    data = res.json()
    assert data["status"] == "healthy"
    assert data["model_available"] is True
    assert "best_model_name" in data

def test_predict_high_priority():
    payload = {
        "age": 67, "sex": 1, "cp": 4, "trestbps": 160, "chol": 286,
        "fbs": 0, "restecg": 2, "thalach": 108, "exang": 1, "oldpeak": 2.5,
        "slope": 2, "ca": 2.0, "thal": 3
    }
    res = client.post("/predict", json=payload)
    print("High priority prediction:", res.status_code, res.json())
    assert res.status_code == 200
    data = res.json()
    assert "queue_category" in data
    assert "class" in data
    assert "probability" in data
    assert data["queue_category"] in ["Prioritas", "Reguler"]
    assert "all_factors" in data and len(data["all_factors"]) == 13
    assert "top_factors" in data and len(data["top_factors"]) == 3
    abs_vals = [abs(item["contribution"]) for item in data["all_factors"]]
    assert abs_vals == sorted(abs_vals, reverse=True)
    for item in data["all_factors"]:
        assert {"feature", "label", "patient_value", "contribution", "direction"} <= set(item.keys())
        assert item["direction"] in ["prioritas", "reguler", "netral"]

def test_predict_regular():
    payload = {
        "age": 35, "sex": 0, "cp": 1, "trestbps": 110, "chol": 180,
        "fbs": 0, "restecg": 0, "thalach": 170, "exang": 0, "oldpeak": 0.0,
        "slope": 1, "ca": 0.0, "thal": 3
    }

    res = client.post("/predict", json=payload)
    print("Regular prediction:", res.status_code, res.json())
    assert res.status_code == 200
    data = res.json()
    assert "queue_category" in data
    assert "class" in data
    assert "probability" in data
    assert "all_factors" in data and len(data["all_factors"]) == 13
    abs_vals = [abs(item["contribution"]) for item in data["all_factors"]]
    assert abs_vals == sorted(abs_vals, reverse=True)

def test_model_info():
    res = client.get("/model-info")
    print("Model-info response code:", res.status_code)
    assert res.status_code == 200
    data = res.json()
    assert "best_model_name" in data
    assert "selection_reason" in data
    assert "models_comparison" in data
    assert len(data["models_comparison"]) == 5
    assert "feature_importances" in data
    assert "subgroup_evaluation" in data
    assert "gender" in data["subgroup_evaluation"]
    assert "age_group" in data["subgroup_evaluation"]
    assert "threshold_analysis" in data
    assert len(data["threshold_analysis"]) == 9
    print("Active Best Model:", data["best_model_name"])
    print("Total models compared:", len(data["models_comparison"]))
    print("Subgroups verified: Gender & Age Group")
    print("Threshold simulation points verified:", len(data["threshold_analysis"]))

def test_metrics_alias():
    res = client.get("/metrics")
    assert res.status_code == 200
    assert "best_model" in res.json()

if __name__ == "__main__":
    test_health()
    test_predict_high_priority()
    test_predict_regular()
    test_model_info()
    test_metrics_alias()
    print("ALL API TESTS PASSED!")

