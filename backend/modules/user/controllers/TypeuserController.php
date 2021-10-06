<?php

namespace app\modules\user\controllers;

use Yii;
use backend\modules\user\models\TypeUser;
use backend\modules\user\models\TypeUserSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * TypeuserController implements the CRUD actions for TypeUser model.
 */
class TypeuserController extends Controller
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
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

    /**
     * Lists all TypeUser models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new TypeUserSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TypeUser model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new TypeUser model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate(){
        $model = new Typeuser();
		$ps = new \backend\modules\user\models\Procesos;
         $sql="SELECT * FROM `dmc_procesos` WHERE `module` IS NOT NULL";
        $modules=Yii::$app->db->createCommand($sql)->queryAll();
		/*$listProcessAdmin=$ps->find()->andWhere(['modulo'=>'admin', 'mostrar'=>1])->orderBy(['controller'=>SORT_ASC])->all();
		$listProcessUser=$ps->find()->andWhere(['modulo'=>'user', 'mostrar'=>1])->orderBy(['controller'=>SORT_ASC])->all();
		$listProcessWebsite=$ps->find()->andWhere(['modulo'=>'website', 'mostrar'=>1])->orderBy(['controller'=>SORT_ASC])->all();
		$listProcessDcms=$ps->find()->andWhere(['modulo'=>'dcms', 'mostrar'=>1])->orderBy(['controller'=>SORT_ASC])->all();*/
		$permisionListRequired=$ps->permisionRequired();
        if ($model->load(Yii::$app->request->post())) {
			$listChecks=isset($_POST["permision"])?$_POST["permision"]:[];
			$listChecks=array_merge($listChecks, $permisionListRequired);
			//print_r($listChecks);
			$model->permission=count($listChecks)>0?1:null;
			if($model->save()){
				foreach($listChecks as $key=>$v){
					$sql="SELECT id, proceso_id FROM dmc_tiene_permiso WHERE tipouser_id=".$model->idtp." AND proceso_id=".$v;
					$d=Yii::$app->db->createCommand($sql)->queryOne();
					if(!$d){
						$sql="INSERT INTO dmc_tiene_permiso(tipouser_id, proceso_id) VALUES (".$model->idtp.", ".$v.")";
						$d=Yii::$app->db->createCommand($sql)->execute();
					}
				}
				return $this->redirect(['index']);
			}
			//return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'proceso'=>$ps,
            'modules'=>$modules,
            'permisionListRequired' => $permisionListRequired,
        ]);
    }

    /**
     * Updates an existing TypeUser model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id){
        $model = $this->findModel($id);
		//$ps=new \backend\modules\user\models\TienePermiso;
		$ps = new \backend\modules\user\models\Procesos;
        $sql="SELECT * FROM `dmc_procesos` WHERE `module` IS NOT NULL";
        $modules=Yii::$app->db->createCommand($sql)->queryAll();
		/*$listProcessAdmin=$ps->find()->andWhere(['modulo'=>'admin', 'mostrar'=>1])->orderBy(['controller'=>SORT_ASC])->all();
		$listProcessUser=$ps->find()->andWhere(['modulo'=>'user', 'mostrar'=>1])->orderBy(['controller'=>SORT_ASC])->all();
		$listProcessWebsite=$ps->find()->andWhere(['modulo'=>'website', 'mostrar'=>1])->orderBy(['controller'=>SORT_ASC])->all();
		$listProcessDcms=$ps->find()->andWhere(['modulo'=>'dcms', 'mostrar'=>1])->orderBy(['controller'=>SORT_ASC])->all();*/
		$permisionListRequired=$ps->permisionRequired();
		
		$addList=\backend\modules\user\models\TienePermiso::find()->select('proceso_id')->andWhere(['tipouser_id'=>$id])->asArray()->column();
        if ($model->load(Yii::$app->request->post())) {
			$listChecks=isset($_POST["permision"])?$_POST["permision"]:[];
            $listChecks=array_merge($listChecks, $permisionListRequired);
			$model->permission=count($listChecks)>0?1:null;
			if($model->save()){
				//$listProces=array_merge($listProcessAdmin, $listProcessUser, $listProcessWebsite, $listProcessDcms);
				foreach($listChecks as $key=>$v){
                    $sql="SELECT id, proceso_id FROM dmc_tiene_permiso WHERE tipouser_id=".$model->idtp." AND proceso_id=".$v;
                    $d=Yii::$app->db->createCommand($sql)->queryOne();
                    if(!$d){
                        $sql="INSERT INTO dmc_tiene_permiso(tipouser_id, proceso_id) VALUES (".$model->idtp.", ".$v.")";
                        $d=Yii::$app->db->createCommand($sql)->execute();
                    }
				}
                $listIds=implode(",", $listChecks);
                $sql="DELETE FROM dmc_tiene_permiso WHERE tipouser_id = ".$model->idtp." AND proceso_id NOT IN(".$listIds.")";
				$d=Yii::$app->db->createCommand($sql)->execute();
				return $this->redirect(["index"]);;
			}
			//return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'proceso'=>$ps,
            'modules'=>$modules,
            'permisionListRequired' => $permisionListRequired,
			'addList'=>$addList
        ]);
    }

    /**
     * Deletes an existing TypeUser model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the TypeUser model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return TypeUser the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = TypeUser::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
