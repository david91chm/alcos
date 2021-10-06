<?php
/*use yii\helpers\Url;
use app\assets\AppWebAsset;
AppWebAsset::register($this);*/
?>
<style>
.gallery img {
    width: 250px !important;
    padding: 5px;
    filter: grayscale(0%) !important;
    transition: 1s;
}
.gallery img:hover {
    filter: grayscale(0);
    transform: scale(1.1);
}
</style>
<link rel="stylesheet" type="text/css" href="<?= yii::$app->request->BaseUrl; ?>/css/lightbox.min.css" />
<script type="text/javascript" src="<?= yii::$app->request->BaseUrl; ?>/js/lightbox-plus-jquery.min.js"></script>