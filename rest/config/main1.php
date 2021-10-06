<?php

$params = array_merge(
        require __DIR__ . '/../../common/config/params.php', require __DIR__ . '/../../common/config/params-local.php', require __DIR__ . '/params.php', require __DIR__ . '/params-local.php'
);
Yii::setAlias("root", realpath(dirname(__FILE__) . '/../../'));
Yii::setAlias("media", realpath(dirname(__FILE__) . '/../../') . "/media");
Yii::setAlias("extras", realpath(dirname(__FILE__) . '/../../') . "/extras");
return [
    'id' => 'alcos_admin',
    'homeUrl' => '/admin',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'backend\controllers',
    'bootstrap' => ['log'],
    'language' => 'es',
    'modules' => [
        'user' => [
            'class' => 'app\modules\user\Settings',
        ],
        'cms' => [
            'class' => 'app\modules\cms\Settings',
        ]
    ],
    'components' => [
        'request' => [
            'csrfParam' => '_csrf-backend',
            'baseUrl' => '/admin',
            'parsers' => [
                'application/json' => 'yii\web\JsonParser'
            ]
        ],
        'user' => [
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => false, //true
            'identityCookie' => ['name' => '_identity-backend', 'httpOnly' => true],
        ],
        'session' => [
            // this is the name of the session cookie used for login on the backend
            'name' => 'app-admin',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                    [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                //['class' => 'yii\rest\UrlRule', 'restfull' => 'auth', 'pluralize' => false],
                // ['class' => 'yii\rest\UrlRule', 'restfull' => 'servisproductos', 'pluralize' => false],
                    ['class' => 'yii\rest\UrlRule', 'controller' => 'servisperson', 'pluralize' => false]
            ]
        ]
    ],
    'params' => $params,
];
