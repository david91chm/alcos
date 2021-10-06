<?php

use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;
use backend\models\Producto;
//use backend\modules\user\models\User;
use backend\modules\user\models\TypeUser;
$arrHelp=new ArrayHelper;
$productos=Producto::find()->all();
$typesUser=TypeUser::find()->all();
$listProductos=$arrHelp->map($productos, 'id', 'nombre'); //https://www.youtube.com/watch?v=z5FqSs7ivLI
/*$userType = User::find()
			->innerJoin('dmc_type_user', 'dmc_user.tipo_user = dmc_type_user.idtp')
			//->where(['dmc_user.username' => $username])
			//->orWhere(['dmc_person.email' => $username])
			->all();
			//print_r($userType);*/
$listTypesUser=$arrHelp->map($typesUser, 'idtp', 'description');
/* @var $this yii\web\View */
/* @ var $model app\models\Productoprecio */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="productoprecio-form">

    <?php $form = ActiveForm::begin(['id' => 'productoprecio-form']); ?>

        <?= $form->field($model, 'producto_id')->dropDownList($listProductos, ['maxlength' => true]) ?>

    <?= $form->field($model, 'type_user_idtp')->dropDownList($listTypesUser, ['maxlength' => true]) ?>

    <?= $form->field($model, 'precio')->textInput() ?>

    <?= $form->field($model, 'tipo_moneda')->dropDownList($model->tipoMoneda) ?>

    <div class="form-group" style='display:none'>
    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

<?php ActiveForm::end(); ?>

</div>
