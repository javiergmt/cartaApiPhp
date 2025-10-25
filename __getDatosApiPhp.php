<?php
function Get_Rubros() {

   $params = array(           
        "sucursal"=>-1,
        "favoritos"=>1,
        "delivery"=>0
    );
    $DATA = ejecutarCurl($params, "rubros","rubros");
    return $DATA['data'];
}

function Get_SubRubros($idrub) {

   $params = array(           
        "idRubro" => $idrub
       
    );
    $DATA = ejecutarCurl($params, "rubros","subRubros");
    return $DATA['data'];
}

Function Get_Platos($idrub, $idsubr) {

   $params = array(           
        "coper" => "R",
        "ccadena" => "",
        "nrubro" => $idrub,
        "nsubrubro" => $idsubr,
        "sucursal" => -1
    );

    $DATA = ejecutarCurl($params, "platos","platos");
    return $DATA['data'];
}

Function Get_PlatosTamanios($idPlat) {

   $params = array(           
        "idplato" => $idPlat,
        "idSector" => 0
    );

    $DATA = ejecutarCurl($params, "platos","platosTamanios");
    return $DATA['data'];
}

Function Get_PlatoPrecio($idPlat, $idTam) {

   $params = array(           
       "idplato" => $idPlat,
       "idtam" => $idTam,
       "idsector" => 0,
       "hora" => "12:00"
    );

    $DATA = ejecutarCurl($params, "platos","platosPrecio");
    return $DATA['data'];
}

Function Get_Logo() {

   $params = array();

    $DATA = ejecutarCurl($params, "general","empresa");
    return $DATA['data'];
}

function ejecutarCurl(array $params, string $service, string $method)
{
        $url = 'localhost:8080/rsoftlite/ApiRsoft/';
        $curl = curl_init();
        $fields = array(
            'service' => $service,
            'method' => $method,
            'params' => $params              
        );
    
        //$access_token = getToken();
        $json_string = json_encode($fields);
        curl_setopt($curl, CURLOPT_URL, $url);     
        curl_setopt($curl, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'
        ]);
        curl_setopt($curl, CURLOPT_POST, TRUE);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $json_string);  
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true );
        $R = curl_exec($curl);
        if(curl_errno($curl))
        {
            //echo 'Error Curl : ' . curl_error($curl);
            throw new Exception("Error al enviar el mensaje con CURL". " - " . curl_error($curl));
        }
        curl_close($curl);
        if (!$DATA = @json_decode($R, TRUE)) {
            throw new Exception("Imposible obtener datos de respuesta");
        }
        return $DATA;
    }

?>