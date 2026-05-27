from pathlib import Path

import joblib
import pandas as pd
from flask import Flask, jsonify, request
from flask_cors import CORS
from sklearn.preprocessing import LabelEncoder, StandardScaler

BASE_DIR = Path(__file__).resolve().parent.parent
MODEL_PATH = BASE_DIR / "salary_model.pk"
DATASET_PATH = BASE_DIR / "dataset" / "employee_dataset_dirty.csv"

FEATURE_ORDER = [
    "age",
    "gender",
    "city",
    "department",
    "education_level",
    "years_experience",
    "performance_score",
    "year_hired",
]


def prepare_preprocessors():
    df = pd.read_csv(DATASET_PATH)
    df = df.drop(columns=["employee_id"])

    encoders = {}
    categorical_columns = ["gender", "city", "department", "education_level"]
    for column in categorical_columns:
        encoder = LabelEncoder()
        df[column] = encoder.fit_transform(df[column].astype(str))
        encoders[column] = encoder

    scaler = StandardScaler()
    scaler.fit(df[FEATURE_ORDER])
    return encoders, scaler


def transform_payload(payload, encoders, scaler):
    row = {
        "age": float(payload["age"]),
        "gender": str(payload["gender"]),
        "city": str(payload["city"]),
        "department": str(payload["department"]),
        "education_level": str(payload["education_level"]),
        "years_experience": float(payload["years_experience"]),
        "performance_score": float(payload["performance_score"]),
        "year_hired": int(payload["year_hired"]),
    }

    for column in ("gender", "city", "department", "education_level"):
        encoder = encoders[column]
        if row[column] not in set(encoder.classes_):
            raise ValueError(
                f"Unknown value '{row[column]}' for {column}. "
                f"Expected one of: {', '.join(map(str, encoder.classes_))}"
            )
        row[column] = int(encoder.transform([row[column]])[0])

    input_df = pd.DataFrame([row], columns=FEATURE_ORDER)
    transformed = scaler.transform(input_df)
    return transformed


app = Flask(__name__)
CORS(app)

model = joblib.load(MODEL_PATH)
label_encoders, standard_scaler = prepare_preprocessors()


@app.get("/")
def health():
    return jsonify({"status": "ok", "message": "Salary prediction API is running"})


@app.post("/predict")
def predict():
    try:
        payload = request.get_json(force=True)
        transformed_input = transform_payload(payload, label_encoders, standard_scaler)
        prediction = float(model.predict(transformed_input)[0])

        return jsonify(
            {
                "predicted_salary_usd": round(prediction, 2),
                "currency": "USD",
            }
        )
    except KeyError as exc:
        return jsonify({"error": f"Missing field: {exc}"}), 400
    except ValueError as exc:
        return jsonify({"error": str(exc)}), 400
    except Exception as exc:
        return jsonify({"error": f"Prediction failed: {exc}"}), 500


@app.get("/meta")
def meta():
    return jsonify(
        {
            "required_fields": FEATURE_ORDER,
            "accepted_values": {
                key: list(map(str, encoder.classes_))
                for key, encoder in label_encoders.items()
            },
        }
    )


if __name__ == "__main__":
    app.run(debug=True, host="0.0.0.0", port=5000)
