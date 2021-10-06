<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "alcos_promocion".
 *
 * @property string $id
 * @property string $titulo
 * @property string $descripcion
 * @property int $estado
 * @property string $fIni
 * @property string $fFin
 * @property int $tipoCondicion
 * @property int $aplicativo
 * @property int $tipoValor
 * @property int $valorMin
 * @property int $valorMax
 * @property string $productosPromo
 * @property int $tipoPremio
 * @property int $ptjDnto
 * @property string $nombreProducto
 * @property string $banner
 * @property string $productoRegalo
 * @property int $cantidad
 * @property string $productoSeleccionados
 * @property int $orden
 * @property string $bannerpromo
 */
class Promocion extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public $imageFile, $unidadNegocio, $bannerimg, $bannermovilx;

    public static function tableName()
    {
        return 'alcos_promocion';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['titulo', 'descripcion', 'estado', 'fIni', 'fFin', 'tipoCondicion', 'aplicativo', 'mensaje'], 'required'],
            [['descripcion', 'productosPromo', 'productoSeleccionados', 'mensaje', 'bannerpromo', 'bannermovil'], 'string'],
            [['estado', 'tipoCondicion', 'aplicativo', 'tipoValor', 'valorMax', 'tipoPremio', 'ptjDnto', 'cantidad', 'orden'], 'integer'],
            ['valorMin', 'number', 'integerOnly' => false],
            [['fIni', 'fFin', 'productoRegalo', 'mensaje', 'bannermovil'], 'safe'],
            [['fIni', 'fFin'], 'datetime', 'format' => 'php:Y-m-d H:i:s'],
            ['fIni', 'compare', 'compareAttribute' => 'fFin', 'operator' => '<', 'enableClientValidation' => false],
            [['titulo'], 'string', 'max' => 70],
            [['nombreProducto', 'banner'], 'string', 'max' => 150],
            [['tipoValor'], 'validValor'],
            [['aplicativo'], 'validAplicar'],
            [['tipoCondicion'], 'validTipocondicion'],
            [['imageFile'], 'file', 'skipOnEmpty' => $this->tipoCondicion == 3 && $this->banner == "" ? false : true, 'extensions' => 'png, jpeg, jpg'],
            //[['bannerimg'], 'file', 'skipOnEmpty' => false, 'extensions' => 'png, jpeg, jpg'],
            [['bannerimg', 'bannermovil'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpeg, jpg'],
        ];
    }

    public function validTipocondicion($attr)
    {
        if ($this->$attr == 1 && $this->aplicativo != 4 && $this->ptjDnto == "") {
            $this->addError("ptjDnto", "Descuento no puede ser vacío");
        } else if ($this->$attr == 3) {
            if ($this->nombreProducto == "")
                $this->addError("nombreProducto", "Nombre de producto no puede ser vacío");
            if ($this->bannerpromo == "" && !$this->banner) {
                $this->addError("banner", "Imagen de producto no puede ser vacío");
            }
        } else if ($this->$attr == 4) {
            if ($this->cantidad == "")
                $this->addError("cantidad", "Cantidad no puede ser vacío");
            if ($this->productoRegalo == "") {
                $this->addError("productoRegalo", "Seleccione productos de promoción");
            }
        }
        if (!isset($_POST["unnegList"])) {
            $this->addError('unidadNegocio', 'Seleccione unidad de negocio');
        }
    }

    public function validValor($attr)
    {
        if ($this->tipoValor != "" && $this->valorMin == "") {
            $this->addError("valorMin", "Valor no puede ser vacío");
        }
        if ($this->tipoValor != 1) {
            //$this->valorMin = (int) $this->valorMin;
            $validator = new \yii\validators\NumberValidator();
            $validator->integerOnly = true;
            if (!$validator->validate($this->valorMin, $error)) {
                $this->addError("valorMin", "Cant. mínimo debe ser numero entero");
            }
            /*if(!is_integer($this->valorMin))
                $this->addError("valorMin", "Cant. mínimo debe ser numero entero");*/
        }
        /*else{
            $this->tipoValor = (int) $this->tipoValor;
            if(!is_integer($this->tipoValor))
                $this->addError("valorMin", "Cant. mínimo debe ser numero entero");
        }*/
    }

    public function validAplicar($attr)
    {
        if ($this->aplicativo == 1 && $this->tipoValor == "")
            $this->addError("tipoValor", "Tipo valor no puede ser vacío");
        if ($this->aplicativo == 4) {
            if (!$this->productosPromo) {
                $this->addError("productosPromo", "Debe seleccionar productos ");
            }
            if (!isset($_POST["ItemDscto"]))
                $this->addError("productosPromo", "Debe especificar condiciones de descuento");
        }
    }

    public function findpdf()
    {
        $sql = 'SELECT * FROM alcos_promocion ORDER BY orden ASC';
        return $this->findBySql($sql)->all();
    }

    public function findpdfid($id)
    {
        $sql = 'SELECT * FROM alcos_promocion WHERE id = ' . $id;
        return self::findBySql($sql)->all();
    }

    public function upload($listInUN)
    {
        if ($this->imageFile) {
            //return false;
            //$fileName = $this->imageFile->baseName;
            //$this->archivo = uniqid() ."_".$fileName . '.' . $this->imageFile->extension;
            $this->banner = date("Ymd_His") . '.' . $this->imageFile->extension;
            
        }
        else{
            //print ":".$this->tipoCondicion." Si"; //exit();
            if($this->tipoCondicion==3 && !$this->banner){
                $this->addError("imageFile", "Imagen banner no puede ser nulo"); exit();
            }
        }
        if ($this->bannermovilx) {
            $this->bannermovil = 'bnx_' . date("Ymd_His") . '.' . $this->bannermovilx->extension;
        }
        if ($this->bannerimg) {
            //return false;
            //$fileName = $this->imageFile->baseName;
            //$this->archivo = uniqid() ."_".$fileName . '.' . $this->imageFile->extension;
            $this->bannerpromo = 'bn_' . date("Ymd_His") . '.' . $this->bannerimg->extension;
        } else {
            $this->addError('bannerimg', 'Banner no puede ser nulo');
            //print_r($this->getErrors());
        }

        if ($this->save()) {
            if (isset($_POST["unnegList"])) {
                $sql = "INSERT INTO alcos_promo_unidadneg(promocion_id, unidad_negocio_id) VALUES (:prm_id, :idun)";
                $ins = Yii::$app->db->createCommand($sql);
                $unnegList = $_POST["unnegList"];
                foreach ($unnegList as $idun) {
                    $id = $this->id;
                    if (in_array($idun, $listInUN)) {
                        //unset($listInUN[$idun]);
                        $listInUN = array_diff($listInUN, [$idun]);
                    } else {
                        $ins->bindParam(":prm_id", $id);
                        $ins->bindParam(":idun", $idun);
                        $ins->execute();
                    }
                }
                //print_r($listInUN); exit();
                if (count($listInUN) > 0) {
                    $listId = implode(", ", $listInUN);
                    $sql = "DELETE FROM alcos_promo_unidadneg WHERE promocion_id = :idu AND unidad_negocio_id IN (" . $listId . ")";
                    Yii::$app->db->createCommand($sql, [":idu" => $this->id])->execute();
                }
            }

            if (isset($_POST["ItemDscto"])) {
                $idprm = $this->id;
                $sql1 = "UPDATE alcos_promdescuentos SET min=:min, dscto=:dscto WHERE id = :id";
                $l1 = Yii::$app->db->createCommand($sql1);
                //$productosList = $_POST ['productosList'];
                $ItemDscto = $_POST ['ItemDscto'];
                $sql = "INSERT INTO alcos_promdescuentos(promocion_id, min, dscto) VALUES (:promocion_id, :min, :dscto)";
                $ins = Yii::$app->db->createCommand($sql);
                /*print '<pre>';
                print_r($ItemDscto); exit();*/
                $listIn = [];
                foreach ($ItemDscto as $v) {
                    if (isset($v["id"])) {
                        $l1->bindValue(":id", $v["id"]);
                        $l1->bindValue(":min", $v["min"]);
                        $l1->bindValue(":dscto", $v["desc"]);
                        $l1->execute();
                        $listIn[] = $v["id"];
                    } else {
                        $ins->bindParam(":promocion_id", $idprm);
                        $ins->bindParam(":min", $v["min"]);
                        //$ins->bindParam(":max", $v["max"]);
                        $ins->bindParam(":dscto", $v["desc"]);
                        $ins->execute();
                        $listIn[] = Yii::$app->db->lastInsertID;
                    }
                }
                //print_r($listIn); exit();
                if (count($listIn) > 0) {
                    $listId = implode(", ", $listIn);
                    $sql = "DELETE FROM alcos_promdescuentos WHERE promocion_id = :idprm AND id NOT IN (" . $listId . ")";
                    Yii::$app->db->createCommand($sql, [":idprm" => $this->id])->execute();
                }
            }

            /*if(isset($_POST["unnegList"])){
                $sql = "INSERT INTO alcos_pertenece_unegocio(usuario_id, unidad_negocio_id) VALUES (:idu, :idun)";
                $ins = Yii::$app->db->createCommand($sql);
                $unnegList = $_POST["unnegList"];
                foreach ($unnegList as $idun) {
                    $idu = $this->id;
                    $ins->bindParam(":idu", $idu);
                    $ins->bindParam(":idun", $idun);
                    $ins->execute();
                }
            }*/
            if ($this->imageFile) {
                $this->imageFile->saveAs('upload/promo/' . $this->banner);
            }
            if ($this->bannerimg) {
                $this->bannerimg->saveAs('upload/promo/' . $this->bannerpromo);
            }
            if ($this->bannermovilx) {
                $this->bannermovilx->saveAs('upload/promo/' . $this->bannermovil);
            }
            return true;
        } else {
            //print_r($this->getErrors()); exit();
            return false;
        }
        //print_r($this->getErrors());
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'titulo' => 'Titulo',
            'descripcion' => 'Descripcion',
            'estado' => 'Estado',
            'fIni' => 'Fecha Inicio',
            'fFin' => 'Fecha Final',
            'tipoCondicion' => 'Premio',
            'aplicativo' => 'Aplicar condicion a',
            'tipoValor' => 'Valor de condición',
            'valorMin' => 'Val. Mínimo',
            'valorMax' => 'Val. Máximo',
            'productosPromo' => 'Productos en Promoción',
            'tipoPremio' => 'Tipo Premio',
            'ptjDnto' => 'Descuento (%)',
            'nombreProducto' => 'Nombre Producto',
            'banner' => 'Banner',
            'productoRegalo' => 'Producto Regalo',
            'cantidad' => 'Cantidad',
            'productoSeleccionados' => 'Producto Seleccionados',
            'orden' => 'Orden',
            'imageFile' => 'Imagen Presentación',
            'mensaje' => 'Mensaje de la Promoción',
            'bannerimg' => 'Banner de promo',
            'bannerpromo' => 'Banner de promo',
            'bannermovilx' => 'Banner movil',
        ];
    }

    public function getTipoCondicion($pos = null)
    {
        $list = [1 => 'Descuentos', /*2=>'Por valor y volumen',*/
            3 => 'Regalo', 4 => 'Productos'];
        if ($pos && isset($list[$pos]))
            return $list[$pos];
        return $list;
    }

    public function getAplicar($pos = null)
    {
        $list = [1 => 'Compra total acumulado en un periodo(Cliente)', 2 => 'Compra total del carrito', 3 => 'Número de compra especifico en el periodo', 4 => 'A productos especificos'];
        if ($pos && isset($list[$pos]))
            return $list[$pos];
        return $list;
    }

    public function getTipoValor($pos = null)
    {
        $list = [1 => 'Monto ($)', 2 => 'Cantidad(Uni.)', 3 => 'Nro de veces/Distintos Items'];
        if ($pos && isset($list[$pos]))
            return $list[$pos];
        return $list;
    }

    public function getActivePromos($idu = null)
    {
        //print "++++"; exit();
        if (Yii::$app->user->isGuest)
            return [];
        $idu = Yii::$app->user->identity->id;
        $sql = "select pun.usuario_id uid, pun.unidad_negocio_id unid, pru.unidad_negocio_id, pru.promocion_id, prm.* from alcos_pertenece_unegocio pun inner join alcos_promo_unidadneg pru on pun.unidad_negocio_id=pru.unidad_negocio_id inner join alcos_promocion prm on pru.promocion_id = prm.id where pun.usuario_id = :idu and CONCAT(curdate(),' ', CURRENT_TIME()) BETWEEN fIni AND fFin AND estado=1 ORDER BY prm.tipoCondicion ASC";
        //$sql="SELECT * FROM alcos_promocion WHERE CONCAT(curdate(),' ', CURRENT_TIME()) BETWEEN fIni AND fFin AND estado=1 LIMIT 6";
        $data = Yii::$app->db->createCommand($sql, [':idu' => $idu])->queryAll();
        /*print_r($data);
        print $idu."--"; exit();*/
        return $data;
    }


    public function validatePromoMovil($cart)
    {
        $ncart = $cart;
        foreach ($cart as $key => $c) {
            if (isset($c["dsc"])) {
                unset($c["dsc"]);
            }
            $ncart[$key] = $c;
        }
        $listPromo = $this->getActivePromos();
        $response = [];
        $promoAp = [];
        $tt = array_column($cart, "subtotal");
        $totalDesc = array_sum($tt);
        $coment = '';
        foreach ($listPromo as $key => $promo) {
            $validPromo = $this->getValidPromo($promo, $cart);
            if ($validPromo) {
                $response = [
                    'id' => $promo["id"],
                    'type' => $promo["tipoCondicion"],
                    'text' => $this->getTipoCondicion($promo["tipoCondicion"])
                ];
                if ($promo["tipoCondicion"] == 1 && $promo["aplicativo"] == 4) {
                    $sql = "SELECT id, min, dscto FROM alcos_promdescuentos WHERE promocion_id=:idpm AND min<=:cant ORDER BY min DESC LIMIT 1";
                    $ds = Yii::$app->db->createCommand($sql);
                    $list = json_decode($promo["productosPromo"], true);
                    if (!is_array($list))
                        $list = [];
                    $prmact = [];
                    $promoIn = false;
                    foreach ($ncart as $key => $c) {
                        $ds->bindParam(":idpm", $promo["id"]);
                        $ds->bindParam(":cant", $c["q"]);
                        $ds1 = $ds->queryOne();
                        $nds = 0;
                        if ($ds1 && in_array($key, $list)) {
                            $nds = $ds1["dscto"];
                            $prmact[] = ["dscto" => $nds];
                            $promoIn = true;
                        }
                        if (isset($c["dsc"]))
                            $dsp = $c["dsc"] - ($c["dsc"] * ($nds / 100));
                        else
                            $dsp = $c["subtotal"] - ($c["subtotal"] * ($nds / 100));
                        $c["dsc"] = $dsp;
                        $ncart[$key] = $c;
                    }
                    $totalDesc = $totalDesc - ($totalDesc * (0));
                    if ($promoIn) {
                        $response['content'] = $prmact;
                        $response['message'] = $promo["mensaje"];
                        $promoAp[] = $response;
                    }
                }
                if ($promo["tipoCondicion"] == 1 && $promo["aplicativo"] != 4) {
                    $totalDesc = $totalDesc - ($totalDesc * ($promo["ptjDnto"] / 100));
                    $response['content'] = $promo["ptjDnto"];
                    $response['message'] = $promo["mensaje"];
                    foreach ($ncart as $key => $c) {
                        if (isset($c["dsc"]))
                            $dsp = $c["dsc"] - ($c["dsc"] * ($promo["ptjDnto"] / 100));
                        else
                            $dsp = $c["subtotal"] - ($c["subtotal"] * ($promo["ptjDnto"] / 100));
                        $c["dsc"] = $dsp;
                        $ncart[$key] = $c;
                    }
                    $promoAp[] = $response;
                } else if ($promo["tipoCondicion"] == 3) {
                    $response['message'] = $promo["mensaje"];
                    $regalo = [
                        'name' => $promo["nombreProducto"],
                        'banner' => Yii::$app->urlManagerBackend->BaseUrl . "/upload/promo/" . $promo["banner"],
                        'code' => 4588,
                    ];
                    $response['content'] = $regalo;
                    $promoAp[] = $response;
                } else if ($promo["tipoCondicion"] == 4) {
                    $response['message'] = $promo["mensaje"];
                    $listReg = json_decode($promo["productoRegalo"], true);
                    $products = \backend\models\Producto::find()->andWhere(['in', 'id', $listReg])->all();
                    $listProducts = $products;//\yii\helpers\ArrayHelper::map($products, 'id', 'nombre');
                    $regalo = [
                        'listProductos' => $listProducts,
                        'cant' => $promo['cantidad']
                    ];
                    $response['content'] = $regalo;
                    $promoAp[] = $response;
                }
            }
            $cart = $ncart;
        }
        return ['cart' => $ncart, 'promo' => $promoAp];
    }


    public function validatePromo($cart)
    {
        $ncart = $cart;
        foreach ($cart as $key => $c) {
            if (isset($c["dsc"])) {
                unset($c["dsc"]);
            }
            $ncart[$key] = $c;
        }
        $listPromo = $this->getActivePromos();
        /*print '<pre>';
        print_r($ncart);
        print '</pre>';*/
        $response = [];
        $promoAp = [];
        /*if(count($cart)<=1)
            return [];*/
        $tt = array_column($cart, "subtotal");
        $totalDesc = array_sum($tt);
        $coment = '';
        //$listPromo = $this->getActivePromos();
        //print_r(count($listPromo)); print "++++"; exit();
        foreach ($listPromo as $key => $promo) {
            $validPromo = $this->getValidPromo($promo, $cart);
            if ($validPromo) {
                //print $key." ".$promo["mensaje"]." <br/>";
                $response = [
                    'id' => $promo["id"],
                    'type' => $promo["tipoCondicion"],
                    'text' => $this->getTipoCondicion($promo["tipoCondicion"])
                ];
                if ($promo["tipoCondicion"] == 1 && $promo["aplicativo"] == 4) {
                    $sql = "SELECT id, min, dscto FROM alcos_promdescuentos WHERE promocion_id=:idpm AND min<=:cant ORDER BY min DESC LIMIT 1";
                    //print $key." ".$promo["mensaje"]." programar aqui los promos por productos";
                    $ds = Yii::$app->db->createCommand($sql);
                    $list = json_decode($promo["productosPromo"], true);
                    if (!is_array($list))
                        $list = [];
                    $prmact = [];
                    /*print '<pre>';
                    print_r($promo); exit();*/
                    $promoIn = false;
                    foreach ($ncart as $key => $c) {
                        $ds->bindParam(":idpm", $promo["id"]);
                        $ds->bindParam(":cant", $c["q"]);
                        $ds1 = $ds->queryOne();
                        $nds = 0;
                        /*print '<pre>+++'.$promo["id"]." ".$c["q"];
    						print_r($c);
    						print "---";
                        print_r($ds1);
    						print_r($list); exit();*/
                        if ($ds1 && in_array($c["idp"], $list)) {
                            $nds = $ds1["dscto"];
                            $prmact[] = ["dscto" => $nds];
                            $promoIn = true;
                        }
                        if (isset($c["dsc"]))
                            $dsp = $c["dsc"] - ($c["dsc"] * ($nds / 100));
                        else
                            $dsp = $c["subtotal"] - ($c["subtotal"] * ($nds / 100));
                        $c["dsc"] = $dsp;
                        //print $nds." *******************";
                        $ncart[$key] = $c;
                    }
                    $totalDesc = $totalDesc - ($totalDesc * (0));
                    if ($promoIn) {
                        $response['content'] = $prmact;
                        $response['message'] = $promo["mensaje"];
                        $promoAp[] = $response;
                    }
                }
                if ($promo["tipoCondicion"] == 1 && $promo["aplicativo"] != 4) {
                    //$coment = $promo["mensaje"];
                    $totalDesc = $totalDesc - ($totalDesc * ($promo["ptjDnto"] / 100));
                    $response['content'] = $promo["ptjDnto"];
                    $response['message'] = $promo["mensaje"];

                    foreach ($ncart as $key => $c) {
                        if (isset($c["dsc"]))
                            $dsp = $c["dsc"] - ($c["dsc"] * ($promo["ptjDnto"] / 100));
                        else
                            $dsp = $c["subtotal"] - ($c["subtotal"] * ($promo["ptjDnto"] / 100));
                        $c["dsc"] = $dsp;
                        $ncart[$key] = $c;
                    }
                    $promoAp[] = $response;
                    //print $promo["id"]." ".$promo["ptjDnto"]." <br/>";
                } else if ($promo["tipoCondicion"] == 3) {
                    $response['message'] = $promo["mensaje"];
                    $regalo = [
                        'name' => $promo["nombreProducto"],
                        'banner' => Yii::$app->urlManagerBackend->BaseUrl . "/upload/promo/" . $promo["banner"],
                        'code' => 4588,
                    ];
                    $response['content'] = $regalo;
                    $promoAp[] = $response;
                } else if ($promo["tipoCondicion"] == 4) {
                    $response['message'] = $promo["mensaje"];
                    $listReg = json_decode($promo["productoRegalo"], true);
                    $products = \backend\models\Producto::find()->andWhere(['in', 'id', $listReg])->all();
                    $listProducts = \yii\helpers\ArrayHelper::map($products, 'id', 'nombre');
                    $regalo = [
                        'listProductos' => $listProducts,
                        'cant' => $promo['cantidad']
                    ];
                    $response['content'] = $regalo;
                    $promoAp[] = $response;
                }
                //$response['message'] = $coment;
            }
            $cart = $ncart;
            //print $v["titulo"];
            //$promoAp[]=$response;
        }
        /*print "<pre>";
        print_r($promoAp);
        print "</pre>";
        exit();*/
        return ['cart' => $ncart, 'promo' => $promoAp];
        //return $response;
    }

    public function getValidPromo($promo, $cart, $clientId = null)
    {
        $isValid = false;
        if (!$clientId)
            $clientId = Yii::$app->user->identity->id;
        //$promoAp = null;
        $desc = 0;
        $q = array_column($cart, "q");
        $qTotal = array_sum($q);
        $tt = array_column($cart, "subtotal");
        $total = array_sum($tt);
        $cantItems = count($cart);

        $descTotal = $total;
        $firstKey = array_key_first($cart);
        if (isset($cart[$firstKey]["dsc"])) {
            $descTotal = array_sum(array_column($cart, "dsc"));
        }

        $countItems = count($cart);
        if ($promo["aplicativo"] == 1) {
            //print "Opcion 1";
            //$list = json_decode($promo["productosPromo"], true);
            $sql = "SELECT p.usuario_id, SUM((c.cantidad*c.precio)) AS valAcum, SUM(cantidad) AS canTotal, COUNT(*) nroItems, COUNT(DISTINCT p.id) AS nroVeces FROM alcos_carro c INNER JOIN alcos_pedido p ON c.pedido_id = p.id WHERE p.usuario_id=:clientId AND p.fecha_pedido BETWEEN :fini AND :ffin";
            $totalAcumPer = Yii::$app->db->createCommand($sql, [':clientId' => $clientId, ':fini' => $promo["fIni"], ':ffin' => $promo["fFin"]])->queryOne();

            $ttotal = $total + $totalAcumPer["valAcum"];
            $qtyTotal = $qTotal + $totalAcumPer["canTotal"];
            $nroVeces = $totalAcumPer["nroVeces"] + 1;
            //print_r($ttotal);
            if ($promo["tipoValor"] == 1 && $ttotal >= $promo["valorMin"]) {
                //$desc = $promo["ptjDnto"];
                $isValid = true;
            } elseif ($promo["tipoValor"] == 2 && $qtyTotal >= $promo["valorMin"]) {
                //$desc = $promo["ptjDnto"];
                $isValid = true;
            } elseif ($promo["tipoValor"] == 3 && $nroVeces == $promo["valorMin"]) {
                //$desc = $promo["ptjDnto"];
                $isValid = true;
            }
            //$promoAp = $promo;
            //print $total.", ".$desc.", ".($total*($desc/100))."; ";
        }
        if ($promo["aplicativo"] == 2) {
            $list = json_decode($promo["productosPromo"], true);
            if ($promo["tipoValor"] == 1 && $descTotal >= $promo["valorMin"]) {
                /*print $promo["tipoValor"].'==1 && '.$descTotal.'>='.$promo["valorMin"]."\n<br/>";
                print '<pre>';
                print_r($cart);
                print '</pre>';*/
                //$desc = $promo["ptjDnto"];
                //print $total." >= ".$promo["valorMin"]."----------------->";
                $isValid = true;
            } elseif ($promo["tipoValor"] == 2 && $qTotal >= $promo["valorMin"]) {
                //$desc = $promo["ptjDnto"];
                $isValid = true;
            } elseif ($promo["tipoValor"] == 3 && $countItems >= $promo["valorMin"]) {
                //$desc = $promo["ptjDnto"];
                $isValid = true;
            }
            //$promoAp = $promo;
            //print $total.", ".$desc.", ".($total*($desc/100))."; ";
        }
        if ($promo["aplicativo"] == 3) {
            $list = json_decode($promo["productosPromo"], true);
            $sql = "SELECT COUNT(*) AS compraNro FROM alcos_pedido p WHERE p.fecha_pedido BETWEEN :fini AND :ffin";
            $compraNro = Yii::$app->db->createCommand($sql, [':fini' => $promo["fIni"], ':ffin' => $promo["fFin"]])->queryScalar();
            $compraNro = $compraNro + 1;
            if ($promo["valorMin"] == $compraNro) {
                $desc = $promo["ptjDnto"];
                $isValid = true;
            }
        }
        if ($promo["aplicativo"] == 4) {
            //print "";
            $isValid = true;
        }

        return $isValid;
    }
}
