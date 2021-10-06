<?php

namespace backend\controllers;

use Yii;
use backend\models\Comentarios;
use backend\models\search\ComentariosSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * ComentariosController implements the CRUD actions for Comentarios model.
 */
class ComentariosController extends Controller {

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
        $searchModel = new ComentariosSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate() {
        $model = new Comentarios();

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

    public function actionUpdate($id) {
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

    public function actionView($id) {
        return $this->renderPartial('view', [
                    'model' => $this->findModel($id),
        ]);
    }

    public function actionOrden() {
        $model = new Comentarios();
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
        $model = new Comentarios();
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
        $model = new Comentarios();
        $content = $objPHPExcel = new \PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        $datarepot = $model->findpdf();
        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $objPHPExcel->getActiveSheet()->setTitle('Comentarios')
                ->setCellValue('A1', 'id')
                ->setCellValue('B1', 'pregunta')
                ->setCellValue('C1', 'respuesta')
                ->setCellValue('D1', 'fecharegistro')
                ->setCellValue('E1', 'user_idu')
                ->setCellValue('F1', 'orden')
                ->setCellValue('G1', 'comentarios_id')
                ->setCellValue('H1', 'token')
                ->setCellValue('I1', 'pushid')
                ->setCellValue('J1', 'producto_id')
                ->setCellValue('K1', 'medio')
        ;
        $row = 2;
        foreach ($datarepot as $key => $val) {
            $objPHPExcel->getActiveSheet()->setCellValue('A' . $row, $val->id);
            $objPHPExcel->getActiveSheet()->setCellValue('B' . $row, $val->pregunta);
            $objPHPExcel->getActiveSheet()->setCellValue('C' . $row, $val->respuesta);
            $objPHPExcel->getActiveSheet()->setCellValue('D' . $row, $val->fecharegistro);
            $objPHPExcel->getActiveSheet()->setCellValue('E' . $row, $val->user_idu);
            $objPHPExcel->getActiveSheet()->setCellValue('F' . $row, $val->orden);
            $objPHPExcel->getActiveSheet()->setCellValue('G' . $row, $val->comentarios_id);
            $objPHPExcel->getActiveSheet()->setCellValue('H' . $row, $val->token);
            $objPHPExcel->getActiveSheet()->setCellValue('I' . $row, $val->pushid);
            $objPHPExcel->getActiveSheet()->setCellValue('J' . $row, $val->producto_id);
            $objPHPExcel->getActiveSheet()->setCellValue('K' . $row, $val->medio);
            $row++;
        }
        header('Content-Type: application/vnd.ms-excel');
        $filename = "Comentarios" . date("d-m-Y-His") . ".xls";
        header('Content-Disposition: attachment;filename=' . $filename . ' ');
        header('Cache-Control: max-age=0');
        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');
    }

    public function actionReportexcelid($id) {
        $model = new Comentarios();
        $content = $objPHPExcel = new \PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        $datarepot = $model->findpdfid($id);
        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $objPHPExcel->getActiveSheet()->setTitle('Comentarios')
                ->setCellValue('A1', 'id')
                ->setCellValue('B1', 'pregunta')
                ->setCellValue('C1', 'respuesta')
                ->setCellValue('D1', 'fecharegistro')
                ->setCellValue('E1', 'user_idu')
                ->setCellValue('F1', 'orden')
                ->setCellValue('G1', 'comentarios_id')
                ->setCellValue('H1', 'token')
                ->setCellValue('I1', 'pushid')
                ->setCellValue('J1', 'producto_id')
                ->setCellValue('K1', 'medio')
        ;
        $row = 2;
        foreach ($datarepot as $key => $val) {

            $objPHPExcel->getActiveSheet()->setCellValue('A' . $row, $val->id);
            $objPHPExcel->getActiveSheet()->setCellValue('B' . $row, $val->pregunta);
            $objPHPExcel->getActiveSheet()->setCellValue('C' . $row, $val->respuesta);
            $objPHPExcel->getActiveSheet()->setCellValue('D' . $row, $val->fecharegistro);
            $objPHPExcel->getActiveSheet()->setCellValue('E' . $row, $val->user_idu);
            $objPHPExcel->getActiveSheet()->setCellValue('F' . $row, $val->orden);
            $objPHPExcel->getActiveSheet()->setCellValue('G' . $row, $val->comentarios_id);
            $objPHPExcel->getActiveSheet()->setCellValue('H' . $row, $val->token);
            $objPHPExcel->getActiveSheet()->setCellValue('I' . $row, $val->pushid);
            $objPHPExcel->getActiveSheet()->setCellValue('J' . $row, $val->producto_id);
            $objPHPExcel->getActiveSheet()->setCellValue('K' . $row, $val->medio);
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
        if (($model = Comentarios::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('No existe contenido.');
    }

}
