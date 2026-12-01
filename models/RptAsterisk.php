<?php
include('funciones.php');
session_start();
    $oficina=$_POST['oficina'];
     if($oficina== '1100'){               
                  $inroma='3203509868,3103157002,3203509854,3103157014';

				 }
     else    
     if($oficina  == '1200'){               
                  $inroma='3203509868,3103157002,3203509854,3103157014';
				 }
     else
     if($oficina == '2100'){               
                  $inroma='3203509887,3205309887,3203509849,3103157001,3103157038';

				 }
     else
     if($oficina == '2200'){               
		   {
                  $inroma='3203509887,3205309887,3203509849,3103157001,3103157038';
		   }
     }
     else
     if($oficina == '2300')             
		   {
                  $inroma='3203504039,3103157604,3103157620,3103157674,3229638983,3144172855,3132035672,3133018491,3229640249';
		   }   
       else
     if($oficina  == '2400'){               
                  $inroma='3203509868,3103157002,3203509854,3103157014';
				 }
     
     
         
         
         
         
switch($_POST['op']){
  case 'pantalla_tiempo_aire':{
    switch($_POST['oficina']){
      case '1100':{AsteriskConectMon('asteriskcdrdb');
           $grp_televentas='600';
           $grp_transferencistas='611';
           $grp_cartera='604';
           $vcontact='src';
          }break;
    case '1200':{AsteriskConectCar('asteriskcdrdb');
           $grp_televentas='600';
           $grp_transferencistas='611';
           $grp_cartera='604';
           $vcontact='src';
          }break;
    case '2100':{AsteriskConectMed('asteriskcdrdb');
           $grp_televentas='601';
           $grp_transferencistas='608';
           $grp_cartera='604';
           $vcontact='src';
          }break;
    case '2200': 
        {AsteriskConectBog('asteriskcdrdb');
            $grp_televentas='600';
            $grp_transferencistas='603'; 
            $grp_cartera='604'; 
            $vcontact='src';
        }break;
    case '2300':
      {AsteriskConectCali('asteriskcdrdb');
          $grp_televentas='600';
          $grp_transferencistas='603'; 
          $grp_cartera='604'; 
          $vcontact='src';
      }break;
    case '2400':
        {AsteriskConectBar('asteriskcdrdb');
            $grp_televentas='601';
            $grp_transferencistas='603'; 
            $grp_cartera='605'; 
            $vcontact='src';
        }break;
    }  
          
       $sql = "select  
         replace(grplist,'-',',') as  grupo
         from asterisk.ringgroups where grpnum=".$grp_televentas;
     $query = mysql_query($sql);
       while ($row = mysql_fetch_array($query)){
          $grupo = $row["grupo"] ;
        
       }
                
    
                  $sql = "SELECT  CONCAT(ad.description, ' ', c.cnum)  as clid, round(SUM(duration+18)/60)  AS tiempo_aire, COUNT(dst) AS llamadas,(
 SELECT 
    COUNT( DISTINCT dst) AS s
 FROM
     asteriskcdrdb.cdr d WHERE 
                d.calldate > CURDATE()+ '00:00:00'   
                       AND d.cnum=c.cnum AND d.duration > 20
 )
  AS numeros_marcados,(
 SELECT 
    COUNT( DISTINCT dst) AS s
 FROM
     asteriskcdrdb.cdr d WHERE 
                d.calldate > CURDATE()+ '00:00:00'   
                       AND d.cnum=c.cnum
 )
  AS numeros_marcados_total,
    ELT(WEEKDAY(CURDATE()) + 1, 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado', 'Domingo') AS dia,
  
    (
    SELECT
    ifnull(round(SUM(f.duration)/60),0)
    FROM asteriskcdrdb.cdr f WHERE f.calldate > CURDATE()+ '00:00:00' and  f.src > 9999 and  f.src   not IN ($inroma) AND SUBSTR(dstchannel,5,3) = (c.cnum) and f.disposition = 'ANSWERED'  ) AS tiempo_recibidas ,
    (
    SELECT
    ifnull(COUNT( DISTINCT g.src) ,0) 
    FROM asteriskcdrdb.cdr g WHERE g.calldate > CURDATE()+ '00:00:00' and  g.src > 9999 and g.src   not IN ( $inroma) AND SUBSTR(dstchannel,5,3) IN(c.cnum) and g.disposition = 'ANSWERED'  ) AS  total_recibidas
    FROM asteriskcdrdb.cdr c 
    INNER JOIN asterisk.devices ad ON (ad.id=c.cnum) 
                WHERE 
                c.calldate > CURDATE()+ '00:00:00'   
                       AND c.cnum IN ($grupo)
                       AND duration > 12
                       GROUP BY c.cnum 
                       ORDER BY round(SUM(duration+18)/60) desc
                       ";
    echo json_encode(GenerarArrayMYSQL($sql));
    mysql_close();
   }break;

   case 'periodico_tiempo_aire':{
    switch($_POST['oficina']){
      case '1100':{AsteriskConectMon('asteriskcdrdb');
           $grp_televentas='600';
           $grp_transferencistas='611';
           $grp_cartera='604';
           $vcontact='src';
          }break;
    case '1200':{AsteriskConectCar('asteriskcdrdb');
           $grp_televentas='600';
           $grp_transferencistas='611';
           $grp_cartera='604';
           $vcontact='src';
          }break;
    case '2100':{AsteriskConectMed('asteriskcdrdb');
           $grp_televentas='601';
           $grp_transferencistas='608';
           $grp_cartera='604';
           $vcontact='src';
          }break;
          case '2200': 
              {AsteriskConectBog('asteriskcdrdb');
                 $grp_televentas='600';
                 $grp_transferencistas='603'; 
                 $grp_cartera='604'; 
                 $vcontact='src';
              }break;
              case '2300':
                  {AsteriskConectCali('asteriskcdrdb');
                     $grp_televentas='600';
                     $grp_transferencistas='603'; 
                     $grp_cartera='604'; 
                     $vcontact='src';
                  }break;
                  case '2400':
                      {AsteriskConectBar('asteriskcdrdb');
                         $grp_televentas='601';
                         $grp_transferencistas='603'; 
                         $grp_cartera='605'; 
                         $vcontact='src';
                      }break;
    }  
          
       $sql = "select  
         replace(grplist,'-',',') as  grupo
         from asterisk.ringgroups where grpnum=".$grp_televentas;
     $query = mysql_query($sql);
       while ($row = mysql_fetch_array($query)){
          $grupo = $row["grupo"] ;
        
       }
       $fechai=$_POST['fhIni']." ";
       $fechaf=$_POST['fhFin']." ";
                
    
                     $sql = "SELECT  CONCAT(ad.description, ' ', c.cnum)  as clid, round(SUM(duration)/60)  AS tiempo_aire, 
                     TIMESTAMPDIFF(DAY, '".$fechai."', '".$fechaf."')+1 AS dias,
                     COUNT(dst) AS llamadas,(
 SELECT 
    COUNT( DISTINCT dst) AS s
 FROM
     asteriskcdrdb.cdr d WHERE 
                d.calldate between '".$fechai. " 00:00:00' and  '". $fechaf." 23:00:00'   
                       AND d.cnum=c.cnum AND d.duration > 20
 )
  AS numeros_marcados,(
 SELECT 
    COUNT( DISTINCT dst) AS s
 FROM
     asteriskcdrdb.cdr d WHERE 
                d.calldate between  '".$fechai. " 00:00:00' and  '". $fechaf." 23:00:00'   
                       AND d.cnum=c.cnum
 )
  AS numeros_marcados_total,
    ELT(WEEKDAY(CURDATE()) + 1, 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado', 'Domingo') AS dia,
  
    (
    SELECT
    ifnull(round(SUM(f.duration)/60),0)
    FROM asteriskcdrdb.cdr f WHERE f.calldate between  '".$fechai. " 00:00:00' and  '". $fechaf." 23:00:00'     and  f.src > 9999 and  f.src   not IN ($inroma) AND SUBSTR(dstchannel,5,3) = (c.cnum) and f.disposition = 'ANSWERED'  ) AS tiempo_recibidas ,
    (
    SELECT
    ifnull(COUNT( DISTINCT g.src) ,0) 
    FROM asteriskcdrdb.cdr g WHERE g.calldate between  '".$fechai. " 00:00:00' and  '". $fechaf." 23:00:00'    and  g.src > 9999 and g.src   not IN ( $inroma) AND SUBSTR(dstchannel,5,3) IN(c.cnum) and g.disposition = 'ANSWERED'  ) AS  total_recibidas
    FROM asteriskcdrdb.cdr c 
    INNER JOIN asterisk.devices ad ON (ad.id=c.cnum) 
                WHERE 
                c.calldate between  '".$fechai. " 00:00:00' and  '". $fechaf." 23:00:00'   
                       AND c.cnum IN ($grupo)
                       AND duration > 12
                       GROUP BY c.cnum 
                       ORDER BY round(SUM(duration+18)/60) desc
                       ";
    echo json_encode(GenerarArrayMYSQL($sql));
    mysql_close();
   }break;
		
		
   case 'pantalla_tiempo_aire2':{
    switch($_POST['oficina']){
   case '1100':{AsteriskConectMon('asteriskcdrdb');
        $grp_televentas='600';
        $grp_transferencistas='611';
        $vcontact='src';
       }break;
 case '1200':{AsteriskConectCar('asteriskcdrdb');
        $grp_televentas='600';
        $grp_transferencistas='611';
        $vcontact='src';
       }break;
 case '2100':{AsteriskConectMed('asteriskcdrdb');
        $grp_televentas='601';
        $grp_transferencistas='608';
        $vcontact='src';
       }break;
       case '2200':
           {AsteriskConectBog('asteriskcdrdb');
              $grp_televentas='600';
              $grp_transferencistas='603';  
              $vcontact='src';
           }break;
           case '2300':
            {AsteriskConectCali('asteriskcdrdb');
              $grp_televentas='600';
                  $grp_transferencistas='603';  
                  $vcontact='src';
               }break;
               case '2400':
                {AsteriskConectBar('asteriskcdrdb');
                  $grp_televentas='601';
                      $grp_transferencistas='603';  
                      $vcontact='src';
                   }break;
 }  
       
  $sql = "select  
      replace(grplist,'-',',') as  grupo
      from asterisk.ringgroups where grpnum=".$grp_transferencistas;
  $query = mysql_query($sql);
    while ($row = mysql_fetch_array($query)){
       $grupo = $row["grupo"] ;
     
    }
             
 
      $sql = "SELECT  CONCAT(ad.description, ' ', c.cnum)  as clid, round(SUM(duration+18)/60)  AS tiempo_aire, COUNT(dst) AS llamadas,(
SELECT 
 COUNT( DISTINCT dst) AS s
FROM
  asteriskcdrdb.cdr d WHERE 
             d.calldate > CURDATE()+ '00:00:00'   
                    AND d.cnum=c.cnum AND d.duration > 20
)
AS numeros_marcados,(
SELECT 
 COUNT( DISTINCT dst) AS s
FROM
  asteriskcdrdb.cdr d WHERE 
             d.calldate > CURDATE()+ '00:00:00'   
                    AND d.cnum=c.cnum
)
AS numeros_marcados_total,
 ELT(WEEKDAY(CURDATE()) + 1, 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado', 'Domingo') AS dia,

 (
 SELECT
 ifnull(round(SUM(f.duration)/60),0)
 FROM asteriskcdrdb.cdr f WHERE f.calldate > CURDATE()+ '00:00:00' and  f.src > 9999 and  f.src   not IN ($inroma) AND SUBSTR(dstchannel,5,3) = (c.cnum) and f.disposition = 'ANSWERED'  ) AS tiempo_recibidas ,
 (
 SELECT
 ifnull(COUNT( DISTINCT g.src) ,0) 
 FROM asteriskcdrdb.cdr g WHERE g.calldate > CURDATE()+ '00:00:00' and  g.src > 9999 and g.src   not IN ($inroma) AND SUBSTR(dstchannel,5,3) IN(c.cnum) and g.disposition = 'ANSWERED'  ) AS  total_recibidas
 FROM asteriskcdrdb.cdr c 
 INNER JOIN asterisk.devices ad ON (ad.id=c.cnum) 
             WHERE 
             c.calldate > CURDATE()+ '00:00:00'   
                    AND c.cnum IN ($grupo)
                    AND duration > 12
                    GROUP BY c.cnum 
                    ORDER BY round(SUM(duration+18)/60) desc
                    ";
  
  //echo $sql;
 echo json_encode(GenerarArrayMYSQL($sql));
 mysql_close();
}break;

case 'periodico_tiempo_aire2':{
  switch($_POST['oficina']){
 case '1100':{AsteriskConectMon('asteriskcdrdb');
      $grp_televentas='600';
      $grp_transferencistas='611';
      $vcontact='src';
     }break;
case '1200':{AsteriskConectCar('asteriskcdrdb');
      $grp_televentas='600';
      $grp_transferencistas='611';
      $vcontact='src';
     }break;
case '2100':{AsteriskConectMed('asteriskcdrdb');
      $grp_televentas='601';
      $grp_transferencistas='608';
      $vcontact='src';
     }break;
     case '2200':
         {AsteriskConectBog('asteriskcdrdb');
            $grp_televentas='600';
            $grp_transferencistas='603';  
            $vcontact='src';
         }break;
         case '2300':
          {AsteriskConectCali('asteriskcdrdb');
            $grp_televentas='600';
                $grp_transferencistas='603';  
                $vcontact='src';
             }break;
             case '2400':
              {AsteriskConectBar('asteriskcdrdb');
                $grp_televentas='601';
                    $grp_transferencistas='603';  
                    $vcontact='src';
                 }break;
}  
$fechai=$_POST['fhIni']." ";
$fechaf=$_POST['fhFin']." ";

$sql = "select  
    replace(grplist,'-',',') as  grupo
    from asterisk.ringgroups where grpnum=".$grp_transferencistas;
$query = mysql_query($sql);
  while ($row = mysql_fetch_array($query)){
     $grupo = $row["grupo"] ;
   
  }
           

    $sql = "SELECT  CONCAT(ad.description, ' ', c.cnum)  as clid, round(SUM(duration+18)/60)  AS tiempo_aire, 
                         TIMESTAMPDIFF(DAY, '".$fechai."', '".$fechaf."')+1 AS dias,
COUNT(dst) AS llamadas,(
SELECT 
COUNT( DISTINCT dst) AS s
FROM
asteriskcdrdb.cdr d WHERE 
           d.calldate between '".$fechai. " 00:00:00' and  '". $fechaf." 23:00:00'     
                  AND d.cnum=c.cnum AND d.duration > 20
)
AS numeros_marcados,(
SELECT 
COUNT( DISTINCT dst) AS s
FROM
asteriskcdrdb.cdr d WHERE 
           d.calldate between '".$fechai. " 00:00:00' and  '". $fechaf." 23:00:00'    
                  AND d.cnum=c.cnum
)
AS numeros_marcados_total,
ELT(WEEKDAY(CURDATE()) + 1, 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado', 'Domingo') AS dia,

(
SELECT
ifnull(round(SUM(f.duration)/60),0)
FROM asteriskcdrdb.cdr f WHERE f.calldate between '".$fechai. " 00:00:00' and  '". $fechaf." 23:00:00' and  f.src > 9999 and  f.src   not IN ($inroma) AND SUBSTR(dstchannel,5,3) = (c.cnum) and f.disposition = 'ANSWERED'  ) AS tiempo_recibidas ,
(
SELECT
ifnull(COUNT( DISTINCT g.src) ,0) 
FROM asteriskcdrdb.cdr g WHERE g.calldate between '".$fechai. " 00:00:00' and  '". $fechaf." 23:00:00' and  g.src > 9999 and g.src   not IN ($inroma) AND SUBSTR(dstchannel,5,3) IN(c.cnum) and g.disposition = 'ANSWERED'  ) AS  total_recibidas
FROM asteriskcdrdb.cdr c 
INNER JOIN asterisk.devices ad ON (ad.id=c.cnum) 
           WHERE 
           c.calldate between '".$fechai. " 00:00:00' and  '". $fechaf." 23:00:00' 
                  AND c.cnum IN ($grupo)
                  AND duration > 12
                  GROUP BY c.cnum 
                  ORDER BY round(SUM(duration+18)/60) desc
                  ";
echo json_encode(GenerarArrayMYSQL($sql));
mysql_close();
}break;
		
case 'pantalla_tiempo_aire3':{
  switch($_POST['oficina']){
 case '1100':{AsteriskConectMon('asteriskcdrdb');
      $grp_televentas='600';
      $grp_transferencistas='';
      $grp_cartera='604';
      $vcontact='src';
     }break;
case '1200':{AsteriskConectCar('asteriskcdrdb');
      $grp_televentas='600';
      $grp_transferencistas='611';
      $grp_cartera='604';
      $vcontact='src';
     }break;
case '2100':{AsteriskConectMed('asteriskcdrdb');
      $grp_televentas='601';
      $grp_transferencistas='608';
      $grp_cartera='604';
      $vcontact='src';
     }break;
     case '2200':
         {AsteriskConectBog('asteriskcdrdb');
            $grp_televentas='600';
            $grp_transferencistas='603'; 
            $grp_cartera='604'; 
            $vcontact='src';
         }break;
         case '2300':
          {AsteriskConectCali('asteriskcdrdb');
            $grp_televentas='600';
                $grp_transferencistas='603'; 
                $grp_cartera='604'; 
                $vcontact='src';
             }break;
             case '2400':
              {AsteriskConectBar('asteriskcdrdb');
                $grp_televentas='601';
                    $grp_transferencistas='603'; 
                    $grp_cartera='605'; 
                    $vcontact='src';
                 }break;
}  
     
$sql = "select  
    replace(grplist,'-',',') as  grupo
    from asterisk.ringgroups where grpnum=".$grp_cartera;
$query = mysql_query($sql);
  while ($row = mysql_fetch_array($query)){
     $grupo = $row["grupo"] ;
   
  }
           

    $sql = "SELECT  CONCAT(ad.description, ' ', c.cnum)  as clid, round(SUM(duration+18)/60)  AS tiempo_aire, COUNT(dst) AS llamadas,(
SELECT 
COUNT( DISTINCT dst) AS s
FROM
asteriskcdrdb.cdr d WHERE 
           d.calldate > CURDATE()+ '00:00:00'   
                  AND d.cnum=c.cnum AND d.duration > 20
)
AS numeros_marcados,(
SELECT 
COUNT( DISTINCT dst) AS s
FROM
asteriskcdrdb.cdr d WHERE 
           d.calldate > CURDATE()+ '00:00:00'   
                  AND d.cnum=c.cnum
)
AS numeros_marcados_total,
ELT(WEEKDAY(CURDATE()) + 1, 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado', 'Domingo') AS dia,

(
SELECT
ifnull(round(SUM(f.duration)/60),0)
FROM asteriskcdrdb.cdr f WHERE f.calldate > CURDATE()+ '00:00:00' and  f.src > 9999 and  f.src   not IN ($inroma) AND SUBSTR(dstchannel,5,3) = (c.cnum) and f.disposition = 'ANSWERED'  ) AS tiempo_recibidas ,
(
SELECT
ifnull(COUNT( DISTINCT g.src) ,0) 
FROM asteriskcdrdb.cdr g WHERE g.calldate > CURDATE()+ '00:00:00' and  g.src > 9999 and g.src   not IN ($inroma) AND SUBSTR(dstchannel,5,3) IN(c.cnum) and g.disposition = 'ANSWERED'  ) AS  total_recibidas
FROM asteriskcdrdb.cdr c 
INNER JOIN asterisk.devices ad ON (ad.id=c.cnum) 
           WHERE 
           c.calldate > CURDATE()+ '00:00:00'   
                  AND c.cnum IN ($grupo)
                  AND duration > 12
                  GROUP BY c.cnum 
                  ORDER BY round(SUM(duration+18)/60) desc
                  ";
                  
echo json_encode(GenerarArrayMYSQL($sql));
mysql_close();
}break;


case 'periodico_tiempo_aire3':{
  switch($_POST['oficina']){
 case '1100':{AsteriskConectMon('asteriskcdrdb');
      $grp_televentas='600';
      $grp_transferencistas='';
      $grp_cartera='604';
      $vcontact='src';
     }break;
case '1200':{AsteriskConectCar('asteriskcdrdb');
      $grp_televentas='600';
      $grp_transferencistas='611';
      $grp_cartera='604';
      $vcontact='src';
     }break;
case '2100':{AsteriskConectMed('asteriskcdrdb');
      $grp_televentas='601';
      $grp_transferencistas='608';
      $grp_cartera='604';
      $vcontact='src';
     }break;
     case '2200':
         {AsteriskConectBog('asteriskcdrdb');
            $grp_televentas='600';
            $grp_transferencistas='603'; 
            $grp_cartera='604'; 
            $vcontact='src';
         }break;
         case '2300':
          {AsteriskConectCali('asteriskcdrdb');
            $grp_televentas='600';
                $grp_transferencistas='603'; 
                $grp_cartera='604'; 
                $vcontact='src';
             }break;
             case '2400':
              {AsteriskConectBar('asteriskcdrdb');
                $grp_televentas='601';
                    $grp_transferencistas='603'; 
                    $grp_cartera='605'; 
                    $vcontact='src';
                 }break;
}  
     
$fechai=$_POST['fhIni']." ";
$fechaf=$_POST['fhFin']." ";
$sql = "select  
    replace(grplist,'-',',') as  grupo
    from asterisk.ringgroups where grpnum=".$grp_cartera;
$query = mysql_query($sql);
  while ($row = mysql_fetch_array($query)){
     $grupo = $row["grupo"] ;
   
  }
           

    $sql = "SELECT  CONCAT(ad.description, ' ', c.cnum)  as clid, round(SUM(duration+18)/60)  AS tiempo_aire,
                         TIMESTAMPDIFF(DAY, '".$fechai."', '".$fechaf."')+1 AS dias,
 COUNT(dst) AS llamadas,(
SELECT 
COUNT( DISTINCT dst) AS s
FROM
asteriskcdrdb.cdr d WHERE 
           d.calldate between '".$fechai. " 00:00:00' and  '". $fechaf." 23:00:00'    
                  AND d.cnum=c.cnum AND d.duration > 20
)
AS numeros_marcados,(
SELECT 
COUNT( DISTINCT dst) AS s
FROM
asteriskcdrdb.cdr d WHERE 
           d.calldate between '".$fechai. " 00:00:00' and  '". $fechaf." 23:00:00' 
                  AND d.cnum=c.cnum
)
AS numeros_marcados_total,
ELT(WEEKDAY(CURDATE()) + 1, 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado', 'Domingo') AS dia,

(
SELECT
ifnull(round(SUM(f.duration)/60),0)
FROM asteriskcdrdb.cdr f WHERE f.calldate between '".$fechai. " 00:00:00' and  '". $fechaf." 23:00:00' and  f.src > 9999 and  f.src   not IN ($inroma) AND SUBSTR(dstchannel,5,3) = (c.cnum) and f.disposition = 'ANSWERED'  ) AS tiempo_recibidas ,
(
SELECT
ifnull(COUNT( DISTINCT g.src) ,0) 
FROM asteriskcdrdb.cdr g WHERE g.calldate between '".$fechai. " 00:00:00' and  '". $fechaf." 23:00:00' and  g.src > 9999 and g.src   not IN ($inroma) AND SUBSTR(dstchannel,5,3) IN(c.cnum) and g.disposition = 'ANSWERED'  ) AS  total_recibidas
FROM asteriskcdrdb.cdr c 
INNER JOIN asterisk.devices ad ON (ad.id=c.cnum) 
           WHERE 
           c.calldate between '".$fechai. " 00:00:00' and  '". $fechaf." 23:00:00'  
                  AND c.cnum IN ($grupo)
                  AND duration > 12
                  GROUP BY c.cnum 
                  ORDER BY round(SUM(duration+18)/60) desc
                  ";
echo json_encode(GenerarArrayMYSQL($sql));
mysql_close();
}break;

		
  case 'listar_ext':{
    $filtro="";
   switch($_POST['ofi']){
     case '1100':{AsteriskConectMon('asterisk');}break;
	 case '1200':{AsteriskConectCar('asterisk');}break;
	 case '2100':{AsteriskConectMed('asterisk');}break;
	 case '2200':{AsteriskConectBog('asterisk');}break;
	 case '2300':{AsteriskConectCali('asterisk');}break;
	 case '2400':{AsteriskConectBar('asterisk');
    $filtro=" where substr(extension,1,1)= 5 ";}break;
   }
   
   $sql = "select extension as ext,upper(name) as nombre from users ".$filtro." order by name";
    echo json_encode(GenerarArrayMYSQL($sql));
   mysql_close();
  }break;
   case 'fecha_llamada':{
    $filtro="";
	switch($_POST['ofi']){
  case '1100':{AsteriskConectMon('asteriskcdrdb');}break;
	case '1200':{AsteriskConectCar('asteriskcdrdb');}break;
	case '2100':{AsteriskConectMed('asteriskcdrdb');}break;
	case '2200':{AsteriskConectBog('asteriskcdrdb');}break;
	case '2300':{AsteriskConectCali('asteriskcdrdb');}break;	 
  case '2400':{AsteriskConectMon('asteriskcdrdb');
    $filtro=" and substr(cnum,1,1)= 5  ";}break;

   }
	   if($_POST['ofi']==2200)
	   {
		    $sql="
			select 
			calldate as fecha_inicial,
			date_add(calldate,interval duration second) as fecha_final,
			concat(concat(asip.description,' '),cnum) as description,
			cnum as src/*extension*/, 
			dst/*destino*/, 
			channel/*canal de llamada*/, 
			lastapp/**/, 
			duration as duracion_seg, 
			ceil(duration/60) as duracion_min, 
			case (disposition)  
				when 'ANSWERED' then 'CONTESTADA'
				when 'FAILED' then 'FALLIDA'
				when 'NO ANSWER' then 'NO CONTESTADO'
				when 'BUSY' then 'OCUPADO'
			end disposition, 
			uniqueid 
			from cdr 
			 INNER JOIN asterisk.devices asip ON (asip.id=cnum) 
			where
			  cast(calldate as date)>='".$_POST['fh1']."' and 
			  cast(calldate as date)<='".$_POST['fh2']."' and duration>20   and
			  dst!='s' and 
			  disposition <> 'FAILED' 
			  
			  /*and
				  dst!='s' and 
				  dst>9999 and
				  and 
				  disposition <> 'FAILED' 
			  */";
	   }
	   else
	   {
    $sql="select 
			calldate as fecha_inicial,
			date_add(calldate,interval duration second) as fecha_final,
			concat(asip.description,cnum) as description,  
			src, 
			dst, 
			channel, 
			lastapp, 
			duration as duracion_seg, 
			ceil(duration/60) as duracion_min, 
			case (disposition)
				when 'ANSWERED' then 'CONTESTADA'
				when 'FAILED' then 'FALLIDA'
				when 'NO ANSWER' then 'NO CONTESTADO'
				when 'BUSY' then 'OCUPADO'
			end disposition, 
			uniqueid 
			from cdr 
						 INNER JOIN asterisk.devices asip ON (asip.id=cnum) 
			where
			  cast(calldate as date)>='".$_POST['fh1']."' and 
			  cast(calldate as date)<='".$_POST['fh2']."' and duration>20  and
			  dst!='s' and 
			  disposition <> 'FAILED' ";
	   }
     if($_POST['ext']!='TODAS'){
      $sql.=" and  (cnum = '".$_POST['ext']."' or dst='".$_POST['ext']."')";
    }if($_POST['ext']=='TODAS' && $_POST['ofi']==2400){
     // $sql.=" and  src='3222737108' ";
    }
	$sql.=$filtro."order by
			  calldate asc";
		     $sql;
       echo json_encode(GenerarArrayMYSQL($sql));
   }break;
  case 'ring_groups':{//Grupos de timbrado
     switch($_POST['ofi']){
       case '1100':{AsteriskConectMon('asterisk');}break;
	   case '1200':{AsteriskConectCar('asterisk');}break;
	   case '2100':{AsteriskConectMed('asterisk');}break;
	   case '2200':{AsteriskConectBog('asterisk');}break;
     case '2300':{AsteriskConectCali('asteriskcdrdb');}break;	 
     case '2400':{AsteriskConectBar('asteriskcdrdb');}break;

    }
     $sql="select 
			grpnum,
			grplist,
			upper(description) as description
			from ringgroups";
	echo json_encode(GenerarArrayMYSQL($sql));
    mysql_close();
  }break;
  case 'grupo_llamada':{
   switch($_POST['ofi']){
     case '1100':{AsteriskConectMon('asteriskcdrdb');}break;
	 case '1200':{AsteriskConectCar('asteriskcdrdb');}break;
	 case '2100':{AsteriskConectMed('asteriskcdrdb');}break;
	 case '2200':{AsteriskConectBog('asteriskcdrdb');}break;
	 case '2300':{AsteriskConectCali('asteriskcdrdb');}break;	 
   case '2400':{AsteriskConectBar('asteriskcdrdb');}break;

   }
   $sql_saliente="
        select src,
               televentas.nombre,
               sum(ceil(duration / 60)) as duracion_min,
               case (disposition)
                 when 'ANSWERED' then 'CONTESTADA'
                 when 'FAILED' then 'FALLIDA'
                 when 'NO ANSWER' then 'NO CONTESTADO'
                 when 'BUSY' then 'OCUPADO'
               end disposition
        from cdr
             INNER JOIN televentas on (televentas.ext = cdr.src)
        where televentas.tipo = 1 and
			  cast(calldate as date)>='".$_POST['fh1']."'and 
			  cast(calldate as date)<='".$_POST['fh2']."' and
              dst != 's' and
              dst > 9999 and
              duration > 12 and
              disposition <> 'FAILED'
        group by src,
                 case (disposition)
                   when 'ANSWERED' then 'CONTESTADA'
                   when 'FAILED' then 'FALLIDA'
                   when 'NO ANSWER' then 'NO CONTESTADO'
                   when 'BUSY' then 'OCUPADO'
                 end,
                 televentas.nombre
        order by src,
                 disposition";    
    $sql_entrante="
        SELECT dst,
               televentas.nombre,
               sum(ceil(duration / 60)) as duracion_min,
               case (disposition)
                 when 'ANSWERED' then 'CONTESTADA'
                 when 'FAILED' then 'FALLIDA'
                 when 'NO ANSWER' then 'NO CONTESTADO'
                 when 'BUSY' then 'OCUPADO'
               end disposition
        FROM cdr
             INNER JOIN televentas on (televentas.ext = cdr.dst)
        WHERE televentas.tipo = 1 and
			  cast(calldate as date)>='".$_POST['fh1']."'and 
			  cast(calldate as date)<='".$_POST['fh2']."' and
              src != 's' and
              src > 9999 and
              duration > 12 and
              disposition <> 'FAILED' and 
        GROUP BY dst,
                 CASE (disposition)
                   when 'ANSWERED' then 'CONTESTADA'
                   when 'FAILED' then 'FALLIDA'
                   when 'NO ANSWER' then 'NO CONTESTADO'
                   when 'BUSY' then 'OCUPADO'
                 END,
                 televentas.nombre
        order by dst,
                 disposition"; 
		   if($_POST['tipo']=='E'){
		     $sql=$sql_entrante;
		   }else if($_POST['tipo']=='S'){
		     $sql=$sql_saliente;
		   }else{
		     $sql=" and (src in(".trim($_POST['ext'],',').") or dst in(".trim($_POST['ext'],',')."))"; 
		   }
	$sql.=" order by
			  calldate asc";
		//echo $sql;
		echo json_encode(GenerarArrayMYSQL($sql));
  
  }break;
  case 'consumo_min':{
	switch($_POST['ofi']){
     case '1100':{AsteriskConectMon('asteriskcdrdb');}break;
	 case '1200':{AsteriskConectCar('asteriskcdrdb');}break;
	 case '2100':{AsteriskConectMed('asteriskcdrdb');}break;
	 case '2200':{AsteriskConectBog('asteriskcdrdb');}break;
	 case '2300':{AsteriskConectCali('asteriskcdrdb');}break;	 
   case '2400':{AsteriskConectBar('asteriskcdrdb');}break;

    }
    $sql = "select 
	          src,
			  clid,
			  sum(case when ( dst regexp '^903' or character_length(dst)=7 ) then ceil(duration/60) else 0 end) as fijo, 
			  sum(case when ( dst regexp '^300|301|302|304') then ceil(duration/60) else 0 end) as tigo, 
			  sum(case when ( dst regexp '^9303') then ceil(duration/60) else 0 end) as uff, 
			  sum(case when ( dst regexp '^9319') then ceil(duration/60) else 0 end) as virgin,  
			  sum(case when ( dst regexp '^9310|9311|9312|9313|9314|9320|9321') then ceil(duration/60) else 0 end) as claro, 
			  sum(case when ( dst regexp '^9315|9316|9317|9318') then ceil(duration/60) else 0 end) as movistar 
			from cdr
			where 
				src < 999 and 
				disposition='ANSWERED'  AND 
				cast(calldate as date)>='".$_POST['fh1']."'and 
				cast(calldate as date)<='".$_POST['fh2']."'
				 and dst>9999 and duration > 12
		    group by src";
	//echo $sql;
	echo json_encode(GenerarArrayMYSQL($sql));
  }break;
  case 'Tiempo_al_aire_total':{
	switch($_POST['ofi']){
     case '1100':{AsteriskConectMon('asteriskcdrdb');}break;
	 case '1200':{AsteriskConectCar('asteriskcdrdb');}break;
	 case '2100':{AsteriskConectMed('asteriskcdrdb');}break;
	 case '2200':{AsteriskConectBog('asteriskcdrdb');}break;
	 case '2300':{AsteriskConectCali('asteriskcdrdb');}break;	 
   case '2400':{AsteriskConectBar('asteriskcdrdb');}break;

    }
	  $gr=$_POST['grupos'];
     $sql = "CREATE TEMPORARY TABLE if not EXISTS total(
                   src VARCHAR(3),
                   nombre VARCHAR(100) NOT NULL,
                   duracion int not null
                )";
   $result = mysql_query($sql);


				  if($_POST['ofi']==1100){
					 if($gr==1){$grupos='600';} else  if($gr==2) {$grupos='611';}  else  if($gr==3) {$grupos='604';} else {$grupos='608,601';} 
				  }
				  if($_POST['ofi']==1200){
					 if($gr==1){$grupos='600';} else  if($gr==2) {$grupos='611';}  else  if($gr==3) {$grupos='604';} else {$grupos='608,601';} 
				  }
				   if($_POST['ofi']==2100){
					 if($gr==1){$grupos='601';} else  if($gr==2) {$grupos='608';}  else  if($gr==3) {$grupos='604';} else {$grupos='608,601';} 
 				  }
           if($_POST['ofi']==2200){
            if($gr==1){$grupos='600';} else  if($gr==2) {$grupos='603,601';} else  if($gr==3) {$grupos='604';} 
           }
           if($_POST['ofi']==2300){
            if($gr==1){$grupos='600';} else  if($gr==2) {$grupos='603,601';} else  if($gr==3) {$grupos='604';} 
           }
           if($_POST['ofi']==2400){ 
            if($gr==1){$grupos='601';} else  if($gr==2) {$grupos='603';} else  if($gr==3) {$grupos='605';} 
           }
	  
			$ext="";//grupo de extensiones
			  	  $g="select 
						grpnum,
						replace(grplist, '-', ',') AS extensiones,
						upper(description) as description
						from asterisk.ringgroups  where grpnum in(".$grupos.") ";
						//echo $g;
			$quer = mysql_query($g);
			$c=0;	
		 /*Entrada*/
		 /*Entrada*/
			while ($row = mysql_fetch_array($quer)){
				
				 
				  $ext = $row["extensiones"] ;//cambio el "-" por una "," para hacer el in del sql
			   $c++;			
			}
	  
               $sql = "   INSERT INTO  total (src,duracion)

               (        
             select cdr.cnum,
                    sum(duration+20) as duracion_min 
             from cdr
            where  
                  cast(cdr.calldate as date) >= '".$_POST['fh1']."' and
                  cast(cdr.calldate as date) <= '".$_POST['fh2']."' and
                   cdr.dst != 's' and
                   cdr.dst > 9999 and
                   cdr.duration > 12 and
                   cdr.disposition <> 'FAILED' and cdr.cnum in (".$ext.") 
             group by cdr.cnum , cdr.disposition
			 
                      )
               UNION
			   
            (
            select SUBSTR(cdr.dstchannel,5,3) as src,
                   sum(duration+18) as duracion_min 
            from cdr
            where  
                  cast(cdr.calldate as date) >= '".$_POST['fh1']."' and
                  cast(cdr.calldate as date) <= '".$_POST['fh2']."' and
                  cdr.src != 's' and
                  cdr.src > 9999  and
                  cdr.disposition ='ANSWERED'   and
                  cdr.src   not IN (3203509887,3205309887,3203509849,3103157001,3103157038) 
				  AND SUBSTR(cdr.dstchannel,5,3)  in (".$ext.")  
            group by SUBSTR(cdr.dstchannel,5,3)  )"; 
 
   $result = mysql_query($sql);

     $sql=" select src,ad.description as nombre	,sum(duracion) as dura from total 
	 LEFT JOIN asterisk.devices ad ON (ad.id=src)
	 group by src,description; ";
	//echo $sql;
	echo json_encode(GenerarArrayMYSQL($sql));
   }break;
  case 'Tiempo_al_aire_total_detalle':{
	switch($_POST['ofi']){
     case '1100':{AsteriskConectMon('asteriskcdrdb');}break;
	 case '1200':{AsteriskConectCar('asteriskcdrdb');}break;
	 case '2100':{AsteriskConectMed('asteriskcdrdb');}break;
	 case '2200':{AsteriskConectBog('asteriskcdrdb');}break;
	 case '2300':{AsteriskConectCali('asteriskcdrdb');}break;	 
   case '2400':{AsteriskConectBar('asteriskcdrdb');}break;

    }
	  $gr=$_POST['grupos'];
	    if($_POST['ofi']==1100){
					 if($gr==1){$grupos='600';} else  if($gr==2) {$grupos='611';}  else  if($gr==3) {$grupos='604';} else {$grupos='608,601';} 
				  }
				  if($_POST['ofi']==1200){
					 if($gr==1){$grupos='600';} else  if($gr==2) {$grupos='611';}  else  if($gr==3) {$grupos='604';} else {$grupos='608,601';} 
				  }
				   if($_POST['ofi']==2100){
					 if($gr==1){$grupos='601';} else  if($gr==2) {$grupos='608';}  else  if($gr==3) {$grupos='604';} else {$grupos='608,601';} 
 				  }
           if($_POST['ofi']==2200){
            if($gr==1){$grupos='600';} else  if($gr==2) {$grupos='603,601';} else  if($gr==3) {$grupos='604';} 
           }
           if($_POST['ofi']==2300){
            if($gr==1){$grupos='600';} else  if($gr==2) {$grupos='603,601';} else  if($gr==3) {$grupos='604';} 
           }
           if($_POST['ofi']==2400){ 
            if($gr==1){$grupos='601';} else  if($gr==2) {$grupos='603';} else  if($gr==3) {$grupos='605';} 
           }
			$ext="";//grupo de extensiones
			  	 $g="select 
						grpnum,
						replace(grplist, '-', ',') AS extensiones,
						upper(description) as description
						from asterisk.ringgroups  where grpnum in(".$grupos.") ";
						//echo $g;
			$quer = mysql_query($g);
			$c=0;	
		 		
			while ($row = mysql_fetch_array($quer)){
				
				 
				  $ext = $row["extensiones"] ;//cambio el "-" por una "," para hacer el in del sql
			   $c++;
			   //echo $row["grplist"];
			
			}
	  
	  
     $sql = "CREATE TEMPORARY TABLE if not EXISTS total(
                   src VARCHAR(3),
                   nombre VARCHAR(100) NOT NULL,
                   duracion int not null,
                   estado VARCHAR(100) NOT NULL 
                   
                )";
   $result = mysql_query($sql);

               $sql = "   INSERT INTO  total (src,nombre,duracion,estado)
                (        
             select cnum,
                    asip.description,
                    sum(duration+20) as duracion_min ,
                    case (disposition)
                      when 'ANSWERED' then 'CONTESTADA'
                      when 'NO ANSWER' then 'NO CONTESTADO'
                      when 'BUSY' then 'OCUPADO'
                    end disposition
             from cdr
			 	 INNER JOIN asterisk.devices asip ON (asip.id=cnum) 
            where  
			 cnum in (".$ext.") and
                  cast(cdr.calldate as date) >= '".$_POST['fh1']."' and
                  cast(cdr.calldate as date) <= '".$_POST['fh2']."' and
                   cdr.dst != 's' and
                   cdr.dst > 9999 and
                   cdr.duration > 12 and
                   cdr.disposition <> 'FAILED'  
             group by cdr.cnum  , cdr.disposition
                      )
               UNION
			   
            (
            select SUBSTR(cdr.dstchannel,5,3) as src,
                   ad.description,
                   sum(duration+18) as duracion_min,
                    case (disposition)
                      when 'ANSWERED' then 'CONTESTADA'
                      when 'FAILED' then 'FALLIDA'
                      when 'NO ANSWER' then 'NO CONTESTADO'
                      when 'BUSY' then 'OCUPADO'
                    end disposition 
            from cdr
                 INNER JOIN asterisk.devices ad ON (ad.id=SUBSTR(cdr.dstchannel,5,3))
            where  
                  cast(cdr.calldate as date) >= '".$_POST['fh1']."' and
                  cast(cdr.calldate as date) <= '".$_POST['fh2']."' and
                  cdr.src != 's' and
                  cdr.src > 9999  and
                  cdr.disposition = 'ANSWERED'   and
          --        cdr.src   not IN (3203509887,3205309887,3203509849,3103157001,3103157038) AND
				   SUBSTR(cdr.dstchannel,5,3)  in (".$ext.") 

            group by SUBSTR(cdr.dstchannel,5,3) ,cdr.DISPOSITION)";
   $result = mysql_query($sql);

     $sql=" select src,nombre,sum(duracion) as dura,estado from total group by src,estado; ";
	//echo $sql;
	echo json_encode(GenerarArrayMYSQL($sql));
  }break;
  case 'Consolidado_tiempo_aire_':{
	switch($_POST['ofi']){
     case '1100':{AsteriskConectMon('asteriskcdrdb');}break;
	 case '1200':{AsteriskConectCar('asteriskcdrdb');}break;
	 case '2100':{AsteriskConectMed('asteriskcdrdb');}break;
	 case '2300':{AsteriskConectCali('asteriskcdrdb');}break;	 
   case '2400':{AsteriskConectBar('asteriskcdrdb');}break;

    }
     $sql = "(select src,
                    televentas.nombre,
                    sum(ceil(duration / 60)) as duracion_min,
                    case (disposition)
                      when 'ANSWERED' then 'CONTESTADA'
                      when 'FAILED' then 'FALLIDA'
                      when 'NO ANSWER' then 'NO CONTESTADO'
                      when 'BUSY' then 'OCUPADO'
                    end disposition
             from cdr
                  INNER JOIN televentas on (televentas.ext = cdr.src)
             where televentas.tipo = 1 and
                   cast(calldate as date) >= '".$_POST['fh1']."' and
                   cast(calldate as date) <= '".$_POST['fh2']."' and
                   dst != 's' and
                   dst > 9999 and
                   duration > 12 and
                   disposition <> 'FAILED'
             group by src,
                      case (disposition)
                        when 'ANSWERED' then 'CONTESTADA'
                        when 'FAILED' then 'FALLIDA'
                        when 'NO ANSWER' then 'NO CONTESTADO'
                        when 'BUSY' then 'OCUPADO'
                      end,
                      televentas.nombre)

               UNION

            (
            select dst as src,
                   televentas.nombre,
                   sum(ceil(duration / 60)) as duracion_min,
                   case (disposition)
                     when 'ANSWERED' then 'CONTESTADA'
                     when 'FAILED' then 'FALLIDA'
                     when 'NO ANSWER' then 'NO CONTESTADO'
                     when 'BUSY' then 'OCUPADO'
                   end disposition
            from cdr
                 INNER JOIN televentas on (televentas.ext = cdr.dst)
            where televentas.tipo = 1 and
                  cast(calldate as date) >= '".$_POST['fh1']."' and
                  cast(calldate as date) <= '".$_POST['fh2']."' and
                  src != 's' and
                  src > 9999 and
                  duration > 12 and
                  disposition <> 'FAILED'
            group by dst,
                     case (disposition)
                       when 'ANSWERED' then 'CONTESTADA'
                       when 'FAILED' then 'FALLIDA'
                       when 'NO ANSWER' then 'NO CONTESTADO'
                       when 'BUSY' then 'OCUPADO'
                     end,
                     televentas.nombre) ";
	//echo $sql;
	echo json_encode(GenerarArrayMYSQL($sql));
  }break;
    case 'Consolidado_entrantes':{
	switch($_POST['ofi']){
     case '1100':{AsteriskConectMon('asteriskcdrdb');}break;
	 case '1200':{AsteriskConectCar('asteriskcdrdb');}break;
	 case '2100':{AsteriskConectMed('asteriskcdrdb');}break;
	 case '2200':{AsteriskConectBog('asteriskcdrdb');}break;
	 case '2300':{AsteriskConectCali('asteriskcdrdb');}break;
   case '2400':{AsteriskConectBar('asteriskcdrdb');}break;

    }
       $sql = " select dst as src,
        televentas.nombre,
        sum(ceil(duration / 60)) as duracion_min,
        case (disposition)
          when 'ANSWERED' then 'CONTESTADA'
          when 'FAILED' then 'FALLIDA'
          when 'NO ANSWER' then 'NO CONTESTADO'
          when 'BUSY' then 'OCUPADO'
        end disposition
 from cdr
      INNER JOIN televentas on (televentas.ext = cdr.dst)
 where televentas.tipo = 1 and
       cast(calldate as date) >= '".$_POST['fh1']."' and
       cast(calldate as date) <= '".$_POST['fh2']."' and
       src != 's' and
       src > 9999 and
       duration > 12 and
       disposition <> 'FAILED'
 group by dst,
          case (disposition)
            when 'ANSWERED' then 'CONTESTADA'
            when 'FAILED' then 'FALLIDA'
            when 'NO ANSWER' then 'NO CONTESTADO'
            when 'BUSY' then 'OCUPADO'
          end,
          televentas.nombre
 order by dst,
          disposition ";
	//echo $sql;
	echo json_encode(GenerarArrayMYSQL($sql));
  }break;
    case 'Consolidado_entrantes':{
	switch($_POST['ofi']){
     case '1100':{AsteriskConectMon('asteriskcdrdb');}break;
	 case '1200':{AsteriskConectCar('asteriskcdrdb');}break;
	 case '2100':{AsteriskConectMed('asteriskcdrdb');}break;
	 case '2200':{AsteriskConectBog('asteriskcdrdb');}break;
	 case '2300':{AsteriskConectCali('asteriskcdrdb');}break;
   case '2400':{AsteriskConectBar('asteriskcdrdb');}break;

    }
       $sql = " select dst as src,
        televentas.nombre,
        sum(ceil(duration / 60)) as duracion_min,
        case (disposition)
          when 'ANSWERED' then 'CONTESTADA'
          when 'FAILED' then 'FALLIDA'
          when 'NO ANSWER' then 'NO CONTESTADO'
          when 'BUSY' then 'OCUPADO'
        end disposition
 from cdr
      INNER JOIN televentas on (televentas.ext = cdr.dst)
 where televentas.tipo = 1 and
       cast(calldate as date) >= '".$_POST['fh1']."' and
       cast(calldate as date) <= '".$_POST['fh2']."' and
       src != 's' and
       src > 9999 and 
       disposition <> 'FAILED'
 group by dst,
          case (disposition)
            when 'ANSWERED' then 'CONTESTADA'
            when 'FAILED' then 'FALLIDA'
            when 'NO ANSWER' then 'NO CONTESTADO'
            when 'BUSY' then 'OCUPADO'
          end,
          televentas.nombre
 order by dst,
 
          disposition ";
	//echo $sql;
	echo json_encode(GenerarArrayMYSQL($sql));
  }break;
    case 'Consolidado_entrantes':{
	switch($_POST['ofi']){
     case '1100':{AsteriskConectMon('asteriskcdrdb');}break;
	 case '1200':{AsteriskConectCar('asteriskcdrdb');}break;
	 case '2100':{AsteriskConectMed('asteriskcdrdb');}break;
	 case '2200':{AsteriskConectBog('asteriskcdrdb');}break;
	 case '2300':{AsteriskConectCali('asteriskcdrdb');}break;	 
   case '2400':{AsteriskConectBar('asteriskcdrdb');}break;

    }
       $sql = " select src,
        televentas.nombre,
        sum(ceil(duration / 60)) as duracion_min,
        case (disposition)
          when 'ANSWERED' then 'CONTESTADA'
          when 'FAILED' then 'FALLIDA'
          when 'NO ANSWER' then 'NO CONTESTADO'
          when 'BUSY' then 'OCUPADO'
        end disposition
 from cdr
      INNER JOIN televentas on (televentas.ext = cdr.src)
 where televentas.tipo = 1 and
       cast(calldate as date) >=  '".$_POST['fh1']."'  and
       cast(calldate as date) <=  '".$_POST['fh2']."'  and
       dst != 's' and
       dst > 9999 and
       duration > 12 and
       disposition <> 'FAILED'
 group by src,
          case (disposition)
            when 'ANSWERED' then 'CONTESTADA'
            when 'FAILED' then 'FALLIDA'
            when 'NO ANSWER' then 'NO CONTESTADO'
            when 'BUSY' then 'OCUPADO'
          end,
          televentas.nombre
 order by src,
          disposition";
	//echo $sql;
	echo json_encode(GenerarArrayMYSQL($sql));
   }break;
}


?>