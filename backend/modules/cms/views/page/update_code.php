<script src="<?= Yii::getAlias('@web/extras/edit_area/edit_area_full.js') ?>"></script>
<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use backend\modules\cms\models\Layout;
use yii\web\View;

/*$this->registerJsFile(
	//'@web/../modules/cms/web/extras/ckeditor/ckeditor.js'
    '@web/extras/edit_area/edit_area_full.js',
    ['depends' => [\yii\web\JqueryAsset::className()]]
);*/
$this->registerJs('
	editAreaLoader.init({
		id : "page-content_page"		// textarea id
		,syntax: "html"			// syntax to be uses for highgliting
		,start_highlight: true,		// to display with highlight mode on start-up
		allow_toggle: false,
		replace_tab_by_spaces:4,
		min_height:500
	});
	function my_save(id, content){
		//alert();
	}
	
	function my_load(id){
		editAreaLoader.setValue(id, $(".contentPage").html());
		alert("Open");
	}
    ', View::POS_READY,
    'my-button-handler'
);
$url=Url::to(['page/vista', 'url'=>$model->text_url], true);

/* @var $this yii\web\View */
/* @ var $model app\models\Page */

$this->title = Yii::t('app', 'Editar Página: ').$model->titulo;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Página'), 'url' => ['index']];
//$this->params['breadcrumbs'][] = ['label' => $model->titulo, 'url' => ['view', 'id' => $model->idp]];
$this->params['breadcrumbs'][] = 'Editar: '.$model->titulo;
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
			<?= Html::a(Yii::t('app', 'Editar por diseño <i class="fa fa-code"></i>'), Url::to(['update', 'id' => $model->idp, 'type' => $typeEdit==1?0:1]), ['class' => 'btn btn-primary']) ?>
		</div>
		<div class="col-md-12">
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
