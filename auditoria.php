<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Auditoría - Sistema Empresarial</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', Arial, sans-serif;
}

body{
    background:#eef2f7;
    padding:40px;
}

.container{
    background:white;
    padding:30px;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
}

h2{
    margin-bottom:20px;
    color:#0b1e33;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

table thead{
    background:#0b1e33;
    color:white;
}

table th, table td{
    padding:14px;
    text-align:center;
}

table tbody tr{
    border-bottom:1px solid #ddd;
}

table tbody tr:hover{
    background:#f4f6f9;
}

.estado-activo{
    color:green;
    font-weight:600;
}

.estado-bloqueado{
    color:red;
    font-weight:600;
}

.btn-desbloquear{
    padding:6px 12px;
    background:#0b3d91;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
    transition:0.3s;
}

.btn-desbloquear:hover{
    background:#082c6c;
}

.volver{
    display:inline-block;
    margin-top:20px;
    text-decoration:none;
    color:#0b1e33;
    font-weight:600;
}
</style>
</head>

<body>

<div class="container">
    <h2>Registro de Intentos de Acceso</h2>

    <table>
        <thead>
            <tr>
                <th>Correo</th>
                <th>Intentos</th>
                <th>Estado</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>

            <!-- EJEMPLO VISUAL -->
            <tr>
                <td>usuario1@empresa.com</td>
                <td>1</td>
                <td class="estado-activo">Activo</td>
                <td>-</td>
            </tr>

            <tr>
                <td>usuario2@empresa.com</td>
                <td>3</td>
                <td class="estado-bloqueado">Bloqueado</td>
                <td>
                    <button class="btn-desbloquear">Desbloquear</button>
                </td>
            </tr>

        </tbody>
    </table>

    <a href="dashboard.php" class="volver">← Volver al Dashboard</a>

</div>

</body>
</html>
