<?php
$params = array_merge ( require __DIR__ . '/../../common/config/params.php', require __DIR__ . '/../../common/config/params-local.php', require __DIR__ . '/params.php', require __DIR__ . '/params-local.php' );

return [ 
	'id' => 'app-api',
	'basePath' => dirname ( __DIR__ ),
	'bootstrap' => [ 
		'log'
	],
	'controllerNamespace' => 'api\controllers',
	'homeUrl' => '/api',
	'language' => 'es',
	'components' => [ 
		'request' => [ 
			//'csrfParam' => '_csrf-frontend',
			'baseUrl' => '/api',
			'parsers' => [ 
				'application/json' => 'yii\web\JsonParser'
			]
		],
		'response' => [ 
			'format' => yii\web\Response::FORMAT_JSON,
			'charset' => 'UTF-8'
		],
		'user' => [ 
			'identityClass' => 'common\models\User',
			'enableSession' => false,
			'enableAutoLogin' => true,
			'loginUrl' => null,
			'identityCookie' => [ 
				'name' => '_identity-frontend',
				'httpOnly' => true
			]
		],
		'session' => [ 
			// this is the name of the session cookie used for login on the frontend
			'name' => 'advanced-frontend'
		],
		'log' => [ 
			'traceLevel' => YII_DEBUG ? 3 : 0,
			'targets' => [ 
				[ 
					'class' => 'yii\log\FileTarget',
					'levels' => [ 
						'error',
						'warning'
					]
				]
			]
		],
		'errorHandler' => [ 
			'errorAction' => 'site/error'
		],

		'urlManager' => [ 
			'enablePrettyUrl' => true,
			'showScriptName' => false,
			'rules' => [ 
				//'<controller:\w+>/<id:\d+>' => '<controller>/view',
				'<controller:[\w-]+>/<action:\w+>/<id:\d+>'=>'<controller>/<action>',
				[ 
					'class' => 'yii\rest\UrlRule',
					'controller' => 'confirmar',
					'pluralize' => false,
					'extraPatterns' => [ 
						'POST login' => 'login',
						'GET me' => 'me',
						'GET check-login'=>'check-login',
						'POST pagosip'=>'pagosip',
						'POST khipu' => 'khipu'
					],
					/*'patterns'=>[
						'POST,HEAD register'  => 'register',
						'OPTIONS register' => 'options',
					]*/
				],
				[
					'class' => 'yii\rest\UrlRule',
					'controller' => 'shipping',
					'pluralize' => false,
					'extraPatterns'=> [
						'GET packages' => 'packages',
						'POST setmessenger' => 'setmessenger',
						'PUT statuspackage' => 'statuspackage'
					]
				],
			]
		]
	],
	'params' => $params
];
