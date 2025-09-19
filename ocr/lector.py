import pytesseract
import cv2
import json
import re

# Cargar imagen
img = cv2.imread('ocr/input.jpg')
gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)

# Preprocesamiento
gray = cv2.threshold(gray, 150, 255, cv2.THRESH_BINARY)[1]

# OCR
texto = pytesseract.image_to_string(gray, lang='spa')

# Extraer códigos tipo AB123456
codigos = re.findall(r'\b[A-Z]{2}\d{6}\b', texto)

print(json.dumps(codigos))