<?php

namespace app\modules\cms\controllers;

use Yii;
use backend\modules\cms\models\Page;
use backend\modules\cms\models\Layout;
use backend\modules\cms\models\search\PageSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * PageController implements the CRUD actions for Page model.
 */
class PageController extends Controller{
    /**
     * @inheritdoc
    */
	//public $bloque;
    public function behaviors(){
        return [
            'access' => [
                'class' => AccessControl::className(),
                //'only' => ['index', 'create', 'signup'],
                'rules' => [
                	[
                		'allow' => true,
                		// 'actions' => ['index', 'create', 'update', 'view', 'delete', 'deletegroup', 'order', 'excel'],
                		'roles' => [
                			'@'
                		],
                		'matchCallback' => function ($rule, $action) {
                			return \backend\modules\user\models\Typeuser::getAccessPermission ( $this->module->id, $this->id, $action->id );
                		}
                	],
					[
                        'allow' => true,
                        'actions' => ['vista'],
                        //'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    /**
     * Lists all Page models.
     * @return mixed
     */
    public function actionIndex(){
        $searchModel = new PageSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
		//$dataProvider->pagination->pagesize=15;

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Page model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id){
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }
	
	public function actionVista($url, $idp=null){
		//$menu=\app\models\Menu::findOne($id);
		$page=new Page;
		$menuRow=$page->getMenuId($url);
		$model=$this->findModel($menuRow->idp);
		$layout=Layout::findOne($model->layout_pag);
		if($layout==null)
			$this->layout="/videci";
		else
			$this->layout="@app/frontend/views/layouts/".$layout->layout_file;
		//$this->layout = '@app/views/layouts/main';
        return $this->render('page', [
            'model' => $model,'id'=>$idp
        ]);
    }

    /**
     * Creates a new Page model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate(){
		$typeEdit=isset($_GET["type"]) && is_numeric($_GET["type"]) && $_GET["type"]==1?1:0;
        $model = new Page(['scenario' => 'create']);
		$model->layout_pag=1;
		$model->contentpage="<div class=\"container\">\n\t<div class=\"row\">\n\t\t<div class=\"col-md-12\">&nbsp;</div>\n\t</div>\n</div>";
		$model->fecha_create=Date("Y-m-d H:i:s");
        if ($model->load(Yii::$app->request->post())) {
			$layout=Layout::findOne($model->layout_pag);
			$content_page=$model->content_page;
			$textContent=strip_tags($content_page);
			$model->contentpage = trim($textContent);
			$model->layout_pag=1;
			$model->text_url=$model->text_url=="" || $model->text_url==null?$model->stringUrl($model->titulo):$model->text_url;
			if($model->save()){
				$fileName=__DIR__ . '/../views/_content/'.$model->idp.'.php';
				//chmod($fileName, 0777);
				$nuevoarchivo = fopen($fileName, "w+");
				fwrite($nuevoarchivo,$content_page);
				fclose($nuevoarchivo);
				return $this->redirect(['update', 'id' => $model->idp]);
			}
			print_r($model->getErrors());
        } 
		return $this->render('create', [
			'model' => $model,
			'typeEdit'=>$typeEdit,
		]);
    }

    /**
     * Updates an existing Page model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id){
		$typeEdit=isset($_GET["type"]) && is_numeric($_GET["type"]) && $_GET["type"]==1?1:0;
		$model = $this->findModel($id);
		$model->scenario='update';
		$content_page = file_get_contents(__DIR__ . '/../views/_content/'.$model->idp.'.php', true);
		$model->content_page=$content_page;
		if ($model->load(Yii::$app->request->post())) {
			$layout=Layout::findOne($model->layout_pag);
			$content_page=$model->content_page;
			$textContent=strip_tags($content_page);
			$textContent=preg_replace('/[\n|\r|\n\r|\t][\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s\s]/i', ' ', $textContent);
			$model->contentpage = $textContent;
			if($model->save()){
				$nuevoarchivo = fopen(__DIR__ . '/../views/_content/'.$model->idp.'.php', "w+");
				fwrite($nuevoarchivo,$content_page);
				fclose($nuevoarchivo);
				return $this->redirect(['update', 'id' => $model->idp]);
			}
        } 
		return $this->render('update', [
			'model' => $model,
			'typeEdit'=>$typeEdit
		]);
    } 
	public function actionUpdate_code($id){
		$typeEdit=isset($_GET["type"]) && is_numeric($_GET["type"]) && $_GET["type"]==1?1:0;
		$model = $this->findModel($id);
		$model->scenario='update';
		$content_page = file_get_contents(__DIR__ . '/../views/_content/'.$model->idp.'.php', true);
		$model->content_page=$content_page;
		if ($model->load(Yii::$app->request->post())) {
			$layout=Layout::findOne($model->layout_pag);
			$content_page=$model->content_page;
			$model->contentpage=strip_tags($content_page);
			if($model->save()){
				$nuevoarchivo = fopen(__DIR__ . '/../views/_content/'.$model->idp.'.php', "w+");
				fwrite($nuevoarchivo,$content_page);
				fclose($nuevoarchivo);
				return $this->redirect(['update_code', 'id' => $model->idp]);
			}
        } 
		return $this->render('update_code', [
			'model' => $model,
			'typeEdit'=>$typeEdit
		]);
    }

    /**
     * Deletes an existing Page model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id){
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }
    public function actionBacktable(){
        $model=Page::find()->all();
		$dbTable=[];
		$array=[];
		foreach($model as $key=>$page){
			//print json_encode($page);
			$content = htmlentities($page->contentpage);
			$row=[
				'idp'=>$page->idp,
				'titulo'=>$page->titulo,
				'contentpage'=>$page->contentpage,
				'layout_pag'=>$page->layout_pag,
				'text_style'=>$page->text_style,
				'text_url'=>$page->text_url,
				'fecha_create'=>$page->fecha_create,
				'user_idp'=>$page->user_idp,
			];
			array_push($dbTable, $row);
			if (($model = Page::findOne($page->idp)) !== null) {
				//return $model;
				$row = "UPDATE public.dmc_page SET titulo='".$page->titulo."', contentpage='".$content."', layout_pag='".$page->layout_pag."', text_url='".$page->text_url."', fecha_create='".$page->fecha_create."' WHERE idp=".$page->idp.";";
				//print '<br/><br/>';
				array_push($array, $row);
			}
			else {
				$row = "INSERT INTO public.dmc_page(idp, titulo, contentpage, layout_pag, text_url, fecha_create, user_idp) VALUES (null, '".$page->titulo."', '".$content."', '".$page->layout_pag."', '".$page->text_url."', '".$page->fecha_create."', 1);";
				array_push($array, $row);
			}
		}
		//print '<br/><br/>';
		//print htmlentities(json_encode($dbTable));
		print (json_encode($array));
        //return json_encode($model);
    }

    /**
     * Finds the Page model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Page the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id){
        if (($model = Page::findOne($id)) !== null) {
            return $model;
        }
		else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
	public function remplazaSpacios(){
		$ds=[];
		$space="";
		for($i=1; $i<500; $i++){
			$space.="&nbsp;";
			array_push($ds, $space);
		}
		return $ds;
	}
}
