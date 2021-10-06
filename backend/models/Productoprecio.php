<?php

namespace backend\models;

use Yii;
use backend\models\Producto;
/**
 * This is the model class for table "alcos_productoprecio".
 *
 * @property string $id
 * @property string $producto_id Producto
 * @property string $type_user_idtp Tipo de usuario
 * @property int $precio Precio de Producto
 * @property int $tipo_moneda Tipo de Moneda
 * @property string $fecha_reg Fecha Modiricación
 * @property string $orden Orden
 *
 * @property Producto $producto
 */
class Productoprecio extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
	public $tipoMoneda=[1=>'Bs', 2=>'$'];
    public static function tableName(){
        return 'alcos_productoprecio';
    }

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
            [['producto_id', 'type_user_idtp', 'precio'], 'required'],
            [['producto_id', 'type_user_idtp', 'tipo_moneda', 'orden'], 'integer'],
			
			 [['precio'], 'double'],
            [['fecha_reg'], 'safe'],
            [['producto_id'], 'exist', 'skipOnError' => true, 'targetClass' => Producto::className(), 'targetAttribute' => ['producto_id' => 'id']],
        ];
    }

    public function findpdf() {
        $sql = 'SELECT * FROM alcos_productoprecio ORDER BY orden ASC';
        return Productoprecio::findBySql($sql)->all();
    }
	
    public function findpdfid($id) {
        $sql = 'SELECT * FROM alcos_productoprecio WHERE id = ' . $id;
        return Productoprecio::findBySql($sql)->all();
    }
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'producto_id' => 'Producto',
            'type_user_idtp' => 'Tipo de usuario',
            'precio' => 'Precio de Producto',
            'tipo_moneda' => 'Tipo de Moneda',
            'fecha_reg' => 'Fecha Modiricación',
            'orden' => 'Orden',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTypeuser()
    {
        return $this->hasOne(\backend\modules\user\models\TypeUser::className(), ['idtp' => 'type_user_idtp']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProducto()
    {
        return $this->hasOne(Producto::className(), ['id' => 'producto_id']);
    }

    /**
     * @inheritdoc
     * @ return \app\models\query\ProductoprecioQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \backend\models\query\ProductoprecioQuery(get_called_class());
    }
	public function getTipoMoneda(){
		//return ['$',]
	}
}
