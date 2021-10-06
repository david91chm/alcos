<?php

namespace middleware\models;

use Yii;

/**
 * This is the model class for table "movilfarmacias".
 *
 * @property int $id
 * @property int $tipoid
 * @property string $tipo
 * @property string $nombre
 * @property string $apellido
 * @property string $email
 * @property string $mobil
 * @property int $telefono
 * @property int $otrotelefono
 * @property string $foto
 * @property string $direccion
 * @property string $ciudad
 * @property string $genero
 * @property int $orden
 * @property double $lat
 * @property double $lng
 * @property int $iduser
 * @property string $usuario
 * @property int $estado
 * @property string $unidadnegocio Nombre Unidad Negocio
 * @property string $zona
 * @property int $zonaid
 * @property string $subzona
 */
class Movilfarmacias extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'movilfarmacias';
    }

    public static function primaryKey() {
        return ['id'];
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['id', 'tipoid', 'telefono', 'otrotelefono', 'orden', 'iduser', 'estado', 'zonaid'], 'integer'],
            [['tipo', 'unidadnegocio'], 'required'],
            [['lat', 'lng'], 'number'],
            [['tipo', 'email', 'unidadnegocio', 'zona', 'subzona'], 'string', 'max' => 100],
            [['nombre', 'apellido'], 'string', 'max' => 150],
            [['mobil'], 'string', 'max' => 45],
            [['foto', 'direccion'], 'string', 'max' => 250],
            [['ciudad'], 'string', 'max' => 50],
            [['genero'], 'string', 'max' => 1],
            [['usuario'], 'string', 'max' => 30],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'tipoid' => 'Tipoid',
            'tipo' => 'Tipo',
            'nombre' => 'Nombre',
            'apellido' => 'Apellido',
            'email' => 'Email',
            'mobil' => 'Mobil',
            'telefono' => 'Telefono',
            'otrotelefono' => 'Otrotelefono',
            'foto' => 'Foto',
            'direccion' => 'Direccion',
            'ciudad' => 'Ciudad',
            'genero' => 'Genero',
            'orden' => 'Orden',
            'lat' => 'Lat',
            'lng' => 'Lng',
            'iduser' => 'Iduser',
            'usuario' => 'Usuario',
            'estado' => 'Estado',
            'unidadnegocio' => 'Unidadnegocio',
            'zona' => 'Zona',
            'zonaid' => 'Zonaid',
            'subzona' => 'Subzona',
        ];
    }

}
