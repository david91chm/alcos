<?php

namespace backend\models;
use Yii;

/**
 * This is the model class for table "{{%producto}}".
 *
 * @property string $id
 * @property string $codigo Código
 * @property string $nombre Nombre de Producto
 * @property int $receta Reseta Médica
 * @property string $clase_id Clase
 * @property string $subclase_id Sub Clase
 * @property string $orden Orden
 * @property int $muestra Muestra
 *
 * @property Archivos[] $archivos
 * @property Carro[] $carros
 * @property Pertenece[] $perteneces
 * @property Sintomas[] $sintomas
 * @property Clase $clase
 * @property Productoprecio[] $productoprecios
 * @property Tiene[] $tienes
 */
class Producto extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
	public $precio=0;
	public $titulo1, $titulo2;
    public static function tableName(){
        return '{{%producto}}';
    }

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
            [['codigo', 'nombre', 'clase_id', 'nombre_web'], 'required'],
            [['clase_id', 'subclase_id', 'orden', 'muestra','nuevo', 'short_code', 'publicar', 'receta', 'controlado'], 'integer'],
            [['descripcion'], 'string', 'max' => 550],
            [['codigo', 'titulo1', 'titulo2'], 'string', 'max' => 50],
            [['nombre', 'doc_pdf'], 'string', 'max' => 100],
            [['codigo'], 'unique'],
            [['clase_id'], 'exist', 'skipOnError' => true, 'targetClass' => Clase::className(), 'targetAttribute' => ['clase_id' => 'id']],
        ];
    }

    public function findpdf() {
        $sql = 'SELECT * FROM alcos_producto ORDER BY orden ASC';
        return self::findBySql($sql)->all();
    }

    public function findpdfid($id) {
        $sql = 'SELECT * FROM {{%producto}} WHERE id = ' . $id;
        return self::findBySql($sql)->all();
    }

    public function productosall($tipouser){
		$sql = 'SELECT p.*, (SELECT archivo FROM alcos_archivos WHERE producto_id = p.id ORDER BY id DESC  LIMIT 1 ) as imagen, d.name_tipo_user as tipou, precio(:tipo, p.id) AS precio
				FROM alcos_muestras m
				INNER JOIN alcos_producto p on p.id = m.producto_id
				INNER JOIN dmc_type_user d on d.idtp = m.type_user_idtp
				where m.type_user_idtp = :tipo;';
		$query = Yii::$app->db->createCommand($sql);
		$query->bindParam(":tipo", $tipouser);
		return $query->queryAll();
	}

	public function preciosproducto($id){
		$sql = " CALL precios(:id);";
		$query = Yii::$app->db->createCommand($sql);
		$query->bindParam(":id", $id);
		return $query->queryAll();
	}

    public function productoid($id, $tipo){
		$sql = " CALL precios(:id);";
		$query = Yii::$app->db->createCommand($sql);
		$query->bindParam(":id", $id);
		$precios = $query->queryAll();

		$sql2 = " CALL imagenes(:id)";
		$query2 = Yii::$app->db->createCommand($sql2);
		$query2->bindParam(":id", $id);
		$fotos = $query2->queryAll();

		$sql3 = "CALL sintomasrelacionados(:tipo, :id)";
		$query3 = Yii::$app->db->createCommand($sql3);
		$query3->bindParam(":tipo", $tipo);
		$query3->bindParam(":id", $id);
		$relacionados = $query3->queryAll();

		$sql3 = 'SELECT p.*, d.name_tipo_user as tipou
				FROM alcos_muestras m
				INNER JOIN alcos_producto p on p.id = m.producto_id
				INNER JOIN dmc_type_user d on d.idtp = m.type_user_idtp
				where p.id = :id;';
		$query3 = Yii::$app->db->createCommand($sql3);
		$query3->bindParam(":id", $id);
		$producto = $query3->queryAll();
		$producto['precios'] = $precios;
		$producto['fotos'] = $fotos;
		$producto['relacionados'] = $relacionados;
		return $producto;
	}


    /**
     * @inheritdoc
     */
    public function attributeLabels(){
        return [
            'id' => 'ID',
            'codigo' => 'Código',
            'nombre' => 'Nombre de Producto',
            'nombre_web' => 'Nombre Alias',
            'receta' => 'Con receta',
			'nuevo' => 'Diferenciar',
            'clase_id' => 'Clasificación',
            'subclase_id' => 'Sub Clase',
            'orden' => 'Orden',
            'muestra' => 'Muestra',
            'publicar' => 'Mostrar en catálogo',
            'descripcion' => 'Descripcion',
            'short_code' => 'Código Corto',
            'titulo1' => 'Título',
            'titulo2' => 'Título corto',
        	'controlado' => 'Controlado'
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getArchivos()
    {
        return $this->hasMany(Archivos::className(), ['producto_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCarros()
    {
        return $this->hasMany(Carro::className(), ['producto_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPerteneces()
    {
        return $this->hasMany(Pertenece::className(), ['producto_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSintomas()
    {
        return $this->hasMany(Sintomas::className(), ['id' => 'sintomas_id'])->viaTable('{{%pertenece}}', ['producto_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClase(){
		if (($model = Clase::findOne($this->clase_id)) !== null) {
            return $model;
        }
		else
			return new Clase;
        //return $this->hasOne(Clase::className(), ['id' => 'clase_id']);
    }
    public function getSubclase(){
		//$clase=$this->hasOne(Clase::className(), ['id' => 'subclase_id']);
		//$model=Clase::findOne(['id'=>$this->subclase_id]);
		if (($model = Clase::findOne($this->subclase_id)) !== null) {
            return $model;
        }
		else
			return new Clase;
		//return $model!==null?$model:new Clase;
		//return $this->hasOne(Clase::className(), ['id' => 'subclase_id'])!==null?$this->hasOne(Clase::className(), ['id' => 'subclase_id']):new Clase;
        //return $this->hasOne(Clase::className(), ['id' => 'subclase_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProductoprecios()
    {
        return $this->hasMany(Productoprecio::className(), ['producto_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTienes() {
        return $this->hasMany(Tiene::className(), ['producto_id' => 'id']);
    }

    /**
     * @inheritdoc
     */
    public static function find(){
        return new \backend\models\query\ProductoQuery(get_called_class());
    }

	public function getImages($idp){
		$sql="SELECT * FROM alcos_archivos WHERE producto_id=:idp AND tipo=1";
		$d=Yii::$app->db->createCommand($sql);
		$d->bindParam(":idp", $idp);
		$img=$d->queryAll();
		return $img;
	}
	public function getImage($idp=null, $size=""){
		$pathImg=\Yii::$app->urlManagerBackend->BaseUrl;
		$srcImage=$pathImg."/media/sin_imagen.png";
		$img="sin_imagen.png";
		$sql="SELECT * FROM alcos_archivos WHERE producto_id=:idp AND tipo=1 ORDER BY orden ASC, id ASC LIMIT 1";
		$d=Yii::$app->db->createCommand($sql);
		$d->bindParam(":idp", $idp);
		$img=$d->queryOne();
		if($img){
			//$srcImg=$pathImg."/upload/".$size."/".$img["archivo"];
			$srcImg=$pathImg."/upload/".$img["archivo"];
			//print "http://192.168.8.103:82".$srcImg."_dmc91";
			$srcImage=$srcImg;
			/*if(is_file("http://192.168.8.103:82".$srcImg)){
				//print "DMC91";
				$srcImage=$srcImg;
			}*/
		}
		return $srcImage;
	}
	public static function getPrecio($idp, $tipou=null){
		$price = null;
		$tpuId = 0;
		//print "---------------------------------->".\Yii::$app->user->identity->tipo_user;
		$idu = Yii::$app->user->isGuest;
		if($tipou)
			$tpuId = $tipou;
		else if(isset(\Yii::$app->user->identity->id)){
			$tpuId = $tipou?$tipou:\Yii::$app->user->identity->tipo_user;
		}
		$sql = "SELECT pp.id, pp.producto_id, pp.type_user_idtp, pp.precio, pp.tipo_moneda FROM alcos_productoprecio pp WHERE producto_id=:idprod AND type_user_idtp=:idtipouser ORDER BY id DESC LIMIT 1";
		$d=Yii::$app->db->createCommand($sql);
		$d->bindParam(":idprod", $idp);
		$d->bindParam(":idtipouser", $tpuId);
		$precio=$d->queryOne();
		if($precio)
			$price = $precio["precio"];
		//return $this->precio;
		return $price;
	}
	public function getIdUserMuestras($idp){
		$sql="SELECT type_user_idtp FROM alcos_muestras WHERE producto_id=:idp";
		$d=Yii::$app->db->createCommand($sql);
		$d->bindParam(":idp", $idp);
		$dt=$d->queryColumn();
		return $dt;
	}
	public function getAtributesExtras($idp, $idat=null){
		//$sql="SELECT producto_id, propiedades_id, descripcion FROM alcos_tiene WHERE producto_id=:idp AND propiedades_id=:idat ORDER BY orden ASC;";
		$sql="SELECT producto_id, propiedades_id, REPLACE(descripcion, '\r\n', '<br/>') AS descripcion FROM alcos_tiene_atributos WHERE producto_id=:idp AND propiedades_id=:idat ORDER BY orden ASC;";
		$d=Yii::$app->db->createCommand($sql);
		$d->bindParam(":idp", $idp);
		$d->bindParam(":idat", $idat);
		$dt = $d->queryAll();
		/*$sql="SELECT a.id, a.titulo, (SELECT ta.descripcion FROM alcos_tiene_atributos ta WHERE ta.propiedades_id=a.id AND ta.producto_id=:idp) AS descripcion FROM alcos_atributos a WHERE 1";
		$d=Yii::$app->db->createCommand($sql);
		$d->bindParam(":idp", $idp);
		$dt = $d->queryAll();*/
		return $dt;
	}
	
	public function getAtributesExtras1($idp, $idat=null){
		//$sql="SELECT producto_id, propiedades_id, descripcion FROM alcos_tiene WHERE producto_id=:idp AND propiedades_id=:idat ORDER BY orden ASC;";
		/*$sql="SELECT producto_id, propiedades_id, REPLACE(descripcion, '\r\n', '<br/>') AS descripcion FROM alcos_tiene_atributos WHERE producto_id=:idp AND propiedades_id=:idat ORDER BY orden ASC;";
		$d=Yii::$app->db->createCommand($sql);
		$d->bindParam(":idp", $idp);
		$d->bindParam(":idat", $idat);
		$dt = $d->queryAll();*/
		$sql="SELECT a.id, a.titulo, (SELECT ta.descripcion FROM alcos_tiene_atributos ta WHERE ta.propiedades_id=a.id AND ta.producto_id=:idp) AS descripcion FROM alcos_atributos a WHERE 1";
		$d=Yii::$app->db->createCommand($sql);
		$d->bindParam(":idp", $idp);
		$dt = $d->queryAll();
		return $dt;
	}
	
	public function getAtributesBusqueda($idp, $idat){
		$sql="SELECT producto_id, propiedades_id, descripcion FROM alcos_tiene WHERE producto_id=:idp AND propiedades_id=:idat ORDER BY orden ASC;";
		//$sql="SELECT producto_id, propiedades_id, REPLACE(descripcion, '\r\n', '<br/>') AS descripcion FROM alcos_tiene_atributos WHERE producto_id=:idp AND propiedades_id=:idat ORDER BY orden ASC;";
		$d=Yii::$app->db->createCommand($sql);
		$d->bindParam(":idp", $idp);
		$d->bindParam(":idat", $idat);
		$dt=$d->queryAll();
		return $dt;
	}
	public function getSintomasIn($idp){
		//$sql="SELECT producto_id, propiedades_id, descripcion FROM alcos_tiene WHERE producto_id=:idp AND propiedades_id=:idat ORDER BY orden ASC;";
		$sql="SELECT p.producto_id, s.id, s.nombre_sintoma FROM alcos_pertenece p INNER JOIN alcos_sintomas s ON p.sintomas_id = s.id WHERE p.producto_id = :idp ORDER BY s.id";
		$d=Yii::$app->db->createCommand($sql);
		$d->bindParam(":idp", $idp);
		$dt=$d->queryAll();
		return $dt;
	}
	public function getTipos($id=null){
		return ['Sin receta', 'Con receta', 'Controlados'];
	}
	public function getDist($pos = null, $t=0) {
		$list = ['General', 'Nuevo', 'Destacado'];
		$path = Yii::$app->urlManagerFrontend->BaseUrl;
		if(isset($list[$pos]) && $pos==0)
			return '';
		else if(isset($list[$pos])){
			$path = $path."/media/".$list[$pos].".png";
			$dist = $t==0?$list[$pos]:$path;
			return $dist;
		}
		return $list;
	}
}
