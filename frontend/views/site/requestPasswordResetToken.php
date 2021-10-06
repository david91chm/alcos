<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \frontend\models\PasswordResetRequestForm */

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Request password reset';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="section primary-section">
<div class="container">
  <div class="site-request-password-reset">


      <div class="row text-center" style="padding-top:20px;">

        <div class="col-md-2">

        </div>
        <div class="col-md-8">

          <img src="<?= yii::$app->request->BaseUrl; ?>/images/1.png" alt="" style="width:360px;">
          <h2>CAMBIO DE CONTRASEÑA</h2>
          <div class="row" style="background: #ddd; padding: 20px; margin:20px;">
            <div class="col-md-2">

            </div>
            <div class="col-md-8">
              <p style="color: #fdb913; font-size: 16px;"><b>Por favor ingrese su correo electrónico, se le enviará un enlace para reestablecer su contraseña.</b> </p>
              <?php $form = ActiveForm::begin(['id' => 'request-password-reset-form']); ?>
                  <?= $form->field($model, 'email')->textInput(['autofocus' => true,'placeholder'=>'correo_electonico@ejemplo.com', 'style' => 'padding:20px;'])->label(false) ?>

                  <div class="form-group">
                      <?= Html::submitButton('Enviar enlace', ['class' => 'button button-sp']) ?>
                  </div>

              <?php ActiveForm::end(); ?>
            </div>
          </div>
        </div>

      </div>
  </div>
</div>
</div>
