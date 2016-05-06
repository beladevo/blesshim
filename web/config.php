<?php
    // Connect to db
    $con = mysqli_connect("mysql.hostinger.co.il","","","");
    if (mysqli_connect_errno())
    {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
    }
    // Check connection
    /*
    $connection = mysqli_connect("mysql.hostinger.co.il","","","");
    if(!$connection) {
    die("Cannot connect to DB");
    }
    else {
    mysql_select_db("u808118345_bless");
    }
    */
?>