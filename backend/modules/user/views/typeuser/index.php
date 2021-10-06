<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $searchModel backend\modules\user\models\TypeUserSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title ='Perfiles de Usuario';
$this->params['breadcrumbs'][] = $this->title;
//print Yii::$app->user->identity->username;
?>
<div class="row">
	<div class="col-md-6">
		<h1><?= Html::encode($this->title) ?></h1>
	</div>
	<div class="col-md-6" style="text-align: right;">
		<br/>
		<p>
       		 <?= Html::a(Yii::t('app', 'Crear Perfil de Usuario'), ['create'], ['class' => 'btn btn-success']) ?>
    	</p>
	</div>
</div>
<div class="type-user-index model_list">

    <?php Pjax::begin(); ?>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
		'tableOptions'=>[
			'class'=>'table table-striped'
		],
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            //'idtp',
            'name_tipo_user',
            'description:ntext',
            [
				'class' => 'yii\grid\ActionColumn',
				'template'=>'{update}{delete}',
				'buttons'=>[
					'delete'=> function($url, $model, $key) {     // render your custom button
						return $model->name_tipo_user!=='superadmin'?Html::a('<span class="glyphicon glyphicon-trash"></span>', $url, [
							'data' => [
								'confirm' => Yii::t('app', '¿Estás seguro de eliminar?'),
								'method' => 'post',
							],
						]):false;
					},
					'update'=> function($url, $model, $key) {     // render your custom button
						return $model->name_tipo_user!=='superadmin'?Html::a('<span class="glyphicon glyphicon-pencil"></span>', $url, []):false;
					},
					/*'permissions'=> function($url, $model, $key) {     // render your custom button
						return $model->name_tipo_user!=='superadmin'?Html::a('<span class="glyphicon glyphicon-cog"></span>', $url, []):false;
					},*/
				]
			],
        ],
    ]); ?>
    <?php Pjax::end(); ?>
</div><br/>
<?php
/*$meta = unserialize(file_get_contents('http://www.geoplugin.net/php.gp?ip='.$_SERVER['REMOTE_ADDR']));
$latitud = $meta['geoplugin_latitude'];
$longitud = $meta['geoplugin_longitude'];
$ciudad = $meta['geoplugin_city'];
print "Latitud: ".$latitud."<br/>";
print "Longitud: ".$longitud."<br/>";
print "Ciudad: ".$ciudad."<br/>";*/
/*$password = "6957636";
$salt = substr(base64_encode(openssl_random_pseudo_bytes('30')), 0, 22);
$salt = strtr($salt, array('+' => '.'));  
$hash = crypt($password, '$2y$10$' .$salt);
echo $hash;
echo '<br/>'; 
if (crypt("957636", $hash) === $hash)
    echo 'El usuario ha sido autenticado correctamente';
else
    die('El Password no coincide');*/
