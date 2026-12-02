<?php 
 //require (dirname(dirname(__FILE__)) .'\resources\PhPMailer\Email.php'); 
require_once('../resources/PhPMailer/Email_c.php');
	 $org    = '';
	 $slogan = '';
	 $asunto = '';
 	   $url    = 'www.multidrogas.com';
	   $slogan = 'CM de Colombia S.A.S el socio estratégico y leal del droguista colombiano';
	   $asunto = 'CM DE COLOMBIA Te desea un Feliz Cumpleaños';
 	    
	 $titulo = 'CM de Colombia te desea un Feliz Cumpleaños';
	 $para   = 'javiermao50@gmail.com';
	 $msg    = '<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Documento sin título</title>
</head>
<body>
	<table border="0" cellpadding="0" cellspacing="0" width="750" bgcolor="#01196D" align="center">
<tr><td><table border="0" cellpadding="0" cellspacing="0" width="750">
  <tr>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="50" height="1" border="0" alt=""></td>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="14" height="1" border="0" alt=""></td>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="6" height="1" border="0" alt=""></td>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="2" height="1" border="0" alt=""></td>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="10" height="1" border="0" alt=""></td>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="75" height="1" border="0" alt=""></td>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="105" height="1" border="0" alt=""></td>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="49" height="1" border="0" alt=""></td>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="24" height="1" border="0" alt=""></td>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="44" height="1" border="0" alt=""></td>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="109" height="1" border="0" alt=""></td>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="198" height="1" border="0" alt=""></td>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="1" height="1" border="0" alt=""></td>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="13" height="1" border="0" alt=""></td>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="50" height="1" border="0" alt=""></td>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="1" height="1" border="0" alt=""></td>
  </tr>
  <tr>
   <td style="line-height: 0;" colspan="15"><img style="display: block;" name="Birthday_02_02" src="http://image.playstationmail.net/lib/fe9815707366037b74/m/1/Birthday_02_02.jpg" width="750" height="50" border="0" alt=""></td>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b7 4/m/1/spacer1.gif" width="1" height="50" border="0" alt=""></td>
  </tr>
  <tr>
   <td style="line-height: 0;"><img style="display: block;" name="Birthday_VoucherCopy_r2_c1" src="http://image.playstationmail.net/lib/fe9815707366037b74/m/1/Birthday_Voucher_02.jpg" width="50" height="41" border="0" alt=""></td>
   <td colspan="13" valign="middle" align="center" bgcolor="#011B6F"><font face="Arial" size="1" color="#cccccc">Este es un mensaje de COMERCIALIZADORA MULTIDROGAS DE COLOMBIA</font></td>
   <td style="line-height: 0;"><img style="display: block;" name="Birthday_Voucher_04" src="http://image.playstationmail.net/lib/fe9815707366037b74/m/1/Birthday_Voucher_04.jpg" width="50" height="41" border="0" alt=""></td>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="1" height="41" border="0" alt=""></td>
  </tr>
  <tr>
   <td style="line-height: 0;" colspan="6"><a href="http://click.playstationmail.net/?qs=6c4cc4c9e9f69a644c51881718237a35e626dc9c4c0d78db0083458c2b0dc88a99a331e975d8f48e"><img style="display: block;" name="Birthday_02_05" src="Birthday_02_05.png" width="156" height="64" border="0" alt=""></a></td>
   <td colspan="7" valign="middle" align="right" bgcolor="#ffffff" background="http://image.playstationmail.net/lib/fe9815707366037b74/m/1/Birthday_Voucher_52.jpg" style="background-repeat: no-repeat;"><b><font style="font-family:Arial; font-size:18px; color:#FFFFFF;">CM DE COLOMBIA te desea un feliz cumpleaños</font></b></td>
   <td style="line-height: 0;" colspan="2"><img style="display: block;" name="Birthday_02_07" src="http://image.playstationmail.net/lib/fe9815707366037b74/m/1/Birthday_02_07.jpg" width="63" height="64" border="0" alt=""></td>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="1" height="64" border="0" alt=""></td>
  </tr>
  <tr>
   <td style="line-height: 0;" colspan="15"><img style="display: block;" name="Birthday_Voucher_51" src="http://image.playstationmail.net/lib/fe9815707366037b74/m/1/Birthday_Voucher_51.jpg" width="750" height="17" border="0" alt=""></td>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="1" height="17" border="0" alt=""></td>
  </tr>
  <tr>
   <td style="line-height: 0;" rowspan="2" colspan="3"><img style="display: block;" name="Birthday_VoucherCopy_r5_c1" src="http://image.playstationmail.net/lib/fe9815707366037b74/m/1/Birthday_Voucher_09.jpg" width="70" height="35" border="0" alt=""></td>
   <td rowspan="2" colspan="6" valign="middle" bgcolor="#ffffff" background="http://image.playstationmail.net/lib/fe9815707366037b74/m/1/Birthday_Voucher_13.jpg" style="background-repeat: no-repeat;"><b><font style="font-family:Arial; font-size:14px; color:#FFFFFF;">jamapecu, ¡ha llegado la hora de las celebraciones!</font></b></td>
   <td style="line-height: 0;" rowspan="5" colspan="6"><img style="display: block;" name="Birthday_02_12" src="hb.jpg" width="415" height="363" border="0" alt=""></td>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="1" height="10" border="0" alt=""></td>
  </tr>
  <tr>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="1" height="25" border="0" alt=""></td>
  </tr>
  <tr>
   <td style="line-height: 0;" colspan="9"><img style="display: block;" name="Birthday_02_11" src="http://image.playstationmail.net/lib/fe9815707366037b74/m/1/Birthday_02_11.jpg" width="335" height="24" border="0" alt=""></td>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="1" height="24" border="0" alt=""></td>
  </tr>
  <tr>
   <td style="line-height: 0;" colspan="5"><img style="display: block;" name="Birthday_02_13" src="http://image.playstationmail.net/lib/fe9815707366037b74/m/1/Birthday_02_13.jpg" width="82" height="271" border="0" alt=""></td>
   <td colspan="3" valign="top" bgcolor="#01358B"><b><font style="font-family:Arial; font-size:11px; color:#FFFFFF;">A un buen cliente
se lo felicita de corazón
en el día de su cumpleaños.
Y se le desea que pueda
cumplir sus mejores anhelos
y alcanzar las metas que se proponga.
Por ello,
¡sinceras felicidades, querido cliente!</font></b><br/><br/>  
</td>
   <td style="line-height: 0;"><img style="display: block;" name="Birthday_02_15" src="http://image.playstationmail.net/lib/fe9815707366037b74/m/1/Birthday_02_15.jpg" width="24" height="271" border="0" alt=""></td>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="1" height="271" border="0" alt=""></td>
  </tr>
  <tr>
   <td style="line-height: 0;" colspan="9"><img style="display: block;" name="Birthday_VoucherCopy_r9_c1" src="http://image.playstationmail.net/lib/fe9815707366037b74/m/1/Birthday_Voucher_16.jpg" width="335" height="33" border="0" alt=""></td>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="1" height="33" border="0" alt=""></td>
  </tr>
  <tr>
   <td style="line-height: 0;" colspan="15"><img style="display: block;" name="Birthday_VoucherCopy_r10_c1" src="http://image.playstationmail.net/lib/fe9815707366037b74/m/1/Birthday_Voucher_17.jpg" width="750" height="9" border="0" alt=""></td>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="1" height="9" border="0" alt=""></td>
  </tr>
  <tr>
   <td style="line-height: 0;" colspan="2"><img style="display: block;" name="Birthday_02_19" src="http://image.playstationmail.net/lib/fe9815707366037b74/m/1/Birthday_02_19.jpg" width="64" height="50" border="0" alt=""></td>
   <td colspan="10" valign="middle" align="center" bgcolor="#ffffff" background="http://image.playstationmail.net/lib/fe9815707366037b74/m/1/Birthday_Voucher_23.jpg" style="background-repeat: no-repeat;"><b><font style="font-family:Arial; font-size:12px; color:#FFFFFF;">Visita nuestra pagina WEB y realiza tus pedidos desde cualquier lugar.</font></b></td>
   <td style="line-height: 0;" colspan="3"><img style="display: block;" name="Birthday_02_21" src="http://image.playstationmail.net/lib/fe9815707366037b74/m/1/Birthday_02_21.jpg" width="64" height="50" border="0" alt=""></td>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="1" height="50" border="0" alt=""></td>
  </tr>
  <tr>
   <td style="line-height: 0;" colspan="15"><img style="display: block;" name="Birthday_VoucherCopy_r12_c1" src="http://image.playstationmail.net/lib/fe9815707366037b74/m/1/Birthday_Voucher_21.jpg" width="750" height="22" border="0" alt=""></td>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="1" height="22" border="0" alt=""></td>
  </tr> 
</table></td></tr>
<tr><td>
<table border="0" cellpadding="0" cellspacing="0" width="750">
<tr>
   <td style="line-height: 0;" width="262"><img style="display: block;" name="Birthday_02_24" src="http://image.playstationmail.net/lib/fe9815707366037b74/m/1/Birthday_02_24.jpg" width="262" height="31" border="0" alt=""></td>
   <td width="226" valign="middle" align="center" bgcolor="#ffffff"><table cellpadding="0" cellspacing="0" border="0" bordercolor="" width="100%" bgcolor=""><tr><td><table  width="100%" bgcolor="" border="0" bordercolor="" cellpadding="0" cellspacing="0"><tr><td style="font-family:Arial; font-size:13px"><a href="https://www.pwmultiroma.com" target="_blank"><img width="226" border="0" height="31" style="border: 0px solid; margin: 0px; display: block;" alt="www.pwmultiroma.com"  /></a></td></tr></table></td></tr></table></td>
   <td style="line-height: 0;" width="262"><img style="display: block;" name="Birthday_02_26" src="http://image.playstationmail.net/lib/fe9815707366037b74/m/1/Birthday_02_26.jpg" width="262" height="31" border="0" alt=""></td>
</tr>
</table>
</td></tr>
<tr><td><table border="0" cellpadding="0" cellspacing="0" width="750">
  <tr>
   <td style="line-height: 0;" colspan="15"><img style="display: block;" name="Birthday_VoucherCopy_r15_c1" src="Logo_medio-1.png" width="461" height="54" border="0" alt=""></td>
   <td style="line-height: 0;"><img style="display: block;" src="\nhttp://image.playstationmail.net/lib/fe9815707366037b74/m/1/spacer1.gif" width="1" height="54" border="0" alt=""></td>
  </tr>
</table></td></tr>
</table>
</body>
</html>
';
	 EnviarMail($titulo,$msg,$asunto,$para);
   
 
 
?>