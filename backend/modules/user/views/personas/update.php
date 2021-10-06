<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @ var $model backend\modules\user\models\Person */

$this->title = 'Cambiar mis datos';
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'People'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->idp, 'url' => ['view', 'id' => $model->idp]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="person-update row">
	<div class="col-md-6" style="margin: auto; float: none">
	<div class="col-md-12">
		<h2 class="form-signin-heading"><?= Html::encode($this->title) ?></h2>
	</div>
	
    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
    </div>

</div>
