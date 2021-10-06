<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use backend\modules\cms\models\Layout;
use yii\web\View;

$ly=new Layout;
$this->registerJsFile(
    '@web/extras/ckeditor/ckeditor.js'
    //['depends' => [\yii\web\JqueryAsset::className()]]
);
$this->registerJs('
	CKEDITOR.replace( \'page-content_page\', {
		filebrowserUploadUrl: \''.Yii::$app->request->BaseUrl.'/extras/ckeditor/plugins/imageuploader/filesUpload.php?type=Files\',
		filebrowserImageUploadUrl: \''.Yii::$app->request->BaseUrl.'/extras/ckeditor/plugins/imageuploader/imgupload.php?type=Images\',
		height:450,
	});
	/*CKEDITOR.inline( \'page-content_page\', {
		/*filebrowserBrowseUrl: \'/browser/browse.php\',
		filebrowserUploadUrl: \'/uploader/upload.php\',
		filebrowserUploadUrl: \'@web/../modules/cms/web/extras/ckeditor/plugins/imageuploader/filesUpload.php?type=Files\',
		filebrowserImageUploadUrl: \'@web/../../modules/cms/web/extras/ckeditor/plugins/imageuploader/imgupload.php?type=Images\',
	});*/
    ', View::POS_READY,
    'my-button-handler'
);
//$this->registerCssFile(\Yii::$app->urlManagerFrontend->BaseUrl."/css/pages_style.css");
$url=\Yii::getAlias('@root', false)."<br/>___".Yii::$app->basePath."___<br>";
//print Yii::$app->getRequest()->serverName.":".Yii::$app->request->serverPort."----------------"; //hostInfo
$url=Url::to(['page/vista', 'url'=>$model->text_url], true);
/* @var $this yii\web\View */
/* @ var $model app\models\Page */

$this->title = Yii::t('app', 'Editar Página: ').$model->titulo;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Página'), 'url' => ['index']];
//$this->params['breadcrumbs'][] = ['label' => $model->titulo, 'url' => ['view', 'id' => $model->idp]];
$this->params['breadcrumbs'][] = 'Editar: '.$model->titulo;
//print Html::img(Yii::$app->request->BaseUrl."/extras/ckeditor/plugins/imageuploader/uploads/3f4f0c1.jpg");
?>
<div class="page-update model_index">
		<!--<h1><?= Html::encode($this->title) ?></h1>
		<p>
		</p>-->
	
	<div class="row">
	<div class="col-md-9">
	</div>
	<div class="col-md-3">
	</div>
	<div class="col-md-12">
		<div class="page-form">
			<?php $form = ActiveForm::begin(["id"=>"Page_form"]); ?>
			<div class="row">
				<div class="col-md-9">
					<label>Titulo:</label> <?= $model->titulo ?> <label>Enlace:</label> <?= Html::a("".$model->text_url, \Yii::$app->urlManagerFrontend->createUrl(["/site/page", "url"=>$model->text_url], false), ['target'=>'_blank']) ?>
				</div>
				<div class="col-md-3" style="text-align:right;">
					<?= Html::a(Yii::t('app', 'Editar por Código <i class="fa fa-code"></i>'), Url::to(['update_code', 'id' => $model->idp, 'type' => $typeEdit==1?0:1]), ['class' => 'btn btn-primary']) ?>
				</div>
				<div class="col-md-12">
					<?php /*$listLayout = \yii\helpers\ArrayHelper::map($ly->find()->all(), 'idly', 'nom_layout'); ?>
					<?= $form->field($model, 'layout_pag')->dropDownList($listLayout,['maxlength' => true])*/ ?>
					<?= $form->field($model, 'content_page')->textArea() ?>
				</div>
			</div>


			<div class="form-group">
				<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Crear') : Yii::t('app', 'Modificar'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
			</div>

			<?php ActiveForm::end(); ?>

		</div>
	</div>
	</div>
</div>
