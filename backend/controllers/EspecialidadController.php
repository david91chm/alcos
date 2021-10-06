<?php
namespace backend\controllers;

use Yii;
use backend\models\Especialidad;
use backend\models\search\EspecialidadSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * EspecialidadController implements the CRUD actions for Especialidad model.
 */
class EspecialidadController extends Controller
{

	/**
	 *
	 * @inheritdoc
	 */
	public function behaviors(){
		return [
			'verbs' => [
				'class' => VerbFilter::className(),
				'actions' => [
					'delete' => [
						'POST'
					]
				]
			],

			'access' => [
				'class' => \yii\filters\AccessControl::className(),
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
							return \backend\modules\user\models\Typeuser::getAccessPermission($this->module->id, $this->id, $action->id);
						}
					]
				]
			]
		];
	}

	public function actionIndex()
	{
		$searchModel = new EspecialidadSearch();
		$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
		return $this->render('index', [
			'searchModel' => $searchModel,
			'dataProvider' => $dataProvider
		]);
	}

	public function actionCreate(){
		$model = new Especialidad();

		if ($model->load(Yii::$app->request->post())) {
			if (! $model->save()) {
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
			'model' => $model
		]);
		\Yii::$app->end();
	}
	
	public function actionImportar(){
		$user = Yii::$app->user->identity;
		$token = md5 ( $user->password );
		//print_r($data); exit();
		$saldodeudor = \backend\models\ApiRest::sendPost ( 'service/especialidades', $token );
		$dataList  = $saldodeudor ['response'];
		$sql = "INSERT INTO alcos_especialidad(codigo, especialidad) VALUES (:code, :desc)";
		$query = Yii::$app->db->createCommand($sql);
		foreach ($dataList as $key=>$val) {
			$query->bindParam(":code", $val["code"]);
			$query->bindParam(":desc", $val["name"]);
			$query->execute();
		}
		//print_r($saldodeudor ['response']);
		return $this->redirect(["index"]);
	}

	public function actionSuprimir()
	{
		$data = Yii::$app->request->post();
		$this->findModel($data['id'])->delete();
	}

	public function actionUpdate($id)
	{
		$model = $this->findModel($id);
		if ($model->load(Yii::$app->request->post())) {
			if (! $model->save()) {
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

	public function actionView($id)
	{
		return $this->renderPartial('view', [
			'model' => $this->findModel($id)
		]);
	}

	public function actionOrden()
	{
		$model = new Especialidad();
		$data = $model->findpdf();
		return $this->renderPartial('orden', [
			'model' => $data
		]);
	}

	public function actionRenderorden()
	{
		$data = Yii::$app->request->post();
		$datax = explode(',', $data["orden"]);
		foreach ($datax as $key => $val) {
			$model = $this->findModel($val);
			$model->orden = $key;
			$model->save();
		}
	}

	public function actionSuprimirbloque()
	{
		$data = Yii::$app->request->post();
		$arr = json_decode($data['arr'], TRUE);
		foreach ($arr as $key => $val) {
			$this->findModel((int) $val['id'])->delete();
		}
	}

	public function actionReportpdf()
	{
		$model = new Especialidad();
		$data = $model->findpdf();
		$content = $this->renderPartial("reportpdf", [
			'model' => $data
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
		exit();
	}

	public function actionViewpdf($id)
	{
		$content = $this->renderPartial('view', [
			'model' => $this->findModel($id)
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
		exit();
	}

	public function actionReportexcel()
	{
		$model = new Especialidad();
		$content = $objPHPExcel = new \PHPExcel();
		$objPHPExcel->setActiveSheetIndex(0);
		$datarepot = $model->findpdf();
		$objPHPExcel->getActiveSheet()
			->getColumnDimension('A')
			->setWidth(5);
		$objPHPExcel->getActiveSheet()
			->getColumnDimension('B')
			->setWidth(20);
		$objPHPExcel->getActiveSheet()
			->setTitle('Especialidad')
			->setCellValue('A1', 'id')
			->setCellValue('B1', 'codigo')
			->setCellValue('C1', 'especialidad')
			->setCellValue('D1', 'descripcion')
			->setCellValue('E1', 'orden');
		$row = 2;
		foreach ($datarepot as $key => $val) {
			$objPHPExcel->getActiveSheet()->setCellValue('A' . $row, $val->id);
			$objPHPExcel->getActiveSheet()->setCellValue('B' . $row, $val->codigo);
			$objPHPExcel->getActiveSheet()->setCellValue('C' . $row, $val->especialidad);
			$objPHPExcel->getActiveSheet()->setCellValue('D' . $row, $val->descripcion);
			$objPHPExcel->getActiveSheet()->setCellValue('E' . $row, $val->orden);
			$row ++;
		}
		header('Content-Type: application/vnd.ms-excel');
		$filename = "Especialidad" . date("d-m-Y-His") . ".xls";
		header('Content-Disposition: attachment;filename=' . $filename . ' ');
		header('Cache-Control: max-age=0');
		$objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
		$objWriter->save('php://output');
	}

	public function actionReportexcelid($id)
	{
		$model = new Especialidad();
		$content = $objPHPExcel = new \PHPExcel();
		$objPHPExcel->setActiveSheetIndex(0);
		$datarepot = $model->findpdfid($id);
		$objPHPExcel->getActiveSheet()
			->getColumnDimension('A')
			->setWidth(5);
		$objPHPExcel->getActiveSheet()
			->getColumnDimension('B')
			->setWidth(20);
		$objPHPExcel->getActiveSheet()
			->setTitle('Especialidad')
			->
		setCellValue('A1', 'id')
			->setCellValue('B1', 'codigo')
			->setCellValue('C1', 'especialidad')
			->setCellValue('D1', 'descripcion')
			->setCellValue('E1', 'orden');
		$row = 2;
		foreach ($datarepot as $key => $val) {

			$objPHPExcel->getActiveSheet()->setCellValue('A' . $row, $val->id);
			$objPHPExcel->getActiveSheet()->setCellValue('B' . $row, $val->codigo);
			$objPHPExcel->getActiveSheet()->setCellValue('C' . $row, $val->especialidad);
			$objPHPExcel->getActiveSheet()->setCellValue('D' . $row, $val->descripcion);
			$objPHPExcel->getActiveSheet()->setCellValue('E' . $row, $val->orden);
			$row ++;
		}
		header('Content-Type: application/vnd.ms-excel');
		$filename = "Excel" . date("Ymd_His") . ".xls";
		header('Content-Disposition: attachment;filename=' . $filename . ' ');
		header('Cache-Control: max-age=0');
		$objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
		$objWriter->save('php://output');
	}

	public function actionDelete($id)
	{
		$this->findModel($id)->delete();

		// return $this->redirect(['index']);
	}

	protected function findModel($id)
	{
		if (($model = Especialidad::findOne($id)) !== null) {
			return $model;
		}

		throw new NotFoundHttpException('No existe contenido.');
	}
}
