<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "alcos_notificaciones".
 *
 * @property string $id
 * @property string $orden
 * @property string $titulo
 * @property string $descripcion
 * @property string $imagen
 * @property string $token
 * @property string $keytool
 * @property string $fecha
 */
class Notificaciones extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName(){
        return 'alcos_notificaciones';
    }

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
            [['orden'], 'integer'],
            [['descripcion', 'token', 'keytool'], 'string'],
            [['imagen', 'titulo', 'descripcion'], 'required'],
            [['fecha'], 'safe'],
            [['titulo', 'imagen'], 'string', 'max' => 255],
        ];
    }

    public function findpdf() {
        $sql = 'SELECT * FROM alcos_notificaciones ORDER BY orden ASC';
        return Notificaciones::findBySql($sql)->all();
    }

    public function findpdfid($id) {
        $sql = 'SELECT * FROM alcos_notificaciones WHERE id = ' . $id;
        return Notificaciones::findBySql($sql)->all();
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'orden' => 'Orden',
            'titulo' => 'Titulo',
            'descripcion' => 'Descripcion',
            'imagen' => 'Imagen',
            'token' => 'Token',
            'keytool' => 'Keytool',
            'fecha' => 'Fecha',
        ];
    }

    /**
     * @inheritdoc
     */
    public static function find()
    {
        return new \backend\models\query\NotificacionesQuery(get_called_class());
    }
}
