<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "alcos_cobros".
 *
 * @property int $id
 * @property string $fechaPago
 * @property int $codigoPago
 * @property int $tipoTjt
 * @property int $nroTjt
 * @property int $codigoTransac
 * @property float $montoPago
 * @property int nrfac
 * @property int estado
 */
class Cobros extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
	public $unidadnegocio;
    public static function tableName()
    {
        return 'alcos_cobros';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(){
        return [
            [['fechaPago', 'estado'], 'required'],
            [['codigoSai', 'codigoTransac', 'estado'], 'integer'],
            [['fechaPago'], 'safe'],
            [['montoPago'], 'number'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'fechaPago' => 'Fecha Pago',
            'codigoSai' => 'Código Trans.',
            'codigoTransac' => 'Cod.Transacción',
        	'estado'=>'Estado',
        	'user_id' => 'Cliente',
        	'montoPago'=>'Mto. Pagado',
        	'unidadnegocio'=>'Unidad neg.'
        ];
    }
    public function getClient() {
    	$usr = new \backend\modules\user\models\User;
    	return $this->user_id ? $this->hasOne($usr->className(), ['idu' => 'user_id']) : $usr;
    }
    public function getStatus($pos = false) {
    	$list = ['Pendiente', 'Pagado', 'Anulado'];
    	/*if(isset($list[$pos])){
    		$html = '';
    		if($pos==0)
    			$html = '<i class="fa fa-times-circle" title="'.$list[$pos].'"></i>';
    		elseif ($pos==1)
    			$html = '<i class="fa fa-check-circle" title="'.$list[$pos].'"></i>';
    		return $html;
    	}*/
    	if($pos){
    		$pago = $this->getStatusPay();
    		if($pago){
    			$imgSrc = $pago->metodoPago==1?"pay_qrcode.png":"pay_khipu.png";
    			return ($pago->estado==1?"Pagado":"Pendiente").\yii\helpers\Html::img(Yii::$app->urlManagerFrontend->baseUrl."/media/".$imgSrc, ["style"=>"width: 30px; float: right;", "title"=>$pago->codigoPago]);
    		}
    		else{
    			return "Pendiente";
    		}
    		//return $list[$pos];
    	}
    	return $list;
    }
    public function getTotal(){
    	$sql="SELECT SUM(monto) total FROM alcos_cobros_item WHERE cobros_id=:idcb";
    	$tt = Yii::$app->db->createCommand($sql, [":idcb"=>$this->id])->queryScalar();
    	return $tt;
    }
    public function getNroCtas(){
    	$sql="SELECT nroCxC FROM alcos_cobros_item WHERE cobros_id=:idcb";
    	$nroctas = Yii::$app->db->createCommand($sql, [":idcb"=>$this->id])->queryColumn();
    	$a = implode(", ", $nroctas);
    	return $a;
    }
    public function getNroFacturas(){
    	$sql="SELECT nroFAc FROM alcos_cobros_item WHERE cobros_id=:idcb";
    	$nroctas = Yii::$app->db->createCommand($sql, [":idcb"=>$this->id])->queryColumn();
    	$a = implode(", ", $nroctas);
    	return $a;
    }
    public function getUser(){
    	return $this->hasOne(\backend\modules\user\models\User::className(), ['idu' => 'user_id']);
    }
    /*public static function getStatus($pos = null) {
    	$list = ['Pendiente', 'Pagado', 'Anulado'];
    	if(isset($list[$pos]))
    		return $list[$pos];
    		return $list;
    }*/
    
    public function getStatusPay() {
    	$pay = Pago::findOne(["razonPago"=>2, "razonPago_id"=>$this->id]);
    	return $pay; //if($)
    }
    
    public function getItems(){
    	return $this->hasMany(\backend\models\CobrosItem::className(), ['cobros_id' => 'id']);
    }
    
    public function getCobros(){
        $sql = 'SELECT SUM(monto) as total FROM alcos_cobros_item WHERE cobros_id = :id ';
        return Yii::$app->db->createCommand($sql,[':id'=>$this->id])->queryScalar();
    }
    
    public function fields(){
    	$fields=parent::fields();
    	$fields['facturas'] = function($model){
    		return $this->getNroFacturas();
    	};
    	$fields['codigocli'] = function($model){
    		return $this->user->otros;
    	};
        return $fields;
    }
    
    public function extraFields() { // comentario
    	return ['items','cobros','statusPay'];
    }
}
