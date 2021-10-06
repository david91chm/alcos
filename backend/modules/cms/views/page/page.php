<?php
use yii\helpers\Html;
$this->title="Aj - ".$model->titulo;
$content=$model->formatWidget($model->contentpage, $id);
?>
<?= $content ?><br/>