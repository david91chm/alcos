<?php

namespace app\modules\user;

/**
 * user module definition class
 */
class Settings extends \yii\base\Module{
    /**
     * @inheritdoc
     */
    public $controllerNamespace = 'app\modules\user\controllers';
	public $defaultRoute='usuario';
	public $layout = '@backend/views/layouts/column2';

    /**
     * @inheritdoc
     */
    public function init(){
        parent::init();
        // custom initialization code goes here
		$tables=\Yii::$app->db->schema->tableNames;
		$sw=1;
		if(!in_array('dmc_type_user', $tables))
			$sw=0;
		if(!in_array('dmc_user', $tables))
			$sw=0;
		if(!in_array('dmc_person', $tables))
			$sw=0;
		if(!in_array('dmc_other_attr', $tables))
			$sw=0;
		if($sw==0){
			$sql="
			CREATE TABLE IF NOT EXISTS dmc_person (
				idp int(20) NOT NULL PRIMARY KEY AUTO_INCREMENT,
				first_name varchar(150) NOT NULL,
				last_name varchar(150) NOT NULL,
				email varchar(100) NOT NULL UNIQUE KEY,
				phone_mobile varchar(45) DEFAULT NULL,
				phone int(11) DEFAULT NULL,
				picture varchar(250) DEFAULT NULL UNIQUE KEY,
				doc_id varchar(45) DEFAULT NULL UNIQUE KEY,
				address varchar(250) DEFAULT NULL,
				city varchar(50) DEFAULT NULL,
				sexo varchar(1) DEFAULT NULL,
				birth_date date DEFAULT NULL,
				nationality varchar(50) DEFAULT NULL
			) ENGINE=InnoDB DEFAULT CHARSET=utf8;

			CREATE TABLE IF NOT EXISTS dmc_other_attr (
				idoa int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
				label varchar(70) NOT NULL,
				value varchar(70) NOT NULL,
				person_other_attr_id int(20) NOT NULL,
				FOREIGN KEY (person_other_attr_id) REFERENCES dmc_person(idp) ON DELETE CASCADE ON UPDATE CASCADE
			) ENGINE=InnoDB DEFAULT CHARSET=utf8;

			CREATE TABLE IF NOT EXISTS dmc_type_user (
				idtp int(20) NOT NULL PRIMARY KEY AUTO_INCREMENT,
				name_tipo_user varchar(100) NOT NULL UNIQUE KEY,
				description text,
				type_access int(11) NOT NULL
			) ENGINE=InnoDB DEFAULT CHARSET=utf8;

			INSERT INTO dmc_type_user (idtp, name_tipo_user, description, type_access) VALUES
			(1, 'superadmin', 'Usuario Super administrador', 1),
			(2, 'administrador', 'Usuario administrador', 2);

			CREATE TABLE IF NOT EXISTS dmc_user (
				idu int(20) NOT NULL PRIMARY KEY AUTO_INCREMENT,
				username varchar(30) NOT NULL UNIQUE KEY,
				password varchar(250) NOT NULL,
				authkey varchar(100) DEFAULT NULL,
				accesstoken varchar(100) DEFAULT NULL,
				tipo_user int(20) NOT NULL,
				persona_id int(20) DEFAULT NULL,
				otros text,
				FOREIGN KEY (tipo_user) REFERENCES dmc_type_user(idtp) ON DELETE CASCADE ON UPDATE CASCADE,
				FOREIGN KEY (persona_id) REFERENCES dmc_person(idp) ON DELETE SET NULL ON UPDATE SET NULL
			) ENGINE=InnoDB DEFAULT CHARSET=utf8;
			";
			$d=\Yii::$app->db->createCommand($sql)->execute();
			if(!$d){
				$content = (\Yii::t('app', 'Hubo errores para generar tablas de usuario'));
			}
		}
    }
}
