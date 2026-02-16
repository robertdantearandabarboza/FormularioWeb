<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro Empresarial</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: 'Segoe UI', Arial, sans-serif;
}

body{
    height:100vh;
    background: linear-gradient(135deg,#0b1e33,#162f4d);
    display:flex;
    justify-content:center;
    align-items:center;
}

.container{
    background:#ffffff;
    width:400px;
    padding:40px 35px;
    border-radius:10px;
    box-shadow:0 15px 35px rgba(0,0,0,0.3);
}

h2{
    text-align:center;
    margin-bottom:30px;
    color:#0b1e33;
    font-weight:600;
}

.input-group{
    margin-bottom:20px;
}

label{
    display:block;
    margin-bottom:6px;
    font-size:14px;
    color:#334155;
}

input{
    width:100%;
    padding:12px;
    border:1px solid #cbd5e1;
    border-radius:6px;
    font-size:14px;
    outline:none;
    transition:0.2s;
}

input:focus{
    border-color:#0b3d91;
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:6px;
    font-weight:600;
    font-size:14px;
    cursor:pointer;
    transition:0.3s;
}

.btn-primary{
    background:#0b3d91;
    color:white;
}

.btn-primary:hover{
    background:#082c6c;
}

.btn-secondary{
    background:#e2e8f0;
    color:#0b1e33;
    margin-top:10px;
}

.btn-secondary:hover{
    background:#cbd5e1;
}

.hidden{
    display:none;
}

.password-wrapper{
    position:relative;
}

.toggle-password{
    position:absolute;
    right:12px;
    top:38px;
    font-size:13px;
    color:#0b3d91;
    cursor:pointer;
}

.fade-in{
    animation:fade 0.4s ease-in-out;
}

@keyframes fade{
    from{opacity:0; transform:translateY(-5px);}
    to{opacity:1; transform:translateY(0);}
}

.footer-text{
    text-align:center;
    margin-top:20px;
    font-size:12px;
    color:#64748b;
}
</style>
</head>

<body>

<div class="container">
    <h2>Crear Cuenta</h2>

    <form action="registro_proceso.php" method="POST">

        <!-- PASO 1: CORREO -->
        <div class="input-group">
            <label>Correo Empresarial</label>
            <input type="email" name="email" id="email" placeholder="usuario@empresa.com" required>
        </div>

        <button type="button" class="btn-primary" onclick="mostrarPasswords()" id="continuarBtn">
            Continuar
        </button>

        <!-- PASO 2: CONTRASEÑAS -->
        <div id="passwordSection" class="hidden">

            <div class="input-group password-wrapper fade-in">
                <label>Contraseña</label>
                <input type="password" name="password" id="password" placeholder="Ingrese su contraseña" required>
                <span class="toggle-password" onclick="togglePassword('password')">Mostrar</span>
            </div>

            <div class="input-group password-wrapper">
                <label>Confirmar Contraseña</label>
                <input type="password" name="confirmar" id="confirmar" placeholder="Repita la contraseña" required>
                <span class="toggle-password" onclick="togglePassword('confirmar')">Mostrar</span>
            </div>

            <button type="submit" class="btn-primary">
                Registrarse
            </button>
        </div>

    </form>

    <form action="login.php" method="get">
        <button type="submit" class="btn-secondary">
            Volver al Login
        </button>
    </form>

    <div class="footer-text">
        Sistema de Seguridad Empresarial
    </div>
</div>

<script>
function mostrarPasswords(){
    var email = document.getElementById("email").value.trim();

    if(email === ""){
        alert("Ingrese su correo empresarial.");
        return;
    }

    document.getElementById("passwordSection").classList.remove("hidden");
    document.getElementById("continuarBtn").style.display = "none";
}

function togglePassword(id){
    var input = document.getElementById(id);
    var toggle = input.nextElementSibling;

    if(input.type === "password"){
        input.type = "text";
        toggle.innerText = "Ocultar";
    } else {
        input.type = "password";
        toggle.innerText = "Mostrar";
    }
}
</script>

</body>
</html>
