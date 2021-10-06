<?php

namespace middleware\controllers;

use Yii;
use yii\rest\ActiveController;
use backend\modules\user\models\User;

class MapaController extends ActiveController {

    public $modelClass = 'backend\modules\user\models\User';

    protected function verbs() {
        return [
            'index' => ['GET', 'HEAD'],
            'view' => ['GET', 'HEAD'],
            'create' => ['POST'],
            'update' => ['PUT', 'PATCH'],
            'delete' => ['DELETE'],
        ];
    }

    public function actions() {
        $actions = parent::actions();
        unset($actions['create']);
        unset($actions['index']);
        unset($actions['view']);
        return $actions;
    }

    public function actionCreate() {
        $data = Yii::$app->request->post();
        $model = new User();
        return $model->sercanosmapa($data['lat'], $data['lng']);
    }

    public function actionIndex() {
        return [
            [
                "lat" => -16.5266702,
                "lng" => -68.1096774,
                "departamento" => 'OFICINA CENTRAL',
                "ciudad" => 'La Paz',
                "numero" => "22784493",
                "direccion" => '<p style="padding: 10px; font-weight: 100; font-size:14px;"> DIRECCIÓN: Calle 7 de Obrajes N° 235 <br /> TEFÉFONOS: (591-2) 2784493  | (591-2) 2785318 <br /> FAX: (591-2) 2750075 <br /> CORREO ELECTRÓNICO: lapaz@grupoalcos.com</p>'
            ],
            [
                "lat" => -16.5144767,
                "lng" => -68.1168627,
                "departamento" => 'La Paz',
                "ciudad" => 'Ciudad de La Paz',
                "numero" => "22244337",
                "direccion" => '<p style="padding: 10px; font-weight: 100; font-size:14px;">Dirección: Av. Los Leones N&deg; 2473<br />Tel&eacute;fonos: (591-2) 2244337 - 2244330 - 2244335 - 2226877<br /> E-mail:lapaz@grupoalcos.com</p>'
            ], [
                "lat" => -16.526639,
                "lng" => -68.152833,
                "departamento" => 'La Paz',
                "ciudad" => 'Ciudad de El Alto',
                "numero" => "22814991",
                "direccion" => '<p style="padding: 10px; font-weight: 100; font-size:14px;">Dirección: Av. Arturo Ballivi&aacute;n N&ordm; 3095<br /> Tel&eacute;fonos: (591-2) 2814991 - 2818305<br /> E-mail:elalto@grupoalcos.com</p>'
            ],
            [
                "lat" => -17.7814,
                "lng" => -63.166555,
                "departamento" => 'Santa Cruz',
                "ciudad" => 'Ciudad de Santa Cruz',
                "numero" => "33341484",
                "direccion" => '<p style="padding: 10px; font-weight: 100; font-size:14px;">Dirección: Calle Bah&iacute;a N&deg;246 entre 1&deg; y 2&deg; anillo<br /> Tel&eacute;fonos: (591-3) 3341484 - 3326222 - 3341485<br /> E-mail:santacruz@grupoalcos.com</p>'
            ], [
                "lat" => -17.345527,
                "lng" => -63.251114,
                "departamento" => 'Santa Cruz',
                "ciudad" => 'Municipio de Montero',
                "numero" => "39227997",
                "direccion" => '<p style="padding: 10px; font-weight: 100; font-size:14px;">Dirección: Calle Amador Parada # 241<br /> Telefonos: (591-3) 9227997 - 9227998<br /> E-mail:montero@grupoalcos.com</p>'
            ],
            [
                "lat" => -17.388633,
                "lng" => -66.16832,
                "departamento" => 'Cochabamba',
                "ciudad" => 'Ciudad de Cochabamba',
                "numero" => "44414315",
                "direccion" => '<p style="padding: 10px; font-weight: 100; font-size:14px;">Dirección: Calle Bartolom&eacute; de las Casas #590<br /> Telefonos: (591-4) 4414315 - 4-4414316 - 4-4414317<br /> E-mail:cochabamba@grupoalcos.com</p>'
            ], [
                "lat" => -17.035428,
                "lng" => -64.861101,
                "departamento" => 'Cochabamba',
                "ciudad" => 'Municipio de Ivirgarzama',
                "numero" => "444773077",
                "direccion" => '<p style="padding: 10px; font-weight: 100; font-size:14px;">Dirección: Calle Montero / Av. S. Cruz y Chuquisaca<br /> Tel&eacute;fono/Fax: (591-4) 44773077<br /> E-mail:chapare@grupoalcos.com</p>'
            ],
            [
                "lat" => -19.044943,
                "lng" => -65.26233,
                "departamento" => 'Chuquisaca',
                "ciudad" => 'Ciudad de Sucre',
                "numero" => "46460796",
                "direccion" => '<p style="padding: 10px; font-weight: 100; font-size:14px;">Dirección: Calle Arenales N&ordm; 222<br /> Tel&eacute;fono: (591-4) 6460796<br /> Fax: 6441479<br /> E-mail:sucre@grupoalcos.com</p>'
            ],
            [
                "lat" => -14.823361,
                "lng" => -64.904573,
                "departamento" => 'Beni',
                "ciudad" => 'Beni',
                "numero" => "34620377",
                "direccion" => '<p style="padding: 10px; font-weight: 100; font-size:14px;"> Dirección: Calle Crisanto Valverde N&deg; 7<br /> Tel&eacute;fono/Fax: (591-3) 4620377<br /> E-mail:trinidad@grupoalcos.com</p>'
            ], [
                "lat" => -17.959054,
                "lng" => -67.106432,
                "departamento" => 'Oruro',
                "ciudad" => 'Ciudad de Oruro',
                "numero" => "25252520",
                "direccion" => '<p style="padding: 10px; font-weight: 100; font-size:14px;">Dirección: Calle Oblitas N&deg; 200<br /> Tel&eacute;fono: (591-2) 5252520 - 5252334<br /> E-mail:oruro@grupoalcos.com</p>'
            ], [
                "lat" => -11.038389,
                "lng" => -68.772111,
                "departamento" => 'Pando',
                "ciudad" => 'Municipio de Cobija',
                "numero" => "73171773",
                "direccion" => '<p style="padding: 10px; font-weight: 100; font-size:14px;">Dirección: C. Manuripi N° 106 / B. Madre Nazaria<br /> Tel&eacute;fono: 73171773 -(591-3) 38421435<br /> E-mail:cobija@grupoalcos.com</p>'
            ], [
                "lat" => -19.577466,
                "lng" => -65.763717,
                "departamento" => 'Potosí',
                "ciudad" => 'Ciudad de Potosí',
                "numero" => "26225590",
                "direccion" => '<p style="padding: 10px; font-weight: 100; font-size:14px;">Dirección: Calle Enrique Finot esq. Plz. El Radialista s/n<br /> Tel&eacute;fono: (591-2) 6225590 - 6228866<br /> E-mail:potosi@grupoalcos.com</p>'
            ], [
                "lat" => -21.524433,
                "lng" => -64.724563,
                "departamento" => 'Tarija',
                "ciudad" => 'Ciudad de Tarija',
                "numero" => "46644796",
                "direccion" => '<p style="padding: 10px; font-weight: 100; font-size:14px;">Dirección: Avenida Circunvalaci&oacute;n esq. 29 de Junio<br /> Tel&eacute;fono: (591-4) 6644796<br /> E-mail: tarija@grupoalcos.com</p>'
            ], [
                "lat" => -21.539506,
                "lng" => -64.722767,
                "departamento" => 'Tarija',
                "ciudad" => 'Municipio de Yacuiba',
                "numero" => "72944463",
                "direccion" => '<p style="padding: 10px; font-weight: 100; font-size:14px;">Dirección: Calle Yatebute entre Avaroa 1 y Ballivi&aacute;n<br /> Tel&eacute;fono/Fax: 72944463 - (591-4) 46826538<br /> E-mail:yacuiba@grupoalcos.com</p>'
            ],
            [
                "lat" => -16.499817,
                "lng" => -68.121881,
                "departamento" => 'Plantas y fabricas',
                "ciudad" => 'Planta Miraflores',
                "numero" => "0",
                "direccion" => '<p style="padding: 10px; font-weight: 100; font-size:14px;"> Dirección: Zona Miraflores entre Calles Hugo Estrada y Carrasco N° 30. <br> Departamento de La Paz.</p>'
            ], [
                "lat" => -16.4888607,
                "lng" => -68.2185983,
                "departamento" => 'Plantas y fabricas',
                "ciudad" => 'Planta El Alto',
                "numero" => "0",
                "direccion" => '<p style="padding: 10px; font-weight: 100; font-size:14px;"> Dirección: Zona Rio Seco Avenida Panamericana N°5000 Carretera Copacabana <br> Departamento de La Paz. </p>'
            ]
        ];
    }

}
