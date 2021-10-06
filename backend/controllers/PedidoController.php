<?php

namespace backend\controllers;

use Yii;
use backend\models\Pedido;
use backend\models\Promocion;
use backend\models\search\PedidoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use backend\models\Unidadnegocio;

/**
 * PedidoController implements the CRUD actions for Pedido model.
 */
class PedidoController extends Controller {

    /**
     * @inheritdoc
     */
    public function behaviors() {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
            'access' => [
                'class' => \yii\filters\AccessControl::className(),
                //'only' => ['index', 'create'],
                'rules' => [
                    /*[
                        'allow' => true, //todos los usuarios
                        'actions' => ['create', 'error'],
                    ],*/
                    [
                        'allow' => true,
                        //'actions' => ['index', 'create', 'update', 'view', 'delete', 'deletegroup', 'order', 'excel'],
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action){
                            return \backend\modules\user\models\Typeuser::getAccessPermission($this->module->id, $this->id, $action->id);
                        }
                    ],
                ],
            ],
        ];
    }

    public function actionIndex() {
    	$un = \backend\models\Unidadnegocio::getUNList();
    	$unOptionList = \yii\helpers\ArrayHelper::map ( $un, "id", "unidadnegocio" );
        $searchModel = new PedidoSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->render('index', [
        	'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        	'unOptionList'=>$unOptionList
        ]);
    }

    public function actionCreate() {
        $model = new Pedido();

        if ($model->load(Yii::$app->request->post())) {
            if (!$model->save()) {
                $data = $model->getErrors();
                return json_encode($data);
            } else {
                $update = $this->findModel($model->id);
                $update->orden = $model->id;
                $update->save();
            }
            \Yii::$app->end();
        }
        return $this->renderPartial('create', [
                    'model' => $model,
        ]);
        \Yii::$app->end();
    }

    public function actionSuprimir() {
        $data = Yii::$app->request->post();
        $this->findModel($data['id'])->delete();
    }

    public function actionUpdate($id, $act = null) {
        $model = $this->findModel($id);
        if ($model->load(Yii::$app->request->post())) {
            if (!$model->save()) {
                $data = $model->getErrors();
                return json_encode($data);
            }
            \Yii::$app->end();
        }
        return $this->renderPartial('update', [
                    'model' => $model
        ]);
        \Yii::$app->end();
    }
    
    public function actionAprobar($id) {
    	$model = $this->findModel($id);
    	if (Yii::$app->request->post()) {
    	}
    	if ($model->estado == 0) { // ojo
    		//print $pago->razonPago_id; exit();
    		$cartList = \backend\models\Carro::find()->select("p.codigo AS code, p.nombre AS name, precio AS price, cantidad AS q, (cantidad*precio) AS subtotal, dsc")
    		->innerJoin([
    			"p" => "alcos_producto"
    		], "producto_id=p.id")
    		->andWhere([
    			'pedido_id' => $model->id
    		])
    		->asArray()
    		->all();
    		
    		$desc = 0;
    		$dsctotal = array_sum(array_column($cartList, "dsc"));
    		$total = array_sum(array_column($cartList, "subtotal"));
    		if ($dsctotal) {
    			$a = $total - $dsctotal;
    			$desc = round(($a / $total), 4);
    		}
    		
    		$un = Unidadnegocio::getUnidadNegocio($model->usuario_id, false);
    		$user = $model->user;
    		$data = [
    			'codClient' => $user->otros,
    			'cart' => json_encode($cartList),
    			'dsc' => $desc,
    			'codven' => $un["vendedor_web"]
    		];
    		/*print '<pre>';
    		print_r($data);
    		exit();*/
    		$token = md5($user->password);
    		$response = \backend\models\ApiRest::sendPost('service/cartbuy', $data, $token);
    		//print_r($response); exit();
    		/*
    		Array(
			    [code] => 1
			    [response] => Array
			        (
			            [codeSai] => 461989
			            [message] => Operacion realizada correctamente
			            [status] => 0
			            [codews] => 193751
			        )
			
			    [messagge] => Respuesta satisfactoria
			) 
    		*/
    		
    		/*print '<pre>';
    		print_r($response); exit();*/
    		if (isset($response["code"]) && $response["code"] == 1) {
    			Yii::$app->session->setFlash ( 'info', $response["response"]["message"] );
    			if (isset($response["response"]["codews"])) {
    				$model->estado = isset($response["response"]["codews"]) ? 1 : 0;
    				$model->codigo_transac = isset($response["response"]["codews"]) ? $response["response"]["codews"] : null;
    				$model->codigoSai = isset($response["response"]["codeSai"]) ? $response["response"]["codeSai"] : null;
    				$model->save();
    			}
    			// print $message;
    		}
    	}
    	return $this->redirect(['view', 'id'=>$model->id]);
    }
    public function actionAnular($id) {
    	$model = $this->findModel($id);
    	if ($model->load(Yii::$app->request->post())) {
    		$message = 'Ocurrió un error en el servidor';
    		$class = 'warning';
    		if($model->codigo_transac != "" && $model->codigoSai==""){
    			$user = $model->user;
    			$data = [
    					'codClient' => $user->otros,
    					'idGbhst' => $model->codigoSai,
    					'nroTrans' => $model->codigo_transac
    			];
    			
    			$token = md5($user->password);
    			$response = \backend\models\ApiRest::sendPost ( 'service/anular', $data, $token );
    			if(isset($response["code"]) && $response["code"] == 1){
    				if(isset($response["response"]["codeSai"]))
    					$model->estado = isset($response["response"]["status"]) && $response["response"]["status"]==0?2:0;
    					//$model->codigo_transac = isset($response["response"]["codews"])? $response["response"]["codews"]:null;
    					//$model->codigoSai = isset($response["response"]["codeSai"])? $response["response"]["codeSai"] : null;
    					$model->save();
    					//return $this->renderPartial("message_op", ['message'=>$message, 'op'=>'']);
    					$class = 'info';
    					$message = 'El pedido ha anulado correctamente';
    					//print $message;
    			}
    			
    		}
    		return $this->renderPartial("message_op", ['message'=>$message, 'op'=>'aprobar', 'class'=>$class]);
    	}
    	return $this->renderPartial('option', [
    		'model' => $model
    	]);
    }

    public function actionChecksend($id) {
        $model = $this->findModel($id);
		$model->codigo_transac=$_POST["codigo_transac"];
		$model->estado=1;
		if ($model->save()) {
			return 1;
		}
		\Yii::$app->end();
    }

    public function actionView($id) {
		$model=$this->findModel($id);
		$user=$model->user;

        //$data = ['codClient'=>$user->otros, 'total'=>500];
        $token = md5($user->password);
        //$response = \backend\models\ApiRest::sendPost('service/infoclient', $token);
		
		$cartList = \backend\models\Carro::find()->select("*, (cantidad*precio) AS subtotal, dsc")->andWhere(['pedido_id'=>$id])->asArray()->all();
		
        return $this->render('view', [
            'model' => $model,
            //'infoClient' => $response['response'],
        	'cartList' => $cartList,
            'token' => $token,
            'user' => $user,
        ]);
    }

    public function actionOrden() {
        $model = new Pedido();
        $data = $model->findpdf();
        return $this->renderPartial('orden', ['model' => $data]);
    }

    public function actionRenderorden() {
        $data = Yii::$app->request->post();
        $datax = explode(',', $data["orden"]);
        foreach ($datax as $key => $val) {
            $model = $this->findModel($val);
            $model->orden = $key;
            $model->save();
        }
    }

    public function actionSuprimirbloque() {
        $data = Yii::$app->request->post();
        $arr = json_decode($data['arr'], TRUE);
        foreach ($arr as $key => $val) {
            $this->findModel((int) $val['id'])->delete();
        }
    }

    public function actionReportpdf() {
        $model = new Pedido();
        $data = $model->findpdf();
        $content = $this->renderPartial("reportpdf", ['model' => $data]);
        $mpdf = new \Mpdf\Mpdf();
        $mpdf->SetHeader('MK pdf|Conectica|{PAGENO}');
        $mpdf->SetFooter('MKHH-desarrollador');
        $mpdf->WriteHTML($content);
        $mpdf->title = 'Titulo del pdf';
        $mpdf->subject = 'PDF Document Subject';
        $mpdf->keywords = 'Miguel, Yii2, export, vista, pdf';
        $mpdf->forcePortraitHeaders = true;
        $mpdf->defaultheaderfontsize = 10;
        $mpdf->defaultheaderfontstyle = 'B';
        $mpdf->defaultheaderline = 0;
        $mpdf->defaultfooterfontsize = 10;
        $mpdf->defaultfooterfontstyle = 'BI';
        $mpdf->defaultfooterline = 0;
        $mpdf->Output();
        exit;
    }

    public function actionViewpdf($id) {
        $content = $this->renderPartial('view', [
            'model' => $this->findModel($id),
        ]);
        $mpdf = new \Mpdf\Mpdf();
        $mpdf->SetHeader('MK pdf|Conectica|{PAGENO}');
        $mpdf->SetFooter('MKHH-desarrollador');
        $mpdf->WriteHTML($content);
        $mpdf->title = 'Titulo del pdf';
        $mpdf->subject = 'PDF Document Subject';
        $mpdf->keywords = 'Miguel, Yii2, export, vista, pdf';
        $mpdf->forcePortraitHeaders = true;
        $mpdf->defaultheaderfontsize = 10;
        $mpdf->defaultheaderfontstyle = 'B';
        $mpdf->defaultheaderline = 0;
        $mpdf->defaultfooterfontsize = 10;
        $mpdf->defaultfooterfontstyle = 'BI';
        $mpdf->defaultfooterline = 0;
        $mpdf->Output();
        exit;
    }

    public function actionReportexcel() {
        $model = new Pedido();
        $content = $objPHPExcel = new \PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        $datarepot = $model->findpdf();
        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $objPHPExcel->getActiveSheet()->setTitle('Pedido')
                ->setCellValue('A1', 'id')
                ->setCellValue('B1', 'usuario_id')
                ->setCellValue('C1', 'pedido_id')
                ->setCellValue('D1', 'codigo')
                ->setCellValue('E1', 'fecha_pedido')
                ->setCellValue('F1', 'para_fecha')
                ->setCellValue('G1', 'fecha_entrega')
                ->setCellValue('H1', 'estado')
                ->setCellValue('I1', 'zona_id')
                ->setCellValue('J1', 'ciudad_id')
                ->setCellValue('K1', 'direccion')
                ->setCellValue('L1', 'direccion2')
                ->setCellValue('M1', 'orden')
                ->setCellValue('N1', 'medio')
        ;
        $row = 2;
        foreach ($datarepot as $key => $val) {
            $objPHPExcel->getActiveSheet()->setCellValue('A' . $row, $val->id);
            $objPHPExcel->getActiveSheet()->setCellValue('B' . $row, $val->usuario_id);
            $objPHPExcel->getActiveSheet()->setCellValue('C' . $row, $val->pedido_id);
            $objPHPExcel->getActiveSheet()->setCellValue('D' . $row, $val->codigo);
            $objPHPExcel->getActiveSheet()->setCellValue('E' . $row, $val->fecha_pedido);
            $objPHPExcel->getActiveSheet()->setCellValue('F' . $row, $val->para_fecha);
            $objPHPExcel->getActiveSheet()->setCellValue('G' . $row, $val->fecha_entrega);
            $objPHPExcel->getActiveSheet()->setCellValue('H' . $row, $val->estado);
            $objPHPExcel->getActiveSheet()->setCellValue('I' . $row, $val->zona_id);
            $objPHPExcel->getActiveSheet()->setCellValue('J' . $row, $val->ciudad_id);
            $objPHPExcel->getActiveSheet()->setCellValue('K' . $row, $val->direccion);
            $objPHPExcel->getActiveSheet()->setCellValue('L' . $row, $val->direccion2);
            $objPHPExcel->getActiveSheet()->setCellValue('M' . $row, $val->orden);
            $objPHPExcel->getActiveSheet()->setCellValue('N' . $row, $val->medio);
            $row++;
        }
        header('Content-Type: application/vnd.ms-excel');
        $filename = "Pedido" . date("d-m-Y-His") . ".xls";
        header('Content-Disposition: attachment;filename=' . $filename . ' ');
        header('Cache-Control: max-age=0');
        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');
    }

    public function actionReportexcelid($id) {
        $model = new Pedido();
        $content = $objPHPExcel = new \PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        $datarepot = $model->findpdfid($id);
        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $objPHPExcel->getActiveSheet()->setTitle('Pedido')
                ->setCellValue('A1', 'id')
                ->setCellValue('B1', 'usuario_id')
                ->setCellValue('C1', 'pedido_id')
                ->setCellValue('D1', 'codigo')
                ->setCellValue('E1', 'fecha_pedido')
                ->setCellValue('F1', 'para_fecha')
                ->setCellValue('G1', 'fecha_entrega')
                ->setCellValue('H1', 'estado')
                ->setCellValue('I1', 'zona_id')
                ->setCellValue('J1', 'ciudad_id')
                ->setCellValue('K1', 'direccion')
                ->setCellValue('L1', 'direccion2')
                ->setCellValue('M1', 'orden')
                ->setCellValue('N1', 'medio')
        ;
        $row = 2;
        foreach ($datarepot as $key => $val) {

            $objPHPExcel->getActiveSheet()->setCellValue('A' . $row, $val->id);
            $objPHPExcel->getActiveSheet()->setCellValue('B' . $row, $val->usuario_id);
            $objPHPExcel->getActiveSheet()->setCellValue('C' . $row, $val->pedido_id);
            $objPHPExcel->getActiveSheet()->setCellValue('D' . $row, $val->codigo);
            $objPHPExcel->getActiveSheet()->setCellValue('E' . $row, $val->fecha_pedido);
            $objPHPExcel->getActiveSheet()->setCellValue('F' . $row, $val->para_fecha);
            $objPHPExcel->getActiveSheet()->setCellValue('G' . $row, $val->fecha_entrega);
            $objPHPExcel->getActiveSheet()->setCellValue('H' . $row, $val->estado);
            $objPHPExcel->getActiveSheet()->setCellValue('I' . $row, $val->zona_id);
            $objPHPExcel->getActiveSheet()->setCellValue('J' . $row, $val->ciudad_id);
            $objPHPExcel->getActiveSheet()->setCellValue('K' . $row, $val->direccion);
            $objPHPExcel->getActiveSheet()->setCellValue('L' . $row, $val->direccion2);
            $objPHPExcel->getActiveSheet()->setCellValue('M' . $row, $val->orden);
            $objPHPExcel->getActiveSheet()->setCellValue('N' . $row, $val->medio);
            $row++;
        }
        header('Content-Type: application/vnd.ms-excel');
        $filename = "Excel" . date("Ymd_His") . ".xls";
        header('Content-Disposition: attachment;filename=' . $filename . ' ');
        header('Cache-Control: max-age=0');
        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');
    }

    public function actionDelete($id) {
        $this->findModel($id)->delete();

// return $this->redirect(['index']);
    }

    protected function findModel($id) {
        if (($model = Pedido::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('No existe contenido.');
    }

}
