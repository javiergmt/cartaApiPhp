<?php
   //Inicio la sesion
   
   session_start();
   date_default_timezone_set("America/Buenos_Aires");
   //header("refresh: 30"); 

   //echo var_dump($_SESSION);
   if (!isset($_SESSION['iniciada'])) {
      $_SESSION["iniciada"] = TRUE;
      $_SESSION['base']='restobarw';
     
   } else {
      if ( $_SESSION["iniciada"] == FALSE) {
         $_SESSION["iniciada"] = TRUE;
         $_SESSION['base']='';

      }
   }  
      
?>
