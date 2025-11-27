import sys
import base64
import json
import pickle
import numpy as np

# Load model and scaler
predict = pickle.load(open("predict_heart.pkl", "rb"))
s = pickle.load(open("scale_heart.pkl", "rb"))

# Read base64 argument
decoded = base64.b64decode(sys.argv[1]).decode("utf-8")
data = json.loads(decoded)

# Convert values to float
features = np.array([[ 
    int(data["age"]),
    int(data["gender"]),
    int(data["RestingBP"]),
    int(data["cholesterol"]),
    int(data["FastingBS"]),
    int(data["MaxHR"]),
    int(data["ExerciseAngina"]),
    float(data["Oldpeak"]),
    int(data["ChestPainType"]),
    int(data["RestingECG"]),
    int(data["ST_Slope"])
]])

# Scaling
scaled = s.transform(features)

# Prediction
pred = predict.predict(scaled)[0]

print(int(pred), end="")