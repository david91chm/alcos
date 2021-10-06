<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\jui;
use yii\helpers\Url;
use yii\widgets\Pjax;

$this->title='Historial de pagos';
?>
<div class="pedido-index">
        <h1><i class="fa fa-money"></i> <?= Html::encode($this->title) ?></h1>
        <?php Pjax::begin(); ?>

    <?php  yii\widgets\Pjax::begin(['id' => 'pedido-grid'])  ?> 
	<?= GridView::widget([
		'dataProvider' => $dataProvider,
		//'filterModel' => $searchModel,
		'columns' => [
			//['class' => 'yii\grid\SerialColumn'],
        	/*[
        		'class' => 'yii\grid\CheckboxColumn',
        		'checkboxOptions' => ['class' => 'xkmlosuk']
        	],*/
			//'id',
            //'usuario_id',
            //'pedido_id',
            'codigoTransac',
            'fechaPago',
			[
				'label'=>'Total',
				'value'=>function($model){
					$total = $model->getTotal();
					return '<span>Bs</span><span style="float: right;">'.number_format($total, 2, ',', '.').'</span>';
				},
				'format'=>'raw'
			],
            //'para_fecha',
            //'fecha_entrega',
			[
				'attribute'=>'estado',
				'value'=> function($model) {
					$status = $model->getStatus(true);
					/*
					 if($pay && $model->estado==1){
						 if($pay->estado == 1)
					 		$status .= " Pagado";
					 	else {
					 		$status .= ' '.Html::a('Pagar pedido', ['pagarpedido', 'id'=>$model->id], ['class'=>'button button-sp', 'style'=>'padding:5px; border-radius: 8px; font-size:12px;']);
					 	}
					 }*/
					 return $status;
				},
				'format'=>'raw'
			],
            //'zona_id',
            //'ciudad_id',
            //'direccion',
            //'direccion2',
            //'orden',
            //'medio',
        	[
        		//'attribute' => 'Acciones -',
        		'format' => 'raw',
        		'value' => function($data) {
	        		$btn = '';
	        		$pay = \backend\models\Pago::getPagoInfo($data->id, 2);
	        		//print_r($expression)
	        		if(isset($pay) && $pay->estado == 0){
	        			//print "------1";
	        			$btn .= ' '.Html::a('Pagar pedido', ['pagar', 'id'=>$data->id], ['class'=>'button button-sp', 'style'=>'padding:5px; border-radius: 8px; font-size:12px;']);
	        		}
        			return ''
						//. '<button title="Eliminar registro" class="btn-link btn-grid-action-delete" value="' . $data->id . '" ><i class="fa fa-trash-alt text-warning"></i></button> '
        			//. '<button title="Editar registro" class="btn-link btn-grid-action-edit" value="' . $data->id . '" ><i class="fa fa-edit text-info"></i></button> '
        			. Html::a('<i class="glyphicon glyphicon-eye-open"></i>', ['detallepago', 'id'=>$data->id], ['title'=>'Detalle' ])
        			//. '<button title="Generar pdf" class="btn-link btn-grid-action-pdf" value="' . $data->id . '"><i class="fas fa-file-pdf text-danger"></i></button> '
        			// . '<button title="Generar Excel" class="btn-link btn-grid-action-excel" value="' . $data->id . '"><i class="fas fa-file-excel text-success"></i></button> '
        			. ' '.$btn;
        		}
        	]
        	//['class' => 'yii\grid\ActionColumn'],
        ],
	]); ?>
	<?php Pjax::end(); ?>
</div>

<?= $this->registerJsFile(Yii::getAlias('@web') . '/type/dist/bundle.js', ['depends' => [\yii\web\JqueryAsset::className()]]); ?><?= $this->registerJs('$(".btn-excel").click(function(){window.location.assign($(this).data("url"));}); setInterval(function(){ if(localStorage.getItem("x") != null){$.pjax.reload("#pedido-grid", {timeout: false}); localStorage.removeItem("x")  } },1000);  ', \yii\web\View::POS_READY); ?><?=    $this->registerJs(
        '$("document").ready(function(){
            $("#pedido-search").on("pjax:end", function() {
                $.pjax.reload({container:"#pedido-grid"});
            });
            $(\'[data-toggle="popover"]\').popover();
            $(\'[rel=popover]\').popover({
                html: true,
                content: function () {
                    return $(\'#pedido_content_wrapper\').html();
                }
            });
    });'
    );
 ?>