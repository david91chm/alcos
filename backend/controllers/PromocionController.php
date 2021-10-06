<?php

namespace backend\controllers;

use Yii;
use backend\models\Promocion;
use backend\models\search\PromocionSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * PromocionController implements the CRUD actions for Promocion model.
 */
class PromocionController extends Controller
{
    /**
     *
     * @inheritdoc
     */
    public function behaviors()
    {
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
        $searchModel = new PromocionSearch ();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionCreate()
    {
        $model = new Promocion ();
        $listInUN = Yii::$app->db->createCommand("SELECT pun.unidad_negocio_id FROM alcos_promo_unidadneg pun WHERE pun.promocion_id = :idprm", [
            ":idprm" => $model->id
        ])->queryColumn();
        $model->tipoCondicion = 1;
        $model->aplicativo = 2;
        $model->tipoValor = 1;
        $model->valorMin = 1;
        if ($model->load(Yii::$app->request->post())) {
            $model->productosPromo = isset($_POST ['productosList']) ? json_encode($_POST ['productosList']) : null;
            $model->productoRegalo = isset($_POST ['productoRegalo']) ? json_encode($_POST ['productoRegalo']) : null;
            $time = date("H:i:00");
            $timeEnd = "23:59:59";
            $model->fIni = $model->fIni . " " . ($_POST ["timeIni"] == "" ? $time : $_POST ["timeIni"] . ":00");
            $model->fFin = $model->fFin . " " . ($_POST ["timeEnd"] == "" ? $timeEnd : $_POST ["timeEnd"] . ":00");
            $model->imageFile = \yii\web\UploadedFile::getInstance($model, 'imageFile');
            $model->bannerimg = \yii\web\UploadedFile::getInstance($model, 'bannerimg');
            $model->bannermovilx = \yii\web\UploadedFile::getInstance($model, 'bannermovilx');
            $model->valorMin = $model->valorMin ? $model->valorMin : 1;
            if ($model->aplicativo == 3)
                $model->tipoValor = null;
            if ($model->upload($listInUN)) {
                return $this->redirect(['index']);
            }
            //print_r($model->getErrors());
        }
        return $this->render('create', [
            'model' => $model,
            'listInUN' => $listInUN
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $listInUN = Yii::$app->db->createCommand("SELECT pun.unidad_negocio_id FROM alcos_promo_unidadneg pun WHERE pun.promocion_id = :idprm", [
            ":idprm" => $model->id
        ])->queryColumn();
        if ($model->load(Yii::$app->request->post())) {
            $model->productosPromo = isset($_POST ['productosList']) ? json_encode($_POST ['productosList']) : null;
            $model->productoRegalo = isset($_POST ['productoRegalo']) ? json_encode($_POST ['productoRegalo']) : null;
            /*print '<pre>';
            print_r($_POST ['productosList']);
            print_r($_POST ['ItemDscto']);
            print '</pre>';
            exit();*/
            $time = date("H:i:00");
            $timeEnd = "23:59:59";
            $model->fIni = $model->fIni . " " . ($_POST ["timeIni"] == "" ? $time : $_POST ["timeIni"] . ":00");
            $model->fFin = $model->fFin . " " . ($_POST ["timeEnd"] == "" ? $timeEnd : $_POST ["timeEnd"] . ":00");
            $model->imageFile = \yii\web\UploadedFile::getInstance($model, 'imageFile');
            $model->bannerimg = \yii\web\UploadedFile::getInstance($model, 'bannerimg');
            $model->bannermovilx = \yii\web\UploadedFile::getInstance($model, 'bannermovilx');
            if ($model->aplicativo == 3)
                $model->tipoValor = null;
            $model->valorMin = $model->valorMin ? $model->valorMin : 1;
            if ($model->upload($listInUN)) {
                // return $this->redirect( ['update', 'id'=>$model->id] );
                $this->redirect([
                    "index"
                ]);
            }
            //print_r($model->getErrors());
        }
        return $this->render('update', [
            'model' => $model,
            'listInUN' => $listInUN
        ]);
    }

    public function actionView($id)
    {
        return $this->renderPartial('view', [
            'model' => $this->findModel($id)
        ]);
    }

    public function actionOrden()
    {
        $model = new Promocion ();
        $data = $model->findpdf();
        return $this->renderPartial('orden', [
            'model' => $data
        ]);
    }

    public function actionRenderorden()
    {
        $data = Yii::$app->request->post();
        $datax = explode(',', $data ["orden"]);
        foreach ($datax as $key => $val) {
            $model = $this->findModel($val);
            $model->orden = $key;
            $model->save();
        }
    }

    public function actionSuprimirbloque()
    {
        $data = Yii::$app->request->post();
        $arr = json_decode($data ['arr'], TRUE);
        foreach ($arr as $key => $val) {
            $this->findModel(( int )$val ['id'])->delete();
        }
    }

    public function actionReportpdf()
    {
        $model = new Promocion ();
        $data = $model->findpdf();
        $content = $this->renderPartial("reportpdf", [
            'model' => $data
        ]);
        $mpdf = new \Mpdf\Mpdf ();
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
        exit ();
    }

    public function actionViewpdf($id)
    {
        $content = $this->renderPartial('view', [
            'model' => $this->findModel($id)
        ]);
        $mpdf = new \Mpdf\Mpdf ();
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
        exit ();
    }

    public function actionReportexcel()
    {
        $model = new Promocion ();
        $content = $objPHPExcel = new \PHPExcel ();
        $objPHPExcel->setActiveSheetIndex(0);
        $datarepot = $model->findpdf();
        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $objPHPExcel->getActiveSheet()->setTitle('Promocion')->setCellValue('A1', 'id')->setCellValue('B1', 'titulo')->setCellValue('C1', 'descripcion')->setCellValue('D1', 'estado')->setCellValue('E1', 'fIni')->setCellValue('F1', 'fFin')->setCellValue('G1', 'tipoCondicion')->setCellValue('H1', 'aplicativo')->setCellValue('I1', 'tipoValor')->setCellValue('J1', 'valorMin')->setCellValue('K1', 'valorMax')->setCellValue('L1', 'productosPromo')->setCellValue('M1', 'tipoPremio')->setCellValue('N1', 'ptjDnto')->setCellValue('O1', 'nombreProducto')->setCellValue('P1', 'banner')->setCellValue('Q1', 'productoRegalo')->setCellValue('R1', 'cantidad')->setCellValue('S1', 'productoSeleccionados')->setCellValue('T1', 'orden')->setCellValue('U1', 'unidadNegocioId');
        $row = 2;
        foreach ($datarepot as $key => $val) {
            $objPHPExcel->getActiveSheet()->setCellValue('A' . $row, $val->id);
            $objPHPExcel->getActiveSheet()->setCellValue('B' . $row, $val->titulo);
            $objPHPExcel->getActiveSheet()->setCellValue('C' . $row, $val->descripcion);
            $objPHPExcel->getActiveSheet()->setCellValue('D' . $row, $val->estado);
            $objPHPExcel->getActiveSheet()->setCellValue('E' . $row, $val->fIni);
            $objPHPExcel->getActiveSheet()->setCellValue('F' . $row, $val->fFin);
            $objPHPExcel->getActiveSheet()->setCellValue('G' . $row, $val->tipoCondicion);
            $objPHPExcel->getActiveSheet()->setCellValue('H' . $row, $val->aplicativo);
            $objPHPExcel->getActiveSheet()->setCellValue('I' . $row, $val->tipoValor);
            $objPHPExcel->getActiveSheet()->setCellValue('J' . $row, $val->valorMin);
            $objPHPExcel->getActiveSheet()->setCellValue('K' . $row, $val->valorMax);
            $objPHPExcel->getActiveSheet()->setCellValue('L' . $row, $val->productosPromo);
            $objPHPExcel->getActiveSheet()->setCellValue('M' . $row, $val->tipoPremio);
            $objPHPExcel->getActiveSheet()->setCellValue('N' . $row, $val->ptjDnto);
            $objPHPExcel->getActiveSheet()->setCellValue('O' . $row, $val->nombreProducto);
            $objPHPExcel->getActiveSheet()->setCellValue('P' . $row, $val->banner);
            $objPHPExcel->getActiveSheet()->setCellValue('Q' . $row, $val->productoRegalo);
            $objPHPExcel->getActiveSheet()->setCellValue('R' . $row, $val->cantidad);
            $objPHPExcel->getActiveSheet()->setCellValue('S' . $row, $val->productoSeleccionados);
            $objPHPExcel->getActiveSheet()->setCellValue('T' . $row, $val->orden);
            $objPHPExcel->getActiveSheet()->setCellValue('U' . $row, $val->unidadNegocioId);
            $row++;
        }
        header('Content-Type: application/vnd.ms-excel');
        $filename = "Promocion" . date("d-m-Y-His") . ".xls";
        header('Content-Disposition: attachment;filename=' . $filename . ' ');
        header('Cache-Control: max-age=0');
        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');
    }

    public function actionReportexcelid($id)
    {
        $model = new Promocion ();
        $content = $objPHPExcel = new \PHPExcel ();
        $objPHPExcel->setActiveSheetIndex(0);
        $datarepot = $model->findpdfid($id);
        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $objPHPExcel->getActiveSheet()->setTitle('Promocion')->setCellValue('A1', 'id')->setCellValue('B1', 'titulo')->setCellValue('C1', 'descripcion')->setCellValue('D1', 'estado')->setCellValue('E1', 'fIni')->setCellValue('F1', 'fFin')->setCellValue('G1', 'tipoCondicion')->setCellValue('H1', 'aplicativo')->setCellValue('I1', 'tipoValor')->setCellValue('J1', 'valorMin')->setCellValue('K1', 'valorMax')->setCellValue('L1', 'productosPromo')->setCellValue('M1', 'tipoPremio')->setCellValue('N1', 'ptjDnto')->setCellValue('O1', 'nombreProducto')->setCellValue('P1', 'banner')->setCellValue('Q1', 'productoRegalo')->setCellValue('R1', 'cantidad')->setCellValue('S1', 'productoSeleccionados')->setCellValue('T1', 'orden')->setCellValue('U1', 'unidadNegocioId');
        $row = 2;
        foreach ($datarepot as $key => $val) {

            $objPHPExcel->getActiveSheet()->setCellValue('A' . $row, $val->id);
            $objPHPExcel->getActiveSheet()->setCellValue('B' . $row, $val->titulo);
            $objPHPExcel->getActiveSheet()->setCellValue('C' . $row, $val->descripcion);
            $objPHPExcel->getActiveSheet()->setCellValue('D' . $row, $val->estado);
            $objPHPExcel->getActiveSheet()->setCellValue('E' . $row, $val->fIni);
            $objPHPExcel->getActiveSheet()->setCellValue('F' . $row, $val->fFin);
            $objPHPExcel->getActiveSheet()->setCellValue('G' . $row, $val->tipoCondicion);
            $objPHPExcel->getActiveSheet()->setCellValue('H' . $row, $val->aplicativo);
            $objPHPExcel->getActiveSheet()->setCellValue('I' . $row, $val->tipoValor);
            $objPHPExcel->getActiveSheet()->setCellValue('J' . $row, $val->valorMin);
            $objPHPExcel->getActiveSheet()->setCellValue('K' . $row, $val->valorMax);
            $objPHPExcel->getActiveSheet()->setCellValue('L' . $row, $val->productosPromo);
            $objPHPExcel->getActiveSheet()->setCellValue('M' . $row, $val->tipoPremio);
            $objPHPExcel->getActiveSheet()->setCellValue('N' . $row, $val->ptjDnto);
            $objPHPExcel->getActiveSheet()->setCellValue('O' . $row, $val->nombreProducto);
            $objPHPExcel->getActiveSheet()->setCellValue('P' . $row, $val->banner);
            $objPHPExcel->getActiveSheet()->setCellValue('Q' . $row, $val->productoRegalo);
            $objPHPExcel->getActiveSheet()->setCellValue('R' . $row, $val->cantidad);
            $objPHPExcel->getActiveSheet()->setCellValue('S' . $row, $val->productoSeleccionados);
            $objPHPExcel->getActiveSheet()->setCellValue('T' . $row, $val->orden);
            $objPHPExcel->getActiveSheet()->setCellValue('U' . $row, $val->unidadNegocioId);
            $row++;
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

    public function actionSuprimir()
    {
        $data = Yii::$app->request->post();
        $this->findModel($data['id'])->delete();
    }

    protected function findModel($id)
    {
        if (($model = Promocion::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException ('No existe contenido.');
    }
}
