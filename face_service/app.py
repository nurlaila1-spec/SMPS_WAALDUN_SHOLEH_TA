import os
import uuid
import cv2
import numpy as np
from flask import Flask, request, jsonify

app = Flask(__name__)

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
DATASET_DIR = os.path.join(BASE_DIR, "dataset")
CASCADE_PATH = os.path.join(
    cv2.data.haarcascades,
    "haarcascade_frontalface_default.xml"
)

CONFIDENCE_LIMIT = 70
IMAGE_SIZE = (200, 200)
ALLOWED_EXTENSIONS = (".png", ".jpg", ".jpeg")

os.makedirs(DATASET_DIR, exist_ok=True)

face_detector = cv2.CascadeClassifier(CASCADE_PATH)

if face_detector.empty():
    raise RuntimeError("File Haar Cascade gagal dimuat.")

if not hasattr(cv2, "face"):
    raise RuntimeError(
        "OpenCV Face module tidak tersedia. "
        "Install opencv-contrib-python."
    )


def read_face(image_file):
    try:
        image_bytes = image_file.read()

        if not image_bytes:
            return None, "Gambar kosong."

        image_array = np.frombuffer(image_bytes, np.uint8)
        image = cv2.imdecode(image_array, cv2.IMREAD_COLOR)

        if image is None:
            return None, "Gambar tidak dapat dibaca."

        gray = cv2.cvtColor(image, cv2.COLOR_BGR2GRAY)

        faces = face_detector.detectMultiScale(
            gray,
            scaleFactor=1.2,
            minNeighbors=5,
            minSize=(80, 80)
        )

        if len(faces) == 0:
            return None, "Wajah tidak ditemukan. Posisikan wajah di depan kamera."

        faces = sorted(
            faces,
            key=lambda item: item[2] * item[3],
            reverse=True
        )

        x, y, w, h = faces[0]

        face = gray[y:y + h, x:x + w]
        face = cv2.resize(face, IMAGE_SIZE)

        return face, None

    except Exception as error:
        return None, f"Gagal memproses gambar: {str(error)}"


def load_training_data():
    faces = []
    labels = []

    if not os.path.exists(DATASET_DIR):
        return faces, np.array(labels, dtype=np.int32)

    for user_folder in os.listdir(DATASET_DIR):
        folder_path = os.path.join(DATASET_DIR, user_folder)

        if not os.path.isdir(folder_path):
            continue

        if not user_folder.isdigit():
            continue

        user_id = int(user_folder)

        for filename in os.listdir(folder_path):
            if not filename.lower().endswith(ALLOWED_EXTENSIONS):
                continue

            image_path = os.path.join(folder_path, filename)

            image = cv2.imread(
                image_path,
                cv2.IMREAD_GRAYSCALE
            )

            if image is None:
                continue

            image = cv2.resize(image, IMAGE_SIZE)

            faces.append(image)
            labels.append(user_id)

    return faces, np.array(labels, dtype=np.int32)


def create_recognizer():
    faces, labels = load_training_data()

    if len(faces) == 0:
        return None, "Belum ada data wajah yang terdaftar."

    if len(labels) != len(faces):
        return None, "Data pelatihan wajah tidak valid."

    try:
        recognizer = cv2.face.LBPHFaceRecognizer_create()
        recognizer.train(faces, labels)

        return recognizer, None

    except Exception as error:
        return None, f"Gagal melatih model wajah: {str(error)}"


@app.route("/health", methods=["GET"])
def health():
    return jsonify({
        "status": "online",
        "service": "LBPH Face Recognition"
    })


@app.route("/enroll", methods=["POST"])
def enroll():
    if "image" not in request.files:
        return jsonify({
            "message": "Gambar wajah wajib dikirim."
        }), 400

    user_id = request.form.get("user_id", "")

    if not user_id.isdigit():
        return jsonify({
            "message": "ID pengguna tidak valid."
        }), 400

    face, error = read_face(request.files["image"])

    if error:
        return jsonify({
            "message": error
        }), 400

    user_folder = os.path.join(DATASET_DIR, user_id)

    os.makedirs(user_folder, exist_ok=True)

    filename = str(uuid.uuid4()) + ".png"
    image_path = os.path.join(user_folder, filename)

    if not cv2.imwrite(image_path, face):
        return jsonify({
            "message": "Gagal menyimpan sampel wajah."
        }), 500

    sample_count = sum(
        1 for name in os.listdir(user_folder)
        if name.lower().endswith(ALLOWED_EXTENSIONS)
    )

    return jsonify({
        "message": "Sampel wajah berhasil disimpan.",
        "user_id": int(user_id),
        "sample_count": sample_count
    })


@app.route("/recognize", methods=["POST"])
def recognize():
    if "image" not in request.files:
        return jsonify({
            "message": "Gambar wajah wajib dikirim."
        }), 400

    face, error = read_face(request.files["image"])

    if error:
        return jsonify({
            "message": error
        }), 400

    recognizer, error = create_recognizer()

    if error:
        return jsonify({
            "message": error
        }), 400

    try:
        user_id, confidence = recognizer.predict(face)

        if confidence > CONFIDENCE_LIMIT:
            return jsonify({
                "message": "Wajah tidak cocok dengan data yang terdaftar.",
                "confidence": float(confidence)
            }), 422

        return jsonify({
            "message": "Wajah berhasil dikenali.",
            "user_id": int(user_id),
            "confidence": float(confidence)
        })

    except Exception as error:
        return jsonify({
            "message": f"Gagal mengenali wajah: {str(error)}"
        }), 500


if __name__ == "__main__":
    app.run(
        host="127.0.0.1",
        port=5001,
        debug=False
    )