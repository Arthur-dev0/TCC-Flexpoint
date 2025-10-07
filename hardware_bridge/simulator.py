# File: /flexpoint/hardware_bridge/simulator.py
# Este script simula o hardware diretamente no seu computador.

from flask import Flask, jsonify
from flask_cors import CORS
import time
import math

app = Flask(__name__)
CORS(app) # Permite a comunicação com o site

# Variáveis para simular o movimento do sensor
angle = 30.0
direction = 1

def simulate_flex_sensor():
    """Gera um ângulo que varia suavemente entre 30 e 150 graus."""
    global angle, direction
    if angle >= 150: direction = -1
    elif angle <= 30: direction = 1
    angle += 1.5 * direction
    return round(angle, 1)

@app.route('/data')
def get_sensor_data():
    """Endpoint que o nosso site irá chamar para obter o ângulo."""
    current_angle = simulate_flex_sensor()
    return jsonify(angle=current_angle)

if __name__ == '__main__':
    print(">>> Servidor de Simulação do FlexPoint a correr em http://12.0.0.1:5000")
    print(">>> Mantenha esta janela aberta e aceda ao perfil de um paciente no site.")
    print(">>> Pressione CTRL+C para parar o servidor.")
    app.run(host='127.0.0.1', port=5000)