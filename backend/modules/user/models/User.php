<?php

namespace backend\modules\user\models;

use Yii;

/**
 * This is the model class for table "dmc_user".
 *
 * @property int $idu
 * @property string $username
 * @property string $password
 * @property string $authkey
 * @property string $accesstoken
 * @property int $tipo_user
 * @property int $persona_id
 * @property string $otros
 *
 * @property Person $persona
 * @property TypeUser $tipoUser
 */
class User extends \yii\db\ActiveRecord {

    /**
     * @inheritdoc
     */
    public $beforePassword;
    public $contrasena1;
    public $contrasena2;
    public $unidadnegocio, $sendMail;

    public static function tableName() {
        return 'dmc_user';
    }

    /**
     * @inheritdoc
     */
    /* public function scenarios(){
      return [
      'login' => ['username', 'password', 'required'],
      'updateuser' => ['username', 'tipo_user', 'status', 'required'],
      ];
      } */



    public function rules() {
        return [
            [['username', 'password'], 'required', 'on' => 'login'], //mkrest
            [['username', 'password', 'tipo_user', 'contrasena1', 'contrasena2'], 'required', 'on' => ['resetPassword']],
            //[['password', 'tipo_user', 'contrasena1', 'contrasena2'], 'required', 'on'=>''],
            [['username', 'tipo_user', 'status', 'persona_id'], 'required', 'on' => ['updateuser', 'register']],
            //[['username', 'tipo_user', 'status', ], 'required', 'on' => 'activateuser'],
            //[['otros'], 'required', 'on' => 'loadusers'],
            [['beforePassword', 'username'], 'required', 'on' => 'changepassword'],
            [['idu', 'tipo_user', 'persona_id', 'sendMail'], 'integer'],
            [['otros', 'password_reset_token'], 'string'],
            [['created_at', 'updated_at'], 'date', 'format' => 'php:Y-m-d H:i:s'],
            [['username', 'contrasena1', 'contrasena2'], 'string', 'max' => 30],
            //[['username', 'beforePassword'], 'string', 'max' => 30],
            ['username', 'match', 'pattern' => '/^[0-9a-zA-Z]+$/', 'message' => 'Sólo números y letras sin espacios', 'on' => ['register', 'updateuser', 'resetPassword']],
            //['password', 'match', 'pattern' => '/^(?=.*[0-9])(?=.*[A-Z])([a-zA-Z0-9]+)$/'],
            [['auth_key', 'accesstoken', 'password_reset_token'], 'string', 'max' => 200],
            [['username', 'otros'], 'unique'],
            [['beforePassword'], 'comparePassword'],
            //[['beforePassword'], 'compare', 'compareAttribute' => 'password', 'message' => 'Las contrasenas no coencidens'],
        	[['contrasena2'], 'compare', 'compareAttribute' => 'contrasena1', 'message' => 'Las contrasenas no coenciden'],
            [['persona_id'], 'exist', 'skipOnError' => true, 'targetClass' => Personas::className(), 'targetAttribute' => ['persona_id' => 'idp']],
            [['tipo_user'], 'exist', 'skipOnError' => true, 'targetClass' => Typeuser::className(), 'targetAttribute' => ['tipo_user' => 'idtp']],
        	[['unidadnegocio'], 'unlist'],
        	[['phone', 'address'], 'safe']
        ];
    }
    
    public function fields()
    {
    	$fields=parent::fields();
    	$fields['whatsappUn'] = function($model){
    		return 71274997;
    	};
    	return $fields;
    }
    
    public function unlist($attr) {
    	/*if($this->isNewRecord){
    		if($this->$attr<=0)
    			$this->addError('unidadnegocio', 'No ha seleccionado ningún unidad de negocio');
    	}*/
    	if($this->$attr<=0)
    		$this->addError('unidadnegocio', 'No ha seleccionado ningún unidad de negocio');
    }

    public function comparePassword($attr) {
        $reguser = $this->findOne($this->idu);
        if ($this->$attr != "") {
        	if ($this->$attr !== $reguser->password)
                $this->addError($attr, "La contraseña no coencide con el registro");
        }
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels() {
        return [
            'idu' => Yii::t('app', 'Idu'),
            'username' => Yii::t('app', 'Nombre Usuario'),
            'password' => Yii::t('app', 'Contraseña'),
            'beforePassword' => Yii::t('app', 'Contraseña actual'),
            'contrasena1' => Yii::t('app', 'Contraseña'),
            'contrasena2' => Yii::t('app', 'Repita Contraseña'),
            'auth_key' => Yii::t('app', 'Auth_key'),
            'accesstoken' => Yii::t('app', 'Accesstoken'),
            'tipo_user' => Yii::t('app', 'Perfil de Usuario'),
            'persona_id' => Yii::t('app', 'Persona'),
            'otros' => 'Código',
            'status' => Yii::t('app', 'Estado'),
            'created_at' => 'Fecha Reg.',
            'unidadnegocio' => 'Unidad de Negocio',
            'updated_at' => 'Sesión Ult. vez',
        	'sendMail'=>'Enviar notificación de correo de las Ventas - Cobranzas'
        ];
    }

    public function getUserdata($id) {
        $sql3 = 'SELECT * FROM dmc_user u inner join dmc_person p on p.idp = u.persona_id WHERE u.idu = :id';
        $query3 = Yii::$app->db->createCommand($sql3);
        $query3->bindParam(":id", $id);
        return $query3->queryAll();
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPersona() {
        return $this->persona_id ? $this->hasOne(Personas::className(), ['idp' => 'persona_id']) : new Personas;
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoUser() {
        return $this->tipo_user ? $this->hasOne(TypeUser::className(), ['idtp' => 'tipo_user']) : new TypeUser;
        //return "df";
    }

    public function getTipo_user() {
        return new TypeUser();
    }

    public function getUnidadNeg($uid) {
        $sql = "select un.id, un.unidadnegocio, un.codigo, name, un.stockCode, phone, address from alcos_pertenece_unegocio pun inner join alcos_unidadnegocio un on pun.unidad_negocio_id = un.id where pun.usuario_id = :uid";
        $listUn = Yii::$app->db->createCommand($sql, [":uid" => $uid])->queryAll();
        return $listUn;
    }

    public function unsetAttributes() {
        $attributes = $this->getAttributes();
        $count = 0;
        foreach ($attributes as $attr => $d) {
            if ($count == 0)
                $this->$attr = null;
            else
                $this->$attr = "";
            $count++;
        }
        return $this;
    }

    /* public function sendMail($model){
      $users=
      if()
      } */

    public function generatePasswordResetToken() {
    	$this->status = 2;
        $this->password_reset_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    public static function isPasswordResetTokenValid($token) {
        if (empty($token)) {
            return false;
        }

        $timestamp = (int) substr($token, strrpos($token, '_') + 1);
        $expire = Yii::$app->params['user.passwordResetTokenExpire'];
        return $timestamp + $expire >= time();
    }

    public static function findByPasswordResetToken($token) {
        if (!static::isPasswordResetTokenValid($token)) {
            return null;
        }
        return static::find()->andWhere(['password_reset_token' => $token])->andWhere(['in', 'status', [1, 2]])->one();
        //return static::findOne($user->idu);
    }

    public static function findByAcivateToken($token) {
        //print static::isPasswordResetTokenValid($token); exit();
        if (!static::isPasswordResetTokenValid($token)) {
            return null;
        }
		
        return static::findOne([
			'password_reset_token' => $token,
			'status' => 2,
        ]);
        //return static::find()->andWhere(['password_reset_token' => $token])->andWhere(['in', 'status', [1, 2]])->one();
    }

    public function setPassword($password) {
        //$this->password = Yii::$app->security->generatePasswordHash($password);
        $this->password = $password;
    }

    public function removePasswordResetToken() {
        $this->password_reset_token = null;
    }

    public static function getAllControllerActions() {
        $controllers = \yii\helpers\FileHelper::findFiles(Yii::getAlias('@app/controllers'), ['recursive' => true]);
        $controllersList = [];
        foreach ($controllers as $controller) {
            $contents = file_get_contents($controller);
            $controllerId = \yii\helpers\Inflector::camel2id(substr(basename($controller), 0, -14));
            preg_match_all('/public function action(\w+?)\(/', $contents, $result);
            $actions = [];
            foreach ($result[1] as $action) {
                $actionId = \yii\helpers\Inflector::camel2id($action);
                if ($action != 's') {
                    //$actions[$actionId] = $actionId;
                    array_push($actions, $actionId);
                }
            }
            $controllersList[$controllerId] = $actions;
        }
        //asort($actions);
        return $controllersList;
    }

    public function getPermision($idu, $controller, $action = null) {
        //if()
        $action = "%" . $action . "%";
        //$sql="SELECT * FROM dmc_user_permission WHERE user_id=:user_id AND controller_id=:controller_id AND actions LIKE :action";
        $sql = "SELECT * FROM dmc_user_permission WHERE user_id=:user_id AND controller_id=:controller_id";
        $d = Yii::$app->db->createCommand($sql);
        $d->bindParam(":user_id", $idu);
        $d->bindParam(":controller_id", $controller);
        //$d->bindParam(":action", $action);
        $ds = $d->queryOne();
        return $ds;
    }

    public static function getAccessPermision($controller, $actionId) {
        if (Yii::$app->user->identity->tipoUser->name_tipo_user === 'superadmin')
            return true;
        else {
            //$user_id=Yii::$app->user->identity->id;
            $permision = Yii::$app->user->identity->tipoUser->access_default;
            $listPermisions = json_decode($permision, true);
            //print_r($listPermisions);
            $control = true;
            if (isset($listPermisions[$controller][$actionId])) {
                return true;
            }
            return false;
        }
    }

    //function encrypt($cadena, $user){
    /* public function encrypt(){
      $cadena=$this->otros;
      $key=$this->auth_key;  // Una clave de codificacion, debe usarse la misma para encriptar y desencriptar
      $encrypted = base64_encode(mcrypt_encrypt(MCRYPT_RIJNDAEL_256, md5($key), $cadena, MCRYPT_MODE_CBC, md5(md5($key))));
      return urlencode($encrypted); //Devuelve el string encriptado
      }
      public function encrypt1(){
      $cadena=$this->otros;
      $key=$this->auth_key;  // Una clave de codificacion, debe usarse la misma para encriptar y desencriptar
      $encrypted = base64_encode(mcrypt_encrypt(MCRYPT_RIJNDAEL_256, md5($key), $cadena, MCRYPT_MODE_CBC, md5(md5($key))));
      return $encrypted; //Devuelve el string encriptado
      }
      public function dencrypt($cadena, $user){
      $key=''.$user->auth_key;  // Una clave de codificacion, debe usarse la misma para encriptar y desencriptar
      $decrypted = rtrim(mcrypt_decrypt(MCRYPT_RIJNDAEL_256, md5($key), base64_decode($cadena), MCRYPT_MODE_CBC, md5(md5($key))), "\0");
      return $decrypted;  //Devuelve el string desencriptado
      } */
    public function generateRandomString($length = 8) {
        $string = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
        $string = "0123456789";
        return substr(str_shuffle($string), 0, $length);
    }

    public function getAccessPermisionExtra($user_id) {
        $sql = "SELECT * FROM dmc_user_permission WHERE user_id=:user_id AND controller_id=:controller_id";
        $d = Yii::$app->db->createCommand($sql);
        $d->bindParam(":user_id", $user_id);
        $d->bindParam(":controller_id", $controller);
        //$d->bindParam(":action", $action);
        $ds = $d->queryOne();
        if ($ds) {
            $pos1 = stripos($ds["actions"], $actionId);
            // No, 'a' sin duda no está en 'xyz'
            if ($pos1 !== false) {
                return true;
            }
        }
    }

    public function filtromedicos($inicio, $final, $especilidad, $departamento) {
        $sw = '';
        if ($departamento != 0)
            $sw .= ' AND uni.id = ' . $departamento;

        if ($especilidad != 0)
            $sw .= ' AND EXP.especialidad_id = ' . $especilidad;

        $sql = 'SELECT t.idtp AS tipoid, t.name_tipo_user AS tipo, p.idp AS id, p.first_name AS nombre, p.last_name AS apellido,
		p.email AS email, p.phone_mobile AS mobil, p.phone AS telefono, p.phone_of AS otrotelefono, 
		p.picture AS foto, p.address AS direccion, p.city AS ciudad, p.sexo AS genero, p.orden AS orden, 
		p.latitud AS lat, p.longitud AS lng, u.idu AS iduser, u.username AS usuario, u.status AS estado, 
		uni.unidadnegocio AS unidadnegocio, uni.unidadnegocio AS unidadnegocio, 
		( SELECT unidadnegocio FROM alcos_unidadnegocio AS zonanegocio WHERE zonanegocio.id = per.zona_id ) AS zona, per.zona_id AS zonaid, ( SELECT unidadnegocio FROM alcos_unidadnegocio AS zonanegocio WHERE zonanegocio.id = per.subzona_id ) AS subzona, per.subzona_id AS subzonaid, ( SELECT GROUP_CONCAT(especialidad SEPARATOR "|") FROM alcos_especialidad ex INNER JOIN alcos_pertence_especialidad EXP ON ex.id = EXP.especialidad_id WHERE EXP.persona_id = p.idp ) AS especialidades, ( SELECT GROUP_CONCAT(ex.id SEPARATOR "|") FROM alcos_especialidad ex INNER JOIN alcos_pertence_especialidad EXP ON ex.id = EXP.especialidad_id WHERE EXP.persona_id = p.idp ) AS especialidadesid FROM dmc_user u INNER JOIN dmc_person p ON u.persona_id = p.idp INNER JOIN dmc_type_user t ON u.tipo_user = t.idtp INNER JOIN alcos_pertenece_unegocio per ON per.usuario_id = u.idu INNER JOIN alcos_unidadnegocio uni ON uni.id = per.unidad_negocio_id INNER JOIN alcos_pertence_especialidad EXP ON p.idp = EXP.persona_id WHERE t.idtp = 5 ' . $sw . ' group by p.idp limit ' . $inicio . ', ' . $final;
        $query = Yii::$app->db->createCommand($sql);
        return $query->queryAll();
    }

    public function filtromedicosrest($inicio, $final, $especilidad, $departamento) {
        $sw = '';
        if ($departamento != 0)
            $sw .= ' AND uni.id = ' . $departamento;

        if ($especilidad != 0)
            $sw .= ' AND EXP.especialidad_id = ' . $especilidad;

        $sql = 'SELECT t.idtp AS tipoid, t.name_tipo_user AS tipo, p.idp AS id, p.first_name AS nombre, p.last_name AS apellido,
		p.email AS email, p.phone_mobile AS mobil, p.phone AS telefono, p.phone_of AS otrotelefono, 
		p.picture AS foto, p.address AS direccion, p.city AS ciudad, p.sexo AS genero, p.orden AS orden, 
		p.latitud AS lat, p.longitud AS lng, u.idu AS iduser, u.username AS usuario, u.status AS estado, 
		uni.unidadnegocio AS unidadnegocio, uni.unidadnegocio AS unidadnegocio, 
		( SELECT unidadnegocio FROM alcos_unidadnegocio AS zonanegocio WHERE zonanegocio.id = per.zona_id ) AS zona, per.zona_id AS zonaid, ( SELECT unidadnegocio FROM alcos_unidadnegocio AS zonanegocio WHERE zonanegocio.id = per.subzona_id ) AS subzona, per.subzona_id AS subzonaid, ( SELECT GROUP_CONCAT(especialidad SEPARATOR "|") FROM alcos_especialidad ex INNER JOIN alcos_pertence_especialidad EXP ON ex.id = EXP.especialidad_id WHERE EXP.persona_id = p.idp ) AS especialidades, ( SELECT GROUP_CONCAT(ex.id SEPARATOR "|") FROM alcos_especialidad ex INNER JOIN alcos_pertence_especialidad EXP ON ex.id = EXP.especialidad_id WHERE EXP.persona_id = p.idp ) AS especialidadesid FROM dmc_user u INNER JOIN dmc_person p ON u.persona_id = p.idp INNER JOIN dmc_type_user t ON u.tipo_user = t.idtp INNER JOIN alcos_pertenece_unegocio per ON per.usuario_id = u.idu INNER JOIN alcos_unidadnegocio uni ON uni.id = per.unidad_negocio_id INNER JOIN alcos_pertence_especialidad EXP ON p.idp = EXP.persona_id WHERE t.idtp = 5 ' . $sw . ' group by p.idp order by uni.lugar_id desc limit ' . $inicio . ', ' . $final;
        $query = Yii::$app->db->createCommand($sql);
        return $query->queryAll();
    }

    public function filtrofarmaciasrest($inicio, $final, $zona, $departamento, $tipoz, $nombre) {
        $sw = '';
        if ($departamento != 0)
            $sw .= ' AND uni.id = ' . $departamento;

        if ($zona != 0)
            $sw .= ' AND per.zona_id = ' . $zona;

        if ($tipoz != "null")
            $sw .= ' AND per.subzona_id = ' . $tipoz;

        if ($nombre != "")
            $sw .= ' AND (p.first_name LIKE  "%_' . $nombre . '%") ';

        $sql = 'SELECT
                t.idtp AS tipoid,
                t.name_tipo_user AS tipo,
                p.idp AS id,
                p.first_name AS nombre,
                p.last_name AS apellido,
                p.email AS email,
                p.phone_mobile AS mobil,
                p.phone AS telefono,
                p.phone_of AS otrotelefono,
                p.picture AS foto,
                p.address AS direccion,
                p.city AS ciudad,
                p.sexo AS genero,
                p.orden AS orden,
                p.latitud AS lat,
                p.longitud AS lng,
                u.idu AS iduser,
                u.username AS usuario,
                u.status AS estado,
                uni.unidadnegocio AS unidadnegocio,
                (
                SELECT
                    unidadnegocio
                FROM
                    alcos_unidadnegocio AS zonanegocio
                WHERE
                    zonanegocio.id = per.zona_id
            ) AS zona,
            per.zona_id AS zonaid,
            (
                SELECT
                    unidadnegocio
                FROM
                    alcos_unidadnegocio AS zonanegocio
                WHERE
                    zonanegocio.id = per.subzona_id
            ) AS subzona,
            per.subzona_id AS subzonaid
            FROM
                dmc_user u
            INNER JOIN dmc_person p ON
                u.persona_id = p.idp
            INNER JOIN dmc_type_user t ON
                u.tipo_user = t.idtp
            INNER JOIN alcos_pertenece_unegocio per ON
                per.usuario_id = u.idu
            INNER JOIN alcos_unidadnegocio uni ON
                uni.id = per.unidad_negocio_id
            WHERE
                t.idtp = 4 ' . $sw . '
            GROUP BY
                p.idp   order by uni.lugar_id desc
            LIMIT ' . $inicio . ', ' . $final;
        $query = Yii::$app->db->createCommand($sql);
        return $query->queryAll();
    }

    public function filtrofarmacias($inicio, $final, $zona, $departamento, $tipoz = "null") {
        $sw = '';
        if ($departamento != 0)
            $sw .= ' AND uni.id = ' . $departamento;

        if ($zona != 0)
            $sw .= ' AND per.zona_id = ' . $zona;

        if ($tipoz != "null")
            $sw .= ' AND per.subzona_id = ' . $tipoz;


        $sql = 'SELECT
                t.idtp AS tipoid,
                t.name_tipo_user AS tipo,
                p.idp AS id,
                p.first_name AS nombre,
                p.last_name AS apellido,
                p.email AS email,
                p.phone_mobile AS mobil,
                p.phone AS telefono,
                p.phone_of AS otrotelefono,
                p.picture AS foto,
                p.address AS direccion,
                p.city AS ciudad,
                p.sexo AS genero,
                p.orden AS orden,
                p.latitud AS lat,
                p.longitud AS lng,
                u.idu AS iduser,
                u.username AS usuario,
                u.status AS estado,
                uni.unidadnegocio AS unidadnegocio,
                (
                SELECT
                    unidadnegocio
                FROM
                    alcos_unidadnegocio AS zonanegocio
                WHERE
                    zonanegocio.id = per.zona_id
            ) AS zona,
            per.zona_id AS zonaid,
            (
                SELECT
                    unidadnegocio
                FROM
                    alcos_unidadnegocio AS zonanegocio
                WHERE
                    zonanegocio.id = per.subzona_id
            ) AS subzona,
            per.subzona_id AS subzonaid
            FROM
                dmc_user u
            INNER JOIN dmc_person p ON
                u.persona_id = p.idp
            INNER JOIN dmc_type_user t ON
                u.tipo_user = t.idtp
            INNER JOIN alcos_pertenece_unegocio per ON
                per.usuario_id = u.idu
            INNER JOIN alcos_unidadnegocio uni ON
                uni.id = per.unidad_negocio_id
            WHERE
                t.idtp = 4 ' . $sw . '
            GROUP BY
                p.idp
            LIMIT ' . $inicio . ', ' . $final;
        $query = Yii::$app->db->createCommand($sql);
        return $query->queryAll();
    }

    public function sercanosmapa($lat, $lng) {
        $sql = 'SELECT
                t.idtp AS tipoid,
                t.name_tipo_user AS tipo,
                p.idp AS id,
                p.first_name AS nombre,
                p.last_name AS apellido,
                p.email AS email,
                p.phone_mobile AS mobil,
                p.phone AS telefono,
                p.phone_of AS otrotelefono,
                p.picture AS foto,
                p.address AS direccion,
                p.city AS ciudad,
                p.sexo AS genero,
                p.orden AS orden,
                p.latitud AS lat,
                p.longitud AS lng,
                u.idu AS iduser,
                u.username AS usuario,
                u.status AS estado,
                uni.unidadnegocio AS unidadnegocio,
                (
                SELECT
                    unidadnegocio
                FROM
                    alcos_unidadnegocio AS zonanegocio
                WHERE
                    zonanegocio.id = per.zona_id
            ) AS zona,
            per.zona_id AS zonaid,
            (
                SELECT
                    unidadnegocio
                FROM
                    alcos_unidadnegocio AS zonanegocio
                WHERE
                    zonanegocio.id = per.subzona_id
            ) AS subzona,
            per.subzona_id AS subzonaid,
            (6371 * ACOS(SIN(RADIANS(p.latitud)) * SIN(RADIANS(' . $lat . '))+ 
            COS(RADIANS(p.longitud - ' . $lng . ')) * COS(RADIANS(p.latitud)) * 
            COS(RADIANS(' . $lat . '))) ) AS distance
            FROM
                dmc_user u
            INNER JOIN dmc_person p ON
                u.persona_id = p.idp
            INNER JOIN dmc_type_user t ON
                u.tipo_user = t.idtp
            INNER JOIN alcos_pertenece_unegocio per ON
                per.usuario_id = u.idu
            INNER JOIN alcos_unidadnegocio uni ON
                uni.id = per.unidad_negocio_id
            WHERE
                t.idtp = 4 
                HAVING distance < 1';

        $query = Yii::$app->db->createCommand($sql);
        return $query->queryAll();
    }

}
