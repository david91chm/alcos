<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
/* @var $this yii\web\View */
/* @var $model backend\modules\user\models\TypeUser */
/* @var $form yii\widgets\ActiveForm */
//print_r($listPermisions);
$this->registerJs('
	$(".controllers").change(function(){
		//$("#dmc_save_acs").removeAttr("disabled");
		var checkcount = $(this).parent().find("ul li input[type=\'checkbox\']:checked").length;
		//alert(checkcount);
		if(checkcount==0){
			$(this).parent().find(".ul-actions > li > input:checkbox").prop("checked", true);
		}
		else if($(this).is(":checked") && checkcount==0){
			$(this).parent().find(".ul-actions > li > input:checkbox").prop("checked", true);
			//$(this).parent().find("input:checkbox").prop("checked", true);
		}
		else if($(this).is(":checked") && checkcount>0){
			$(this).parent().find(".ul-actions > li > input:checkbox").prop("checked", true);
			//$(this).parent().find("input:checkbox").prop("checked", true);
		}
		else{
			$(this).parent().find("input:checkbox").prop("checked", false);
		}
	});

	$(".ul-actions li input:checkbox").change(function(){
		//$("#dmc_save_acs").removeAttr("disabled");
		var checkcount = $(this).parent().parent().find("li input:checkbox:checked").length;
		//alert(checkcount);
		if(checkcount == 0){
			$(this).parents(".ul-controller").find("li > input:checkbox").prop("checked", false);
		}
		else{
			//alert($(this).parents(".ul-controller").html());
			$(this).parent().parent().parent().find(">input:checkbox").prop("checked", true);
		}
	});
    $("#dmc_save_acs").click(function(){
		var listAcs={};
		$(".access_row").each(function(ind, elm){
			//listAcs[ind];
			if($(elm).is(":checked"))
				listAcs.push($(this).val());
		});
		//console.log(listAcs);
	});

    $(".access_cat").click(function(){
		$("#dmc_save_acs").removeAttr("disabled");
		if($(this).is(":checked")){
			$(this).parent().parent().parent().find(">input:checkbox").prop("checked", true);
		}
		else{
			var alls=0;
			$(this).parent().siblings().each(function(ind, elm) {
				//alert("El checkbox con valor " + $(this).find("input:checked") + " está seleccionado");
				if($(elm).find("input:checkbox").is(":checked"))
					alls=alls+1;
			});
			//alert(alls);
			if(alls==0)
				$(this).parent().parent().parent().find("input:checkbox").prop("checked", false);
		}
		//console.log(listAcs);
	});
    ', yii\web\View::POS_READY,
    'my-button-handler'
);
$listCheck=isset($addList)?$addList:[];
$listCheck=$listCheck?$listCheck:$permisionListRequired;
?>

<div class="type-user-form row">
	<br/>
	<?php $form = ActiveForm::begin(['id'=>'form_typeuser']); ?>
	<div class="col-md-3">
		<div class="panel panel-primary">
			<div class="panel-heading"><h3 style="margin:0;">Datos del Usuario</h3></div>
			<div class="panel-body" style="padding: 10px;">
				<?= $form->field($model, 'name_tipo_user')->textInput(['maxlength' => true]) ?>

				<?= $form->field($model, 'description')->textarea(['rows' => 1, 'style'=>'resize: vertical; min-height:50px; max-height:100px;']) ?>

			</div>
		</div>
	</div>
	<div class="col-md-9">
	<div class="row">
    <?php foreach($modules as $key=>$mod){
    $controllers=$proceso->getSublist($mod["id"]);
    ?>
		<div class="col-md-6">
		<div class="panel panel-primary">
			<div class="panel-heading">
				<h3 style="margin-top:5px;"><!--<input type="checkbox" id="admin_all">--> <?= $mod["descripcion"]?></h3>
			</div>
			<div class="panel-body" style="padding: 10px;">
				

			<ul style="list-style:none; margin-left:-40px;" class="ul-controller">
			<?php foreach($controllers as $k=>$ctr){
                $actions=$proceso->getSublist($ctr->id);
                ?>
				<li><input type="checkbox" name="" class="controllers" id="dj_<?= $ctr->id ?>" <?= in_array($ctr->id, $listCheck)?'checked':''; ?> value="<?= $ctr->id ?>"/> <label for="dj_<?= $ctr->id ?>"><?= $ctr->descripcion?$ctr->descripcion:$ctr->controller."/".$ctr->action ?> </label>
					<i class="fa fa-plus-circle" style="float: right;" data-toggle="collapse" href="#collp_<?= $ctr->id ?>" aria-expanded="false" aria-controls="collp_<?= $ctr->id ?>"></i>
                    <ul id="collp_<?= $ctr->id ?>" class="ul-actions collapse" style="list-style:none;">
                        <?php foreach($actions as $k=>$act){ ?>
                        <li>
                            <input type="checkbox" name="permision[<?= $act->id ?>]" id="dj_<?= $act->id ?>" <?= in_array($act->id, $listCheck)?'checked':''; ?> <?= in_array($act->id, $permisionListRequired)?'disabled':''; ?> value="<?= $act->id ?>"/> <label for="dj_<?= $act->id ?>"><?= $act->descripcion?$act->descripcion:$act->route ?> </label>
                        </li>
                        <?php } ?>
                    </ul>
                </li>
			<?php } ?>
			</ul>
			</div>
		</div>
		</div>
    <?php } ?>
	</div>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    
	<p>
        <?= Html::a('Actualizar procesos',['procesos/create'], ['class' => 'btn btn-success']) ?>
	</p>
	</div>
<?php ActiveForm::end(); ?>

</div>