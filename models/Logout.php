<?php
include("funciones.php");
conectar();

session_start();

 $_SESSION = array();

 if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();

echo "<script> window.location = '../views/Login.php'; </script>";

/*
if (!empty($_SERVER['HTTPS']) && ('on' == $_SERVER['HTTPS'])) {
	$uri = 'https://';
} else {
			$uri = 'http://';
		}
$uri .= $_SERVER['HTTP_HOST'];
$dir= explode("/",dirname($_SERVER['PHP_SELF']));
		
 header('Location: '.$uri."/".$dir[1] .'/views/Login.php'); 	 */
	//$Query="UPDATE T_USER_ACTIVE SET ESTADO='D' WHERE USUARIO_ID=".$_GET["id_get"];
	//$Sql  = mssql_query($Query);




?>