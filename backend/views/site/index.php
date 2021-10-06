<?php

/* @var $this yii\web\View */

$this->title = 'Sistema Alcos Prueba';
?>
<script>
function muestraReloj() {
	var fechaHora = new Date();
	var horas = fechaHora.getHours();
	var minutos = fechaHora.getMinutes();
	var segundos = fechaHora.getSeconds();

	if(horas < 10) { horas = '0' + horas; }
	if(minutos < 10) { minutos = '0' + minutos; }
	if(segundos < 10) { segundos = '0' + segundos; }

	document.getElementById("reloj").innerHTML = horas+':'+minutos+':'+segundos;
  
	var months = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
	var days = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
	var curWeekDay = days[fechaHora.getDay()];
	var curDay = fechaHora.getDate();
	var curMonth = months[fechaHora.getMonth()];
	var curYear = fechaHora.getFullYear();
	var date = curWeekDay+", "+curDay+" "+curMonth+" "+curYear;
	document.getElementById("date").innerHTML = date;

  
}
 
//setTimeout(muestraReloj, 1000);
setInterval(muestraReloj, 1000);


</script>
<div class="site-index">
	<br/>
    <div class="jumbotron text-center">
        <h1>Bienvenidos al Sistema!</h1>
        <p class="lead">Hoy es <span id="date"></span> Hrs: <span id="reloj"></span>.</p>
        <!--<p class="lead">Hoy es <?php //Date("l, d F Y H:i:s") ?>.</p>-->
    </div>
</div>
