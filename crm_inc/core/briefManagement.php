<?php

require_once __DIR__ . "/config.php";

$data = $_POST;

if (!empty($_FILES["resumeFile"]['name'])) {

    if ($_FILES["resumeFile"]["size"] < 5000000) {

        $allowedFiles = ["docx", "doc", "jpeg", "png", "jpg", "pdf","docx","xls","xlsx","bmp","svg","zip","rar","webp"];
        $fileType = strtolower(pathinfo($_FILES['resumeFile']['name'], PATHINFO_EXTENSION));
        if (in_array($fileType, $allowedFiles)) {

            $targetFile = __DIR__ .  "/resume/" . date("Ymdhis") . '.' . $fileType;
            
            $actual_link = SITE_URL;
            
            if (move_uploaded_file($_FILES["resumeFile"]["tmp_name"], $targetFile)) {
                
                $data['orders_meta']['filePath'] = $actual_link . "/crm_inc/core/resume/" . date("Ymdhis") . '.' . $fileType;
            } else {

                return json_encode(["status" => false, "message" => "unable to upload file"]);
            }
        } else {

            return json_encode(["status" => false, "message" => "file type not allowed"]);
        }
    } else {

        return json_encode(["status" => false, "message" => "File size must be less than 5 MB"]);
    }
}

if (isset($data['orders_meta'])) {
    
    $_SESSION['orders_meta'] = $data['orders_meta'];
    echo json_encode(['status' => true, 'messages' => "brief form data sent"]);
}
