<?php
session_start();

/* TEMPORAL PARA PRUEBA */
if(!isset($_SESSION['usuario'])){
    $_SESSION['usuario'] = "Prueba de Usuario";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Dashboard Empresarial</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', Arial, sans-serif;
}

body{
    display:flex;
    height:100vh;
    background:#f4f7fa;
}

/* SIDEBAR */
.sidebar{
    width:240px;
    background:#0a1f33;
    color:white;
    padding:25px;
    display:flex;
    flex-direction:column;
}

.sidebar h2{
    margin-bottom:40px;
    font-weight:600;
}

.sidebar button{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:none;
    background:#132f4c;
    color:white;
    cursor:pointer;
    border-radius:6px;
    transition:0.3s;
}

.sidebar button:hover{
    background:#1b446e;
}

.logout{
    margin-top:auto;
}

.logout button{
    width:100%;
    padding:12px;
    background:#8b1e1e;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
    transition:0.3s;
}

.logout button:hover{
    background:#6e1414;
}

/* MAIN */
.main{
    flex:1;
    padding:40px;
}

/* BIENVENIDO */
.bienvenida{
    font-size:28px;
    font-weight:600;
    color:#0a1f33;
}

/* CARD */
.card{
    background:white;
    padding:30px;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
    margin-top:20px;
}

/* INPUT */
.input-admin{
    width:100%;
    padding:12px;
    margin:15px 0;
    border:1px solid #ccc;
    border-radius:6px;
}

/* TABLA */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

table thead{
    background:#0a1f33;
    color:white;
}

table th, table td{
    padding:14px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

table tbody tr:hover{
    background:#f1f5f9;
}

.estado-activo{
    color:green;
    font-weight:600;
}

.estado-bloqueado{
    color:red;
    font-weight:600;
}
</style>
</head>

<body>

<div class="sidebar">
    <h2>EMPRESA</h2>

    <button onclick="mostrarInicio()">Inicio</button>
    <button onclick="mostrarAuditoria()">Auditoría</button>

    <div class="logout">
        <form action="logout.php" method="POST">
            <button type="submit">Cerrar Sesión</button>
        </form>
    </div>
</div>

<div class="main">

    <!-- INICIO -->
    <div id="inicio">
        <div class="bienvenida">
            BIENVENIDO A LA EMPRESA
        </div>
    </div>

    <!-- AUDITORIA -->
    <div id="auditoria" style="display:none;">

        <!-- VERIFICACION ADMIN -->
        <div class="card" id="verificacionAdmin">
            <h3>Acceso Restringido</h3>
            <p>Ingrese la contraseña del administrador.</p>

            <input type="password" id="claveAdmin" class="input-admin" placeholder="Contraseña administrador">

            <button onclick="verificarAdmin()" 
            style="padding:10px 20px; background:#0a1f33; color:white; border:none; border-radius:6px;">
            Ingresar
            </button>

            <p id="errorAdmin" style="color:red; margin-top:10px;"></p>
        </div>

        <!-- TABLA -->
        <div class="card" id="tablaAuditoria" style="display:none;">
            <h3>Registro de Intentos de Acceso</h3>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Correo</th>
                        <th>Intentos</th>
                        <th>Estado</th>
                        <th>Último Intento</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <td>empleado@empresa.com</td>
                        <td>1</td>
                        <td class="estado-activo">Activo</td>
                        <td>16/02/2026 09:40</td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>cliente@empresa.com</td>
                        <td>3</td>
                        <td class="estado-bloqueado">Bloqueado</td>
                        <td>16/02/2026 10:05</td>
                    </tr>
                </tbody>
            </table>

        </div>

    </div>

</div>

<script>
function mostrarInicio(){
    document.getElementById("inicio").style.display="block";
    document.getElementById("auditoria").style.display="none";
}

function mostrarAuditoria(){
    document.getElementById("inicio").style.display="none";
    document.getElementById("auditoria").style.display="block";
}

/* TEMPORAL: CUALQUIER CLAVE ENTRA */
function verificarAdmin(){
    let clave = document.getElementById("claveAdmin").value;

    if(clave.trim() !== ""){
        document.getElementById("verificacionAdmin").style.display="none";
        document.getElementById("tablaAuditoria").style.display="block";
    } else {
        document.getElementById("errorAdmin").innerText="Debe ingresar una contraseña.";
    }
}
</script>

</body>
</html>

