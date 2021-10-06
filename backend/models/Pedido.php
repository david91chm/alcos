<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "{{%pedido}}".
 *
 * @property string $id
 * @property string $usuario_id Cliente
 * @property string $pedido_id Pedido
 * @property string $codigo Código
 * @property string $fecha_pedido Fecha Pedido
 * @property string $para_fecha Para Fecha
 * @property string $fecha_entrega Fecha Entregado
 * @property int $estado Estado
 * @property string $zona_id Zona
 * @property string $ciudad_id Ciudad
 * @property string $direccion Dirección
 * @property string $direccion2 Dirección 2
 * @property string $orden Orden
 * @property int $medio Medio pedido
 * @property int $promocion_id;
 * @property int $telefono;
 *
 * @property Carro[] $carros
 */
class Pedido extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
	public $unidadnegocio;
    public static function tableName(){
        return '{{%pedido}}';
    }

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
        	[['usuario_id', 'codigo', 'para_fecha', 'estado', 'medio', 'ciudad_id', 'razon_social', 'firstName', 'telefono'], 'required'],
            [['usuario_id', 'pedido_id', 'estado', 'zona_id', 'orden', 'medio', 'codigo_transac', 'telefono', 'nit_ci'], 'integer'],
            [['fecha_pedido', 'para_fecha', 'fecha_entrega', 'codigo_transac', 'nit_ci', 'razon_social', 'firstName', 'lastName', 'email'], 'safe'],
        	[['codigo', 'razon_social'], 'string', 'max' => 70],
            [['direccion', 'direccion2'], 'string', 'max' => 250],
        	[['promocion_id', 'detallepromocion', 'entregadoPromo'], 'safe'],
        ];
    }
	
	public function getUser(){
		return $this->hasOne(\backend\modules\user\models\User::className(), ['idu' => 'usuario_id']);
	}

    public function findpdf() {
        $sql = 'SELECT * FROM {{%pedido}} ORDER BY orden ASC';
        return Pedido::findBySql($sql)->all();
    }
	
    public function findpdfid($id) {
        $sql = 'SELECT * FROM {{%pedido}} WHERE id = ' . $id;
        return Pedido::findBySql($sql)->all();
    }
	
	public function insertcarro($idp, $cantidad, $px, $p = 0){
		$precios = new Producto();
		$pres = $precios->preciosproducto($idp);
		$sql = "INSERT INTO `alcos_carro`(`pedido_id`, `producto_id`, `cantidad`, `precio`, `orden`) VALUES (:pedidoid, :idp, :cantidad, :p, NULL)";
		$query = Yii::$app->db->createCommand($sql);
		$query->bindParam(":idp", $idp);
		$query->bindParam(":cantidad", $cantidad);
		$query->bindParam(":pedidoid", $px);
		$query->bindParam(":p", $p);
		$query->execute();
	}
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'usuario_id' => 'Cliente',
            'pedido_id' => 'Pedido',
            'codigo' => 'Código',
            'fecha_pedido' => 'Fecha Pedido',
            'para_fecha' => 'Para Fecha',
            'fecha_entrega' => 'Fecha Entregado',
            'estado' => 'Estado',
            'zona_id' => 'Zona',
            'ciudad_id' => 'Ciudad',
            'direccion' => 'Dirección de entrega',
            'direccion2' => 'Otra Dirección (Opcional)',
            'orden' => 'Orden',
            'medio' => 'Medio pedido',
            'codigo_transac' => 'N° Pedido',
        	'nit_ci'=>'NIT/CI',
        	'razon_social'=>'Razón Social',
        	'telefono' => 'Teléfono de contacto',
        	'codigoSai' => 'Codigo SAI',
        	'unidadnegocio'=>'Unidad neg.',
        	'firstName'=>'Nombres',
        	'lastName'=>'Apellidos',
        	'email'=>'Email'
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCarros()
    {
        return $this->hasMany(Carro::className(), ['pedido_id' => 'id']);
    }
    
    /*public static function getStatus($id = null) {
    	$list = ['Pendiente', 'Se realizado exitosamente'];
    	if($id!==null && $list[$id]){
    		return $list[$id];
    	}
    	return $list; 
    }*/

    /**
     * @inheritdoc
     * @return \backend\models\query\PedidoQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \backend\models\query\PedidoQuery(get_called_class());
    }
    public function genCode($length=6) {
    	$key = '';
    	$pattern = '1234567890ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    	$max = strlen($pattern)-1;
    	for($i=0;$i < $length;$i++) $key .= $pattern{mt_rand(0,$max)};
    	return $key;
    }
	public function getCantidad($idped){
		$sql="SELECT SUM(`cantidad`) AS cant FROM `alcos_carro` WHERE pedido_id=:idped";
		$d=Yii::$app->db->createCommand($sql);
		$d->bindParam(":idped", $idped);
		$dato=$d->queryOne();
		return $dato["cant"];
	}
	public function getTotal($id){
		$sql="SELECT SUM((cantidad*precio)) AS total FROM alcos_carro WHERE pedido_id=:idped";
		$d=Yii::$app->db->createCommand($sql);
		$d->bindParam(":idped", $id);
		$monto = $d->queryScalar();
		$monto = round($monto, 2);
		/*if(is_numeric($this->detallepromocion))
			$monto = round($this->detallepromocion, 2);*/
		return $monto;
	}
	
	public function getTotalPago($id){
		$sql="SELECT SUM((cantidad*precio)) AS total, SUM(dsc) dsctotal FROM alcos_carro WHERE pedido_id=:idped";
		$d=Yii::$app->db->createCommand($sql);
		$d->bindParam(":idped", $id);
		$monto = $d->queryOne();
		$total = $monto["total"];
		if($monto["dsctotal"])
			$total = $monto["dsctotal"];
		$total = round($total, 2);
		/*if(is_numeric($this->detallepromocion))
		 $monto = round($this->detallepromocion, 2);*/
		return $total;
	}
	public function getNroItem($idped){
		$sql="SELECT SUM(alcos_carro.cantidad) AS total FROM alcos_carro WHERE pedido_id=:idped";
		$d=Yii::$app->db->createCommand($sql);
		$d->bindParam(":idped", $idped);
		$dato=$d->queryScalar();
		return $dato;
	}
	public function getStatus($pos = false) {
		$list = ['Pendiente', 'En proceso', 'Entregado'];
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
	public static function getAliasId($length = 8) {
		$id = "00000002";
		if(!isset(Yii::$app->session["aliasId"])){
			Yii::$app->session["aliasId"] = $id;
		}
		elseif(Yii::$app->session["aliasId"]){
			//Yii::$app->session["aliasId"] = 1;
			$idn = Yii::$app->session["aliasId"];
			$idn = (int) $idn;
			//$idn += 1;
			$a = (string) $idn;
			$cnum = strlen($a);
			$cero1 = $length-$cnum;
			$ceros = array_fill(0, $cero1, "0");
			$idStr = (string) $idn;
			$ceroStr = implode("", $ceros);
			//print $length." - ".$cnum." = ".$cero1." -> ".$ceroStr.$idStr." ";
			Yii::$app->session["aliasId"] = $ceroStr.$idStr;
		}
		return Yii::$app->session["aliasId"];
	}
	
	public function getStatusPay() {
		$pay = Pago::findOne(["razonPago"=>1, "razonPago_id"=>$this->id]);
		return $pay; //if($)
	}
	
	public function extraFields() { 
    	return ['statusPay'];
    }
}
