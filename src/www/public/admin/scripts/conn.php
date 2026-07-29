<?php
//	$server = "151.106.103.137";
//	$user = "lilycaringangels_admin";
//	$password = "Lilycaringangels1";
//	$db = "lilycaringangels_db";

//	$server = "002.sql.prd.lon.gbr.orqoo.net";
//	$user = "ravex";
//	$password = "HgrC5/I4@]1)@9cz";
//	$db = "ravex_lilycaring";

//	$server = "sql.orqoo.net";
//	$user = "clients";
//	$password = "PCka6WFwXU5By5rFf2mN97QVHpfvZjnB";
//	$db = "clients_lilycaringangels";

//      $server = "001.sql.cloud.orqoo.net";
//      $user = "clients";
//      $password = "pH9Cre8h";
//      $db = "clients_lilycaringangels";

//      $server = "001.sql.cloud.homegrowntechnology.net";
//      $user = "clients";
//      $password = "pH9Cre8h";
//      $db = "lilycaringangels_www";

        $server = "mariadb";
        $user = "clients";
        $password = "pH9Cre8h";
        $db = "lilycaringangels_www";

	$conn = mysqli_connect($server , $user , $password , $db);
