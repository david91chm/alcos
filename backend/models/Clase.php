<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "{{%clase}}".
 *
 * @property string $id
 * @property string $nombre Nombre Clase
 * @property string $descripcion Descripción
 * @property string $clase_id Clase
 * @property string $orden Orden
 *          
 * @property Clase $clase
 * @property Clase[] $clases
 * @property Producto[] $productos
 */
class Clase extends \yii\db\ActiveRecord {
	/**
	 *
	 * @inheritdoc
	 */
	public static function tableName() {
		return '{{%clase}}';
	}

	/**
	 *
	 * @inheritdoc
	 */
	public function rules() {
		return [ 
			[ 
				[ 
					'nombre'
				],
				'required'
			],
			[ 
				[ 
					'descripcion'
				],
				'string'
			],
			[ 
				[ 
					'clase_id',
					'orden'
				],
				'integer'
			],
			[ 
				[ 
					'nombre',
					'icon_clase'
				],
				'string',
				'max' => 200
			],
			[ 
				[ 
					'clase_id'
				],
				'exist',
				'skipOnError' => true,
				'targetClass' => Clase::className (),
				'targetAttribute' => [ 
					'clase_id' => 'id'
				]
			]
		];
	}
	public function findpdf() {
		$sql = 'SELECT * FROM {{%clase}} ORDER BY orden ASC';
		return Clase::findBySql ( $sql )->all ();
	}
	public static function clasesall() {
		$sql = 'SELECT * FROM {{%clase}} WHERE clase_id is NULL';
		return Clase::findBySql ( $sql )->all ();
	}
	public function findpdfid($id) {
		$sql = 'SELECT * FROM {{%clase}} WHERE id = ' . $id;
		return Clase::findBySql ( $sql )->all ();
	}

	/**
	 *
	 * @inheritdoc
	 */
	public function attributeLabels() {
		return [ 
			'id' => 'ID',
			'nombre' => 'Nombre Clase ',
			'descripcion' => 'Descripción',
			'icon_clase' => 'Icono (105x105px)',
			'clase_id' => 'Clase',
			'orden' => 'Orden'
		];
	}

	/**
	 *
	 * @return \yii\db\ActiveQuery
	 */
	public function getClase() {
		return $this->hasOne ( Clase::className (), [ 
			'id' => 'clase_id'
		] );
	}

	/**
	 *
	 * @return \yii\db\ActiveQuery
	 */
	public function getClases() {
		return $this->hasMany ( Clase::className (), [ 
			'clase_id' => 'id'
		] );
	}

	/**
	 *
	 * @return \yii\db\ActiveQuery
	 */
	public function getProductos() {
		return $this->hasMany ( Producto::className (), [ 
			'clase_id' => 'id'
		] );
	}

	/**
	 *
	 * @inheritdoc
	 * @ return ClaseQuery the active query used by this AR class.
	 */
	public static function find() {
		return new \backend\models\query\ClaseQuery ( get_called_class () );
	}
	public static function getImage($img, $size = "sm") {
		$pathImg = \Yii::$app->urlManagerBackend->BaseUrl;
		$srcImg = $pathImg . "/upload/" . $size . "/" . $img;
		return $srcImg;
	}
}
