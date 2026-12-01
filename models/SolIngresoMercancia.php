<?php
session_start();
include( 'funciones.php' );
require_once('../resources/PhPMailer/Email.php');
conectar();
switch ( $_POST[ 'op' ] ) {

    case "validarOrden":
        conectarHanaSap();
        $numero=$_POST["numero"];

        $sql="
           select top 1 
           e.ebeln 
           from ekko e
           where e.mandt='400'
           and e.bukrs   = '2000'
           and e.ebeln ='$numero'
        ";

        $exe =generarArrayHana($sql,1);
        $existe=false;
        if(count($exe)>0){
            $existe=true;
        }

        echo  json_encode(array(
            //'existe'=>$existe
            'existe'=>true
        ));
    break;
    case "validarSolicitud":
        $numero=$_POST["numero"];
        $sql="select top 1 * from t_sol_ingresos_mercancias where numero_orden='$numero' and estado='P' ";
        $exe=GenerarArray($sql,'');
        echo json_encode(array(
            'registros'=>count($exe)
        ));
        
    break;
    case "estadoSolicitud":
        $numero =$_POST["numero"];

        $sql="select 
                s.id,
                s.oficina,
                s.codigo_sap,
                x.transportador,
                s.fecha,
                s.hora,
                s.cajas,
                isnull(s.nota,'') as nota,
                s.numero_orden,
                s.fecha_creacion,
                case when s.estado='P' then 'Pendiente por aprobar'
                     when s.estado='A' then 'Aprobado' 
                     when s.estado='I' then 'Ingresada parcialmente'
                     when s.estado='T' then 'Ingresada totalmente'
                     when s.estado='R' then 'Rechazada'
                    
                end as estado,
                s.oficina_des,
                t.nombres as lab,
                isnull(s.obs,'') as obs
        from t_sol_ingresos_mercancias s
        inner join t_terceros           t on t.codigo_sap   =s.codigo_sap
        inner join t_transportistas_ing x on x.id           =s.transportista 
        where (numero_orden='$numero' or s.id=$numero )
        order by
        s.fecha_creacion";
        $exe=GenerarArray($sql,'');
        echo  json_encode($exe);
    break;
case "info_ing":
    conectarHanaSap();
    $numero=$_POST["numero"];

    $sql="  select
            e.ebeln as oc,
            a.belnr as doc_ingreso,
            CAST(sum(a.menge) AS NUMERIC(19,0)) as und_ingresadas,
            CAST(sum(g.menge) AS NUMERIC(19,0)) as und_solicitadas,
            CAST(a.budat AS DATE) as fecha,
            k.usnam as usuario
        from ekbe as a join mara as b on  a.mandt = b.mandt and a.matnr = b.matnr
        join ekko as e on e.mandt = a.mandt and e.ebeln = a.ebeln
        join ekpo as g on g.mandt = a.mandt and g.ebeln = a.ebeln and g.ebelp = a.ebelp
        join makt as c on c.mandt = a.mandt and c.matnr = a.matnr
        join t023t as d on d.mandt = b.mandt and d.matkl = b.matkl
        join matdoc as k on k.mandt = a.mandt and k.mblnr = a.belnr and k.mjahr = a.gjahr
        join mlan as p on p.mandt = a.mandt and p.matnr = a.matnr and  p.aland = 'CO'
        join TMKM1T as q on  q.mandt = a.mandt and  q.taxim = p.taxim
        where
        a.mandt   = '400'  and
        e.bukrs   = '2000' and  --ORG
        k.header_counter = 1 and
        a.bewtp   = 'E' and
        k.bwart   = '101' and
        q.spras   = 'S' and
        q.land1   = 'CO' and 
        e.ebeln   = '".$numero."' -- OC
        group by
        e.ebeln,
        a.budat,
        k.usnam,
        a.belnr";
 
        $exe= generarArrayHana($sql,1);
        echo  json_encode($exe);
break;
case "email":
       $numero=$_POST["numero"];

       $sql="select 
                s.id,
                s.email,
                s.oficina,
                s.codigo_sap,
                x.transportador,
                s.fecha,
                s.hora,
                isnull(s.nota,'') as nota,
                s.cajas,
                s.numero_orden,
                s.fecha_creacion,
                case when s.estado='P' then 'Pendiente por aprobar'
                        when s.estado='A' then 'Aprobado' 
                        when s.estado='I' then 'Ingresada parcialmente'
                        when s.estado='T' then 'Ingresada totalmente'
                        when s.estado='R' then 'Rechazada'
                    
                end as estado,
                s.oficina_des,
                t.nombres as lab,
                s.email,
                isnull(s.obs,'') as obs
            from t_sol_ingresos_mercancias s
            inner join t_terceros           t on t.codigo_sap   =s.codigo_sap
            inner join t_transportistas_ing x on x.id           =s.transportista 
            where ( s.id=$numero )
            order by
            s.fecha_creacion";
            $exe=GenerarArray($sql,'');


        $html='<!DOCTYPE html>
        <html lang="es">
        <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Correo de Confirmación</title>
        <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            text-align: center;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #333;
        }
        p {
            color: #666;
        }
        .btn {
            display: inline-block;
            background-color: #008A96;
            color: #fff;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .btn:hover {
            background-color: #00B0B3;
        }
        </style>
        </head>
        <body>

        <div class="container">
            <center><img src="https://www.pwmultiroma.com/adg/resources/images/logo_roma.jpg" /></center>
            <h1>Nueva solicitud #'.$exe[0]["id"].'</h1>
        <hr>
        <h4>Datos enviados</h4>
        <table style="" align="center">
            <tr>
                <td>Numero de orden</td>
                <td>'.$exe[0]["numero_orden"].'</td>
            </tr>
            <tr>
                <td>Oficina</td>
                <td>'.$exe[0]["oficina_des"].'</td>
            </tr>            
            <tr>
                <td>Email</td>
                <td>'.$exe[0]["email"].'</td>
             </tr>
             <tr>
             <td>Fecha</td>
             <td>'.$exe[0]["fecha"].' as las '.$exe[0]["hora"].'</td>
          </tr>
          <tr>
          <td>Cajas</td>
          <td>'.$exe[0]["cajas"].'</td>
          </tr>
          <td>Nota</td>
          <td>'.$exe[0]["nota"].'</td>
          </tr>
        </table>
        <p>Gracias por utilizar este medio para agendar tus citas de ingreso de mercancía. Pronto uno de nuestro personal de logística estará atendiendo tu solicitud. Recibirás una respuesta por este medio o puedes hacer clic en el botón siguiente para hacer seguimiento.</p>
        <a href="https://www.pwmultiroma.com/adg/views/SolIngresoMercancia.php?numero='.$exe[0]["id"].'" class="btn">Hacer seguimiento</a>
        </div>

        </body>
        </html>
        ';
        $titulo='Nueva solicitud de Ing. Mercancias ';
        $email ='';
        switch($exe[0]["oficina"]){
            case "2100":
                $email ="logistica.medellin@dfroma.com";
            break;
            case "2200":
                $email ="logistica.bogota@dfroma.com";
            break;
            case "2300":
                $email ="logistica.cali.roma@dfroma.com";
            break;
        }

        $para= $exe[0]["email"].";".$email;
        EnviarMail($titulo,$html,$titulo,$para,'','');  
        
        echo json_encode(array(
            'ok'=>true
        ));
break;
case "sol_pendientes":
        $sql="select 
            s.id,
            s.oficina,
            s.codigo_sap,
            x.transportador,
            s.fecha,
            s.hora,
            isnull(s.nota,'') as nota,
            s.cajas,
            s.numero_orden,
            s.fecha_creacion,
            case when s.estado='P' then 'Pendiente por aprobar'
                when s.estado='A' then 'Aprobado' 
                when s.estado='I' then 'Ingresada parcialmente'
                when s.estado='T' then 'Ingresada totalmente'
                when s.estado='R' then 'Rechazada'
            end as estado,
            s.oficina_des,
            t.nombres as lab,
            s.email
        from t_sol_ingresos_mercancias s
        inner join t_terceros           t on t.codigo_sap   =s.codigo_sap
        inner join t_transportistas_ing x on x.id           =s.transportista 
        where s.estado='P'
        order by
        s.fecha_creacion";
        $exe=GenerarArray($sql,'');
        echo  json_encode($exe); 
break;
case "update":
    $id         =$_POST["id"];
    $obs        =$_POST["obs"];
    $estado     =$_POST["estado"];

    if($id==0 || $id==''){
        echo  json_encode(
            array(
                'ok'=>false,
                'mensaje'=>'No se envio el id'
            )
        );
        return;
    }


    $update=mssql_query("
        update 
        t_sol_ingresos_mercancias 
        set obs='$obs',
        fecha_respuesta=getdate(),
        estado='$estado' 
        where id=$id ");

        if(!$update){
            echo  json_encode(
                array(
                    'ok'=>false,
                    'mensaje'=>'No se pudo actualziar el registro'
                )
            );
            return;
        }

        
            //enviar correo
            $sql="select 
                s.id,
                s.email,
                s.oficina,
                s.codigo_sap,
                x.transportador,
                s.fecha,
                s.hora,
                s.cajas,
                s.numero_orden,
                s.fecha_creacion,
                case when s.estado='P' then 'Pendiente por aprobar'
                        when s.estado='A' then 'Aprobado' 
                        when s.estado='I' then 'Ingresada parcialmente'
                        when s.estado='T' then 'Ingresada totalmente'
                        when s.estado='R' then 'Rechazada'
                    
                end as estado,
                s.oficina_des,
                t.nombres as lab,
                s.email,
                isnull(s.obs,'') as obs,
                isnull(s.nota,'') as nota
            from t_sol_ingresos_mercancias s
            inner join t_terceros           t on t.codigo_sap   =s.codigo_sap
            inner join t_transportistas_ing x on x.id           =s.transportista 
            where s.id=$id 
            order by
            s.fecha_creacion";
            $exe=GenerarArray($sql,'');


        $html='<!DOCTYPE html>
        <html lang="es">
        <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Correo de Confirmación</title>
        <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            text-align: center;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #333;
        }
        p {
            color: #666;
        }
        .btn {
            display: inline-block;
            background-color: #008A96;
            color: #fff;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .btn:hover {
            background-color: #00B0B3;
        }
        </style>
        </head>
        <body>

        <div class="container">
            <center><img src="https://www.pwmultiroma.com/adg/resources/images/logo_roma.jpg"></center>
        <h1>La solicitud #'.$exe[0]["id"].' de la orden #'.$exe[0]["numero_orden"].' fue <b>'.$exe[0]["estado"].'</b></h1>
        <hr>
        <h4>Datos enviados</h4>
        <table style="" align="center">
            <tr>
                <td><b>Observacion</b></td>
                <td>
                   '.utf8_encode($exe[0]["obs"]).'
                </td>
            </tr>
            <tr>
                <td>Numero de orden</td>
                <td>'.$exe[0]["numero_orden"].'</td>
            </tr>
            <tr>
                <td>Oficina</td>
                <td>'.$exe[0]["oficina_des"].'</td>
            </tr>            
            <tr>
                <td>Email</td>
                <td>'.$exe[0]["email"].'</td>
            </tr>
            <tr>
            <td>Fecha</td>
            <td>'.$exe[0]["fecha"].' as las '.$exe[0]["hora"].'</td>
        </tr>
        <tr>
            <td>Cajas</td>
            <td>'.$exe[0]["cajas"].'</td>
        </tr>
        </table>
        
        </div>

        </body>
        </html>
        ';
        $titulo='Nueva solicitud de Ing. Mercancias ';
        $para= $exe[0]["email"];
        $send= EnviarMailReturnJson($titulo,$html,$titulo,$para,'','');  
        
        echo json_encode(array(
            'ok'        =>true,
            'mensaje'   =>'Se actualizo correctamente el registor',
            'email'     => $send
        ));

break;
case "list_transportador":
    $transportador=GenerarArray("select id,transportador from T_TRANSPORTISTAS_ING order by TRANSPORTADOR",'');
    echo  json_encode($transportador);
break;

}