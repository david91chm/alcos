<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;


$list=backend\modules\user\models\TypeUser::find()->where('name_tipo_user!="superadmin"')->orderBy(["idtp"=>SORT_DESC])->all();
$listTypeUsers=[];
$listRadioButton=$model->getTipo_user()->getAccessConfig();
//return $listRadioButton[$model->tipoUser->type_access];
/* @var $this yii\web\View */
/* @var $model backend\modules\user\models\User */

$this->title = 'Activar Usuario';
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Users'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->idu, 'url' => ['view', 'id' => $model->idu]];

//return $listRadioButton[$model->tipoUser->type_access];
?>
<div class="user-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="user-form row">

    <?php $form = ActiveForm::begin(['id'=>'from_activate']); ?>
	<div class="col-md-12">
		<?php
		print $form->field($model, 'password_reset_token')->hiddenInput()->label(false);;
		if($model->persona_id){
			print '<p><b>Nombres:</b> '.$model->persona->first_name.'</p>';
		}
		?>
		<p><b>Código Cliente:</b> <?= $model->otros ?></p>
	</div>


    <?php ActiveForm::end(); ?>

</div>

</div>