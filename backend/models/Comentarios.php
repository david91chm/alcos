<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "{{%comentarios}}".
 *
 * @property string $id
 * @property string $pregunta Pregunta
 * @property string $respuesta Respuesta
 * @property string $fecharegistro Fecha
 * @property string $user_idu Cliente
 * @property string $orden Orden
 * @property string $comentarios_id Comentario ID
 * @property string $token Token
 * @property string $pushid PushID
 * @property string $producto_id Producto
 * @property int $medio Medio
 *
 * @property Comentarios $comentarios
 * @property Comentarios[] $comentarios0
 */
class Comentarios extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName(){
        return '{{%comentarios}}';
    }

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
            [['pregunta', 'respuesta', 'user_idu', 'medio'], 'required'],
            [['pregunta', 'respuesta', 'token'], 'string'],
            [['fecharegistro'], 'safe'],
            [['user_idu', 'orden', 'comentarios_id', 'producto_id', 'medio'], 'integer'],
            [['pushid'], 'string', 'max' => 255],
            [['comentarios_id'], 'exist', 'skipOnError' => true, 'targetClass' => Comentarios::className(), 'targetAttribute' => ['comentarios_id' => 'id']],
        ];
    }

    public function findpdf() {
        $sql = 'SELECT * FROM {{%comentarios}} ORDER BY orden ASC';
        return Comentarios::findBySql($sql)->all();
    }

    public function findpdfid($id) {
        $sql = 'SELECT * FROM {{%comentarios}} WHERE id = ' . $id;
        return Comentarios::findBySql($sql)->all();
    }


    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'pregunta' => 'Pregunta',
            'respuesta' => 'Respuesta',
            'fecharegistro' => 'Fecha',
            'user_idu' => 'Cliente',
            'orden' => 'Orden',
            'comentarios_id' => 'Comentario ID',
            'token' => 'Token',
            'pushid' => 'PushID',
            'producto_id' => 'Producto',
            'medio' => 'Medio',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getComentarios()
    {
      return  $this->hasOne(Comentarios::className(), ['id' => 'comentarios_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getComentarios0()
    {
        return $this->hasMany(Comentarios::className(), ['comentarios_id' => 'id']);
    }

    /**
     * @inheritdoc
     * @return \backend\models\query\ComentariosQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \backend\models\query\ComentariosQuery(get_called_class());
    }
}
