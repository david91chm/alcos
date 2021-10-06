<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @ var $searchModel backend\modules\user\models\PersonSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Personas');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="row">
	<div class="col-md-3">
		<h1><?= Html::encode($this->title) ?></h1>
	</div>
	<div class="col-md-9" style="text-align: right;">
		<br/>
		<p>
            <!--<?= Html::a(Yii::t('app', 'Create Person'), ['create'], ['class' => 'btn btn-success']) ?>-->
        </p>
	</div>
</div>
<div class="person-index model_list">
		<?php Pjax::begin(); ?>
		<?php echo $this->render('_search', ['model' => $searchModel]); ?>
	</div>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
    	'layout'=>'{summary}'.Html::activeDropDownList($searchModel, 'pagesize', [1 => 10, 2 => 20, 50 => 50, 100 => 100],['id'=>'myPageSize'])."{items}<br/>{pager}",
        'filterModel' => $searchModel,
    	'filterSelector' => '#myPageSize',
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            //'idp',
            'first_name',
            'last_name',
            'email:email',
            'phone_mobile',
            //'phone',
            //'picture',
            //'doc_id',
            //'address',
            //'city',
            //'sexo',
            //'birth_date',
            //'nationality',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
    <?php Pjax::end(); ?>
</div>
