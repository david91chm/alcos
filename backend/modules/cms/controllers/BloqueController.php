<?php

namespace app\controllers;

use Yii;
use app\models\Bloque;
use app\models\search\BloqueSearch;
use backend\modules\user\models\User;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * BloqueController implements the CRUD actions for Bloque model.
 */
class BloqueController extends Controller
{
    /**
     * @inheritdoc
     */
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
                	]
                ],
                /*'denyCallback' => function ($rule, $action) {
			        throw new \Exception('No tienes los suficientes permisos para acceder a esta página');
			    }*/
            ],
        ];
    }

    /**
     * Lists all Bloque models.
     * @return mixed
     */
    public function actionIndex(){
        $searchModel = new BloqueSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Bloque model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id){
        return $this->render('bxslider', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Bloque model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate(){
		$listWidgets=Yii::$app->params["listWidgets"];
		if(isset($_GET["type"]))
			$_form=$_GET["type"];
		else
			return $this->redirect(['index']);
		$widgetId=$listWidgets[$_form];
        $model = new Bloque();
		$model->user_id=1;
		$model->type_cnt=$_form;
        if ($model->load(Yii::$app->request->post())) {
			if($model->save())
				return $this->redirect(['index']);
        }
		//print_r($model->getErrors());
		return $this->render('create', [
			'model' => $model, '_form'=>$_form, 'widgetId'=>$widgetId
		]);
    }

    /**
     * Updates an existing Bloque model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id){
		$listWidgets=Yii::$app->params["listWidgets"];
        $model = $this->findModel($id);
		$widgetId=$listWidgets[$model->type_cnt];

        if ($model->load(Yii::$app->request->post())) {
			if($model->save())
				return $this->redirect(['index']);
        } 
		return $this->render('update', [
			'model' => $model, '_form'=>$model->type_cnt, 'widgetId'=>$widgetId
		]);
    }

    /**
     * Deletes an existing Bloque model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id){
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }
	public function actionListblock(){
		$b=new Bloque;
		$datos=$b->getBloques();
		print Yii::$app->controller->renderPartial("listblock", ["datos"=>$datos]);
	}

    /**
     * Finds the Bloque model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Bloque the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id){
        if (($model = Bloque::findOne($id)) !== null) {
            return $model;
        }
		else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
	public function actionError(){
		//print "dddddddddd";
        $error = Yii::$app->errorHandler->error;
		print "dddddddd";
        if( $error ){
            return $this -> render( 'error', array( 'error' => $error ) );
        }
    }
}