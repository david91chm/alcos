<?php

namespace backend\models\query;

/**
 * This is the ActiveQuery class for [[\backend\models\Atributos]].
 *
 * @see \backend\models\Atributos
 */
class AtributosQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \backend\models\Atributos[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \backend\models\Atributos|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
