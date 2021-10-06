<?php

/* @var $this yii\web\View */
/* @var $name string */
/* @var $message string */
/* @var $exception Exception */

use yii\helpers\Html;
$this->registerJs("
	", yii\web\View::POS_READY,
		'my-button-handler'
		);
$this->title = $name;
?>
<div class="site-error">

<div class="container">
  <div class="row text-center" style=" border-bottom: 1px solid #ddd; margin-bottom:20px;">
  <h2>Página no encontrada</h2>
  </div>
  <div class="row">
    <div class="col-md-6">
        <img src="/images/error.jpg" alt="" class="img-responsive">
    </div>
    <div class="col-md-5 text-center" style="padding-top:20px;">
      <h3>La página solicitada puede no estar disponible o pudo haber cambiado de dirección (URL). </h3>
      <h3>No te preocupes, vuelve a la página principal haciendo clic en el siguiente botón.</h3>
<div style="padding:20px;">
    <a href="http://grupoalcos.com/page/index" class="btn button-sp">IR A GRUPO ALCOS S.A.</a>
</div>

    </div>
  </div>

  <!--  <div class="alert alert-danger text-center">
        <?= nl2br(Html::encode($message)) ?>
    </div>-->

<!--    <p>
        The above error occurred while the Web server was processing your request.
    </p>
    <p>
        Please contact us if you think this is a server error. Thank you.
    </p>-->
</div>

</div>
