<?php

namespace middleware\models;

use Yii;

/**
 * This is the model class for table "movilproductos".
 *
 * @property int $id
 * @property string $codigo Código
 * @property string $nombre Nombre de Producto
 * @property int $clase Clase
 * @property int $subclase Sub Clase
 * @property int $receta Reseta Médica
 * @property int $muestra Muestra
 * @property string $descripcion
 * @property string $pdf
 * @property string $foto
 * @property string $precios
 * @property string $datas
 */
class Movilproductos extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'movilproductossintomas';
    }

    public static function primaryKey() {
        return ['id'];
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['id', 'clase', 'subclase', 'receta', 'muestra'], 'integer'],
            [['codigo', 'nombre', 'descripcion', 'pdf'], 'required'],
            [['descripcion', 'precios', 'datas'], 'string'],
            [['codigo'], 'string', 'max' => 50],
            [['nombre'], 'string', 'max' => 70],
            [['pdf'], 'string', 'max' => 255],
            [['foto'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'codigo' => 'Codigo',
            'nombre' => 'Nombre',
            'clase' => 'Clase',
            'subclase' => 'Subclase',
            'receta' => 'Receta',
            'muestra' => 'Muestra',
            'descripcion' => 'Descripcion',
            'pdf' => 'Pdf',
            'foto' => 'Foto',
            'precios' => 'Precios',
            'datas' => 'Datas',
        ];
    }

}
