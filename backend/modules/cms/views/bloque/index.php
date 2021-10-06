<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\models\search\BloqueSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Bloques');
$this->params['breadcrumbs'][] = $this->title;
$listWidgets=Yii::$app->params["listWidgets"];
$arrayWidgets=\yii\helpers\ArrayHelper::map($listWidgets, 'id', 'name');
//print_r(Yii::$app->session["rule"]);
print_r(Yii::$app->session["route"]);
?>
<div class="bloque-index model_index">
    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
    <p>
	<?php foreach($listWidgets as $key=>$li){ ?>
        <?= Html::a(Yii::t('app', 'Crear '.$li["name"]), ['create', 'type'=>$li["id"]], ['class' => 'btn btn-success']) ?>
	<?php } ?>
    </p>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            //'idbq',
            [
				'attribute'=>'titulo_bloque',
				/*'value'=>function($model){
					$up=new \app\models\Uploads;
					$img=$up->findOne($model->fondo_bloque);
					return '<div style="width:100%; min-height:140px; background-image:url('.Yii::$app->request->BaseUrl.'/uploads/images/'.$img->file_name.'); background-size:cover; background-repeat:no-repeat; background-position:center; color:#fff; text-align:center; padding:35px 10px;"><h2>'.$model->titulo_bloque.'</h2><p>'.$model->descri_bloque.'</p></div>';
				},*/
				'format'=>'raw'
			],
            //'descri_bloque:ntext',
            //'fondo_bloque',
            //'user_id',
            [
				'class' => 'yii\grid\ActionColumn',
				'template'=>'{update}{delete}',
				'buttons'=>[
					'delete'=> function($url, $model, $key) {     // render your custom button
						return $model->idbq==1?false:Html::a('<span class="glyphicon glyphicon-trash"></span>', $url, [
							'data' => [
								'confirm' => Yii::t('app', '¿Estás seguro de eliminar?'),
								'method' => 'post',
							],
						]);
					}
				],
			],
        ],
    ]); ?>
</div>
