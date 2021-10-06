<?php

namespace app\modules\user\controllers;

use Yii;
use backend\modules\user\models\Procesos;
use backend\modules\user\models\ProcesosSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * ProcesosController implements the CRUD actions for Procesos model.
 */
class ProcesosController extends Controller {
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
						'class' => \yii\filters\AccessControl::className (),
						// 'only' => ['index', 'create'],
						'rules' => [ 
								/*
								 * [
								 * 'allow' => true, //todos los usuarios
								 * 'actions' => ['create', 'error'],
								 * ],
								 */
								[ 
										'allow' => true,
										// 'actions' => ['index', 'create', 'update', 'view', 'delete', 'deletegroup', 'order', 'excel'],
										'roles' => [ 
												'@'
										],
										'matchCallback' => function ($rule, $action) {
											return \backend\modules\user\models\Typeuser::getAccessPermission ( $this->module->id, $this->id, $action->id );
										}
								]
						]
				]
		];
	}
	public function actionIndex($idp = null) {
		$searchModel = new ProcesosSearch ();
		$model = null;
		$modules = $searchModel->find ()->where ( 'proceso_id IS NULL AND module IS NOT NULL' )->all ();
		$dataProvider = $searchModel->search ( Yii::$app->request->queryParams );
		if ($idp) {
			$model = $searchModel->findOne ( $idp );
			$dataProvider->query->andWhere ( [ 
					'proceso_id' => $idp
			] );
		}
		$dataProvider->query->andWhere ( 'proceso_id IS NOT NULL AND module IS NULL' );
		return $this->render ( 'index', [ 
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
				'modules' => $modules,
				'model' => $model
		] );
	}
	public function actionCreate() {
		$model = new Procesos ();
		$model->getAllControllerActions();
		return $this->redirect ( [ 
				'/user/typeuser'
		] );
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
		$sql="SELECT * FROM dmc_procesos WHERE descripcion = ''";
		$list = Yii::$app->db->createCommand($sql)->queryAll();
		$sq = "UPDATE dmc_procesos SET descripcion = :descr WHERE id = :id AND descripcion = ''";
		$up = Yii::$app->db->createCommand($sq);
		foreach ($list as $v) {
			$r = explode("/", $v["route"]);
			$t = '';
			if(count($r)==2){
				$a = $r[1];
				$string = str_replace(['renderorden', 'orden', 'suprimirbloque', 'reportpdf', 'viewpdf', 'reportexcelid', 'reportexcel', 'suprimir'], ['Ordenar lista', 'Ordenar', 'Eliminar en bloque', 'Imprimir lista en pdf', 'Imprimir en pdf', 'Imprimir en excel', 'Imprimir lista en excel', 'Eliminar'], $a, $count);
				//print $string." "."<br/>";
				$t = ucfirst($string)." ".$r[0];
			}
			elseif (count($r)==3){
				$t = ucfirst($r[2])." ".$r[1];
			}
			print $t."<br>";
			$up->bindParam(":descr", $t);
			$up->bindParam(":id", $v["id"]);
			$up->execute();
		}
		exit();
		
		return $this->renderPartial ( 'view', [ 
				'model' => $this->findModel ( $id )
		] );
	}
	public function actionOrden() {
		$model = new Procesos ();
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
		$model = new Procesos ();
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
		$model = new Procesos ();
		$content = $objPHPExcel = new \PHPExcel ();
		$objPHPExcel->setActiveSheetIndex ( 0 );
		$datarepot = $model->findpdf ();
		$objPHPExcel->getActiveSheet ()->getColumnDimension ( 'A' )->setWidth ( 5 );
		$objPHPExcel->getActiveSheet ()->getColumnDimension ( 'B' )->setWidth ( 20 );
		$objPHPExcel->getActiveSheet ()->setTitle ( 'Procesos' )->setCellValue ( 'A1', 'id' )->setCellValue ( 'B1', 'proceso_id' )->setCellValue ( 'C1', 'route' )->setCellValue ( 'D1', 'descripcion' )->setCellValue ( 'E1', 'mostrar' );
		$row = 2;
		foreach ( $datarepot as $key => $val ) {
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'A' . $row, $val->id );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'B' . $row, $val->proceso_id );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'C' . $row, $val->route );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'D' . $row, $val->descripcion );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'E' . $row, $val->mostrar );
			$row ++;
		}
		header ( 'Content-Type: application/vnd.ms-excel' );
		$filename = "Procesos" . date ( "d-m-Y-His" ) . ".xls";
		header ( 'Content-Disposition: attachment;filename=' . $filename . ' ' );
		header ( 'Cache-Control: max-age=0' );
		$objWriter = \PHPExcel_IOFactory::createWriter ( $objPHPExcel, 'Excel5' );
		$objWriter->save ( 'php://output' );
	}
	public function actionReportexcelid($id) {
		$model = new Procesos ();
		$content = $objPHPExcel = new \PHPExcel ();
		$objPHPExcel->setActiveSheetIndex ( 0 );
		$datarepot = $model->findpdfid ( $id );
		$objPHPExcel->getActiveSheet ()->getColumnDimension ( 'A' )->setWidth ( 5 );
		$objPHPExcel->getActiveSheet ()->getColumnDimension ( 'B' )->setWidth ( 20 );
		$objPHPExcel->getActiveSheet ()->setTitle ( 'Procesos' )->
		setCellValue ( 'A1', 'id' )->setCellValue ( 'B1', 'proceso_id' )->setCellValue ( 'C1', 'route' )->setCellValue ( 'D1', 'descripcion' )->setCellValue ( 'E1', 'mostrar' );
		$row = 2;
		foreach ( $datarepot as $key => $val ) {

			$objPHPExcel->getActiveSheet ()->setCellValue ( 'A' . $row, $val->id );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'B' . $row, $val->proceso_id );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'C' . $row, $val->route );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'D' . $row, $val->descripcion );
			$objPHPExcel->getActiveSheet ()->setCellValue ( 'E' . $row, $val->mostrar );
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
		if (($model = Procesos::findOne ( $id )) !== null) {
			return $model;
		}

		throw new NotFoundHttpException ( 'No existe contenido.' );
	}
}
