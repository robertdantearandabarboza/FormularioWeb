<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Verificación de Seguridad</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', Arial, sans-serif;
}

body{
    height:100vh;
    background: linear-gradient(135deg,#0b1e33,#162f4d);
    display:flex;
    justify-content:center;
    align-items:center;
}

.container{
    background:white;
    width:400px;
    padding:40px;
    border-radius:10px;
    box-shadow:0 15px 35px rgba(0,0,0,0.3);
    text-align:center;
}

h2{
    color:#0b1e33;
    margin-bottom:15px;
}

p{
    color:#475569;
    font-size:14px;
    margin-bottom:25px;
}

input{
    width:100%;
    padding:12px;
    border:1px solid #cbd5e1;
    border-radius:6px;
    font-size:18px;
    text-align:center;
    letter-spacing:5px;
    margin-bottom:20px;
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:6px;
    background:#0b3d91;
    color:white;
    font-weight:600;
    cursor:pointer;
}

button:hover{
    background:#082c6c;
}

.timer{
    margin-top:15px;
    font-size:13px;
    color:#64748b;
}
</style>
</head>
<body>

<div class="container">
    <h2>Verificación de Seguridad</h2>
    <p>Ingrese el código enviado a su correo empresarial</p>

    <form action="verificar_proceso.php" method="POST">
        <input type="text" name="codigo" maxlength="6" placeholder="000000" required>
        <button type="submit">Verificar</button>
    </form>

    <div class="timer">
        El código expira en <span id="countdown">60</span> segundos
    </div>
</div>

<script>
var tiempo = 60;
var contador = document.getElementById("countdown");

var intervalo = setInterval(function(){
    tiempo--;
    contador.innerText = tiempo;

    if(tiempo <= 0){
        clearInterval(intervalo);
        contador.innerText = "Expirado";
    }
},1000);
</script>

</body>
</html>
