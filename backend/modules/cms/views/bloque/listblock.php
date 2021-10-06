<div class="list_block">
<?php
foreach($datos as $key=>$li){ ?>
<div class="item_slide_add" style="background-image:url(<?= Yii::$app->request->BaseUrl.'/uploads/images/'.$li["file_name"] ?>);">
	<span id="<?= $li["idbq"] ?>" data-bg="<?= Yii::$app->request->BaseUrl.'/uploads/images/'.$li["file_name"] ?>" data-title="<?= $li["titulo_bloque"] ?>"><i class="fa fa-plus"></i></span>
	<h2><?= $li["titulo_bloque"] ?></h2>
</div>
<br/>
<?php } ?>
</div>