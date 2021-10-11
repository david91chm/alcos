<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $searchModel backend\modules\user\models\UsuarioSearch */
/* @var $model backend\modules\user\models\User */
/* @var $dataProvider yii\data\ActiveDataProvider */
/*$this->registerJsFile(Yii::$app->request->BaseUrl."/js/jquery-ui.js",['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerCssFile(Yii::$app->request->BaseUrl."/css/jquery-ui.css");*/
/*$this->registerJs('
	var delete_group={};
	
    ', yii\web\View::POS_READY,
    'my-button-handler'
);*/
$dt = new \DateTime();
?>
<div style="display: none">
    <?= yii\jui\DatePicker::widget(); ?>
</div>
<?php
$openFile="";
if (Yii::$app->session->hasFlash('filePdf'))
	$openFile = ' //var _window = window.open("'.Yii::$app->request->baseUrl."/".Yii::$app->session->getFlash('filePdf').'", "_blank");
/*var link = document.createElement("a");
link.href = "'.Yii::$app->request->baseUrl."/".Yii::$app->session->getFlash('filePdf').'";
link.download = "Activacion-Usuarios.pdf";
link.dispatchEvent(new MouseEvent("click"));*/
var win = window.open("'.Yii::$app->request->baseUrl."/".Yii::$app->session->getFlash('filePdf').'", "_blank");
  win.focus();
';
$this->registerJs(
		$openFile.'
	//alert();
	$( document ).on("click", "#btn_import", function(e){
		$("#window_modal").dialog({
			//title:"Activar Usuario",
			width:400,
			height:300,
			modal:true,
			open:function(){
				$(".ui-dialog-titlebar").hide();
			}
		});
	});
	
	$( document ).on("click", "#btn_importpersonal", function(e){
		$("#window_modal").dialog({
			//title:"Activar Personal",
			width:400,
			height:300,
			modal:true,
			open:function(){
				$(".ui-dialog-titlebar").hide();
			}
		});
	});
	
    $( document ).on("click", "#btn_importmed", function(e){
            $("#window_modal").dialog({
                //title:"Activar Usuario",
                width:400,
                height:300,
                modal:true,
                open:function(){
                    $(".ui-dialog-titlebar").hide();
                }
            });
        });
	        /*$( document ).on("mouseover", ".glyphicon-info-sign", function(){
$(this).tooltip({
	show: { effect: "blind", duration: 800 }
});
    });*/
	'
    );
$this->title = Yii::t('app', 'Usuarios ');
$this->params['breadcrumbs'][] = $this->title;
/*if(isset(Yii::$app->session["password"])){
	print Yii::$app->session["password"];
	Yii::$app->session["password"]=null;
}*/
//$user=\backend\modules\user\models\User::findOne(['password' => $hash]);
//print $salt."<br/>".$hash."<br/>";
//print_r($user);*/
?>
<div class="row">
	<div class="col-md-5">
		<h1><?= Html::encode($this->title) ?></h1>
	</div>
	<div class="col-md-7" style="text-align: right;">
		<br/>
		<p>
			<?= Html::a(Yii::t('app', 'Activar'), ['generarclave'], ['class' => 'btn btn-primary']) ?>
            <?= Html::a(Yii::t('app', 'Crear'), ['create'], ['class' => 'btn btn-success']) ?>
            <?php //Html::a('Importar usuario desde SAI', ['/site/loadusers'], ['class' => 'btn btn-success']) ?>
            <?= Html::a('Importar Clientes', ['/user/usuario/loadclients'], ['class' => 'btn btn-success', 'id'=>'btn_import']) ?>
            <?= Html::a('Importar Médicos', ['/user/usuario/loadmedicos'], ['class' => 'btn btn-success', 'id'=>'btn_importmed']) ?>
            <?= Html::a('Sincronizar Personal', ['/user/usuario/loadpersonal'], ['class' => 'btn btn-success', 'id'=>'btn_importpersonal']) ?>
        </p>
	</div>
</div>
<div class="user-index model_list">
    <?php Pjax::begin(['id'=>'grid_view1']); ?>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
		'tableOptions'=>[
			'class'=>'table table-striped'
		],
        //'emptyCell'=>'-',
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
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
           /* [
				'attribute'=>'first_name',
                'header'=>'Nombre',
				'value'=>function($model){
					return $model->persona->first_name;
				},
				'filterInputOptions' => [
					'class'       => 'form-control',
					'placeholder' => 'Nombres'
				 ]
			],*/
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
						//$html = '<i class="fa fa-times-circle" style="color:red;" title="Desactivado"></i> <input type="button" value="Activar" class="link_activate" data-url="'.Url::to(['activate', 'id'=>$model->idu]).'">';
					elseif($model->status==2)
						$html='<i class="fa fa-circle" style="color:#ccc;"></i> En espera';
					return $html;
				},
				'filter'=>[1=>'Activado', 0=>'Desactivado', 2=>'En espera'],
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
			[
				'attribute'=>'updated_at',
				'value'=>function($model) use ($dt) {
					$f = $dt->createFromFormat('Y-m-d H:i:s', $model->updated_at);
					return $model->updated_at?$f->format('j/m/Y H:i:s'):'-';
				}
			],
            //'persona_id',
            //'otros:ntext',

            [
				'class' => 'yii\grid\ActionColumn',
				'template'=>'{update} {delete}',
				'buttons'=>[
					'delete'=> function($url, $model, $key) {     // render your custom button
						return $model->tipoUser->name_tipo_user!=='superadmin'?Html::a('<span class="glyphicon glyphicon-trash"></span>', $url, [
							'data' => [
								'confirm' => Yii::t('app', '¿Estás seguro de eliminar?'),
								'method' => 'post',
							],
						]):false;
					},
					'update'=> function($url, $model, $key) {     // render your custom button
						return $model->tipoUser->name_tipo_user!=='superadmin'?Html::a('<span class="glyphicon glyphicon-pencil"></span>', $url, []):false;
					},
					'permissions'=> function($url, $model, $key) {     // render your custom button
						return $model->tipoUser->name_tipo_user!=='superadmin'?Html::a('<span class="glyphicon glyphicon-cog"></span>', $url, []):false;
					},
				]
			],
        ],
    ]); ?>
    <?php Pjax::end(); ?>
</div>
<div id="window_activate" style="display:none;"></div>
<div id="window_modal" style="display:none;">
	<div class="text-center">
	<br/><br/>
	<img alt="" src="<?= Yii::$app->request->baseUrl; ?>/media/loading.gif"> 
	<h3>Sincronizando datos de SAI </h3>
	<br/><br/>
	</div>
</div>