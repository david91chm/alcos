<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        //'bt/css/bootstrap.css',
        'css/animate.css',
        'css/site.css',
        'css/style_alcos.css',
        'css/pages_style.css',
    ];
    public $js = [
		//'bt/js/bootstrap.js',
		//'js/jquery.inview.js',
		'js/alcos_script.js',
    ];
    public $depends = [
        //'yii\web\YiiAsset',
        //'yii\bootstrap\BootstrapAsset',
    	'yii\bootstrap\BootstrapPluginAsset',
    ];
}
