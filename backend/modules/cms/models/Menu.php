<?php

namespace backend\modules\cms\models;

use Yii;
use yii\helpers\Url;

class Menu extends \yii\db\ActiveRecord{
    /**
     * @inheritdoc
    */
	/*public $e_url;
	public $p_url;*/
    public static function tableName(){
        return 'dmch_menu';
    }
	public static $tagGroup=['tagName'=>'ul','attr'=>[]];
	public static $tagRow=['tagName'=>'li','attr'=>[]];
	public static $attrLink=[];

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
            [['titulo', 'tipo_url'], 'required'],
            [['orden', 'menu_id', 'visible'], 'integer'],
            [['titulo', 'url_dir', 'page_id'], 'string', 'max' => 200],
            [['target'], 'string', 'max' => 20],
            [['url_dir'], 'url'],
            [['tipo_url'], 'tipourl'],
        ];
    }
	public function tipourl($attribute, $params){
		if($this->tipo_url==1 && $this->page_id==""){
			$this->addError("page_id", "Página Interna no puede ser vacío");			
		}
		if($this->tipo_url==2 && $this->url_dir=="")
			$this->addError("url_dir", "Dirección enlace no puede ser vacío");
	}
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'idmn' => 'Id',
            'titulo' => 'Titulo',
            'tipo_url' => 'Tipo Enlace',
            'url_dir' => 'Dirección Enlace',
            'page_id' => 'Dirección Página',
            'target' => 'Target',
            'orden' => 'Orden',
            'menu_id' => 'Menu Padre',
            'visible' => 'Visible',
        ];
    }
	public function getParentMenu($id){
		if (($model = Menu::findOne($id)) !== null) {
            return $model;
        } else {
            return new $this;
        }
	}
	public function getPaginas(){
		$sql="SELECT idp, titulo FROM dmch_page";
		$pages=Yii::$app->db->createCommand($sql)->queryAll();
		return $pages;
	}
	public static function sanear_string($string){ 
		$string = trim($string);
		$string = str_replace(array('á', 'à', 'ä', 'â', 'ª', 'Á', 'À', 'Â', 'Ä'), array('a', 'a', 'a', 'a', 'a', 'A', 'A', 'A', 'A'), $string);
		$string = str_replace(array('é', 'è', 'ë', 'ê', 'É', 'È', 'Ê', 'Ë'), array('e', 'e', 'e', 'e', 'E', 'E', 'E', 'E'),$string);
		$string = str_replace(array('í', 'ì', 'ï', 'î', 'Í', 'Ì', 'Ï', 'Î'),array('i', 'i', 'i', 'i', 'I', 'I', 'I', 'I'),$string);
		$string = str_replace(array('ó', 'ò', 'ö', 'ô', 'Ó', 'Ò', 'Ö', 'Ô'),array('o', 'o', 'o', 'o', 'O', 'O', 'O', 'O'),$string);
		$string = str_replace(array('ú', 'ù', 'ü', 'û', 'Ú', 'Ù', 'Û', 'Ü'),array('u', 'u', 'u', 'u', 'U', 'U', 'U', 'U'),$string);
		$string = str_replace(array('ñ', 'Ñ', 'ç', 'Ç'),array('n', 'N', 'c', 'C',),$string);
		//$string = str_replace(array(',', 'y/o', '&', '?', '%', "\\", '"', "'", ),"",$string);
		//Esta parte se encarga de eliminar cualquier caracter extraño
		$string = str_replace(
			array(
			//'\',
			'¨','º','-','~','#','@','|','!','"',"·","$","%","&","/","(",")","?","'",'¡','¿','[','^','<code>',']','+','}',"{","¨","´",">","< ",";",",",":","."),'',
			$string
		);
		//$string = str_replace(' ','-', $string);
		return $string;
	}
	public function getListMenu($limit=null){
		$query = Menu::find()->orderBy(['orden'=>SORT_ASC, 'idmn'=>SORT_DESC]);
		return $query->all();
	}
	public function getListSubMenu($idm, $limit=null){
		//$sql="SELECT idmn, titulo, tipo_url, url_dir, page_id, target, orden, menu_id, visible FROM dmc_menu WHERE menu_id = :menu_id AND visible=true";
		$sql="SELECT mn.idmn, mn.titulo, mn.tipo_url, mn.url_dir, mn.page_id, mn.target, mn.orden, mn.menu_id, mn.visible, pg.text_url FROM dmc_menu mn RIGHT JOIN dmc_page pg ON mn.page_id=pg.idp WHERE menu_id = :menu_id AND visible=true";
		$d=Yii::$app->db->createCommand($sql);
		$d->bindParam(":menu_id", $idm);
		$a=$d->queryAll();
		return $a;
	}
	public function url($menu){
		if($menu->target && $menu->target!="")
			$menu->target='target="'.$menu->target.'"';
		if($menu->tipo_url==0)
			return "#";
		if($menu->tipo_url==1){
			$page = new \backend\modules\cms\models\Page;
			$page=$page->findOne($menu->page_id);
			if($page!==null)
				return yii\helpers\Url::to(['/site/page', 'url'=>$page->text_url], true);
			else
				return "#";
		}
		if($menu->tipo_url==3){
			return $menu->url_dir;
		}
	}
	public function getTipoEnlace(){
		return [
			0 => 'Ninguno', 
			1 => 'Páginas del Sistema',
			2 => 'Enlace Externa',
			//3 => 'Enlace dirección local',
		];
	}
	public function getTargetLink(){
		return [
			""=>"Ninguno",
			//"frame"=>"<marco>",
			//"popup"=>"<ventana emergente>",
			"_blank"=>"Nueva ventana (_blank)",
			//"_top"=>"Ventana principal (_top)",
			//"_self"=>"Misma ventana (_self)",
			//"_parent"=>"Ventana padre (_parent)"
		];
	}
}