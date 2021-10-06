<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @ var $model app\models\LoginForm */

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\Url;

/*$this->title = 'Login';*/
$this->params['breadcrumbs'][] = $this->title;
$listProductos = \yii\helpers\ArrayHelper::map(\backend\models\Producto::find()->all(), 'id', 'nombre');
$this->registerCssFile("@web/css/jquery-ui.css", [
    'depends' => [\yii\bootstrap\BootstrapAsset::className()],
    'media' => 'print',
], 'css-print-theme');
$this->registerJsFile(
	//'@web/../modules/cms/web/extras/ckeditor/ckeditor.js'
    '@web/js/jquery-ui.js',
    ['depends' => [\yii\web\JqueryAsset::className()]]
);
$this->registerJs('
	$("#reportesadversas-fecha_reaccion_ad").datepicker({
		format:"dd/mm/yy",
	});
	$("#reportesadversas-fecha_ini_tr").datepicker({
		format:"dd/mm/yy",
	});
	$("#reportesadversas-fecha_fin_tr").datepicker({
		format:"dd/mm/yy",
	});
    ', yii\web\View::POS_READY,
    'my-button-handler'
);
?>
<link rel="stylesheet" type="text/css" href="<?= yii::$app->request->BaseUrl; ?>/css/jquery-ui.css" />
<style>
.da-slider .triangle {
    border-top: 40px solid #FDB913;
}

.primary-section .triangle {
    border-top: 40px solid #FDB913;
}
p {
    padding: 10px;
    font-weight: 100;
    color: #000000;
    /*text-align: justify;*/
}

.section{
  padding-bottom: 0px;
}
#reporte_adversa input[type="text"], #reporte_adversa textarea, #reporte_adversa select{
	width:85%;
	border-radius:3px;
}
#reporte_adversa .has-error input[type="text"], #reporte_adversa .has-error select, #reporte_adversa .has-error textarea{
	box-shadow:0px 0px 3px #f00;
}
.alert-success {
  color: #468847;
  background-color: #dff0d8;
  border-color: #d6e9c6;
  padding:10px;
  border-radius:15px;
  text-align:center;
  font-weight:bold;
}
</style>
<!--<div class="site-login center">-->
  <div class="section primary-section" id="contact">
  <div class="container">
<div class="row text-center" style=" border-bottom: 1px solid #ddd; margin-bottom:20px;">
<h2>Trabaja con Nosotros</h2>
<p>Únete al equipo ALCOS S.A.</p>
</div>
<a href="<?= Url::to(['/site/unete']) ?>"><span class="glyphicon glyphicon-menu-left"></span> Volver a convocatorias</a>
<div class="row" style="padding-bottom:50px;">
<div class="col-md-3">

</div>
<div class="col-md-6" style="background: #ddd; padding:30px;">
  <h2 class="text-center"><b>GERENTE REGIONAL LA PAZ</b> </h2>
  <form>
    <div class="row">
      <div class="col-md-6">
        <div class="form-group">
          <label for="nombre">Nombre</label>
          <input type="nombre" class="form-control" id="nombre" placeholder="Nombre">
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-group">
          <label for="apellido">Apellido</label>
          <input type="apellido" class="form-control" id="apellido" placeholder="Apellido">
        </div>
      </div>
    </div>
    <div class="form-group">
      <label for="exampleInputEmail1">Correo electrónico</label>
      <input type="email" class="form-control" id="exampleInputEmail1" placeholder="Correo electrónico">
    </div>
    <div class="form-group">
      <label for="exampleInputEmail1">Comentario</label>
      <br>
      <textarea name="comentario" rows="3" cols="55"></textarea>
    </div>
    <div class="form-group">
      <label for="exampleInputFile">Adjuntar Currículum Vitae</label>
      <input type="file" id="exampleInputFile">
    </div>
  <div class="text-center">
      <button type="submit" class="btn button-sp">Enviar solicitud</button>
  </div>
  </form>
</div>
</div>
</div>
</div>
