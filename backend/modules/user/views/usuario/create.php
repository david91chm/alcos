<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\modules\user\models\User */
/* @var $personbackend\modules\user\models\Personas */

$this->title = Yii::t('app', 'Crear Usuario', [
	'idu' => $model->username?$model->username:$model->persona->first_name,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Users'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->idu, 'url' => ['view', 'id' => $model->idu]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');

$list=backend\modules\user\models\TypeUser::find()->where('name_tipo_user!="superadmin"')->all();
foreach($list as $key=>$l){
	$listTypeUsers[$l['idtp']]=$l['name_tipo_user'];
}

$un = \backend\models\Unidadnegocio::find ()->select('id, unidadnegocio')->all ();
$unOptionList = \yii\helpers\ArrayHelper::map ( $un, "id", "unidadnegocio" );

/*$linsUn = Yii::$app->db->createCommand("")
$unOptionList = [ ];
foreach ( $list as $l ) {
	$selecteList [$l] = [
		'selected' => true
	];
}*/


$this->registerJs('
	$(".itemProdList").change(function(){
		var tpUsr = $("#user-tipo_user").val();
//alert(""+tpUsr);
		if($(this).is(":checked")){
			if(tpUsr==3 || tpUsr==4 || tpUsr==5){
				//alert("c");
				$(".itemProdList").prop("disabled", true);
				$(this).prop("disabled", false);
			}
		}
		else{
			$(".itemProdList").prop("disabled", false);
		}
		var count1 = $("input.itemProdList:checkbox:checked").length;
		//alert(""+count1+" "+tpUsr);
		$("#countCheck").text(count1);
	});
$(".dropdown-menu").click(function(e) {
	e.stopPropagation();
});
    ', yii\web\View::POS_READY,
		'my-button-handler'
		);

?>
<div class="user-update">
    <h1><?= Html::encode($this->title) ?></h1>
    <div class="user-form row">
    <?php $form = ActiveForm::begin(); ?>
	<div class="col-md-5">
		<h3>Datos de Usuario</h3>
		<?= $form->field($model, 'username')->textInput(['maxlength' => true]) ?>
		<?= $form->field($model, 'tipo_user')->dropDownList($listTypeUsers, []) ?>
		<?= $form->field($model, 'status')->dropDownList([1=>'Activado', 0=>'Desactivado', 2=>'En espera'], ['disabled'=>true]) ?>
		<div class="dropdown form-group field-user-unidadnegocio required">
			<input name="productosList" type="hidden">
	<?php
	$btn = '<button class="dropdown-toggle form-control" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
	    <span style="float:left;">Unidades de Negocio (<span id="countCheck">0</span>)</span>
	    <span class="caret" style="float:right; margin-top:8px;"></span>
	  </button>';
	echo $form->field ( $model, 'unidadnegocio', [ 
			'template' => '{label}<br/>' . $btn . '{input}{error}',
			'options' => [ 
				'tag' => null
			]
	] )->checkboxList ( $unOptionList, [ 
			'item' => function ($index, $label, $name, $checked, $value) {
				// return "<label class='checkbox col-md-4' style='font-weight: normal;'><input type='checkbox' {$checked} name='{$name}' value='{$value}'>{$label}</label>";
				$li = '';
				return $li . "<li style='width:430px;'><label class='checkbox' style='font-weight: normal; padding-left: 20px; margin-right: 0px;'><input type='checkbox' {$checked} name='unnegList[{$value}]' value='{$value}' class='itemProdList'> {$label} </label></li>";
			},
			'tag' => 'ul',
			'class' => 'dropdown-menu',
			'aria-labelledby' => 'dropdownMenu1',
			'style' => 'height:280px; overflow-y: auto; padding-left:10px; padding-right:20px;'
	] )?>
</div>
<?= $form->field($model, 'sendMail')->checkbox() ?>
	</div>
	<div class="col-md-7">
		<h3>Datos Personales</h3>
		<?php //if($model->persona->idp){ ?>
		<?= $form->field($person, 'first_name')->textInput(['maxlength' => true]) ?>
		<?= $form->field($person, 'last_name')->textInput(['maxlength' => true]) ?>
		<?= $form->field($person, 'email')->textInput(['maxlength' => true]) ?>
		<?= $form->field($person, 'phone')->textInput(['maxlength' => true]) ?>
		<?= $form->field($person, 'address')->textInput(['maxlength' => true]) ?>
		<?php //} ?>
	</div>
    <div class="form-group col-md-12">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

</div>