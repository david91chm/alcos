<?php

namespace app\modules\cms;

/**
 * cms module definition class
 */
class Settings extends \yii\base\Module
{
    /**
     * @inheritdoc
     */
    public $controllerNamespace = 'app\modules\cms\controllers';
	
	public $defaultRoute='page';
	//public $layout = '@backend/modules/cms/views/layouts/main';
	public $layout = '@backend/views/layouts/column2';

    /**
     * @inheritdoc
     */
    public function init()
    {
        parent::init();

        // custom initialization code goes here
    }
}
