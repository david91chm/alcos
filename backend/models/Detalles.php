<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "{{%detalles}}".
 *
 * @property string $id
 * @property string $codigo Código
 * @property string $nombre Producto
 * @property string $nombreWeb Alias Web
 * @property string $claseId Clase
 * @property string $docPdf Documento PDF
 * @property string $precio Precio
 * @property int $estado Estado
 * @property int $puntos Puntos
 * @property int $cantidad Cantidad
 * @property int $lineaId Linea
 * @property string $bitbolId Modenada virtual
 * @property string $productosId Producto
 * @property string $promocionId Promoción
 *
 * @property Promociones $promocion
 */
class Detalles extends \yii\db\ActiveRecord {

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return '{{%detalles}}';
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['codigo', 'nombre', 'lineaId', 'bitbolId', 'promocionId'], 'required'],
            [['claseId', 'estado', 'puntos', 'cantidad', 'bitbolId', 'productosId', 'promocionId'], 'integer'],
            [['codigo', 'nombre', 'nombreWeb', 'docPdf', 'precio', 'lineaId'], 'string', 'max' => 255],
            [['promocionId'], 'exist', 'skipOnError' => true, 'targetClass' => Promocion::className(), 'targetAttribute' => ['promocionId' => 'id']],
        ];
    }

    public function findpdf() {
        $sql = 'SELECT * FROM {{%detalles}} ORDER BY orden ASC';
        return Detalles::findBySql($sql)->all();
    }

    public function findpdfid($id) {
        $sql = 'SELECT * FROM {{%detalles}} WHERE id = ' . $id;
        return Detalles::findBySql($sql)->all();
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels() {
        return [
            'id' => Yii::t('app', 'ID'),
            'codigo' => Yii::t('app', 'Código'),
            'nombre' => Yii::t('app', 'Producto'),
            'nombreWeb' => Yii::t('app', 'Alias Web'),
            'claseId' => Yii::t('app', 'Clase'),
            'docPdf' => Yii::t('app', 'Documento PDF'),
            'precio' => Yii::t('app', 'Precio'),
            'estado' => Yii::t('app', 'Estado'),
            'puntos' => Yii::t('app', 'Puntos'),
            'cantidad' => Yii::t('app', 'Cantidad'),
            'lineaId' => Yii::t('app', 'Linea'),
            'bitbolId' => Yii::t('app', 'Modenada virtual'),
            'productosId' => Yii::t('app', 'Producto'),
            'promocionId' => Yii::t('app', 'Promoción'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPromocion() {
        return $this->hasOne(Promocion::className(), ['id' => 'promocionId']);
    }

    /**
     * @inheritdoc
     * @return \backend\models\query\DetallesQuery the active query used by this AR class.
     */
    public static function find() {
        return new \backend\models\query\DetallesQuery(get_called_class());
    }

}
