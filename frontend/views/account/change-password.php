<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\modules\user\models\User */
/* @var $form yii\widgets\ActiveForm */
$this->title = "Cambiar contraseña";
$list=backend\modules\user\models\TypeUser::find()->where('name_tipo_user!="superadmin"')->all();
$listTypeUsers=[];
$listRadioButton=$model->getTipo_user()->getAccessConfig();
//return $listRadioButton[$model->tipoUser->type_access];
foreach($list as $key=>$l){
	//$d=$listRadioButton[$l['type_access']];
	
	$listPermisions=json_decode($l['access_default'], true);
	if($listPermisions){						
		$html='<ul>';
		foreach($listPermisions as $ctl=>$actions){
			$listActionsArray=array_keys($actions);
			$listActions=implode(", ", $listActionsArray);
			$html.='<li><b>'.ucfirst($ctl).' </b>('.$listActions.')';
			/*$html.='<ul>';
			foreach($actions as $act=>$val){
				$html.='<li>'.$act.'</li>';
			}
			$html.='</ul>';*/
			//$html.='<p style="margin-bottom:0px">'.$listActions.'</p>';
			$html.='</li>';
		}
		$html.='</ul>';
		$listTypeUsers[$l['idtp']]=$l['name_tipo_user'].' '.$html;
		//return $html;
	}
	else{
		$listTypeUsers[$l['idtp']]=$l['name_tipo_user'].'<b>Todos los permisos</b>';
	}
		//return ;
}
?>

<div class="user-form row">
	<?php $form = ActiveForm::begin(); ?>
	<div class="col-md-5" style="float: none; margin: auto;">
		<h1><?= $this->title ?></h1>
		<?= $form->field($model, 'username')->textInput(['maxlength' => true, 'disabled'=>true]) ?>
		<?= $form->field($model, 'beforePassword')->passwordInput(['maxlength' => true]) ?>
		<?= $form->field($model, 'contrasena1')->passwordInput(['maxlength' => true, 'placeholder'=>'']) ?>
		<?= $form->field($model, 'contrasena2')->passwordInput(['maxlength' => true, 'placeholder'=>'']) ?>
		<div class="text-right">
	        <?= Html::submitButton(Yii::t('app', 'Guardar'), ['class' => 'btn btn-primary']) ?>
	    </div>
	</div>
	<div class="col-md-12">
	</div>

    <?php ActiveForm::end(); ?>

</div>
