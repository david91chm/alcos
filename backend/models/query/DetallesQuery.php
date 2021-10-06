<?php

namespace backend\models\query;

/**
 * This is the ActiveQuery class for [[\backend\models\Detalles]].
 *
 * @see \backend\models\Detalles
 */
class DetallesQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \backend\models\Detalles[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \backend\models\Detalles|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
