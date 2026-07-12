from flask import Flask, request, jsonify
from flask_cors import CORS
import os
from predict import predict_image

app = Flask(__name__)

CORS(app, resources={r"/*": {"origins": "*"}})

UPLOAD_FOLDER = "uploads"

os.makedirs(UPLOAD_FOLDER, exist_ok=True)

@app.route("/")
def home():
    return "SkinDiseaseAI API Running..."

@app.route("/predict", methods=["POST"])
def predict():

    if "image" not in request.files:
        return jsonify({"error": "Tidak ada gambar"}), 400

    file = request.files["image"]

    if file.filename == "":
        return jsonify({"error": "File kosong"}), 400

    filepath = os.path.join(UPLOAD_FOLDER, file.filename)

    file.save(filepath)

    result = predict_image(filepath)

    return jsonify(result)

if __name__ == "__main__":
    app.run(debug=True)