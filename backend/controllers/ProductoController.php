<?php

namespace backend\controllers;

use Yii;
use backend\models\Producto;
use backend\models\search\ProductoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * ProductoController implements the CRUD actions for Producto model.
 */
class ProductoController extends Controller {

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
        $searchModel = new ProductoSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->render('index', [
									'searchModel' => $searchModel,
									'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate() {
        $model = new Producto();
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
		$t=explode(',', $model->nombre_web);
		$model->titulo1=isset($t[0])?$t[0]:'';
		$model->titulo2=isset($t[1])?$t[1]:'';
        if ($model->load(Yii::$app->request->post())) {
			$docPdf=$model->doc_pdf;
			if($docPdf!=""){
				$arrayDoc = json_decode($docPdf, true);
				if(is_array($arrayDoc)){
					$pathPdf = implode(",", $arrayDoc);
					$model->doc_pdf=$pathPdf;
				}
			}
			$model->nombre_web=$model->titulo1.','.$model->titulo2;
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

	public function actionAddgaleria($id) {
		$this->enableCsrfValidation = false;
        $model = new \backend\models\Archivos;
		$model->producto_id=$id;
		$model->tipo=1;
        if ($model->load(Yii::$app->request->post())) {
			$tuvariable = Yii::$app->request->post()["Archivos"]["archivo"];
			if($tuvariable != ''){
				//$tipo = Yii::$app->request->post()["Archivos"]["tipo"];
				$tuvariabel = substr($tuvariable,1);
				$vec = substr($tuvariabel,0,-1);
				$array = explode(",", $vec);
				foreach($array as $img){
					$sql = "INSERT INTO alcos_archivos (id, archivo, producto_id, tipo, orden) VALUES (NULL, '".str_replace('"', "", $img). "', ".$id. ", ".$model->tipo. ", 100); ";
					$query = Yii::$app->db->createCommand($sql);
					$query->execute();
				}
			}else{
				return json_encode(array("archivo"=>['Al mmenos seleccionar algun archivo.']));
			}
            \Yii::$app->end();
        }
        return $this->renderPartial('addgaleria', [
			'model' => $model
        ]);
        \Yii::$app->end();
    }
	
	public function actionLoadproducts(){
		$sql="SELECT codigo FROM alcos_producto";
		$listProducts=Yii::$app->db->createCommand($sql)->queryColumn();
		$user = Yii::$app->user->identity;
		$token = md5 ( $user->password );
		$response = \backend\models\ApiRest::sendPost ( 'service/products', $token );
		/*print '<pre>';
		$data = $response["response"];
		print '<table border="0">';
		foreach ($data as $key=>$val) {
			$code = $val["ShortCode"];
			if(is_array($val["ShortCode"]))
				$code = implode(", ", $val["ShortCode"]);
			print '<tr>';
			print '<td>'.($key+1).'</td>';
			print '<td>'.$code.'</td>';
			print '<td>'.$val["Code"].'</td>';
			print '<td>'.$val["Description"].'</td>';
			print '<td>'.$val["ShortDescription"].'</td>';
			print '<td>'.'</td>';
			print '<td>'.$val["Type"].'</td>';
			print '<td>'.$val["Group"].'</td>';
			print '<td>'.$val["Desc_Group"].'</td>';
			print '<td>'.$val["SubGroup"].'</td>';
			print '<td>'.$val["Desc_SubGroup"].'</td>';
			print '<td>'.$val["Class"].'</td>';
			print '<td>'.$val["Desc_Class"].'</td>';
			print '<td>'.$val["SubClass"].'</td>';
			print '<td>'.$val["Desc_SubClass"].'</td>';
			print '</tr>';
		}
		print '</table>';*/
		
		
		if(is_array($response["response"])){
            //$data=[];
			//print '<pre>';
			$listCode=[];
			$listData = $response["response"];
			$list1 = [];
			foreach($listData as $key=>$obj){
				//print $obj->ShortCode.' '.$obj->Description.' '.$obj->Code.' '.$obj->SubClass.' ';
				//print $obj->Type.' '.$obj->Group.' '.$obj->Class.' '.$obj->SubClass.' ';
				$params=[':codigo'=>(string)$obj["Code"], ':short_code'=>(int)$obj["ShortCode"], ':nombre'=>(string)$obj["Description"], ':descripcion'=>(string)$obj["ShortDescription"]];
				if(in_array($obj["Code"], $listProducts)){
					$sqle="UPDATE alcos_producto SET short_code=:short_code, nombre=:nombre, descripcion=:descripcion WHERE codigo=:codigo"; //publicar en 1 si esta en 1
					array_push($list1, $obj["Code"]);
				}
				else{
					$sqle="INSERT INTO alcos_producto(short_code, codigo, nombre, descripcion, publicar) VALUES (:short_code, :codigo, :nombre, :descripcion, NULL)";
				}
				Yii::$app->db->createCommand($sqle, $params)->execute();
				array_push($listCode, (string)$obj["Code"]);
                //array_push($data, [$params[":codigo"], rand(25, 70), rand(25, 70), rand(25, 70), rand(25, 70), rand(25, 70), (rand(2010, 2018)."-".rand(01, 12)."-".rand(01, 30))]);
			}
			$textCodes = implode("', '", $list1);
			$sqlUp="UPDATE alcos_producto SET publicar = null WHERE codigo NOT IN ('".$textCodes."')";
			Yii::$app->db->createCommand($sqlUp)->execute();
			
			//print_r($listCode);
			//exit();
			
			$response = \backend\models\ApiRest::sendPost('service/pricelist', ['codes'=>json_encode($listCode)], $token);
			
            $listPrice = $response["response"];
            //$prices = $qs->getListPrice($listCode);
            /*print "<pre>";
            print_r($listPrice);
			exit();*/
			$sql1=" SELECT getPrecio(:code, :price)";
			//$prod = Producto::findOne(['codigo'=>trim($precioprod['codigo_articulo'])]);
			$priceIn=Yii::$app->db->createCommand($sql1);
			foreach ($listPrice as $code => $price) {
				$price = trim($price);
				$priceIn->bindValue(":code", $code);
				$priceIn->bindValue(":price", $price);
                $priceIn->queryScalar();                
            }
            
            //exit();
            return $this->redirect(["/producto/index"]);
		}
		
        //return $this->render('soap', ['listData'=>$listData, 'fn'=>$fn]);
    }
    public function actionPreciosinc(){
    	$sql="SELECT codigo FROM alcos_producto";
    	$listProducts=Yii::$app->db->createCommand($sql)->queryColumn();
    	/*print "<pre>";
    	print_r($listProducts);
    	 exit();*/
    	
    	$user = Yii::$app->user->identity;
    	$token = md5 ( $user->password );

    	$response = \backend\models\ApiRest::sendPost('service/pricelist', ['codes'=>json_encode($listProducts)], $token);
    		
    	$listPrice = $response["response"];
    	
    	$sql1=" SELECT getPrecio(:code, :price)";
    	//$prod = Producto::findOne(['codigo'=>trim($precioprod['codigo_articulo'])]);
    	$priceIn=Yii::$app->db->createCommand($sql1);
    	foreach ($listPrice as $code => $price) {
    		$price = trim($price);
    		$priceIn->bindValue(":code", $code);
    		$priceIn->bindValue(":price", $price);
    		$priceIn->queryScalar();
    	}
    		
    	//exit();
    	return $this->redirect(["/producto/index"]);
    }

	public function actionAddattributes($id) {
		$this->enableCsrfValidation = false;
        $model = \backend\models\Producto::findOne($id);
		//$model->producto_id=$id;
		$listAtributos=\backend\models\Atributos::find()->where("id<3")->all();

        if (isset($_POST["attr"])) {
			$attributes=$_POST["attr"];
			foreach($attributes as $attr=>$values){
				$sql="SELECT * FROM alcos_tiene WHERE propiedades_id=:attr AND producto_id=:idp";
				$d=Yii::$app->db->createCommand($sql);
				$d->bindParam(":attr", $attr);
				$d->bindParam(":idp", $id);
				$prod=$d->queryOne();
				$descripcion=json_encode($values, JSON_UNESCAPED_UNICODE, true);
				if($prod){
					$sqlIU="UPDATE alcos_tiene SET descripcion=:descripcion WHERE propiedades_id=:attr AND producto_id=:idp";
				}
				else
					$sqlIU="INSERT INTO alcos_tiene(producto_id, propiedades_id, descripcion) VALUES(:idp, :attr, :descripcion)";
				$d=Yii::$app->db->createCommand($sqlIU);
				$d->bindParam(":descripcion", $descripcion);
				$d->bindParam(":attr", $attr);
				$d->bindParam(":idp", $id);
				$prod=$d->execute();
			}
			return 1;
            \Yii::$app->end();
        }
        return $this->renderPartial('addattributes', [
			'model' => $model,
			'listAtributos'=>$listAtributos
        ]);
        \Yii::$app->end();
    }



    public function actionAddAttrib($id, $idat) {
        $attr = \backend\models\Atributos::findOne($idat);
        $sql = "SELECT idat, descripcion FROM alcos_tiene_atributos WHERE producto_id=:idp AND propiedades_id=:idat";
        $d=Yii::$app->db->createCommand($sql);
  		$d->bindValue(":idat", $idat);
  		$d->bindValue(":idp", $id);
  		$dataAttr = $d->queryOne();
  		if($dataAttr===null)
  		    $dataAttr = ['idat'=>null, 'descripcion'=>null];
  		    
  		if (isset($_POST["dataAttr"])) {
  		    $descripcion = $_POST["dataAttr"];
  		    if($descripcion!=""){
				if($dataAttr["idat"]){
					$sqlIU="UPDATE alcos_tiene_atributos SET descripcion=:descripcion WHERE propiedades_id=:attr AND producto_id=:idp";
				}
				else
					$sqlIU="INSERT INTO alcos_tiene_atributos(producto_id, propiedades_id, descripcion) VALUES(:idp, :attr, :descripcion)";
				$d=Yii::$app->db->createCommand($sqlIU);
				$d->bindValue(":descripcion", $descripcion);
				$d->bindValue(":attr", $idat);
				$d->bindValue(":idp", $id);
				$prod=$d->execute();
			}
			else{
			    $sqlDel="DELETE FROM alcos_tiene_atributos WHERE propiedades_id=:attr AND producto_id=:idp";
				$d=Yii::$app->db->createCommand($sqlDel);
				$d->bindValue(":attr", $idat);
				$d->bindValue(":idp", $id);
				$prod=$d->execute();
			}
			return 1;
            \Yii::$app->end();
  		}
        
        return $this->renderPartial('addattrib', [
  			'model' => $model,
  			'listAtributos' => $listAtributos,
  			'attr' => $attr,
  			'dataAttr' => $dataAttr
        ]);
        \Yii::$app->end();
      }

	public function actionAddsintomas($id) {
		$this->enableCsrfValidation = false;
        $model = new \backend\models\Pertenece;
		$model->producto_id=$id;
        if ($model->load(Yii::$app->request->post())) {
			$ids=$model->sintomas_id;
			$sql="SELECT COUNT(*) AS t FROM alcos_pertenece WHERE producto_id=:idp AND sintomas_id=:ids";
			$d=Yii::$app->db->createCommand($sql);
			$d->bindParam(":idp", $id);
			$d->bindParam(":ids", $ids);
			$datos=$d->queryOne();
			if($datos["t"]>0)
				return 1;
            if ($model->save()) {
				return 1;
				\Yii::$app->end();
                /*$data = $model->getErrors();
                return json_encode($data);*/
            }
        }
        return $this->renderPartial('addsintomas', [
            'model' => $model
        ]);
        \Yii::$app->end();
    }

	public function actionAddpreciouser($id) {
		$this->enableCsrfValidation = false;
        $model = new \backend\models\Productoprecio;
		$model->producto_id=$id;
        if ($model->load(Yii::$app->request->post())) {
            if ($model->save()) {
				return 1;
				//\Yii::$app->end();
                /*$data = $model->getErrors();
                return json_encode($data);*/
				exit();
            }
        }
        return $this->renderPartial('addpreciouser', [
            'model' => $model
        ]);
        \Yii::$app->end();
    }
	
	
	public function actionEditpreciouser($idp=null) {
		$this->enableCsrfValidation = false;
		$id=isset($_POST["id"]) && $_POST["id"]!=""?$_POST["id"]:null;
		if($id)
			$model = \backend\models\Productoprecio::findOne($id);
		else
			$model = new \backend\models\Productoprecio;
		if($idp)
			$model->producto_id=$idp;
        if ($model->load(Yii::$app->request->post())) {
            if ($model->save()) {
				return 1;
				//\Yii::$app->end();
                /*$data = $model->getErrors();
                return json_encode($data);*/
            }
        }
        return $this->renderPartial('addpreciouser', [
            'model' => $model
        ]);
        \Yii::$app->end();
    }

    public function actionView($id) {
        return $this->renderPartial('view', [
                    'model' => $this->findModel($id),
        ]);
    }

    public function actionDetail($id) {
		$model = $this->findModel($id);
		$query = \backend\models\Archivos::find();
		//$query->andFilterWhere(['like', 'nombreProducto', $search]);
		$query->andWhere(['producto_id' => $id]);
		$query->orderBy(['orden'=>SORT_ASC, 'id'=>SORT_ASC]);
		$dataProvider = new \yii\data\ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 8,
            ],
        ]);

		$query = \backend\models\Pertenece::find();
		//$query->andFilterWhere(['like', 'nombreProducto', $search]);
		$query->andWhere(['producto_id' => $id]);
		$listSintomas = new \yii\data\ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 8,
            ],
        ]);

		$query = \backend\models\Productoprecio::find();
		//$query->andFilterWhere(['like', 'nombreProducto', $search]);
		$query->andWhere(['producto_id' => $id]);
		$listPrecios = new \yii\data\ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 8,
            ],
        ]);

		$listMuestras=$model->getIdUserMuestras($id);
		if(isset($_POST["muestras"])){
			$listCheck=$_POST["muestras"];
			//print_r($listCheck);
			foreach($listCheck as $k=>$v){
				if(!in_array($v, $listMuestras)){
					$sql="INSERT INTO alcos_muestras(producto_id, type_user_idtp) VALUES (:idp, :idu)";
					$d=Yii::$app->db->createCommand($sql);
					$d->bindParam(":idp", $id);
					$d->bindParam(":idu", $v);
					$dt=$d->execute();
				}
			}
			$this->redirect(["detail", "id"=>$model->id]);
		}

        return $this->render('detail', [
            'model' => $model,
			'dataProvider'=>$dataProvider,
			'listSintomas'=>$listSintomas,
			'listPrecios'=>$listPrecios,
			'listMuestras'=>$listMuestras,
        ]);
    }

    public function actionOrden() {
        $model = new Producto();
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
        $model = new Producto();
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
        $model = new Producto();
        $content = $objPHPExcel = new \PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        $datarepot = $model->findpdf();
        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $objPHPExcel->getActiveSheet()->setTitle('Producto')
                ->setCellValue('A1', 'id')
                ->setCellValue('B1', 'codigo')
                ->setCellValue('C1', 'nombre')
                ->setCellValue('D1', 'receta')
                ->setCellValue('E1', 'clase_id')
                ->setCellValue('F1', 'subclase_id')
                ->setCellValue('G1', 'orden')
                ->setCellValue('H1', 'muestra')
        ;
        $row = 2;
        foreach ($datarepot as $key => $val) {
            $objPHPExcel->getActiveSheet()->setCellValue('A' . $row, $val->id);
            $objPHPExcel->getActiveSheet()->setCellValue('B' . $row, $val->codigo);
            $objPHPExcel->getActiveSheet()->setCellValue('C' . $row, $val->nombre);
            $objPHPExcel->getActiveSheet()->setCellValue('D' . $row, $val->receta);
            $objPHPExcel->getActiveSheet()->setCellValue('E' . $row, $val->clase_id);
            $objPHPExcel->getActiveSheet()->setCellValue('F' . $row, $val->subclase_id);
            $objPHPExcel->getActiveSheet()->setCellValue('G' . $row, $val->orden);
            $objPHPExcel->getActiveSheet()->setCellValue('H' . $row, $val->muestra);
            $row++;
        }
        header('Content-Type: application/vnd.ms-excel');
        $filename = "Producto" . date("d-m-Y-His") . ".xls";
        header('Content-Disposition: attachment;filename=' . $filename . ' ');
        header('Cache-Control: max-age=0');
        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');
    }

    public function actionReportexcelid($id) {
        $model = new Producto();
        $content = $objPHPExcel = new \PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        $datarepot = $model->findpdfid($id);
        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $objPHPExcel->getActiveSheet()->setTitle('Producto')
                ->setCellValue('A1', 'id')
                ->setCellValue('B1', 'codigo')
                ->setCellValue('C1', 'nombre')
                ->setCellValue('D1', 'receta')
                ->setCellValue('E1', 'clase_id')
                ->setCellValue('F1', 'subclase_id')
                ->setCellValue('G1', 'orden')
                ->setCellValue('H1', 'muestra')
        ;
        $row = 2;
        foreach ($datarepot as $key => $val) {

            $objPHPExcel->getActiveSheet()->setCellValue('A' . $row, $val->id);
            $objPHPExcel->getActiveSheet()->setCellValue('B' . $row, $val->codigo);
            $objPHPExcel->getActiveSheet()->setCellValue('C' . $row, $val->nombre);
            $objPHPExcel->getActiveSheet()->setCellValue('D' . $row, $val->receta);
            $objPHPExcel->getActiveSheet()->setCellValue('E' . $row, $val->clase_id);
            $objPHPExcel->getActiveSheet()->setCellValue('F' . $row, $val->subclase_id);
            $objPHPExcel->getActiveSheet()->setCellValue('G' . $row, $val->orden);
            $objPHPExcel->getActiveSheet()->setCellValue('H' . $row, $val->muestra);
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
    
    public function actionEliminarsintoma() {
    	$sql = "DELETE FROM alcos_pertenece WHERE producto_id = :producto_id AND sintomas_id = :sintomas_id";
    	Yii::$app->db->createCommand($sql, [':producto_id'=>$_POST["producto_id"], ':sintomas_id'=>$_POST["sintomas_id"]])->execute();
    	print 1; exit();
    	// return $this->redirect(['index']);
    }

    protected function findModel($id) {
        if (($model = Producto::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('No existe contenido.');
    }

}
