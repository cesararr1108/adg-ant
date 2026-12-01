<?php 
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
  case "r1": 
    $filtro='';
    if($_POST['org']==0 && $_POST['oficina']==0){
     
    }
    elseif($_POST['org']==0 && $_POST['oficina']!=0) {
      $filtro.=" vf.OFICINA_VENTAS = '".$_POST['oficina']."' AND";
    }
    else
    {      
      if($_POST['org']==1000){
        if($_POST['oficina']==0){
          $filtro.=" vf.ORGANIZACION_VENTAS = '".$_POST['org']."' AND";
        }
        else
        {
          $filtro.=" vf.OFICINA_VENTAS = '".$_POST['oficina']."' AND";
        }
      }
      else
      { 
          $filtro.=" vf.OFICINA_VENTAS = '".$_POST['oficina']."' AND";
        }
      }

      if($_POST['tipo']=='1'){
$filtro2=" vf.CLASE in ('ZPWC','ZPWT') AND ";
      }
      else{
        $filtro2=" vf.CLASE = '".$_POST['tipo']."' AND "; 
      }
       
      $sql=" select vf.NUMERO AS NUMERO_PEDIDO,
      vf.CODIGO_SAP,
      ISnull(tt.RAZON_COMERCIAL, tt.NOMBRES) as
      nombre,
      vf.USUARIO,
      VF.OFICINA_VENTAS,
      VF.NUMERO_FACTURA,
      TPDT.DESCRIPCION AS DPTO,
      sum(vf.P_FACTURA_NETO) as total,
      VF.FECHA,
      VF.CODIGO_MATERIAL,
      VF.DESCRIPCION,
      VF.CANTIDAD,
      VF.VALOR_UNITARIO,
      
      vf.CLASE,
      vf.ZONA_VENTAS,
      tzv.ZONA_DESCRIPCION,
      vf.GRUPO1 
from V_FACTURACION vf
    INNER JOIN T_USUARIOS TU ON TU.[LOGIN] =
    VF.USUARIO
    INNER JOIN T_DPTO TPDT ON TPDT.ID = TU.ID_DPTO
    INNER JOIN T_TERCEROS TT ON TT.CODIGO_SAP =
    vf.CODIGO_SAP
    INNER JOIN T_ZONAS_VENTAS tzv on tzv.ZONA_VENTAS =vf.ZONA_VENTAS 
    where 
". $filtro2."
". $filtro."
     vf.FECHA between '".$_POST['fechai']."' AND
   '".$_POST['fechaf']."'  
group by vf.NUMERO,
vf.CLASE,
        vf.CODIGO_SAP,
        ISnull(tt.RAZON_COMERCIAL, tt.NOMBRES),
        vf.USUARIO,
        VF.OFICINA_VENTAS,
        VF.NUMERO_FACTURA,
        TPDT.DESCRIPCION,
        VF.FECHA,
      vf.ZONA_VENTAS,
      tzv.ZONA_DESCRIPCION,
      vf.GRUPO1 ,
      VF.CODIGO_MATERIAL,
      VF.DESCRIPCION,
      VF.CANTIDAD,
      VF.VALOR_UNITARIO 
        ORDER BY VF.FECHA, isnull(tt.RAZON_COMERCIAL,tt.NOMBRES)";
               /* $sql=" SELECT t.NUMERO_PEDIDO,
                t.CODIGO_SAP,
                ISnull(tt.RAZON_COMERCIAL, tt.NOMBRES) as nombre,
                sum(TFD.VALOR_NETO) as total,
                tp.USUARIO,
                T.OFICINA_VENTAS,
                T.NUMERO_FACTURA,
                   TPDT.DESCRIPCION AS DPTO,
                   T.FECHA_FIN
            FROM T_PEDIDOS TP
            INNER JOIN T_USUARIOS TU ON TU.[LOGIN] = TP.USUARIO
            INNER JOIN T_DPTO TPDT ON TPDT.ID=TU.ID_DPTO
            INNER JOIN T_PEDIDOS_DETALLE TPD ON TPD.NUMERO=TP.NUMERO
                 INNER JOIN T_PEDIDOS_FACTURA T ON TP.NUMERO = T.NUMERO_PEDIDO 
                 INNER JOIN T_PEDIDOS_FACTURA_DETALLE TFD ON TFD.NUMERO_FACTURA = T.NUMERO_FACTURA AND TFD.CODIGO_MATERIAL=TPD.CODIGO_MATERIAL
                 INNER JOIN T_TERCEROS TT ON TT.CODIGO_SAP = T.CODIGO_SAP
      WHERE TP.CLASE = '".$_POST['tipo']."' AND
             ". $filtro."
            MONTH (T.FECHA_HORA) = '".$_POST['meses']."' AND
            YEAR (T.FECHA_HORA) =  '".$_POST['ano']."' 
      GROUP BY t.NUMERO_PEDIDO,
               t.CODIGO_SAP,
               isnull(tt.RAZON_COMERCIAL,tt.NOMBRES),
               tp.USUARIO,
               T.NUMERO_FACTURA,
               T.OFICINA_VENTAS,
               TPDT.DESCRIPCION,
               T.FECHA_FIN
               ORDER BY isnull(tt.RAZON_COMERCIAL,tt.NOMBRES)";*/
               $query=GenerarArray($sql,"");
				       echo json_encode($query);
  break;
  case "r2":
    //
      // $zona     = $_POST["zona"];
      $fechai=$_POST['fechai'];
      $fechaf=$_POST['fechaf'];
      if($_POST['clase']=='1'){
        $filtro2=" f.CLASE in ('ZPWC','ZPWT') AND ";
        $filtro3=" v.CLASE in ('ZPWC','ZPWT') AND ";
      }
       else{
        $filtro2=" f.CLASE = '".$_POST['clase']."' AND "; 
        $filtro3=" v.CLASE = '".$_POST['clase']."' AND "; 
      }
       $Oficina  = $_POST["oficina"];
       $clase    = $_POST["clase"];
       $SizePge  =30;
       $cont=0;
      //print_r($_POST);
      $op=0;
           if($Oficina=='0'){
         if($_SESSION["ses_NumOrg"]==1000){
           $Oficina="1100,1200";
         }else{
          $Oficina="2100,2200,2300";
         }
       }
      
      $sql="select 
            ----------------------cliente----------------------------
            isnull(t.bloqueo,0) as bloqueo,
            o.organizacion_ventas,
            o.oficina_ventas,
            t.codigo_sap as codigo_sap_cliente,
            t.nit,
            isnull(t.nombres,'na') as nombres,
            isnull(t.razon_comercial,'na') as razon_comercial,
            t.ciudad,
            t.departamento,
            ----------------------vendedor---------------------------
            tv.codigo_sap as cod_sap_vendedor,
            uv.codigo_sap as cod_web_vendedor,
            isnull(tv.nombres,'na') as vendedor,
            case when isnull(tv.codigo_sap,0) <> isnull(uv.codigo_sap,0) then 'f' else 'v' end sinc_vend,
            --------------------televendedor-------------------------
            isnull(tt.nombres,'na') as televendedor,
            tt.codigo_sap as cod_sap_televendedor,
            ut.codigo_sap as cod_web_televendedor,
            case when isnull(tt.codigo_sap,0) <> isnull(ut.codigo_sap,0) then 'f' else 'v' end sinc_tele,
            ---------------------presupuesto-------------------------
            isnull(p.valor_presupuesto,0) as valor_presupuesto,
            isnull(p.id,0) as id_presupuesto,
            --------------------cumplimiento-------------------------
            ejecutado = (select 
                    isnull(sum(f.p_neto),0) 
                   from v_facturacion f 
                   where 
                    ".$filtro2."
                    f.codigo_sap = t.codigo_sap and 
                    f.tipo_factura in('zf01','zf03','zf05','zf07','zf09','zf10','zf11','zf12','zf13','zf14','zf15','ZNC2','S1') and  
                    f.organizacion_ventas = o.organizacion_ventas and 
                    f.fecha between  ".$fechai." and  ".$fechaf."),
            ----------------historial de visitas----------------------
            vis_televendedor = isnull((select count(*) from t_visitas_vendedor pt where  
                                   pt.id_usuario = ut.id and 
                                   pt.codigo_sap_cli = t.codigo_sap and
                                  pt.fecha_visita)  = ".$fechai." and ".$fechaf."),0),
            vis_vendedor     = isnull((select count(*) from t_visitas_vendedor pv where
                               pv.id_usuario = uv.id               and 
                               pv.codigo_sap_cli = t.codigo_sap    and
                              pv.fecha_visita)  = ".$fechai." and ".$fechaf."),0), 
          
            -----------------promedio de ventas-----------------------
            prom_venta_3mes = round((select 
                      isnull(sum(v.p_neto),0)/3
                       from v_facturacion v 
                       where ".$filtro3."
                      v.codigo_sap = t.codigo_sap and
                      v.tipo_factura in('zf01','zf03','zf05','zf07','zf09','zf10','zf11','zf12','zf13','zf14','zf15') and                 
                      cast(v.fecha as date) between cast(dateadd(month,-3,getdate()) as date) and 
                                      cast(dateadd(month,-1,getdate()) as date) and
                      v.organizacion_ventas = o.organizacion_ventas),0),
            prom_venta_6mes = round((select 
                      isnull(sum(v.p_neto),0)/6
                       from v_facturacion v 
                       where ".$filtro3."
                      v.codigo_sap = t.codigo_sap and
                      v.tipo_factura in('zf01','zf03','zf05','zf07','zf09','zf10','zf11','zf12','zf13','zf14','zf15') and                 
                      cast(v.fecha as date) between cast(dateadd(month,-6,getdate()) as date) and 
                                      cast(dateadd(month,-1,getdate()) as date) and
                      v.organizacion_ventas = o.organizacion_ventas),0)  ,
               presupuesto_cartera =isnull((select sum(pc.valor_presupuesto) 
                                                    from t_presupuesto_cartera pc where 
                                                       pc.fecha_creacion between ".$fechai." and  ".$fechaf." and pc.CODIGO_SAP_CLIENTE=t.CODIGO_SAP
                              and pc.CODIGO_SAP_VENDEDOR=tv.CODIGO_SAP 
                             ),0),
              recaudo = isnull((
                   SELECT 
                   (SUM(R.VALOR)*-1) AS VALOR
                   FROM V_REACUDO R
                   WHERE
                     R.CLASE = 'DZ'    
                     and r.condicion_pago <> 'z001' 
                   AND R.CODIGO_SAP = t.codigo_Sap
                   -----AND R.COD_VENDEDOR=tv.codigo_sap
                   and   r.zona_ventas = o.zona_ventas  ";
                //codigo nuevo
                  $sql.=" AND R.fecha_contabilizacion between ".$fechai." AND ".$fechaf;
               
              $sql.="),0)						
          
          from t_terceros t 
          inner join t_terceros_organizacion o on o.codigo_sap  = t.codigo_sap and o.canal_distribucion=10
          --presupuesto
          left  join t_presupuesto p on p.codigo_sap_cliente = o.codigo_sap and 
                          p.codigo_sap_vendedor = o.codigo_vendedor and
                          p.fecha_creacion  between ".$fechai." and ".$fechaf."
          --vendedor
          left  join t_terceros tv on tv.codigo_sap = o.codigo_vendedor 
          left  join t_usuarios uv on uv.codigo_sap = tv.codigo_sap and uv.roles_id=14
          --televendedor
          left  join t_terceros tt on tt.codigo_sap = o.codigo_televendedor
          left  join t_usuarios ut on ut.codigo_sap = tt.codigo_sap and ut.roles_id=12
          where      ";
      if($Oficina==1000 || $Oficina==2000){
        $sql.="	o.organizacion_ventas ='".$Oficina."'"; 
      }else{
        $sql.="	o.oficina_ventas in(".$Oficina.")"; 
      }
      /*if($zona!='000000'){
        $sql.=" and o.zona_ventas = '".$zona."'";
      }else{*/
        $sql.=" and substring(o.zona_ventas,1,2) = ".substr($Oficina,0,2);		
      //}
      
      $res_sp= mssql_query($sql);
      $datos  = array();
      
      $t_total_pre=0;
      $t_total_eje=0;
      $t_total_t  =0;
      $t_total_v  =0;
      $total_trimestre  =0;
  
      
        while($row = mssql_fetch_assoc($res_sp)){
        
      $datos[] = array(   'n_filas'            =>0,
                          'codigo_sap_cliente' =>$row['codigo_sap_cliente'],
                'nit'                =>$row['nit'],
                'nombres'            =>utf8_encode($row['nombres']),
                'razon_comercial'    =>utf8_encode($row['razon_comercial']),
                'ciudad'             =>utf8_encode($row['ciudad']),
                'departamento'       =>utf8_encode($row['departamento']),
                'organizacion_ventas'=>$row['organizacion_ventas'],
                'id_presupuesto'     =>$row['id_presupuesto'],
                'valor_presupuesto'  =>$row['valor_presupuesto'],
                'total_reg'          =>0,
                'vis_televendedor'   =>$row['vis_televendedor'],
                'vis_vendedor'       =>$row['vis_vendedor'],
                'vendedor'           =>utf8_encode($row['vendedor']),
                'televendedor'       =>utf8_encode($row['televendedor']),
                'ejecutado'          =>$row['ejecutado'],
                't_total_pre'        =>0,
                't_total_eje'        =>0,
                't_total_t'          =>0,
                't_total_v'          =>0,
                'oficina_ventas'     =>$row['oficina_ventas'],
                'prom_venta_3mes'    =>($row['prom_venta_3mes']),
                'prom_venta_6mes'    =>($row['prom_venta_6mes']),
                'presupuesto_cartera'=>$row['presupuesto_cartera'],
                'recaudo'            =>$row['recaudo']
                       );
        
      }
  
     echo json_encode($datos);
     mssql_close();
    break;
    
}
?>