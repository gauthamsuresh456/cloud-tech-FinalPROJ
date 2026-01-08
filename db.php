
<?php
        define ("SERVERNAME","fdb1034.awardspace.net");
        define ("USERNAME","4703420_gthmsrsh");
        define ("PASSWORD","thepasswordispassword@123");
        define ("DBNAME","4703420_gthmsrsh");
        $con = mysqli_connect(SERVERNAME, USERNAME, PASSWORD, DBNAME);

        if (mysqli_connect_errno()){

                echo "Failed to connect to MySQL: " . mysqli_connect_error();

                die();
	
 }

?>                
                