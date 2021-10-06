<?php

namespace backend\assets;

use yii\web\AssetBundle;

/**
 * Main backend application asset bundle.
 */
class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    //public $baseUrl = '@web';
    public $css = [
        //'css/site.css',
        //'css/singn.css',
		//'theme/vendor/bootstrap/css/bootstrap.css',
		'theme/vendor/metisMenu/metisMenu.min.css',
		'theme/dist/css/sb-admin-2.css',
		'theme/vendor/morrisjs/morris.css',
		'theme/vendor/font-awesome/css/font-awesome.min.css',
		'css/admin.css',
		//'web/css/pages_style.css',
    ];
    public $js = [
		//'theme/vendor/jquery/jquery.min.js',
		//'theme/vendor/bootstrap/js/bootstrap.min.js',
		//'theme/vendor/metisMenu/metisMenu.min.js',
		'theme/vendor/raphael/raphael.min.js',
		//'theme/vendor/morrisjs/morris.min.js',
		//'theme/data/morris-data.js',
		'theme/dist/js/sb-admin-2.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
    	'yii\bootstrap\BootstrapPluginAsset',
        'yii\bootstrap\BootstrapAsset',
    ];
}
