<?php

require_once __DIR__ . "/config.php";

if (isset($_POST['orderSession'])) {

    $data = $_POST;
   
    $_SESSION['package_detail'] = $data;

    echo 1;

}