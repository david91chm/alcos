<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use backend\modules\user\models\Typeuser;

/* @var $this yii\web\View */
/* @var $model backend\models\Unidadnegocio */
/* @var $form yii\widgets\ActiveForm */
$ah = new \yii\helpers\ArrayHelper();
$profiles = Typeuser::find()->all();
$listProfile = $ah->map($profiles, 'idtp', 'name_tipo_user');
unset($listProfile[1]);
//unset($listProfile[2]);
unset($listProfile[3]);
unset($listProfile[4]);
unset($listProfile[5]);
?>

<div class="unidadnegocio-form">

    <?php $form = ActiveForm::begin(['id' => 'unidadnegocio-form']); ?>

	<?= $form->field($model, 'codigo')->dropDownList($listProfile, ['prompt' => 'Tipo perfil'])->label('Perfil de Usuario') ?>

	<?= $form->field($model, 'unidadnegocio')->dropDownList(['disabled' => true])->label('Buscar') ?>

    <div class="form-group" style='display:none'>
    <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

<?php ActiveForm::end(); ?>

</div>
