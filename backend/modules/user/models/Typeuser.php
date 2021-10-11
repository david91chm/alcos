<?php

namespace backend\modules\user\models;

use Yii;

/**
 * This is the model class for table "dmc_type_user".
 *
 * @property int $idtp
 * @property string $name_tipo_user
 * @property string $description
 * @property string $config_access
 *
 * @property DmcUser[] $dmcUsers
 */
class Typeuser extends \yii\db\ActiveRecord
{

    /**
     *
     * @inheritdoc
     */
    public $permission;

    public static function tableName()
    {
        return 'dmc_type_user';
    }

    /**
     *
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
                    'description',
                    'name_tipo_user'
                ],
                'required'
            ],
            [
                [
                    'description'
                ],
                'string'
            ],
            [
                [
                    'type_access'
                ],
                'integer'
            ],
            [
                [
                    'name_tipo_user'
                ],
                'unique'
            ],
            [
                'name_tipo_user',
                'match',
                'pattern' => '/^[0-9a-zA-Z]+$/',
                'message' => 'Sólo números y letras sin espacios'
            ],
            [
                [
                    'name_tipo_user'
                ],
                'string',
                'max' => 100
            ]
        ];
    }

    /**
     *
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'idtp' => Yii::t('app', 'Idtp'),
            'name_tipo_user' => Yii::t('app', 'Perfil'),
            'description' => Yii::t('app', 'Descripción'),
            'type_access' => Yii::t('app', 'Accesos Predefinidas'),
            'access_default' => Yii::t('app', 'Accesos Predefinidas')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUsers()
    {
        return $this->hasMany(User::className(), [
            'tipo_user' => 'idtp'
        ]);
    }

    public function getAccessConfig()
    {
        $accessConfig = $this->accessConfig();
        $listRadioButton = [];
        foreach ($accessConfig as $key => $cfg) {
            $text = '';
            if ($cfg['controller'] == 'all')
                $text .= 'Todos los controladores';
            if ($cfg['controller'] == 'custom')
                $text .= 'Controladores Personalizados';

            // $text.=;
            if (is_array($cfg['actions']))
                $text .= '<br/>' . 'Acciones Predefinidas: ' . implode(', ', $cfg['actions']);
            if ($cfg['actions'] == 'all')
                $text .= '<br/>' . 'Todos los acciones';
            if ($cfg['actions'] == 'custom')
                $text .= '<br/>' . 'Acciones personalizados';

            if ($cfg['controller'] == 'cliente' && $cfg['actions'] == 'cliente')
                $text .= 'Acesso solo a perfil';
            $listRadioButton[$key] = $text;
        }
        return $listRadioButton;
    }

    public static function getAccessPermission($moduleId, $controllerId, $actionId)
    {
        /*
         * echo Yii::$app->urlManagerBackend->BaseUrl." ".$moduleId." ".$controllerId." ".$actionId." ->".Yii::$app->requestedRoute;
         * exit();
         */
        if (Yii::$app->user->identity->tipo_user == 1)
            return true;
        //$route = Yii::$app->requestedRoute;
        else {
            $route = $controllerId . "/" . $actionId;
            if ($moduleId != "alcos_admin" && $moduleId != "app-frontend")
                $route = $moduleId . "/" . $route;
            //$route = ($moduleId!="alcos_admin"?:"").$controllerId."/".$actionId;
            /*print $route;
            exit();*/
            $sql = "SELECT * FROM dmc_procesos p INNER JOIN dmc_tiene_permiso tp ON p.id = tp.proceso_id WHERE p.mostrar = 1 AND tp.tipouser_id=" . Yii::$app->user->identity->tipo_user . " AND p.route=:route";
            $d = Yii::$app->db->createCommand($sql);
            $d->bindParam(":route", $route);
            $permision = $d->queryOne();
            // print_r($listPermisions);
            $control = true;
            if ($permision) {
                return true;
            }
            return false;
        }
    }

    public function accessConfig()
    {
        return [
            '1' => [
                // 'controllerProfile'=>'*',
                'controller' => 'all',
                'actions' => 'all'
            ],
            '2' => [
                'controller' => 'all',
                'actions' => [
                    'index',
                    'update',
                    'create',
                    'delete'
                ]
                // 'customActions'=>null
            ],
            '3' => [
                'controller' => 'custom',
                'actions' => 'custom'
                // 'customActions'=>null,
            ],
            '4' => [
                'controller' => 'cliente',
                'actions' => 'cliente'
                // 'customActions'=>null,
            ]
            // 'pageIndex'=>1,
        ];
    }
}