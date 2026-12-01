 <?php
include( 'funciones.php' );
session_start();
conectar();
switch ( $_POST[ 'op' ] ) {

   case "listar-lideres":
    $oficina = $_POST["oficina"];

    $condicion_oficina = $oficina!='0' ?  'AND u.oficina_ventas = '.$oficina : ' ';  

    $sql="SELECT 
            u.identificacion,
            u.[LOGIN] AS usuario,
            u.NOMBRES +' '+ u.apellidos  AS nombres,
            r.TITULO AS rol ,
            u.oficina_ventas
            FROM t_usuarios u
            INNER JOIN t_roles r ON r.ID= u.ROLES_ID 
            WHERE u.ROLES_ID IN(3,13,44,1)  
            AND U.ESTADO='A'
            $condicion_oficina
            ORDER BY 
            u.oficina_ventas,
            u.nombres
        ";
    $usuario = GenerarArray($sql,'');
    echo  json_encode($usuario);

   break;
   case "listar-zonas":

    $oficina = $_POST["oficina"];
    $digito = substr($oficina,0,2);

     $sql="SELECT 
      zona_ventas,
      zona_descripcion  
     FROM T_ZONAS_VENTAS Z 
     WHERE Z.ZONA_VENTAS LIKE '$digito%' 
     ORDER BY 
     zona_ventas";
  
     $zonas = GenerarArray($sql,'');
     echo  json_encode($zonas);
   break;
   case "guardar":

    try {
        //code...
        $zonas = $_POST["zonas_ventas"];
        $usuario = $_POST["usuario"];
        $oficina = $_POST["oficina"];
        $usuario_registro = $_SESSION["ses_Id"];
        $error =0;

        if(count($zonas)>0){
            foreach($zonas as $z){
                //valido si la zona ya fue asignada y la elimono 
                $existe = GenerarArray("SELECT 
                                           *
                                        FROM T_ZONAS_LIDERES_COMERCIALES
                                        WHERE ZONAS_VENTAS ='$z'",'');

                if(count($existe)>0){
                    $del = mssql_query("DELETE FROM T_ZONAS_LIDERES_COMERCIALES WHERE ZONAS_VENTAS='$z'");
                }
                $insert  = mssql_query("INSERT INTO T_ZONAS_LIDERES_COMERCIALES(zonas_ventas,identificacion,usuario_registro) 
                                                    VALUES('$z','".$usuario."',$usuario_registro)");
                if(!$insert){
                    $error=$error+1;
                }
            }
        }else{
            echo  json_encode(array(
                'ok'=>false,
                'message'=>'No se enviaron zonas de ventas'
            ));
            return;
        }

        if($error>0){
            echo  json_encode(array(
                'ok'=>false,
                'message'=>'Error al insertar el registro'
            ));
            return;
        }
        
        echo  json_encode(array(
            'ok'=>true,
            'message'=>'Error al insertar el registro'
        )); 
        



    } catch (\Throwable $th) {
        //throw $th;
              echo  json_encode(array(
            'ok'=>false,
            'message'=> $th->getMessage()
        ));
        return;  
    }

   break;
   case "zonas-lideres":
    $oficina = $_POST["oficina"];
    $digito = substr($oficina,0,2);

    $sql="SELECT 
            L.zonas_ventas,
            U.NOMBRES+ ' '+ U.APELLIDOS+'('+R.TITULO+')' AS lider ,
            z.zona_descripcion
         FROM T_ZONAS_LIDERES_COMERCIALES L 
         INNER JOIN T_USUARIOS  U ON U.identificacion= L.identificacion
         INNER JOIN T_ROLES  R ON R.ID = U.ROLES_ID
         INNER JOIN T_ZONAS_VENTAS Z ON Z.ZONA_VENTAS = L.ZONAS_VENTAS
         WHERE L.ZONAS_VENTAS LIKE '$digito%' 
         
         ORDER BY 
         U.NOMBRES,
         L.ZONAS_VENTAS";

     
    $zonas = GenerarArray($sql,'');
    echo  json_encode($zonas);
   break; 
}