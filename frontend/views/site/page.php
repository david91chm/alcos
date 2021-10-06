<?php
$this->title='Alcos: '.$page->titulo;
$this->registerJs("
	", yii\web\View::POS_READY,
    'my-button-handler'
);
//print Yii::getAlias("@backend/")."<br/>";
//print "@backend/modules/cms/views/_content/".$page->idp."<br/>";
$content = $this->render($page->_contentWebSite.$page->idp);
$content = $page->formatWidget($content);
print $content;
//print $page->contentpage;
?>