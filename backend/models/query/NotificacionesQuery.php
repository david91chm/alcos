<?php

namespace backend\models\query;

/**
 * This is the ActiveQuery class for [[\app\models\Notificaciones]].
 *
 * @see \app\models\Notificaciones
 */
class NotificacionesQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
