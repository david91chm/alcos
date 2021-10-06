<?php
//$baseUrl=Yii::$app->request->serverName.":".Yii::$app->request->serverPort; //hostInfo
//$baseUrl = isset($_SERVER['SERVER_NAME']) ? $_SERVER['SERVER_NAME'] : null;
//use Yii;
//$d=Yii::$app->request->serverName;
return [
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    'components' => [
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
		'urlManagerBackend' => [
			'class' => 'yii\web\UrlManager',
			//'baseUrl' => '/backend',
			'baseUrl' => '/admin',
			'enablePrettyUrl' => true,
			'showScriptName' => false,
		],
		'urlManagerFrontend' => [
			'class' => 'yii\web\UrlManager',
			//'baseUrl' => 'http://david91.dmc',
			//'baseUrl' => 'http://192.168.89.185:80',
			'baseUrl' => '',
			'enablePrettyUrl' => true,
            'showScriptName' => false,
			'rules' => [
				'page/<url:[\w-]+>' => 'site/page',
            ],
		],
		'urlApi' => [
			'class' => 'yii\web\UrlManager',
			//'baseUrl' => 'http://david91.dmc',
			//'baseUrl' => 'http://192.168.89.185:80',
			'baseUrl' => '/api',
			'enablePrettyUrl' => true,
            'showScriptName' => false,
		],
    ],
];
