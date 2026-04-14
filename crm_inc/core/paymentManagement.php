<?php

require_once __DIR__ . "/config.php";

// echo "<pre>";
// print_r($_POST);
// die;

$validationResponse = validateValues($_POST);



if ($validationResponse['status']) { 
    $data = $_POST;
    if(isset($data['invoiceId']) && $data['invoiceId'] == ""){
        unset( $data['invoiceId']);
    }

    $data['campaignId'] = CRM_CAMPAIGN_ID;
    $data['merchantId'] = CRM_MERCHANT_ID;
    if(getSessionValue('promotion_id', 'package_detail') > 0){
        $data['promotionId'] = getSessionValue('promotion_id', 'package_detail');
        $data['amount'] = getSessionValue('price', 'package_detail');
    }
    $data['currency'] = CRM_CURRENCY;
    $data['packageId'] = getSessionValue('id','package_detail');
    $data['customerId'] = getSessionValue('id','user_detail');
    $data['ordersMeta'] = getSessionValue('orders_meta');
   
    $result = Functions::createOrder($data);

    $tempResult = json_decode($result, true);
    
    if ($tempResult['success']) {
        $_SESSION['invoiceId'] = $tempResult['invoiceId'];
        echo json_encode(['status' => true, 'data' => $result]);
    } else {
        echo json_encode(['status' => false, 'data' => $result, 'messages' => ["Somthing went wrong  please contact support or chat"]]);
    }

}
else {
    echo json_encode(['status' => false, 'messages' => $validationResponse['errors']]);
}


function validateValues($values) {

    $errors = [];
    if ($values['customer']['firstName'] == "") {
        $errors[] = "First Name field is required";
    }
    if( strlen($values['customer']['firstName'])<3 && $values['customer']['firstName'] != null  ) {
        $errors[] = "First Name must be greater then 3";        
    }
    if ($values['customer']['lastName'] == "") {
        $errors[] = "Last Name field is required";
    }
    if( strlen($values['customer']['lastName'])<3 && $values['customer']['lastName'] != null  ) {
        $errors[] = "Last Name must be greater then 3";        
    }
    if ($values['customer']['country'] == "") {
        $errors[] = "Country field is required";
    }
    if ($values['customer']['zip'] == "") {
        $errors[] = "Zip field is required";
    }
    if( strlen($values['customer']['zip'])<3 && $values['customer']['zip'] != null  ) {
        $errors[] = "Zip must be greater then 3";        
    }
    if ($values['customer']['city'] == "") {
        $errors[] = "City field is required";
    }
    if( strlen($values['customer']['city'])<3 && $values['customer']['city'] != null  ) {
        $errors[] = "City must be greater then 3";        
    }
    if ($values['customer']['state'] == "") {
        $errors[] = "State field is required";
    }
    
    if ($values['customer']['address'] == "") {
        $errors[] = "Address field is required";
    }
    
    if( strlen($values['customer']['address'])<3 && $values['customer']['address'] != null  ) {
        $errors[] = "Address must be greater then 3";        
    }
    if ($values['customer']['phone'] == "") {
        $errors[] = "Phone field is required";
    }
    if( strlen($values['customer']['phone'])<3 && $values['customer']['phone'] != null  ) {
        $errors[] = "Phone must be greater then 3";        
    }
    if ($values['customer']['email'] == "") {
        $errors[] = "Email field is required";
    }
    if ($values['customer']['email'] != "" && filter_var($values['customer']['email'], FILTER_VALIDATE_EMAIL)== false) {
        $errors[] = "Invalid email";
    }
    if ($values['card']['name'] == "") {
        $errors[] = "Card Name field is required";
    }
    if( strlen($values['card']['name'])<3 && $values['card']['name'] != null  ) {
        $errors[] = "Card Name be greater then 3";        
    }
    if ($values['card']['number'] == "") {
        $errors[] = "Card Number field is required";
    }
    if( strlen($values['card']['number'])<3 && $values['card']['number'] != null  ) {
        $errors[] = "Card Number be greater then 3";        
    }
    if ($values['card']['expiryMonth'] == "") {
        $errors[] = "Expiry Month field is required";
    }
    if ($values['card']['expiryYear'] == "") {
        $errors[] = "Expiry Year field is required";
    }
    if ($values['card']['cvv'] == "") {
        $errors[] = "CVV field is required";
    }
    if (!empty($errors)) {
        return ["status" => false, "errors" => $errors];
    }
    return ["status" => true, "errors" => $errors];
}


// function getStates($countryId){
//     $states=[];
//     foreach($statesData as $value){
//         $states[$value['id']] = $value['name'];
//     }
//     return $states;
// }
?>