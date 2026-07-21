import os
from flask import Flask

app = Flask(__name__)


@app.route("/")
def index():
    return "API Flask funcionando corretamente!"


if __name__ == "__main__":
    # A porta deve vir de uma variável de ambiente em produção.
    port = int(os.environ.get("PORT", 5000))
    app.run(host="0.0.0.0", port=port)
