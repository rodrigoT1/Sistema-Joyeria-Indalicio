import mysql.connector
import numpy as np
from sklearn.ensemble import RandomForestRegressor
from sklearn.preprocessing import LabelEncoder, StandardScaler

DB_CONFIG = {
    'host': '127.0.0.1',
    'database': 'Joyeria_Indalicio',
    'user': 'root',
    'password': ''
}

print("1. Conectando a BD...")
conn = mysql.connector.connect(**DB_CONFIG)
cursor = conn.cursor(dictionary=True)

print("2. Ejecutando consulta...")
cursor.execute("""
    SELECT tipo_joya, porcentaje_oro, porcentaje_plata, porcentaje_cobre,
           peso_gramos, tipo_piedra, quilates_piedra, 
           precio_piedra_por_quilate_bs, nivel_complejidad, 
           horas_mano_obra, precio_venta_real_bs
    FROM dataset_entrenamiento
    WHERE precio_venta_real_bs IS NOT NULL AND precio_venta_real_bs > 0
""")

datos = cursor.fetchall()
cursor.close()
conn.close()

print(f"3. Registros obtenidos: {len(datos)}")

if len(datos) == 0:
    print("❌ No hay datos en la tabla!")
    exit()

# Mostrar primeros registros
for i, d in enumerate(datos[:3]):
    print(f"   Registro {i+1}: {d['tipo_joya']} - {d['precio_venta_real_bs']} Bs")

print("4. Codificando variables...")
le_tipo_joya = LabelEncoder()
le_tipo_piedra = LabelEncoder()

tipos_joya = [d['tipo_joya'] for d in datos]
tipos_piedra = [d['tipo_piedra'] for d in datos]

tipos_joya_enc = le_tipo_joya.fit_transform(tipos_joya)
tipos_piedra_enc = le_tipo_piedra.fit_transform(tipos_piedra)

print("5. Construyendo matriz X...")
X = []
y = []

for i, d in enumerate(datos):
    X.append([
        tipos_joya_enc[i],
        float(d['porcentaje_oro']),
        float(d['porcentaje_plata']),
        float(d['porcentaje_cobre']),
        float(d['peso_gramos']),
        tipos_piedra_enc[i],
        float(d['quilates_piedra']),
        float(d['precio_piedra_por_quilate_bs']),
        int(d['nivel_complejidad']),
        float(d['horas_mano_obra'])
    ])
    y.append(float(d['precio_venta_real_bs']))

X = np.array(X)
y = np.array(y)

print(f"   X shape: {X.shape}")
print(f"   y shape: {y.shape}")

print("6. Escalando datos...")
scaler = StandardScaler()
numeric_cols = [1, 2, 3, 4, 6, 7, 9]
X[:, numeric_cols] = scaler.fit_transform(X[:, numeric_cols])

print("7. Entrenando Random Forest...")
modelo = RandomForestRegressor(
    n_estimators=100,
    max_depth=10,
    random_state=42
)
modelo.fit(X, y)

print("✅ Entrenamiento exitoso!")

# Guardar modelo
import joblib
joblib.dump(modelo, 'modelo_rf.pkl')
joblib.dump(scaler, 'scaler.pkl')
joblib.dump(le_tipo_joya, 'le_tipo_joya.pkl')
joblib.dump(le_tipo_piedra, 'le_tipo_piedra.pkl')

print("✅ Modelo guardado!")