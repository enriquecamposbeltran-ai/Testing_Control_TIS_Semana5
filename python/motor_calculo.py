from flask import Flask, request, jsonify

app = Flask(__name__)

@app.route("/calculo", methods=["POST"])
def calcular():
    data = request.get_json()
    tipo = data["tipo"]
    edad = data["edad"]

    if tipo == "Auto":
        prima = 20000 + edad * 300
    elif tipo == "Hogar":
        prima = 15000 + edad * 150
    else:
        prima = 25000 + edad * 200

    return jsonify({"prima": prima})

app.run(port=5000)
