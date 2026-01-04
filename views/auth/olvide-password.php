<h1 class="nombre-pagina">Olvide Password</h1>
<p class="descripcion-pagina">Reestablecer tu password escribiendo tu email a continuación</p>

<?php 
    include_once __DIR__.'/../templates/alertas.php';
?>

<form class="formulario" method="POST" action="/olvide">
    <div class="campo">
        <label for="email">Email</label>
        <input type="email" name="email" id="email" placeholder="Tu Email">
    </div>

    <input class="boton" type="submit" value="Enviar Instrucciones">

</form>

<div class="acciones">
    <a href="/">¿ya tienes cuenta? Ingresa</a>
    <a href="/crear-cuenta">Crear nueva cuenta</a>
</div>