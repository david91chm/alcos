<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @ var $searchModel app\models\search\PageSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
$this->registerJs('
	$("#fecha_create").datepicker({
		dateFormat:"yy-mm-dd",
		changeMonth: true,
		changeYear: true
	});
    ', yii\web\View::POS_READY,
    'my-button-handler'
);

$this->title = Yii::t('app', 'Páginas');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="page-index model_list">

<?php  
//$user = new User;

//echo User::status(Yii::$app->user->getId());

 ?>
 <div class="row">
	<div class="col-md-5">
		<h1><?= Html::encode($this->title) ?></h1>
	</div>
	<div class="col-md-7"><br/>
		<p>
			<?= Html::a(Yii::t('app', 'Crear Página'), ['create'], ['class' => 'btn btn-success']) ?>
		</p>
	</div>
</div>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

<?php Pjax::begin(); ?><?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            //'idp',
            'titulo',
            //'text_url',
			[
				'attribute'=>'text_url',
				'value'=>function($model){
					return Html::a("".$model->text_url, Yii::$app->urlManagerFrontend->createUrl(["/site/page", "url"=>$model->text_url], false), ['target'=>'_blank']);
				},
				'format'=>'raw'
			],
			[
				'attribute'=>'layout_pag',
				'value'=>function($model){
					return $model->getLayoutName($model->layout_pag);
				}
			],
            //'text_style:ntext',
            // 'atributos_add:ntext',
            'fecha_create',
            // 'user_idp',

            [
				'class' => 'yii\grid\ActionColumn',
				'template'=>'{update}{delete}',
				'buttons'=>[
					'delete'=> function($url, $model, $key) {     // render your custom button
						return $model->idp!=1?Html::a('<span class="glyphicon glyphicon-trash"></span>', $url, [
							'data' => [
								'confirm' => Yii::t('app', '¿Estás seguro de eliminar?'),
								'method' => 'post',
							],
						]):false;
					},
				],
			],
        ],
    ]); ?>
<?php Pjax::end(); ?></div>