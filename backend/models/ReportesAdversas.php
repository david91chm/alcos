<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "reportes_adversas".
 *
 * @property string $idra
 * @property string $nombres
 * @property string $apellidos
 * @property int $genero
 * @property int $telefono
 * @property int $departamento
 * @property int $fuente
 * @property string $descripcion
 * @property string $dosis_uti
 * @property string $fecha_reaccion_ad
 * @property int $producto_id
 * @property string $fecha_ini_tr
 * @property string $fecha_fin_tr
 * @property int $fuma
 * @property int $bebe
 * @property string $otras_enf
 */
class ReportesAdversas extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'alcos_reportes_adversas';
    }

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
            [['nombres', 'apellidos', 'genero', 'telefono', 'departamento', 'fuente', 'descripcion', 'dosis_uti', 'fecha_reaccion_ad', 'producto_id', 'fecha_ini_tr', 'fecha_fin_tr', 'fuma', 'bebe'], 'required'],
            [['telefono', 'departamento', 'fuente', 'producto_id', 'fuma', 'bebe'], 'integer'],
            [['descripcion', 'otras_enf'], 'string'],
            [['fecha_reaccion_ad', 'fecha_ini_tr', 'fecha_fin_tr'], 'safe'],
            [['nombres', 'apellidos', 'dosis_uti'], 'string', 'max' => 100],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'idra' => 'Idra',
            'nombres' => 'Nombre',
            'apellidos' => 'Apellidos',
            'genero' => 'Género',
            'telefono' => 'Teléfono',
            'departamento' => 'Departamento',
            'fuente' => 'Fuente',
            'descripcion' => 'Descripción',
            'dosis_uti' => 'Dosis Utilizada',
            'fecha_reaccion_ad' => 'Fecha de la Reacción Adversa',
            'producto_id' => 'Medicamento',
            'fecha_ini_tr' => 'Fecha Inicio de Tratamiento',
            'fecha_fin_tr' => 'Fecha Fin de Tratamiento',
            'fuma' => 'Fuma?',
            'bebe' => 'Consume bebidas alcohólicas',
            'otras_enf' => 'Otras Enfermedades',
        ];
    }
	public function getGeneros($index=null){
		$list=[
			'M'=>'Masculino',
			'F'=>'Femenino',
		];
		if($index)
			return $list[$index];
		return $list;
	}
	public function getDepartamentos($index=null){
		$list = [
			'1'=>'La Paz',
			'2'=>'Cochabamba',
			'3'=>'Santa Cruz',
			'4'=>'Oruro',
			'5'=>'Tarija',
			'6'=>'Beni',
			'7'=>'Potosí',
			'8'=>'Chuquisaca',
			'9'=>'Pando',
		];
		if($index)
			return $list[$index];
		return $list;
	}
	public function getFuentes($index=null){
		$list = [
			'1'=>'Paciente',
			'2'=>'Familiar',
			'3'=>'Médico',
			'4'=>'Farmacia',
			'5'=>'Enfermero(A)',
		];
		if(isset($list[$index]))
			return $list[$index];
		return $list;
	}
	public function getFuma($index = null){
		$list = ['0'=>'No', '1'=>'Si'
		];
		if(isset($list[$index]))
			return $list[$index];
		return $list;
	}
	public function getBebidas($index=null){
		$list = ['0'=>'No', '1'=>'Si' ];
		if(isset($list[$index]))
			return $list[$index];
		return $list;
	}
}