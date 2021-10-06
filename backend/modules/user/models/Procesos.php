<?php

namespace backend\modules\user\models;

use Yii;

/**
 * This is the model class for table "dmc_procesos".
 *
 * @property string $id
 * @property string $proceso_id
 * @property string $route
 * @property string $descripcion
 * @property int $mostrar
 */
class Procesos extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName(){
        return 'dmc_procesos';
    }

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
            [['proceso_id', 'mostrar'], 'integer'],
            [['mostrar'], 'required'],
            [['route', 'descripcion'], 'string', 'max' => 250],
        ];
    }

    public function findpdf() {
        $sql = 'SELECT * FROM dmc_procesos ORDER BY orden ASC';
        return Procesos::findBySql($sql)->all();
    }
	
    public function findpdfid($id) {
        $sql = 'SELECT * FROM dmc_procesos WHERE id = ' . $id;
        return Procesos::findBySql($sql)->all();
    }
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'proceso_id' => 'Proceso ID',
            'route' => 'Route',
            'descripcion' => 'Descripcion',
            'mostrar' => 'Mostrar',
            'module'=>'Módulo'
        ];
    }
    public function getTienePermisos(){
		return $this->hasMany(TienePermiso::className(), ['proceso_id' => 'id']);
	}
	public static function deleteGroup($ids_array){
		foreach($ids_array as $v){
			$sql="DELETE FROM {{%procesos}} WHERE id =:id";
			$del=Yii::$app->db->createCommand($sql);
			$del->bindParam(":id", $v);
			$delete=$del->execute();
		}
        return 1;
	}
    
    
    public function getSublist($idpr){
        $datos=[];
        $sql="SELECT * FROM dmc_procesos WHERE proceso_id=:idpr";
        $datos = Yii::$app->db->createCommand($sql, [":idpr"=>$idpr])->queryAll();
        $datos=self::find()->andWhere(['proceso_id'=>$idpr])->andWhere('mostrar > 0')->orderBy(['route'=>SORT_ASC])->all();
        return $datos;
    }
    
	
	public function getModules(){
		$sql="SELECT p.id, p.modulo FROM usr_procesos p GROUP BY modulo;";
		$listModule=Yii::$app->db->createCommand($sql)->queryAll();
		return $listModule;
	}
	
	public function getControllers($module=null){
		$sql="SELECT p.id, p.modulo, p.controller FROM usr_procesos p WHERE ".($module?"modulo=:module":"1")." GROUP BY controller";
		$d=Yii::$app->db->createCommand($sql);
		$d->bindParam(":module", $module);
		$listController=$d->queryAll();
		return $listController;
	}
	
	public function getActions($module=null, $controller=null, $active=null){
		$sql="SELECT p.id, p.modulo, p.controller, p.action, p.mostrar, p.descripcion FROM usr_procesos p WHERE modulo=:module AND controller=:controller";
		if($active){
			$sql.="AND mostrar=:active";
		}
		$d=Yii::$app->db->createCommand($sql);
		$d->bindParam(":module", $module);
		$d->bindParam(":controller", $controller);
		if($active)
			$d->bindParam(":active", $active);
		$listController=$d->queryAll();
		return $listController;
	}
	
	public function getActionList(){
		$sql="SELECT p.id, p.action FROM usr_procesos p GROUP BY action;";
		$listModule=Yii::$app->db->createCommand($sql)->queryAll();
		return $listModule;
	}
	
	public function permisionRequired(){
		/*$adminReqAction=['users'=>['changepassword', 'me']];
		$publicReqAction=['account'=>['index', 'me', 'changepassword']];*/
		$sql="SELECT id FROM dmc_procesos WHERE route IN ('usuario/perfil', 'usuario/changepassword', 'account/index', 'account/perfil', 'account/change-password')";
		$listWebsite=Yii::$app->db->createCommand($sql)->queryColumn();
		return $listWebsite;
	}
	
	public static function getAllControllerActions(){
		$controllers = \yii\helpers\FileHelper::findFiles(Yii::getAlias('@backend/controllers'), ['recursive' => true]);
		self::setAddControllers($controllers, 'admin');
		
		$controllers = \yii\helpers\FileHelper::findFiles(Yii::getAlias('@backend/modules/user/controllers'), ['recursive' => true]);
		self::setAddControllers($controllers, 'user', 'user');
		
		/*$controllers = \yii\helpers\FileHelper::findFiles(Yii::getAlias('@backend/modules/place/controllers'), ['recursive' => true]);
		 self::setAddControllers($controllers, 'place');*/
		
		$controllers = \yii\helpers\FileHelper::findFiles(Yii::getAlias('@backend/modules/cms/controllers'), ['recursive' => true]);
		self::setAddControllers($controllers, 'cms', 'cms');
		
		$controllers = \yii\helpers\FileHelper::findFiles(Yii::getAlias('@frontend/controllers'), ['recursive' => true]);
		self::setAddControllers($controllers, 'website');
	}
	public static function setAddControllers($controllers, $module='admin', $routeBase=''){
        $model=self::findOne(["module"=>$module]);
        //print "<b>".$module."</b><br/>";
        if($model===null){
            $model=new self();
            $model->module=$module;
            $model->route=$routeBase;
            $model->descripcion=ucfirst($routeBase);
            $model->mostrar=1;
            $model->save();
            //print_r($model->getErrors());
        }
        
        //print_r($controllers);
        //print "<br/><br/>";
		//$labelsAttr=['index'=>'Listar', 'view'=>'Detalle', 'create'=>'Añadir', 'update'=>'Modificar', 'delete'=>'Eliminar', 'deletegroup'=>'Eliminar en bloque', 'excel'=>'Generar en Excel', 'order'=>'Ordenar', 'me'=>'Mi Perfil', 'changepassword'=>'Cambiar Contraseña', 'login'=>'Iniciar Sesión', 'logout'=>'Cerrar Sesión'];
		$labelsAttr=['index'=>'Listar', 'view'=>'Detalle', 'create'=>'Añadir', 'update'=>'Modificar', 'suprimir'=>'Eliminar', 'suprimir'=>'Eliminar', 'suprimirbloque'=>'Eliminar en bloque', 'excel'=>'Generar en Excel', 'orden'=>'Ordenar', 'me'=>'Mi Perfil', 'changepassword'=>'Cambiar Contraseña', 'login'=>'Iniciar Sesión', 'logout'=>'Cerrar Sesión'];
		foreach ($controllers as $controller) {
			$contents = file_get_contents($controller);
			$controllerId = \yii\helpers\Inflector::camel2id(substr(basename($controller), 0, -14));
			preg_match_all('/public function action(\w+?)\(/', $contents, $result);
            
            $restRoute = substr($routeBase, -1);
            if(strlen($restRoute)>0 && $restRoute!="/")
                $routeBase=$routeBase."/";
            $routeCtr=$routeBase.$controllerId;
            $control=self::findOne(["route"=>$routeCtr]);
            if($control===null){
                $control=new self();
                //$control->module=$module;
                $control->route=$routeCtr;
                $control->descripcion=ucfirst($controllerId);
                $control->mostrar=2;
                $control->proceso_id=$model->id;
                $control->save();
            }
			//print $controllerId."<br/>";
			$protectedControllers=stripos($contents, 'return \backend\modules\user\models\Typeuser::getAccessPermission');
            if($protectedControllers){				
				foreach ($result[1] as $action) {
					$actionId = \yii\helpers\Inflector::camel2id($action);
					if($action!='s'){
                        //print  $controllerId."<br/>";
						if($module=='websites' && $controllerId=='sites'){
							
						}
						else{
                            $route=$routeBase.$controllerId."/".$actionId;
                            //print $route."<br/>";
							$sqlC="SELECT id, route, descripcion FROM dmc_procesos WHERE route='".$route."'";
							$d=Yii::$app->db->createCommand($sqlC)->queryOne();
							if(!$d){
								$label=array_key_exists($actionId, $labelsAttr)?$labelsAttr[$actionId].' '.ucfirst($controllerId):'';
								$sqlI="INSERT INTO dmc_procesos(proceso_id, route, descripcion, mostrar) VALUES (".$control->id.", '".$route."', '".$label."', 1)";
								$c=Yii::$app->db->createCommand($sqlI)->execute();
							}
						}
					}
				}
			}
			
		}
        //exit();
	}
}
