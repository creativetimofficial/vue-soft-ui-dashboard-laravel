#!/usr/bin/env python3

import mysql.connector
import pandas as pd

# Database connection details
DB_HOST = 'teksea.com.br'
DB_PORT = 3306
DB_DATABASE = 'teksea22_TEKMANAGER'
DB_USERNAME = 'teksea22_cesar'
DB_PASSWORD = 'XRRktJQ2ZfKP00DaBU3K'

# Connect to the database
conn = mysql.connector.connect(
    host=DB_HOST,
    port=DB_PORT,
    database=DB_DATABASE,
    user=DB_USERNAME,
    password=DB_PASSWORD
)

# SQL query to fetch data from rastreabilidades with joins
query = """
SELECT
    r.id,
    r.data_geracao,
    u1.name AS responsavel_criacao,
    u2.name AS responsavel_modificacao,
    c.nome,
    c.nome_fantasia,
    c.cnpj_cpf AS cnpj,
    c.representante,
    c.situacao,
    p.produto,
    p.ref_sistema,
    p.ncm,
    r.pv,
    r.op,
    r.of,
    r.codigo_net,
    r.ref_sistema,
    r.obra_alocada,
    r.n_fatura,
    r.data_enviado,
    r.garantia_dias,
    r.expira_garantia,
    r.status_garantia,
    r.condicao_garantia,
    r.created_at,
    r.updated_at
FROM rastreabilidades r
LEFT JOIN users u1 ON r.responsavel_criacao = u1.id
LEFT JOIN users u2 ON r.responsavel_modificacao = u2.id
LEFT JOIN clientes c ON r.cliente_id = c.id
LEFT JOIN produtos p ON r.produto_id = p.id
"""

# Execute the query and fetch data
cursor = conn.cursor()
cursor.execute(query)
rows = cursor.fetchall()
columns = [desc[0] for desc in cursor.description]

# Close the connection
cursor.close()
conn.close()

# Create a DataFrame
df = pd.DataFrame(rows, columns=columns)

# Save to Excel
df.to_excel('rastreabilidades.xlsx', index=False)

print("Data exported to rastreabilidades.xlsx")