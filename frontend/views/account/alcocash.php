<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\jui;
use yii\helpers\Url;
use yii\widgets\Pjax;

$this->title='Historial de pedidos ALCOCA$H';
?>
<div class="pedido-index">
        

        <div style="width: 600px; height: 350px; background-image: url('<?= Yii::$app->request->baseUrl ?>/media/logo-alcocash.png'); background-size: cover; padding: 120px 30px; font-size: 25px; font-weight: bold; color: #fff;">
        	<span>Saldo:</span><br/><br>
        	<span style="font-size: 35px; font-weight: 900px;">Bs. 14.580,00</span>

        </div>
        <h1><img src="<?= Yii::$app->request->baseUrl ?>/media/icon-alcocash.png" width="50"> <?= Html::encode($this->title) ?></h1>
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
            [
            	'attribute'=>'codigo_transac',
            	'value'=>function($model) {
            		return $model->codigo_transac?$model->codigo_transac:'<span class="not-set">(Pendiente)</span>';
            	},
            	'format'=>'raw'
            ],
            'fecha_pedido',
			/*[
				'label'=>'Cantidad',
				'value'=>function($model){
					return $model->getCantidad($model->id);
				}
			],*/
			[
				'label'=>'Total',
				'value'=>function($model){
					$monto = $model->getTotal($model->id);
					$a = number_format($monto, 2, ',', '.');
					return "<b>Bs.</b><span style=\"float:right;\">".$a."</span>";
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
        		'attribute' => 'Detalle',
        		'format' => 'raw',
        		'value' => function($data) {
        			$promo='';
        			if($data->promocion_id)
        				$promo=Html::img(Yii::$app->request->BaseUrl."/media/promo_regalo.png", ['width'=>17]);
        			$btn = '';
        			$pay = \backend\models\Pago::getPagoInfo($data->id, 1);
		        	//print_r($expression)
        			if(isset($pay) && $pay->estado == 0){
        				//print "------1";
        				$btn .= ' '.Html::a('Pagar pedido', ['pagarpedido', 'id'=>$data->id], ['class'=>'button button-sp', 'style'=>'padding:5px; border-radius: 8px; font-size:12px;']);
        			}
        			//$btn .= Html::button('Pagado', ['class'=>'button button-sp', 'style'=>'padding:5px; border-radius: 8px; font-size:12px; background-color: #888 !important;']);
        			/*else {
        		
        			}*/
        			return ''
		        	//. '<button title="Eliminar registro" class="btn-link btn-grid-action-delete" value="' . $data->id . '" ><i class="fa fa-trash-alt text-warning"></i></button> '
        			//. '<button title="Editar registro" class="btn-link btn-grid-action-edit" value="' . $data->id . '" ><i class="fa fa-edit text-info"></i></button> '
        			. Html::a('<i class="glyphicon glyphicon-eye-open"></i>', ['detallepedido', 'id'=>$data->id], ['title'=>'Detalle' ])
        			//. '<button title="Generar pdf" class="btn-link btn-grid-action-pdf" value="' . $data->id . '"><i class="fas fa-file-pdf text-danger"></i></button> '
       				// . '<button title="Generar Excel" class="btn-link btn-grid-action-excel" value="' . $data->id . '"><i class="fas fa-file-excel text-success"></i></button> '
        			. ' '.$btn.' '.$promo;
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