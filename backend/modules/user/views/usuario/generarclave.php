<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\widgets\Pjax;
use yii\widgets\ActiveForm;
/* @var $this yii\web\View */
/* @var $searchModel backend\modules\user\models\UsuarioSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/*$this->registerJsFile(Yii::$app->request->BaseUrl."/js/jquery-ui.js",['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerCssFile(Yii::$app->request->BaseUrl."/css/jquery-ui.css");*/
/*$this->registerJs('
	var delete_group={};
	
    ', yii\web\View::POS_READY,
    'my-button-handler'
);*/
?>
<div style="display: none">
    <?= yii\jui\DatePicker::widget(); ?>
</div>
<?php
$openFile="";
if (Yii::$app->session->hasFlash('filePdf'))
	$openFile = ' //var _window = window.open("'.Yii::$app->request->baseUrl."/".Yii::$app->session->getFlash('filePdf').'", "_blank");
var link = document.createElement("a");
link.href = "'.Yii::$app->request->baseUrl."/".Yii::$app->session->getFlash('filePdf').'";
link.download = "Activacion-Usuarios.pdf";
link.dispatchEvent(new MouseEvent("click"));
';
$this->registerJs(	
$openFile.'
var keyAllIds=[];
var keyIds=[];
	$(document).on("pjax:success", function() {
		keyIds.forEach(myFunction);			
		function myFunction(value) {
			if(keyAllIds.indexOf(value)<0){
				keyAllIds.push(value);
			}
		}
		keyIds = [];
    	console.log(keyIds);
		console.log(keyAllIds);

		keyAllIds.forEach(setChecks);			
		function setChecks(value) {
			$("#tableGrid table tbody tr td input[value=\'"+value+"\']").prop("checked", true);
		}
	});
	$(document).on("change", ".select-on-check-all", function(){
		var keys = $("#tableGrid").yiiGridView("getSelectedRows")+"";
		if(keys.length>0){
			keyIds = keys.split(",");
			$("#btn_active").prop("disabled", false);
		}
		else if(keyAllIds.length>0)
			$("#btn_active").prop("disabled", false);
		else
			$("#btn_active").prop("disabled", true);
	});
	$(document).on("click", "#btn_active", function(){
		var text1 = "";
		if(keyAllIds.length>0)
			text1 = keyAllIds.toString();
		else
			text1 = $("#tableGrid").yiiGridView("getSelectedRows")+"";
		$("#dataKeys").val(text1);
		
		$("#from_activate").submit();
		//window.location.href = "'.Url::to(["index"]).'";
	});

	'
    );
$this->title = Yii::t('app', 'Imprimir claves de activación');
$this->params['breadcrumbs'][] = $this->title;
/*if(isset(Yii::$app->session["password"])){
	print Yii::$app->session["password"];
	Yii::$app->session["password"]=null;
}*/
$keyPassword="D6B7C4";
$keyPassword="2132003";
$salt = substr(base64_encode(openssl_random_pseudo_bytes('30')), 0, 22);
$salt = strtr($salt, array('+' => '.'));  
$hash = crypt($keyPassword, '$2y$10$' .$salt);
//$user=\backend\modules\user\models\User::findOne(['password' => $hash]);
//print $salt."<br/>".$hash."<br/>";
//print_r($user);*/
?>
<div class="row">
	<div class="col-md-9">
		<h1><?= Html::encode($this->title) ?> (Por primera vez)</h1>
	</div>
	<div class="col-md-3" style="text-align: right;">
		<br/>
		<div>
			<?php $form = ActiveForm::begin(['id'=>'from_activate', 'action'=>['activate'], 'options'=>['style'=>'display: inline-block;']]); ?>
			<input id="dataKeys" type="hidden" name="dataKeys">
    		<?php ActiveForm::end(); ?>
    		<?= Html::submitButton('Activar', ['class' => 'btn btn-success', 'id'=>'btn_active', 'disabled'=>true]) ?>
            <?= Html::a(Yii::t('app', 'Atrás'), ['index'], ['class' => 'btn btn-danger']) ?>
        </div>
	</div>
</div>
<div class="user-index model_list">
    <?php Pjax::begin(['id'=>'grid_view1']); ?>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
    	"id" => "tableGrid",
		'tableOptions'=>[
			'class'=>'table table-striped'
		],
        //'emptyCell'=>'-',
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
        		[
        				'class' => 'yii\grid\CheckboxColumn',
        				'checkboxOptions' => function ($model, $key, $index, $column) {
        					//return ['data-id' => $model->idu];
        				}
        				// you may configure additional properties here
        		],

            //'idu',
        		[
        		'attribute'=>'username',
        		'value'=>function($model){
        		//$icon = $model->otros?'<span class="btn-primary badge" title="Código SAI: '.$model->otros.'">c</span> ':'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
        		if($model->username)
        			return $model->username;
        			else
        				return $model->persona->razon_social;
        		},
        		'filterInputOptions' => [
        			'class'       => 'form-control',
        			'placeholder' => 'Usuario/Nombre'
        		],
        		'format'=>'raw'
	],
	'otros',
            //'password',
            //'authkey',
            //'accesstoken','',
            [
				'attribute'=>'tipo_user',
				'value'=>function($model){
					return $model->tipoUser->name_tipo_user;
				},
				'filter'=>yii\helpers\ArrayHelper::map(\backend\modules\user\models\TypeUser::find()->all(), 'idtp', 'name_tipo_user'),
			],
			[
				'attribute'=>'status',
				'value'=>function($model){
					$html="";
					if($model->status==1)
						$html='<i class="fa fa-check-circle" style="color:green;"></i> Activado';
					elseif($model->status==0)
						$html = '<i class="fa fa-times-circle" style="color:red;" title="Desactivado"></i> Inactivo';
					elseif($model->status==2)
						$html='<i class="fa fa-circle" style="color:#ccc;"></i> En espera';
					return $html;
				},
				'filter'=>[0=>'Desactivado', 2=>'En espera'],
				'format'=>'raw',
			],
			[
					'attribute' => 'unidadnegocio',
					'value'=>function($model){
					$listUn = $model->getUnidadNeg($model->idu);
					if(count($listUn)>0){
						$listUnp = array_column($listUn, "unidadnegocio");
						$t1 = $listUnp[0];
						unset($listUnp[0]);
						$t2 = implode("<br/>", $listUnp);
						if($t2){
							$html = '
							<div class="dropdown">
							  <p id="dLabel" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
							    '.$t1.'
							    <span class="caret"></span>
							  </p>
							  <div class="dropdown-menu" aria-labelledby="dLabel" style="padding: 5px 6px; width: 200px;">
							    '.$t2.'
							  </div>
							</div>
							';
							return $html;
						}
						return $t1;
					}
					return "-";
					},
					'filter'=>$unOptionList,
					'contentOptions' => ['style' => 'width:180px; white-space: normal;'],
					'format'=>'raw'
			],
            //'persona_id',
            //'otros:ntext',
        ],
    ]); ?>
    <?php Pjax::end(); ?>
</div>
<div id="window_activate" style="display:none;"></div>
<div id="window_modal" style="position:fixed; left:0; top:0; background-color:rgba(0,0,0,.5); width:100%; height:100%;z-index:2000; display:none;">
<br><br><br><br>
<div style="background-color:#fff; border-radius:20px; border:3px solid rgba(0,0,0,.8); width:60%; height:auto; padding: 15px; margin:auto;float:none;">
<br/><br/> 
<h3 align="center">Importando datos...</h3>
<br/><br/>
</div>
</div>