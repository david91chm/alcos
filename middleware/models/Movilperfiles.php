<?php

namespace middleware\models;

use Yii;

/**
 * This is the model class for table "movilperfiles".
 *
 * @property int $id
 * @property int $tipoid
 * @property string $tipo
 * @property int $idp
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
 * @property string $usuario
 * @property int $estado
 * @property string $unidadnegocio Nombre Unidad Negocio
 * @property int $espeid Tipo Especialidad
 * @property int $unidadid
 * @property string $zona
 * @property int $zonaid
 * @property string $subzona
 * @property int $subzonaid
 * @property string $especialidades
 * @property string $especialidadesid
 */
class Movilperfiles extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'movilperfiles';
    }

    public static function primaryKey() {
        return ['id'];
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['id', 'tipoid', 'idp', 'telefono', 'otrotelefono', 'orden', 'estado', 'espeid', 'unidadid', 'zonaid', 'subzonaid'], 'integer'],
            [['tipo', 'unidadnegocio', 'espeid'], 'required'],
            [['lat', 'lng'], 'number'],
            [['especialidades', 'especialidadesid'], 'string'],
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
            'idp' => 'Idp',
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
            'usuario' => 'Usuario',
            'estado' => 'Estado',
            'unidadnegocio' => 'Unidadnegocio',
            'espeid' => 'Espeid',
            'unidadid' => 'Unidadid',
            'zona' => 'Zona',
            'zonaid' => 'Zonaid',
            'subzona' => 'Subzona',
            'subzonaid' => 'Subzonaid',
            'especialidades' => 'Especialidades',
            'especialidadesid' => 'Especialidadesid',
        ];
    }

}
