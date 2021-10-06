<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "alcos_cobros_item".
 *
 * @property int $id
 * @property int $nroCxC
 * @property string $fechaReg
 * @property string $fechaVto
 * @property string $importeTotal
 * @property string $saldoImporte
 * @property int $nroAutoriz
 * @property int $nroFac
 * @property string $monto
 * @property int $cobros_id
 */
class CobrosItem extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'alcos_cobros_item';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nroCxC', 'fechaReg', 'fechaVto', 'importeTotal', 'saldoImporte', 'nroAutoriz', 'nroFac', 'monto', 'cobros_id'], 'required'],
            [['nroCxC', 'nroAutoriz', 'nroFac', 'cobros_id'], 'integer'],
            [['fechaReg', 'fechaVto'], 'safe'],
            [['importeTotal', 'saldoImporte', 'monto'], 'number'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nroCxC' => 'Nro CxC',
            'fechaReg' => 'Fecha Reg',
            'fechaVto' => 'Fecha Vto',
            'importeTotal' => 'Importe Total',
            'saldoImporte' => 'Saldo Importe',
            'nroAutoriz' => 'Nro Autoriz',
            'nroFac' => 'Nro Fac',
            'monto' => 'Monto',
            'cobros_id' => 'Cobros ID',
        ];
    }
}
