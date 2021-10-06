<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "alcos_promocion".
 *
 * @property string $id
 * @property string $titulo
 * @property string $descripcion
 * @property int $estado
 * @property string $fIni
 * @property string $fFin
 * @property int $tipoCondicion
 * @property int $aplicativo
 * @property int $tipoValor
 * @property int $valorMin
 * @property int $valorMax
 * @property string $productosPromo
 * @property int $tipoPremio
 * @property int $ptjDnto
 * @property string $nombreProducto
 * @property string $banner
 * @property string $productoRegalo
 * @property int $cantidad
 * @property string $productoSeleccionados
 * @property int $orden
 */
class Promocion extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
	public $imageFile, $unidadNegocio;
    public static function tableName(){
        return 'alcos_promocion';
    }

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
            [['titulo', 'descripcion', 'estado', 'fIni', 'fFin', 'tipoCondicion', 'aplicativo', 'mensaje'], 'required'],
            [['descripcion', 'productosPromo', 'productoSeleccionados', 'mensaje'], 'string'],
            [['estado', 'tipoCondicion', 'aplicativo', 'tipoValor', 'valorMin', 'valorMax', 'tipoPremio', 'ptjDnto', 'cantidad', 'orden'], 'integer'],
        	[['fIni', 'fFin', 'productoRegalo', 'mensaje'], 'safe'],
        	[['fIni', 'fFin'], 'date', 'format' => 'php:Y-m-d H:i:s'],
        	['fIni', 'compare', 'compareAttribute'=> 'fFin', 'operator' => '<', 'enableClientValidation' =>false],
            [['titulo'], 'string', 'max' => 70],
            [['nombreProducto', 'banner'], 'string', 'max' => 150],
        	[['tipoValor'], 'validValor'],
        	[['aplicativo'], 'validAplicar'],
        	[['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpeg, jpg'],
        ];
    }
    
    public function validValor($attr) {
    	if($this->tipoValor!="" && $this->valorMin=="")
    		$this->addError("valorMin", "Valor no puede ser vacío");
    }
    
    public function validAplicar($attr) {
    	if($this->aplicativo==1 && $this->tipoValor=="")
    		$this->addError("tipoValor", "Tipo valor no puede ser vacío");
    }

    public function findpdf() {
        $sql = 'SELECT * FROM alcos_promocion ORDER BY orden ASC';
        return $this->findBySql($sql)->all();
    }
	
    public function findpdfid($id) {
        $sql = 'SELECT * FROM alcos_promocion WHERE id = ' . $id;
        return self::findBySql($sql)->all();
    }
    
    public function upload($listInUN){
    	if($this->imageFile){
    		//return false;
    		//$fileName = $this->imageFile->baseName;
			//$this->archivo = uniqid() ."_".$fileName . '.' . $this->imageFile->extension;
    		$this->banner = date("Ymd_His") . '.' . $this->imageFile->extension;
    	}
    	
    	if ($this->save()) {
    		if(isset($_POST["unnegList"])){
    			$sql = "INSERT INTO alcos_promo_unidadneg(promocion_id, unidad_negocio_id) VALUES (:prm_id, :idun)";
    			$ins = Yii::$app->db->createCommand($sql);
    			$unnegList = $_POST["unnegList"];
    			foreach ($unnegList as $idun) {
    				$id = $this->id;
    				if(in_array($idun, $listInUN)){
    					//unset($listInUN[$idun]);
    					$listInUN = array_diff( $listInUN, [$idun] );
    				}
    				else{
    					$ins->bindParam(":prm_id", $id);
    					$ins->bindParam(":idun", $idun);
    					$ins->execute();
    				}
    			}
    			//print_r($listInUN); exit();
    			if(count($listInUN)>0){
    				$listId = implode(", ", $listInUN);
    				$sql = "DELETE FROM alcos_promo_unidadneg WHERE promocion_id = :idu AND unidad_negocio_id IN (".$listId.")";
    				Yii::$app->db->createCommand($sql, [":idu"=>$this->id])->execute();
    			}
    		}
			
			if(isset($_POST["ItemDscto"])){
				$listDscAnt = Yii::$app->db->createCommand ( "SELECT producto_id FROM alcos_descitem pun WHERE producto_id = :pdId", [ 
					":pdId" => $this->id
				])->queryColumn();
				$productosList = $_POST ['productosList'];
				$ItemDscto = $_POST ['ItemDscto'];
    			$sql = "INSERT INTO alcos_descitem(producto_id, min, max, dscto) VALUES (:idpd, :min, :max, :dscto)";
    			$ins = Yii::$app->db->createCommand($sql);
    			foreach ($productosList as $idpd) {
    				$id = $this->id;
    				if(in_array($idpd, $listDscAnt)){
    					//unset($listInUN[$idun]);
    					$listDscAnt = array_diff( $listDscAnt, [$idpd] );
    				}
    				else{
    					/*$ins->bindParam(":idpd", $idpd);
    					$ins->bindParam(":min", $min);
    					$ins->bindParam(":max", $max);
    					$ins->bindParam(":dscto", $dscto);
    					$ins->execute();*/
						foreach($ItemDscto as $v){
							$ins->bindParam(":idpd", $idpd);
							$ins->bindParam(":min", $v["min"]);
							$ins->bindParam(":max", $v["max"]);
							$ins->bindParam(":dscto", $v["desc"]);
							$ins->execute();
						}
    				}
    			}
    			//print_r($listInUN); exit();
    			if(count($listDscAnt)>0){
    				$listId = implode(", ", $listDscAnt);
    				$sql = "DELETE FROM alcos_descitem WHERE producto_id = :idu AND unidad_negocio_id IN (".$listId.")";
    				Yii::$app->db->createCommand($sql, [":idu"=>$this->id])->execute();
    			}
    		}
			
    		/*if(isset($_POST["unnegList"])){
    			$sql = "INSERT INTO alcos_pertenece_unegocio(usuario_id, unidad_negocio_id) VALUES (:idu, :idun)";
    			$ins = Yii::$app->db->createCommand($sql);
    			$unnegList = $_POST["unnegList"];
    			foreach ($unnegList as $idun) {
    				$idu = $this->id;
    				$ins->bindParam(":idu", $idu);
    				$ins->bindParam(":idun", $idun);
    				$ins->execute();
    			}
    		}*/
    		if($this->imageFile){
    			$this->imageFile->saveAs('upload/promo/' . $this->banner);
    		}
    		return true;
    	} else {
    		//print_r($this->getErrors());
    		return false;
    	}
    	//print_r($this->getErrors());
    }
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'titulo' => 'Titulo',
            'descripcion' => 'Descripcion',
            'estado' => 'Estado',
            'fIni' => 'Fecha Inicio',
            'fFin' => 'Fecha Final',
            'tipoCondicion' => 'Premio',
            'aplicativo' => 'Aplicar condicion a',
            'tipoValor' => 'Valor de condición',
            'valorMin' => 'Valor Min',
            'valorMax' => 'Valor Max',
            'productosPromo' => 'Productos en Promocion',
            'tipoPremio' => 'Tipo Premio',
            'ptjDnto' => 'Descuento (%)',
            'nombreProducto' => 'Nombre Producto',
            'banner' => 'Banner',
            'productoRegalo' => 'Producto Regalo',
            'cantidad' => 'Cantidad',
            'productoSeleccionados' => 'Producto Seleccionados',
            'orden' => 'Orden',
        	'imageFile'=>'Imagen Presentación',
        	'mensaje'=>'Mensaje de la Promoción'
        ];
    }
    
    public function getTipoCondicion($pos=null) {
    	$list=[1=>'Descuentos', /*2=>'Por valor y volumen',*/ 3=>'Regalo', 4=>'Productos'];
    	if($pos && isset($list[$pos]))
    		return $list[$pos];
    	return $list;
    }
    
    public function getAplicar($pos=null) {
    	$list=[1=>'Compra total acumulado en un periodo', 2=>'Compra total del carrito', 3=>'Compra especifico en el periodo', 4=>'A productos especificos'];
    	if($pos && isset($list[$pos]))
    		return $list[$pos];
    		return $list;
    }
    
    public function getTipoValor($pos=null) {
    	$list=[1=>'Monto ($)', 2=>'Cantidad(Uni.)', 3=>'Nro de veces/Distintos Items'];
    	if($pos && isset($list[$pos]))
    		return $list[$pos];
    	return $list;
    }
    
    public function getActivePromos($idu=null) {
    	//print "++++"; exit();
    	if(Yii::$app->user->isGuest)
    		return [];
    	$idu = Yii::$app->user->identity->id;
    	$sql = "select pun.usuario_id uid, pun.unidad_negocio_id unid, pru.unidad_negocio_id, pru.promocion_id, prm.* from alcos_pertenece_unegocio pun inner join alcos_promo_unidadneg pru on pun.unidad_negocio_id=pru.unidad_negocio_id inner join alcos_promocion prm on pru.promocion_id = prm.id where pun.usuario_id = :idu and CONCAT(curdate(),' ', CURRENT_TIME()) BETWEEN fIni AND fFin AND estado=1";
    	//$sql="SELECT * FROM alcos_promocion WHERE CONCAT(curdate(),' ', CURRENT_TIME()) BETWEEN fIni AND fFin AND estado=1 LIMIT 6";
    	$data = Yii::$app->db->createCommand($sql, [':idu'=>$idu])->queryAll();
    	/*print_r($data);
    	print $idu."--"; exit();*/
    	return $data;
    }
    public function validatePromo($cart=[]){
    	$listPromo = $this->getActivePromos();
    	//print_r($listPromo); print "++++"; exit();
    	$response = [];
    	/*if(count($cart)<=1)
    		return [];*/
    	$tt=array_column($cart, "subtotal");
    	$totalDesc = array_sum($tt);
    	$coment = '';
    	//$listPromo = $this->getActivePromos();
    	//print_r($listPromo); print "++++"; exit();
    	foreach ($listPromo as $key=>$promo) {
    		$validPromo = $this->getValidPromo($promo, $cart);
    		if($validPromo){
    			$response = [
    				'id'=>$promo["id"],
    				'type'=>$promo["tipoCondicion"],
    				'text'=>$this->getTipoCondicion($promo["tipoCondicion"])
    			];
    			if($promo["tipoCondicion"]==1){
    				$coment .= $promo["mensaje"]."";
    				$totalDesc = $totalDesc - ($totalDesc*($promo["ptjDnto"]/100));
    				$response['content'] = round($totalDesc, 2);
    			}
    			else if($promo["tipoCondicion"]==3){
    				$coment .= $promo["mensaje"]."";
    				$regalo = [
    					'name'=>$promo["nombreProducto"],
    					'banner'=>Yii::$app->urlManagerBackend->BaseUrl."/upload/promo/".$promo["banner"],
    					'code'=>4588,
    				];
    				$response['content'] = $regalo;
    			}
    			else if($promo["tipoCondicion"]==4){
    				$coment .= $promo["mensaje"]."";
    				$listReg = json_decode ( $promo["productoRegalo"], true );
    				$products = \backend\models\Producto::find()->andWhere(['in', 'id', $listReg])->all();
    				$listProducts = \yii\helpers\ArrayHelper::map($products, 'id', 'nombre');
    				$regalo = [
    					'listProductos'=>$listProducts,
    					'cant'=>$promo['cantidad']
    				];
    				$response['content'] = $regalo;
    			}
    			$response['message'] = $coment;
    		}
    		//print $v["titulo"];
    	}
    	return $response;
    }
    
    public function getValidPromo($promo, $cart, $clientId=null) {
    	$isValid = false;
    	if(!$clientId)
    		$clientId = Yii::$app->user->identity->id;
    	$promoAp = null;
    	
    	$desc=0;
    	$q=array_column($cart, "q");
    	$qTotal = array_sum($q);
    	$tt=array_column($cart, "subtotal");
    	$total = array_sum($tt);
    	$cantItems = count($cart);
    	
    	$countItems = count($cart);
    	if($promo["aplicativo"]==1){
    		//print "Opcion 1";
    		$list = json_decode($promo["productosPromo"], true);
    		/*
    		if($promo["tipoValor"]=="" && $promo["valorMin"]==""){
    			
    			if(is_array($list)){
    				$a = true;
    				foreach ($list as $key=>$id) {
    					if(!isset($cart[$key]))
    						$a = false;
    				}
    				if($a===true){
    					$desc = $promo["ptjDnto"];
    				}
    			}
    			else {
    				$desc = $promo["ptjDnto"];
    			}
    		}*/
    		$sql = "SELECT p.usuario_id, SUM((c.cantidad*c.precio)) AS valAcum, SUM(cantidad) AS canTotal, COUNT(*) nroItems, COUNT(DISTINCT p.id) AS nroVeces FROM alcos_carro c INNER JOIN alcos_pedido p ON c.pedido_id = p.id WHERE p.usuario_id=:clientId AND p.fecha_pedido BETWEEN :fini AND :ffin";
    		$totalAcumPer = Yii::$app->db->createCommand($sql, [':clientId'=>$clientId, ':fini'=>$promo["fIni"], ':ffin'=>$promo["fFin"]])->queryOne();
    		
    		$ttotal = $total+$totalAcumPer["valAcum"];
    		$qtyTotal = $qTotal+$totalAcumPer["canTotal"];
    		$nroVeces = $totalAcumPer["nroVeces"]+1;
    		//print_r($ttotal);
    		if($promo["tipoValor"]==1 && $ttotal>=$promo["valorMin"]){
    			//print "Al contado...... ".$total;
    			if(is_array($list)){
    				$a = true;
    				foreach ($list as $key=>$id) {
    					if(!isset($cart[$key]))
    						$a = false;
    						else{
    							//print $cart[$key]["q"]." >= ".$promo["valorMin"]."; ";
    							if($cart[$key]["subtotal"]<$promo["valorMin"])
    								$a = false;
    						}
    				}
    				if($a===true){
    					$desc = $promo["ptjDnto"];
    					$isValid = true;
    				}
    			}
    			else {
    				$desc = $promo["ptjDnto"];
    				$isValid = true;
    				//print "+ ".$desc." +++++++++++++++++4444";
    			}
    		}
    		elseif($promo["tipoValor"]==2 && $qtyTotal>=$promo["valorMin"]){
    			//print "123 ";
    			if(is_array($list)){
    				$a = true;
    				foreach ($list as $key=>$id) {
    					if(!isset($cart[$key])){
    						$a = false;
    					}
    					else{
    						//print $cart[$key]["q"]." >= ".$promo["valorMin"]."; ";
    						if($cart[$key]["q"]<$promo["valorMin"])
    							$a = false;
    					}
    				}
    				if($a===true){
    					$desc = $promo["ptjDnto"];
    					$isValid = true;
    				}
    			}
    			else {
    				$desc = $promo["ptjDnto"];
    				$isValid = true;
    			}
    		}
    		elseif($promo["tipoValor"]==3 && $nroVeces>=$promo["valorMin"]){
    			//print "++++++++++";
    			if(is_array($list)){
    				$a = true;
    				foreach ($list as $key=>$id) {
    					if(!isset($cart[$key])){
    						$a = false;
    					}
    				}
    				if($a===true){
    					$desc = $promo["ptjDnto"];
    					$isValid = true;
    				}
    			}
    			else {
    				$desc = $promo["ptjDnto"];
    				$isValid = true;
    			}
    		}
    		$promoAp = $promo;
    		//print $total.", ".$desc.", ".($total*($desc/100))."; ";
    	}
    	if($promo["aplicativo"]==2){
    		//print $qTotal." >= ".$promo["valorMin"];
    		$list = json_decode($promo["productosPromo"], true);
    		//print $promo["tipoValor"].'==1 && '.$total.'>='.$promo["valorMin"].'<br/>';
    		if($promo["tipoValor"]=="" && $promo["valorMin"]==""){
    			//print "Al contado...... ".$total;
    			if(is_array($list)){
    				$a = true;
    				foreach ($list as $key=>$id) {
    					if(!isset($cart[$key]))
    						$a = false;
    				}
    				if($a===true){
    					$desc = $promo["ptjDnto"];
    					$isValid = true;
    				}
    			}
    			else {
    				$desc = $promo["ptjDnto"];
    				$isValid = true;
    			}
    		}
    		elseif($promo["tipoValor"]==1 && $total>=$promo["valorMin"]){
    			if(is_array($list)){
    				$a = true;
    				foreach ($list as $key=>$id) {
    					if(!isset($cart[$key]))
    						$a = false;
    					else{
    						//print $cart[$key]["q"]." >= ".$promo["valorMin"]."; ";
    						if($cart[$key]["subtotal"]<$promo["valorMin"])
    							$a = false;
    					}
    				}
    				if($a===true){
    					$desc = $promo["ptjDnto"];
    					$isValid = true;
    				}
    			}
    			else {
    				$desc = $promo["ptjDnto"];
    				$isValid = true;
    			}
    		}
    		elseif($promo["tipoValor"]==2 && $qTotal>=$promo["valorMin"]){
    			if(is_array($list)){    				
    				$a = true;
    				foreach ($list as $key=>$id) {
    					if(!isset($cart[$key])){
    						$a = false;
    					}
    					else{
    						//print $cart[$key]["q"]." >= ".$promo["valorMin"]."; ";
    						if($cart[$key]["q"]<$promo["valorMin"])
    							$a = false;
    					}
    				}
    				if($a===true){
    					$desc = $promo["ptjDnto"];
    					$isValid = true;
    				}
    			}
    			else {
    				$desc = $promo["ptjDnto"];
    				$isValid = true;
    			}
    		}
    		elseif($promo["tipoValor"]==3 && $countItems>=$promo["valorMin"]){
    			//print "++++++++++";
    			if(is_array($list)){
    				$a = true;
    				foreach ($list as $key=>$id) {
    					if(!isset($cart[$key])){
    						$a = false;
    					}
    				}
    				if($a===true){
    					$desc = $promo["ptjDnto"];
    					$isValid = true;
    				}
    			}
    			else {
    				$desc = $promo["ptjDnto"];
    				$isValid = true;
    			}
    		}
    		$promoAp = $promo;
    		//print $total.", ".$desc.", ".($total*($desc/100))."; ";
    	}
    	if($promo["aplicativo"]==3){
    		$list = json_decode($promo["productosPromo"], true);
    		$sql = "SELECT COUNT(*) AS compraNro FROM alcos_pedido p WHERE p.fecha_pedido BETWEEN :fini AND :ffin";
    		$compraNro = Yii::$app->db->createCommand($sql, [':fini'=>$promo["fIni"], ':ffin'=>$promo["fFin"]])->queryScalar();
    		$compraNro = $compraNro+1;
    		if($promo["valorMin"]==$compraNro){
    			//print "Al contado...... ".$total;
    			if(is_array($list)){
    				$a = true;
    				foreach ($list as $key=>$id) {
    					if(!isset($cart[$key]))
    						$a = false;
    				}
    				if($a===true){
    					$desc = $promo["ptjDnto"];
    					$isValid = true;
    				}
    			}
    			else {
    				$desc = $promo["ptjDnto"];
    				$isValid = true;
    			}
    		}
    	}
    	//$ds = $newTotal*($desc/100);
    	
    	return $isValid;
    	//return $newTotal-$ds;
    }
}
