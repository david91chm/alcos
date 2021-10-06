<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\modules\user\models\User */

$this->title = Yii::t('app', 'Modificar Usuario: {idu}', [
    'idu' => $model->username?$model->username:$model->persona->first_name,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Users'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->idu, 'url' => ['view', 'id' => $model->idu]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');

//$listInUN
//$list=backend\modules\user\models\TypeUser::find()->where('name_tipo_user!="superadmin"')->all();
$list=backend\modules\user\models\TypeUser::find()->where('name_tipo_user!="superadmin"')->all();
foreach($list as $key=>$l){
	$listTypeUsers[$l['idtp']]=$l['name_tipo_user'];
}

$userFront = [3, 4, 5];
$profileCheck = false;
if(in_array($model->tipo_user, $userFront))
	$profileCheck = true;

$un = \backend\models\Unidadnegocio::find ()->select('id, unidadnegocio')->all ();
$unOptionList = \yii\helpers\ArrayHelper::map ( $un, "id", "unidadnegocio" );

$disAct = $model;
/*
foreach ( $unOptionList as $l ) {
	$listInUN [$l] = [ 'selected' => true ];
}*/
//print_r($listInUN);
$this->registerJs('
	$(".itemProdList").change(function(){
		var count1 = $("input.itemProdList:checkbox:checked").length;
		//alert(""+count1);
		$("#countCheck").text(count1);
	});
$(".dropdown-menu").click(function(e) {
	e.stopPropagation();
});
    ', yii\web\View::POS_READY,
    'my-button-handler'
);
//print_r($listInUNeg);
$checkUn = false;
foreach ($listInUNeg as $un1) {
	if($un1["sendMail"]==1)
		$model->sendMail = 1;
}
print $checkUn;
?>
<div class="user-update">
    <h1><?= Html::encode($this->title) ?></h1>
    <div class="user-form row">
    <?php $form = ActiveForm::begin(); ?>
	<div class="col-md-5">
		<h3>Datos de Usuario</h3>
		<?= $form->field($model, 'username')->textInput(['maxlength' => true, 'disabled'=>$model->isNewRecord?false:true]) ?>
		<?= $form->field($model, 'tipo_user')->dropDownList($listTypeUsers, ['disabled' => $profileCheck]) ?>
		<?php //$form->field($model, 'status')->dropDownList([1=>'Activado', 0=>'Desactivado', 2=>'En espera'], ['options'=>[] ] );
		$status = [1=>'Activado', 0=>'Desactivado', 2=>'En espera'];
		$options = [];
		if ($model->status==1) {
			$options = ['options'=>[2 => [ 'disabled'=>true ] ] ];
		}
		if ($model->status==0 && $model->password) {
			$options = ['options'=>[2 => [ 'disabled'=>true ] ] ];
		}
		if ($model->status==0 && $model->password=="") {
			$options = ['options'=>[1 => [ 'disabled'=>true ], 2 => [ 'disabled'=>true ] ] ];
		}
		if ($model->status==2) {
			$options = ['options'=>[1 => [ 'disabled'=>true ] ] ];
		}
		//print "+++++++++++";
		?>
		<?= $form->field($model, 'status')->dropDownList([1=>'Activado', 0=>'Desactivado', 2=>'En espera'], $options ) ?>
		<div class="dropdown">
			<input name="productosList" type="hidden">
	<?php
	$btn = '<button class="dropdown-toggle form-control" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
	    <span style="float:left;">Unidades de Negocio (<span id="countCheck">'.count($listInUN).'</span>) Seleccionados</span>
	    <span class="caret" style="float:right; margin-top:8px;"></span>
	  </button>';
	echo $form->field ( $model, 'unidadnegocio', [ 
			'template' => '{label}<br/>' . $btn . '{input}{error}',
			'options' => [ 
					'tag' => null
			]
	] )->checkboxList ( $unOptionList, [ 
			'item' => function ($index, $label, $name, $checked, $value) use ($listInUN, $profileCheck) {
				//print $value."-";
				$checked = in_array($value, $listInUN)?'checked':'';
				$disabled = $profileCheck === true? 'disabled':'';
				// return "<label class='checkbox col-md-4' style='font-weight: normal;'><input type='checkbox' {$checked} name='{$name}' value='{$value}'>{$label}</label>";
				return "<li style='width:430px;'><label class='checkbox' style='font-weight: normal; padding-left: 20px; margin-right: 0px;'><input type='checkbox' {$checked} name='unnegList[{$value}]' value='{$value}' {$disabled} class='unnegList'> {$label} </label></li>";
			},
			'tag' => 'ul',
			'class' => 'dropdown-menu',
			'aria-labelledby' => 'dropdownMenu1',
			'style' => 'height:280px; overflow-y: auto; padding-left:10px; padding-right:20px;'
	] )?>
	
</div>
<?php if(!in_array($model->tipo_user, $userFront)){ echo $form->field($model, 'sendMail')->checkbox(); } ?>
	<p class="alert alert-warning"><input type="checkbox" name="resetDataAccess" id="resetDataAccess"> <label for="resetDataAccess">Resetear datos de acceso</label></p>
	</div>
	<div class="col-md-7">
		<h3>Datos Personales</h3>
		<?php //if($model->persona->idp){ ?>
		<?= $form->field($persona, 'first_name')->textInput(['maxlength' => true]) ?>
		<?= $form->field($persona, 'last_name')->textInput(['maxlength' => true]) ?>
		<?= $form->field($persona, 'email')->textInput(['maxlength' => true]) ?>
		<?= $form->field($persona, 'phone')->textInput(['maxlength' => true]) ?>
		<?= $form->field($persona, 'address')->textInput(['maxlength' => true]) ?>
		
		<?= $form->field($persona, 'razon_social')->textInput(['maxlength' => true]) ?>
		<?= $form->field($persona, 'doc_id')->textInput(['maxlength' => true]) ?>
		<?php //} ?>
	</div>
    <div class="form-group col-md-12">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

</div>