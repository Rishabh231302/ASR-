import sys
import base64
import json
import pickle
import numpy as np

# Load model and scaler
predict = pickle.load(open("logical_diabetes.pkl", "rb"))
s = pickle.load(open("scale_diabetes.pkl", "rb"))

# Read base64 argument
decoded = base64.b64decode(sys.argv[1]).decode("utf-8")
data = json.loads(decoded)

# Convert values to float
features = np.array([[ 
    float(data["pregnancies"]),
    float(data["glucose"]),
    float(data["bloodpressure"]),
    float(data["skin"]),
    float(data["insulin"]),
    float(data["bmi"]),
    float(data["dpf"]),
    float(data["age"])
]])

# Scaling
scaled = s.transform(features)

# Prediction
pred = predict.predict(scaled)[0]

print(int(pred), end="")

