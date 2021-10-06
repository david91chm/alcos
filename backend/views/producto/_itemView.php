<div class="col-md-3" id="<?= $model->id ?>">
	<?php if($model->orden!=0){ ?>
	<p style="display: inline-block; position: absolute; right: 0px; background-color: #fff; border-radius:0px 5px 0px 5px; padding: 7px; border: 1px solid #ccc; margin-right: 15px">
		<i class="fa fa-close deleteIng" id="<?= $model->id ?>"></i>
		<i class="fa fa-edit btn_banner_prin" id="<?= $model->id ?>"></i>
	</p>
	<?php } ?>
	<img src="<?= 'http://'.$_SERVER['HTTP_HOST']."/admin/upload/md/".$model->archivo ?>" class="img-fluid img-thumbnail rounded" alt="..." style="width:100%;"><br/><br/>
</div>