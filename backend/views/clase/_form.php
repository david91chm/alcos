<?php
use yii\helpers\ArrayHelper; 
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use backend\models\Clase;
/* @var $this yii\web\View */
/* @var $model backend\models\Clase */
/* @var $form yii\widgets\ActiveForm */
//echo $ex;
?>
<link rel="stylesheet" type="text/css" href="<?php echo Yii::getAlias('@web') . '/type/drop/dropzone.css'; ?>">
<script src="<?php echo Yii::getAlias('@web') . '/type/drop/dropzone.js'; ?>"></script>

<div class="row">
    <?php $form = ActiveForm::begin(['id' => 'clase-form']); ?>
    <div class="col-xs-8">
        <?= $form->field($model, 'nombre')->textInput(['maxlength' => true]) ?>
       <?php if($ex != 1){
       $dataList=ArrayHelper::map(Clase::clasesall(), 'id', 'nombre'); ?>
            <?= $form->field($model, 'clase_id')->dropDownList($dataList, 
         ['prompt'=>'-Seleccionar clase-']) ?>     
        <?php } ?>
    </div>
    <div class="col-xs-4">
    	<?= $form->field($model, 'icon_clase')->hiddenInput() ?>
    	<?= $model->icon_clase? Html::img(Yii::$app->request->baseUrl."/upload/sm/".$model->icon_clase, ["style"=>"width:50px; background-color:#ccc; display: inherit; margin: auto; margin-bottom: 10px;"]):'' ?>
		<div class="dropzone" data-url="<?= Url::to(['site/upload']); ?>" data-response="#clase-icon_clase" data-maxfiles="1"><span class="dz-default dz-message">Seleccione ícono</span></div>
    </div>
        
    <div class="col-xs-12">
        <?= $form->field($model, 'descripcion')->textarea(['rows' => 2]) ?>
    </div>
	
     <div class="form-group" style='display:none'>   
    <?= $form->field($model, 'orden')->textInput(['maxlength' => true]) ?>
    
    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>
<?php ActiveForm::end(); ?>

</div>
