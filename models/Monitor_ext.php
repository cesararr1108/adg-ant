<?php
include('funciones.php');
 
session_start();
  $_POST['op'];
      $Oficina=$_POST['Oficina'];
  $Tipo_protocolo='SIP';
switch($_POST['op']){
  case 'Monitor_extensiones':{
    switch($_POST['Oficina']){
      case '1100':{AsteriskConectMon('asteriskcdrdb');
           $grp_televentas='600';
           $grp_transferencistas='611';
           $grp_cartera='604';
           $vcontact='src';
           $username = "callcenter";
           $password = "ed90b5057950b28f1a6e352334c82c0d";
            $host = "181.57.206.109";
          }break;
    case '1200':{AsteriskConectCar('asteriskcdrdb');
           $grp_televentas='600';
           $grp_transferencistas='611';
           $grp_cartera='604';
           $vcontact='src';
           $username = "callcenter";
           $password = "0b8e16e0848afdc8a1a78818a1c0f58d";
            $host = "181.49.71.242";
          }break;
    case '2100':{AsteriskConectMed('asteriskcdrdb');
           $grp_televentas='600';
           $grp_transferencistas='608';
           $grp_cartera='604';
           $vcontact='src';
           $username = "contactcenter";
           $password = "0e35b008cb689785ec3d987799492c78";
            $host = "192.168.1.25";
          }break;
    case '2200': 
        {AsteriskConectBog('asteriskcdrdb');
            $grp_televentas='600';
            $grp_transferencistas='603'; 
            $grp_cartera='604'; 
            $vcontact='src';
            $username = "contactcenter";
            $password = "b3c072c3364ccd484dbaa7ca8c5c4699";
             $host = "181.57.205.85";
        }break;
    case '2300':
      {AsteriskConectCali('asteriskcdrdb');
          $grp_televentas='600';
          $grp_transferencistas='603'; 
          $grp_cartera='604'; 
          $vcontact='src';
          $username = "contactcenter";
          $password = "ad103365a22d016a2340cdb3cb62e7c9";
           $host = "181.57.128.213";
      }break;
    case '2400':
        {AsteriskConectBar('asteriskcdrdb');
            $grp_televentas='601';
            $grp_transferencistas='603'; 
            $grp_cartera='605'; 
            $vcontact='src';
            $username = "callcenter";
            $password = "ed90b5057950b28f1a6e352334c82c0d";
            $host = "181.57.206.109";
            $Tipo_protocolo='IAX2';
        }break;
    }
    $tipo_ext_mon=$_POST['tipo_ext'];
    if($tipo_ext_mon=='transferencistas'){
      $filtro=$grp_transferencistas;
    }
    else
    if($tipo_ext_mon=='televentas'){
      $filtro=$grp_televentas;
    }
    else
    if($tipo_ext_mon=='cartera')
    {
      $filtro=$grp_cartera;
    }
    $sql = "select  
    replace(grplist,'-',',') as  grupo
    from asterisk.ringgroups where grpnum=".$filtro;
$query = mysql_query($sql);  
while ($row = mysql_fetch_array($query)){
   $extensions = $row["grupo"];
  $extensions_array = explode(",", $extensions);
}
  $statuses = array();
  $hora_actual = date('Y-m-d H:i:s');
  
  foreach ($extensions_array as $extension) {
      
      $sql="select name from asterisk.users where extension = $extension";
      $query = mysql_query($sql);
      
      if(!$query) {
          continue;
      }
      
      $ext_name = "";
      while ($row = mysql_fetch_array($query)){
          $ext_name = $row["name"];
      }

      $url = "http://$host:8088/ari/endpoints/$Tipo_protocolo/$extension?variable=CALLERID(num)";
      
      // Inicializa cURL y establece las opciones
      $curl = curl_init();
      curl_setopt($curl, CURLOPT_URL, $url);
      curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($curl, CURLOPT_HTTPHEADER, array(
          "Authorization: Basic " . base64_encode("$username:$password")
      ));
      
      // Ejecuta la solicitud y obtiene la respuesta
      $response = curl_exec($curl);
      $curl_error = curl_error($curl);
      $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
      curl_close($curl);
      
      // Decodifica la respuesta JSON y obtiene el estado de la extensión
      $data = json_decode($response, true);
      
      if (!empty($data["state"])) {
      $status = $data["state"];
      
      // Agrega el estado de la extensión al array de estados
      $statuses[$extension]['state'] = $status;
      $statuses[$extension]['ext_name'] = $ext_name;
      
      //Consulta de estado de usuario
      conectar();
      $sql = "select
      tu.LOGIN ,
      tu.NOMBRES ,
      teu.ESTADO ,
      teu.ICONO ,
      teu.COLOR ,
      tea.FECHA_CREACION
     from
      multiroma.dbo.T_USUARIOS tu
     inner join multiroma.dbo.T_ESTADO_ACTUAL tea on
      tea.ID_USUARIO = tu.ID
     inner join multiroma.dbo.T_ESTADOS_USUARIOS teu on
      teu.ID_ESTADO = tea.ID_ESTADO
     where
      tu.EXT = '".$extension."' AND tu.OFICINA_VENTAS='".$_POST['Oficina']."'
      order by 
      tu.EXT  ";
      $q = mssql_query($sql);
      
      if (mssql_num_rows($q) > 0) {
        while($row = mssql_fetch_array($q)){
          $fecha_actual = new DateTime($row['FECHA_CREACION']); // Objeto DateTime con la fecha actual
          $fecha_formateada = $fecha_actual->format("Y-m-d H:i:s");
        $statuses[$extension]['estado_usuario'] = array(
          'LOGIN' => (utf8_encode($row['LOGIN'])),
          'NOMBRES' => (['NOMBRES']),
          'ESTADO' => $row['ESTADO'],
          'ICONO' => $row['ICONO'],
          'COLOR' => $row['COLOR'],
          'FECHA_ACTUAL' => $fecha_formateada
      );
      }
    }
    
    else
    {
      $statuses[$extension]['estado_usuario'] = array(
        'LOGIN' => 'USUARIO SIN EXT EN SU CREACION',
        'NOMBRES' => '',
        'ESTADO' => 'USUARIO SIN EXT EN SU CREACION',
        'ICONO' => '',
        'COLOR' => '',
        'FECHA_CREACION' => ''
    ); 
    }//WHILE
       //////////////////////////////////////////////////////
      
      // Si hay canales activos, agrega la información del canal al array de estados
      if (!empty($data["channel_ids"])) {
          $channel_id = $data["channel_ids"][0];
          $channel_url = "http://$host:8088/ari/channels/$channel_id";
          // Inicializa cURL y establece las opciones
          $curl = curl_init();
          curl_setopt($curl, CURLOPT_URL, $channel_url);
          curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
          curl_setopt($curl, CURLOPT_HTTPHEADER, array(
              "Authorization: Basic " . base64_encode("$username:$password")
          ));
          // Ejecuta la solicitud y obtiene la respuesta
          $response = curl_exec($curl);
          // Log de respuesta ARI channel por oficina y extensión (deshabilitado temporalmente)
          // file_put_contents(__DIR__ . '/monitor_log.log', date('Y-m-d H:i:s') . " Oficina:".$_POST['Oficina']." Ext:".$extension." ChannelResponse:".$response."\n", FILE_APPEND);
          curl_close($curl);
          // Decodifica la respuesta JSON y obtiene la información del canal
          $channel_data = json_decode($response, true);
      
          //Calculo de minutos en linea
          $creation_time = new DateTime($channel_data['creationtime']);
          $diff = $creation_time->diff(new DateTime($hora_actual));
          $minutos = $diff->format('%i:%s');
          // Agrega la información del canal al array de estados       
          $statuses[$extension]['channel'] = array(
              'id' => $channel_data['id'],
              'name' => $channel_data['name'],
              'state' => $channel_data['state'],
              'connected_number' => isset($channel_data['connected']['number']) ? $channel_data['connected']['number'] : '',
              'creation_time' => $channel_data['creationtime'],    
              'hora_actual' => $hora_actual,
              'minutos' => $minutos,
              'last_call_time' => 'En llamada'
          );
      } else {
        $ultima_llamada='';
          // Si no hay canales activos, agrega la información del canal en blanco al array de estados
          $sql = "SELECT DATE_ADD(calldate, INTERVAL duration SECOND) AS calldate FROM cdr WHERE cnum = '$extension' and  calldate > CURDATE()+ '00:00:00'  ORDER BY calldate DESC LIMIT 1";
          $query = mysql_query($sql);
          while ($row = mysql_fetch_array($query)){
           $ultima_llamada = $row["calldate"];
           
           }
          $statuses[$extension]['channel'] = array(
              'id' => '',
              'name' => '',
              'state' => '',
              'connected_number' => '',
              'creation_time' => '',
              'hora_actual' => '',
              'minutos' => 0,
              'last_call_time' =>   $ultima_llamada // Agrega la fecha y hora de la última llamada realizada

          );
      }
  }
  }
  
  // Envia los estados de las extensiones y la información del canal activo, si existe, en formato JSON
  header('Content-Type: application/json');
  echo json_encode($statuses); 
}break;
}
?>