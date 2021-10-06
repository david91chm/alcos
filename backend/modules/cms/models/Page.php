<?php

namespace backend\modules\cms\models;
use Yii;
use yii\helpers\Url;
use yii\web\NotFoundHttpException;
class Page extends \yii\db\ActiveRecord{
    /**
     * @inheritdoc
     */
	public $content_page;
	public static $_webcontent="@backend/views/_webcontent/";
	public $_contentWebSite="@backend/modules/cms/views/_content/";
    public static function tableName(){
		return 'dmch_page';
    }

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
            [['titulo', 'layout_pag', 'fecha_create'], 'required', 'on'=>'create'],
            [['titulo', 'contentpage', 'content_page', 'fecha_create', 'text_url'], 'required', 'on'=>'update'],
            [['contentpage', 'content_page'], 'string'],
            [['titulo', 'text_url'], 'unique'],
            [['fecha_create'], 'safe'],
            [['titulo'], 'string', 'max' => 200],
            [['text_url'], 'string', 'max' => 100],
			['text_url', 'match', 'pattern' => '/^[a-zA-Z0-9_-]+$/'],
            [['layout_pag'], 'string', 'max' => 50],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels(){
        return [
            'idp' => Yii::t('app', 'Idp'),
            'titulo' => Yii::t('app', 'TÃ­tulo'),
            'contentpage' => Yii::t('app', 'Contentpage'),
            'content_page' => Yii::t('app', 'Contenido'),
            'layout_pag' => Yii::t('app', 'Layout'),
            'text_url' => Yii::t('app', 'Url PÃ¡gina'),
            'fecha_create' => Yii::t('app', 'Fecha CreaciÃ³n'),
        ];
    }
	public static function getById($id){
		if (($model = Page::findOne($id)) !== null) {
            return $model;
        }
		else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
	}
	public static function getUrlPage($url){
		$page=Page::findOne(['text_url'=>$url]);
		if($page!==null){
			//print $page->idp."";
			//Yii::$app->end();
			return $page;
		}
		else
			throw new NotFoundHttpException('The requested page does not exist.');
	}
	public function getLayoutName($idly){
		$layout=Layout::findOne($idly);
		if($layout==null)
			$layout="videci";
		else
			$layout=$layout->nom_layout;
		return $layout;
	}
	public static function stringUrl($string){
		$string = trim($string);
		$string = str_replace(array('Ã¡', 'Ã ', 'Ã¤', 'Ã¢', 'Âª', 'Ã�', 'Ã€', 'Ã‚', 'Ã„'), array('a', 'a', 'a', 'a', 'a', 'A', 'A', 'A', 'A'), $string);
		$string = str_replace(array('Ã©', 'Ã¨', 'Ã«', 'Ãª', 'Ã‰', 'Ãˆ', 'ÃŠ', 'Ã‹'), array('e', 'e', 'e', 'e', 'E', 'E', 'E', 'E'),$string);
		$string = str_replace(array('Ã­', 'Ã¬', 'Ã¯', 'Ã®', 'Ã�', 'ÃŒ', 'Ã�', 'ÃŽ'),array('i', 'i', 'i', 'i', 'I', 'I', 'I', 'I'),$string);
		$string = str_replace(array('Ã³', 'Ã²', 'Ã¶', 'Ã´', 'Ã“', 'Ã’', 'Ã–', 'Ã”'),array('o', 'o', 'o', 'o', 'O', 'O', 'O', 'O'),$string);
		$string = str_replace(array('Ãº', 'Ã¹', 'Ã¼', 'Ã»', 'Ãš', 'Ã™', 'Ã›', 'Ãœ'),array('u', 'u', 'u', 'u', 'U', 'U', 'U', 'U'),$string);
		$string = str_replace(array('Ã±', 'Ã‘', 'Ã§', 'Ã‡'),array('n', 'N', 'c', 'C',),$string);
		//$string = str_replace(array(',', 'y/o', '&', '?', '%', "\\", '"', "'", ),"",$string);
		$string = str_replace(
			array(
			//'\',
			'Â¨','Âº','-','~','#','@','|','!','"',"Â·","$","%","&","/","(",")","?","'",'Â¡','Â¿','[','^','<code>',']','+','}',"{","Â¨","Â´",">","< ",";",",",":","."),'',
			$string
		);
		$string = str_replace(' ','-', $string);
		return $string;
	}
	public static function formatWidget($content, $idp=null){
		$contentPage=$content;
		preg_match_all('/{{(.*)}}/', $content, $widgets);
		$listWidgets=$widgets[1];
		//print_r($listWidgets);
		foreach($listWidgets as $key=>$wg){
			$objWg = explode(":", $wg);
			$wgId=[];
			if(isset($objWg[1]))
				$wgId["id"]=$objWg[1];
			$wgId["idp"]=$idp;
			$viewWidget=Yii::$app->controller->renderPartial(self::$_webcontent.$objWg[0], $wgId);
			$contentPage = str_replace("{{".$wg."}}", $viewWidget,$contentPage, $count);
			//$route=$this->categ[$a[0]]."/view";
			//print "-*";
			
		}
			//return $contentPage;
		
		//parseUrl
		preg_match_all('/ href="({.*})"/', $contentPage, $parseUrl);
		$listPages=$parseUrl[1];
		//print_r($listWidgets);
		foreach($listPages as $key=>$pg){
			$a=substr($pg, 1, -1);
			$objWg = explode(":", $a);
			//print $pg;
			if(isset($objWg[1])){
				$wgId["id"]=$objWg[1];
				//print ."_<br/>";
				if($objWg[1]!=null && $objWg[1]!="" && is_numeric($objWg[1])){
					$page=self::getById($objWg[1]);
					$contentPage = str_replace($pg, \yii\helpers\Url::to(['site/page', 'url'=>$page["text_url"]]), $contentPage, $count);
				}
				else
					$contentPage = str_replace($pg, "#", $contentPage, $count);
				/*$page=self::getById($objWg[1]);
				else
					$contentPage;// = str_replace($pg, \yii\helpers\Url::to(['site/page', 'url'=>$page["text_url"]]), $contentPage, $count);*/
			}
			
		}
		
		return $contentPage;
	}
	public function formatUrls($content){
		$contentPage=$content;
		preg_match_all('/ href="({.+})"/', $content, $urls);
		$listUrls=$urls[1];
		foreach($listUrls as $key=>$h){
			$trUrl = $h;
			$tbUrl = substr($h, 1, -1);
			//print "*-";
			$a = explode(":", $tbUrl);
			$route=$this->categ[$a[0]]."/view";
			//print "-*";
			
			$contentPage = str_replace($trUrl, Url::to([$route, 'id'=>$a[1]]),$contentPage, $count);
		}
		return $contentPage;
	}
}