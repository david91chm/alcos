<?php
namespace backend\models;

use Yii;

class ValidaCart{
    private $soapCli;
    private $codVen;
    private $ruta;
    private $errors;
    function __construct(){
        $this->soapCli = new \backend\models\SoapCli();
    }
    public function cantidadStock($prod_shortCode, $codVen, $cant) {
        $fn='Get_ProductStock';
        //$soapcli = new \backend\models\SoapCli();
        
        $resultado = $this->soapCli->__soapCall($fn, ['parameters'=>['cven'=>$codVen, 'cart'=>$prod_shortCode]]);
        $function=$fn."Result";
        //$datos=$resultado->Get_ProductsResult->any;
        $total=$resultado->$function;
        if ($cant<=$total) {
            return true;
        }
        else{
            return 'Cantidad insuficiente';
        }
    }
    public function moraPago($codCli, $ruta, $dvis){
        
        //$client = new SoapClient('http://200.87.97.230/alcos/MO310.asmx?WSDL', ['trace' => 1]);
        //print '<pre>';
        $resultado = $this->soapCli->__soapCall('Get_Credits', ['parameters'=>['ruta'=>$ruta, 'dvis'=>$dvis]]);
        
        $function="Get_CreditsResult";
        //$datos=$resultado->Get_ProductsResult->any;
        $datos=$resultado->$function->any;
        $xml = simplexml_load_string($datos);
        $credit=null;
        $listData=(array)$xml->NewDataSet;
        foreach ($listData["Get_Credits"] as $key=>$val){
            if($val->ClientCode==$codCli){
                if(is_object($credit)){
                    if($val->ExpirationDate<$credit->ExpirationDate)
                        $credit=$val;
                }
                else
                    $credit=$val;
            }
        }
        //print_r($credit);
        if(is_object($credit)){
            $date=Date("Y-m-d\TH:i:sT");
            //echo date("Y-m-d", strtotime($credit->ExpirationDate));
            //print " * ".$date;
            if($date<=$credit->ExpirationDate)
                return true;
            else
                return "Lo sentimos su cuenta esta en mora";
        }
        else
            return true;
    }
    public function lineaCredito($credito, $total){
        $creditDisponible=$credito->lcmlcmapr-$credito->lcmlcmutb;
        if($total<=$creditDisponible){
            $hoy=date("Y-m-d");
            if($hoy>$credito->lcmlcfven)
                return "Su linea de credito ha expirado";
            return true;
        }
        else{
            return "Crédito insuficiente para realizar la compra";
        }
    }
    public function validateCart($user, $cartList, $pd_id, $cant, $precio=null){
        $consulta=$this->getInfoClient($user);
        
        $cartlist=$cartList;
        $pd = \backend\models\Producto::findOne($pd_id);
        $stock=$this->cantidadStock($pd->short_code, $consulta->gbrescres, $cant);
        if($stock!==true)
            return $stock;
        else
            $cartlist[$pd_id]=$cant;
        
        $validCartList=$this->validateCartList($user, $cartList);
        if($validCartList!==true){
            return $validCartList;
        }
        return true;
    }
    
    public function validateCartList($user, $cartList, $pricetlist=null){
        $pd = new \backend\models\Producto;
        $consulta=$this->getInfoClient($user);
            
        $total = 0;
        //print_r($cartList);
        foreach ($cartList as $pid=>$cant){
            if($pricetlist)
                $precio=$pricetlist[$pid];
            else
                $precio = $pd->getPrecio($pid, $user->tipo_user);
            $subTotal=$precio*$cant;
            $total+=$subTotal;
        }
        $credito=$this->lineaCredito($consulta, $total);
        //print $credito;
        if($credito!==true){
            return $credito;
            //break;
        }
        
        $deuda=$this->moraPago($consulta->gbarucage, $consulta->gbarucrut, $consulta->gbarudvis);
        //print $deuda;
        if($deuda!==true){
            return $deuda;
            //break;
        }
        return true;
    }
    
    
    
    public function getInfoClient($user){
        $url="http://200.87.107.243/odbc/index.php?";
        $token=$user->encrypt();
        
        $consulta=file_get_contents($url."action=consultacliente&key=".$user->auth_key."&token=".$token);
        $consulta=json_decode($consulta);
        return $consulta;
    }
}

