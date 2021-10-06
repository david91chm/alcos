<?php

namespace backend\controllers;

use Yii;
use backend\models\Cobros;
use backend\models\search\CobrosSeach;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use backend\models\Unidadnegocio;
use backend\models\Promocion;

/**
 * CobrosController implements the CRUD actions for Cobros model.
 */
class CobrosController extends Controller {
	/**
	 *
	 * @inheritdoc
	 */
	public function behaviors() {
		return [ 
			'verbs' => [ 
				'class' => VerbFilter::className (),
				'actions' => [ 
					'delete' => [ 
						'POST'
					]
				]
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
		$un = Unidadnegocio::getUNList();
		$unOptionList = \yii\helpers\ArrayHelper::map ( $un, "id", "unidadnegocio" );
		$searchModel = new CobrosSeach ();
		$dataProvider = $searchModel->search ( Yii::$app->request->queryParams );
		return $this->render ( 'index', [ 
			'searchModel' => $searchModel,
			'dataProvider' => $dataProvider,
			'unOptionList'=>$unOptionList
		] );
	}
	public function actionCreate() {
		$model = new Cobros ();

		if ($model->load ( Yii::$app->request->post () )) {
			if (! $model->save ()) {
				$data = $model->getErrors ();
				return json_encode ( $data );
			} else {
				$update = $this->findModel ( $model->id );
				$update->orden = $model->id;
				$update->save ();
			}
			\Yii::$app->end ();
		}
		return $this->renderPartial ( 'create', [ 
				'model' => $model
		] );
		\Yii::$app->end ();
	}
	
	public function actionAprobar($id) {
		$model = $this->findModel($id);
		$pago = $model->getStatusPay();
		if(Yii::$app->request->post()) {
		}
		//$model = \backend\models\Cobros::findOne($pago->razonPago_id);
		if ($model->estado == 0 ) {
			$sql = "SELECT nroCxC, importeTotal, saldoImporte, monto, nroFac FROM alcos_cobros_item WHERE cobros_id = " . $model->id;
			$payItem = Yii::$app->db->createCommand($sql)->queryAll();
			
			$desc = 0;
			$user = $model->user;
			$un = Unidadnegocio::getUnidadNegocio($model->user_id, false);
			$viaCobro = 4; // 4:abono QR, 5: tarjeta credito
			// $tipoPago = ["fechaAbn"=>"", "tipoTrj"=>"", "importepg"=>""]; //datos tarjeta debito
			$tipoPago = [
				"nrocta" => "001336-002-2",
				"banco" => "1"
			];
			$data = [
				'codClient' => $user->otros,
				//'idrbo' => "web-".$model->id,
				'idrbo'=>$pago->codigoPago,
				'viaPago' => $viaCobro,
				'tipoPago' => json_encode($tipoPago),
				'items' => json_encode($payItem),
				'dsc' => $desc,
				'codven'=>$un["vendedor_web"]
			];
			
			/*print "<pre>";
			print_r($data);
			exit();*/
			
			$token = md5($user->password);
			$response = \backend\models\ApiRest::sendPost('service/pgcredit', $data, $token);
			// print_r($response); exit();
			if (isset($response["code"]) && $response["code"] == 1) {
				if (isset($response["response"]["codeSai"]))
					$model->estado = isset($response["response"]["status"]) && isset($response["response"]["codews"]) ? 1 : 0;
				$model->codigoTransac = isset($response["response"]["codews"]) ? $response["response"]["codews"] : null;
				$model->codigoSai = isset($response["response"]["codeSai"]) ? $response["response"]["codeSai"] : null;
				$model->save();
				// print $message;
			}
		}
		return $this->redirect(['view', 'id'=>$model->id]);
	}
	
	public function actionSuprimir() {
		$data = Yii::$app->request->post ();
		$this->findModel ( $data ['id'] )->delete ();
	}
	public function actionUpdate($id) {
		$model = $this->findModel ( $id );
		if ($model->load ( Yii::$app->request->post () )) {
			if (! $model->save ()) {
				$data = $model->getErrors ();
				return json_encode ( $data );
			}
			\Yii::$app->end ();
		}
		return $this->renderPartial ( 'update', [ 
				'model' => $model
		] );
		\Yii::$app->end ();
	}
	public function actionView($id) {
		$cartList = \backend\models\CobrosItem::find()->andWhere(['cobros_id'=>$id])->all();
		return $this->render( 'view', [ 
			'model' => $this->findModel ( $id ),
			'cartlist' => $cartList
		] );
	}
	public function actionOrden() {
		$model = new Cobros ();
		$data = $model->findpdf ();
		return $this->renderPartial ( 'orden', [ 
				'model' => $data
		] );
	}
	public function actionRenderorden() {
		$data = Yii::$app->request->post ();
		$datax = explode ( ',', $data ["orden"] );
		foreach ( $datax as $key => $val ) {
			$model = $this->findModel ( $val );
			$model->orden = $key;
			$model->save ();
		}
	}
	public function actionSuprimirbloque() {
		$data = Yii::$app->request->post ();
		$arr = json_decode ( $data ['arr'], TRUE );
		foreach ( $arr as $key => $val ) {
			$this->findModel ( ( int ) $val ['id'] )->delete ();
		}
	}
	public function actionReportpdf() {
		$model = new Cobros ();
		$data = $model->findpdf ();
		$content = $this->renderPartial ( "reportpdf", [ 
				'model' => $data
		] );
		$mpdf = new \Mpdf\Mpdf ();
		$mpdf->SetHeader ( 'MK pdf|Conectica|{PAGENO}' );
		$mpdf->SetFooter ( 'MKHH-desarrollador' );
		$mpdf->WriteHTML ( $content );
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
		$mpdf->Output ();
		exit ();
	}
	public function actionViewpdf($id) {
		$content = $this->renderPartial ( 'view', [ 
				'model' => $this->findModel ( $id )
		] );
		$mpdf = new \Mpdf\Mpdf ();
		$mpdf->SetHeader ( 'MK pdf|Conectica|{PAGENO}' );
		$mpdf->SetFooter ( 'MKHH-desarrollador' );
		$mpdf->WriteHTML ( $content );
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
		$mpdf->Output ();
		exit ();
	}
	public function actionReportexcel() {
		$model = new Cobros ();
		$content = $objPHPExcel = new \PHPExcel ();
		$objPHPExcel->setActiveSheetIndex ( 0 );
		$datarepot = $model->findpdf ();
		$objPHPExcel->getActiveSheet ()->getColumnDimension ( 'A' )->setWidth ( 5 );
		$objPHPExcel->getActiveSheet ()->getColumnDimension ( 'B' )->setWidth ( 20 );
		$objPHPExcel->getActiveSheet ()->setTitle ( 'Cobros' )->setCellValue ( 'A1', 'id' )->setCellValue ( 'B1', 'nroCxC' )->setCellValue ( 'C1', 'fechaReg' )->setCellValue ( 'D1', 'fechaVto' )->setCellValue ( 'E1', 'importeTotal' )->setCellValue ( 'F1', 'saldoImporte' )->setCellValue ( 'G1', 'nroAutoriz' )->setCellValue ( 'H1', 'fechaPago' )->setCellValue ( 'I1', 'codigoPago' )->setCellValue ( 'J1', 'tipoTjt' )->setCellValue ( 'K1', 'nroTjt' )->setCellValue ( 'L1', 'codigoTransac' )->setCellValue ( 'M1', 'orden' )->setCellValue ( 'N1', 'user_id' );
		$row = 2;
		foreach ( $datarepot as $key => $val ) {
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'A' . $row, $val->id );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'B' . $row, $val->nroCxC );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'C' . $row, $val->fechaReg );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'D' . $row, $val->fechaVto );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'E' . $row, $val->importeTotal );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'F' . $row, $val->saldoImporte );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'G' . $row, $val->nroAutoriz );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'H' . $row, $val->fechaPago );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'I' . $row, $val->codigoPago );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'J' . $row, $val->tipoTjt );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'K' . $row, $val->nroTjt );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'L' . $row, $val->codigoTransac );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'M' . $row, $val->orden );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'N' . $row, $val->user_id );
			$row ++;
		}
		header ( 'Content-Type: application/vnd.ms-excel' );
		$filename = "Cobros" . date ( "d-m-Y-His" ) . ".xls";
		header ( 'Content-Disposition: attachment;filename=' . $filename . ' ' );
		header ( 'Cache-Control: max-age=0' );
		$objWriter = \PHPExcel_IOFactory::createWriter ( $objPHPExcel, 'Excel5' );
		$objWriter->save ( 'php://output' );
	}
	public function actionReportexcelid($id) {
		$model = new Cobros ();
		$content = $objPHPExcel = new \PHPExcel ();
		$objPHPExcel->setActiveSheetIndex ( 0 );
		$datarepot = $model->findpdfid ( $id );
		$objPHPExcel->getActiveSheet ()->getColumnDimension ( 'A' )->setWidth ( 5 );
		$objPHPExcel->getActiveSheet ()->getColumnDimension ( 'B' )->setWidth ( 20 );
		$objPHPExcel->getActiveSheet ()->setTitle ( 'Cobros' )->
		setCellValue ( 'A1', 'id' )->setCellValue ( 'B1', 'nroCxC' )->setCellValue ( 'C1', 'fechaReg' )->setCellValue ( 'D1', 'fechaVto' )->setCellValue ( 'E1', 'importeTotal' )->setCellValue ( 'F1', 'saldoImporte' )->setCellValue ( 'G1', 'nroAutoriz' )->setCellValue ( 'H1', 'fechaPago' )->setCellValue ( 'I1', 'codigoPago' )->setCellValue ( 'J1', 'tipoTjt' )->setCellValue ( 'K1', 'nroTjt' )->setCellValue ( 'L1', 'codigoTransac' )->setCellValue ( 'M1', 'orden' )->setCellValue ( 'N1', 'user_id' );
		$row = 2;
		foreach ( $datarepot as $key => $val ) {

			$objPHPExcel->getActiveSheet ()->setCellValue ( 'A' . $row, $val->id );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'B' . $row, $val->nroCxC );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'C' . $row, $val->fechaReg );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'D' . $row, $val->fechaVto );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'E' . $row, $val->importeTotal );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'F' . $row, $val->saldoImporte );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'G' . $row, $val->nroAutoriz );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'H' . $row, $val->fechaPago );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'I' . $row, $val->codigoPago );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'J' . $row, $val->tipoTjt );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'K' . $row, $val->nroTjt );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'L' . $row, $val->codigoTransac );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'M' . $row, $val->orden );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'N' . $row, $val->user_id );
			$row ++;
		}
		header ( 'Content-Type: application/vnd.ms-excel' );
		$filename = "Excel" . date ( "Ymd_His" ) . ".xls";
		header ( 'Content-Disposition: attachment;filename=' . $filename . ' ' );
		header ( 'Cache-Control: max-age=0' );
		$objWriter = \PHPExcel_IOFactory::createWriter ( $objPHPExcel, 'Excel5' );
		$objWriter->save ( 'php://output' );
	}
	public function actionDelete($id) {
		$this->findModel ( $id )->delete ();

		// return $this->redirect(['index']);
	}
	protected function findModel($id) {
		if (($model = Cobros::findOne ( $id )) !== null) {
			return $model;
		}

		throw new NotFoundHttpException ( 'No existe contenido.' );
	}
}
