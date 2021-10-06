<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "alcos_unidadnegocio".
 *
 * @property string $id
 * @property string $codigo Código
 * @property string $unidadnegocio Nombre Unidad Negocio
 * @property string $lugar_id Lugar Unidad Negocio
 * @property string $orden
 *
 * @property PerteneceUnegocio[] $perteneceUnegocios
 * @property DmchLugar $lugar
 */
class Unidadnegocio extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName(){
        return 'alcos_unidadnegocio';
    }

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
            [['unidadnegocio', 'lugar_id','cel'], 'required'],
            [['lugar_id', 'orden', 'vendedor_web'], 'integer'],
            [['codigo', 'stockCode', 'phone'], 'string', 'max' => 50],
            [['unidadnegocio', 'name'], 'string', 'max' => 100],
            [['unidadnegocio'], 'unique'],
        	[['address'], 'safe'],
            [['lugar_id'], 'exist', 'skipOnError' => true, 'targetClass' => Lugar::className(), 'targetAttribute' => ['lugar_id' => 'idl']],
        ];
    }

    public function findpdf() {
        $sql = 'SELECT * FROM alcos_unidadnegocio ORDER BY orden ASC';
        return Unidadnegocio::findBySql($sql)->all();
    }
	
    public function findpdfid($id) {
        $sql = 'SELECT * FROM alcos_unidadnegocio WHERE id = ' . $id;
        return Unidadnegocio::findBySql($sql)->all();
    }
    
    /**
     * @inheritdoc
     */
    public function attributeLabels(){
        return [
            'id' => 'ID',
            'codigo' => 'Código UN',
            'unidadnegocio' => 'Unidad de Negocio',
            'lugar_id' => 'Ubicacion',
            'orden' => 'Orden',
        	'stockCode'=>'Codigo Almacen',
        	'name'=>'Nombre',
        	'phone'=>'Teléfono',
        	'address'=>'Dirección',
        	'vendedor_web'=>'Vendedor Web'
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPerteneceUnegocios()
    {
        return $this->hasMany(self::className(), ['unidad_negocio_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getLugar()
    {
        return $this->hasOne(Lugar::className(), ['idl' => 'lugar_id']);
    }
    public static function assingUn($loginWS, $idu) {
    	if (isset ( $loginWS ['response'] ) && is_array ( $loginWS ['response'] )) {
    		$info = $loginWS ['response'];
    		if (isset ( $info ['unidad_negocio'] )) {
    			$sqlfind = "SELECT id, codigo FROM alcos_unidadnegocio WHERE codigo = :un";
    			$findUNg = Yii::$app->db->createCommand ( $sqlfind );
    			$findUNg->bindParam ( ":un", $info ['unidad_negocio'] );
    			$un = $findUNg->queryOne ();
    			if ($un) {
    				$sql11 = "SELECT usuario_id, unidad_negocio_id FROM alcos_pertenece_unegocio WHERE usuario_id=:idu AND unidad_negocio_id=:ung";
    				$inUneg = Yii::$app->db->createCommand ( $sql11, [
    					":idu" => $idu,
    					":ung" => $un ['id']
    				] )->queryOne ();
    				if (! $inUneg) {
    					$sqlUng = "INSERT INTO alcos_pertenece_unegocio(usuario_id, unidad_negocio_id) VALUES (:idu, :ung)";
    					$inUNg = Yii::$app->db->createCommand ( $sqlUng );
    					$inUNg->bindParam ( ":idu", $idu );
    					$inUNg->bindParam ( ":ung", $un ['id'] );
    					$inUNg->execute ();
    				}
    			}
    		}
    	}
    }
    
    public static function getUnidadNegocio($idu, $codeStock = true) {
    	$sql11 = "SELECT un.id, un.unidadnegocio, un.codigo, un.stockCode, un.name, un.phone, un.address, un.vendedor_web FROM alcos_pertenece_unegocio pu INNER JOIN alcos_unidadnegocio un ON pu.unidad_negocio_id=un.id WHERE usuario_id=:idu";
    	$inUneg = Yii::$app->db->createCommand ( $sql11, [
    		":idu" => $idu
    	] )->queryOne ();
    	if ($inUneg) {
    		if($codeStock)
    			return $inUneg['stockCode'];
    		else
    			return $inUneg;
    	}
    }
    
    public static function getUNList($user = null) {
    	if($user===null){
    		$user = Yii::$app->user->identity;
    	}
    	if($user->tipo_user!=1){
    		$sql11 = "SELECT un.id, un.unidadnegocio FROM alcos_pertenece_unegocio pu INNER JOIN alcos_unidadnegocio un ON pu.unidad_negocio_id=un.id WHERE usuario_id=:idu";
    		$inUneg = Yii::$app->db->createCommand ( $sql11, [
    			":idu" => $user->idu
    		] )->queryAll ();
    	}
    	else{
    		$sql11 = "SELECT un.id, un.unidadnegocio FROM alcos_unidadnegocio un";
    		$inUneg = Yii::$app->db->createCommand ( $sql11 )->queryAll ();
    	}
    	
    	return $inUneg;
    }
    
    public static function getInUserUn($idsun) {
    	if(is_array($idsun)){
    		$lisd = implode(", ", $idsun);
    		$cel = $lisd?$lisd:0;
    		$sql11 = "SELECT usuario_id FROM alcos_pertenece_unegocio WHERE unidad_negocio_id IN (".$cel.")";
    		$user = Yii::$app->user->identity;
    		if($user->tipo_user!==2){
    		    $sql11 = "SELECT usuario_id FROM alcos_pertenece_unegocio pu INNER JOIN dmc_user u ON u.idu=pu.usuario_id WHERE unidad_negocio_id IN (".$cel.") AND (u.tipo_user = 4 OR u.tipo_user = 5)";
    		}
    		$inUneg = Yii::$app->db->createCommand ( $sql11, [":idun"=>$idsun] )->queryColumn();
    		//print_r($inUneg); exit();
    	}
    	else{
    		$sql11 = "SELECT usuario_id FROM alcos_pertenece_unegocio WHERE unidad_negocio_id IN (:idun)";
    		$inUneg = Yii::$app->db->createCommand ( $sql11, [":idun"=>$idsun] )->queryColumn();
    	}
    	
    	return $inUneg;
    }
}
