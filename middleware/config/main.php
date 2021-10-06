<?php

$params = array_merge(
        require __DIR__ . '/../../common/config/params.php', require __DIR__ . '/../../common/config/params-local.php', require __DIR__ . '/params.php'
);
Yii::setAlias("root", realpath(dirname(__FILE__) . '/../../'));
Yii::setAlias("media", realpath(dirname(__FILE__) . '/../../') . "/media");
Yii::setAlias("extras", realpath(dirname(__FILE__) . '/../../') . "/extras");
return [
    'id' => 'alcos_admin',
    'homeUrl' => '/middleware',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'middleware\controllers',
    'bootstrap' => ['log'],
    'language' => 'es',
    'components' => [
        'request' => [
            'csrfParam' => '_csrf-backend',
            'baseUrl' => '/middleware',
            'parsers' => [
                'application/json' => 'yii\web\JsonParser'
            ]
        ],
        'response' => [
			'format' => yii\web\Response::FORMAT_JSON,
            'charset' => 'UTF-8',
		],
        /* 'mailer' => [
          'class' => 'yii\swiftmailer\Mailer',
          ], */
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
                ['class' => 'yii\rest\UrlRule', 'controller' => 'auth', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'login', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'servisproductos', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'servisperson', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'producto', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'pedido', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'access', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'farmacias', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'productosearch', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'clase', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'unidad', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'especialidad', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'mapa', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'formula', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'comentarios', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'sesiones', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'notificaciones', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'contacto', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'cuentas', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'pedidoapp', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'qr', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'activacion', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'instrock', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'registerorder', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'pagos', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => ['medicos', 'pluralize' => false], 'extraPatterns' => ['GET search' => 'search']],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'productolist', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'movilfarmacias', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'slider', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'cobros', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'carrito', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'comprobante', 'pluralize' => false],
            ]
        ]
    ],
    'params' => $params,
];
