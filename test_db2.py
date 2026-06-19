import mysql.connector

print("1. Intentando conectar...")
conn = mysql.connector.connect(
    host='127.0.0.1',
    database='Joyeria_Indalicio',
    user='root',
    password=''
)
print("2. Conexión exitosa!")

cursor = conn.cursor(dictionary=True)
print("3. Ejecutando consulta...")

cursor.execute("""
    SELECT tipo_joya, porcentaje_oro, porcentaje_plata, porcentaje_cobre,
           peso_gramos, tipo_piedra, quilates_piedra, 
           precio_piedra_por_quilate_bs, nivel_complejidad, 
           horas_mano_obra, precio_venta_real_bs
    FROM dataset_entrenamiento
    WHERE precio_venta_real_bs IS NOT NULL AND precio_venta_real_bs > 0
""")

print("4. Consulta ejecutada, obteniendo resultados...")
datos = cursor.fetchall()
print(f"5. Registros obtenidos: {len(datos)}")

for row in datos[:3]:
    print(f"   - {row['tipo_joya']}: {row['precio_venta_real_bs']} Bs")

cursor.close()
conn.close()
print("6. Prueba completada!")