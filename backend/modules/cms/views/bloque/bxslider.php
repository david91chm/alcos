<?php
$datos=json_decode($model->content_bq, true);
$this->registerJsFile(
    '@web/js/bxslider.js',
    ['depends' => [\yii\web\JqueryAsset::className()]]
);
$this->registerJs('
	$("#bxslider").bxSlider({
		/*nextSelector: "#pronext",
		prevSelector: "#proprev",*/
		auto:true,
		slideMargin: 0,
		pager:false,
		captions: true,
	});
    ', yii\web\View::POS_READY,
    'my-button-handler'
);
?>
<!--<script src="<?= Yii::$app->request->BaseUrl ?>/js/bxslider.js"></script>-->
<link rel="stylesheet" href="<?= Yii::$app->request->BaseUrl ?>/css/bxslider.css"/>
<style>
.bx-wrapper{
	height:auto !important;
}
</style>
<div id="bxslider">
<?php foreach($datos as $key=>$li){ ?>
<div><img src="<?= Yii::$app->request->BaseUrl ?>/images/fondo_bx_slider.png" style="background-image:url(<?= $li["id_img"] ?>); width:100%; background-position:center; background-size:cover; background-repeat:no-repeat;" title="<?= $li["descripcion"] ?>"/></div>
<?php } ?>
</div>