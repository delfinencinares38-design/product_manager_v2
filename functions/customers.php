<?php

include 'connectdb.php';

function getAllCustomer(){
    $conn = Connect();

    $query = 'SELECT * FROM customer';
    $result = $conn->query($query); 
    $data=[];

    while($row = $result->fetch_assoc()){
        $data[] = $row;
    }

    $conn->close();
    return $data;
}

function findCustomer($find){
    $conn = Connect();

    $query = "SELECT * FROM customer 
              WHERE cus_code LIKE '%$find%' 
              OR cus_lname LIKE '%$find%' 
              OR cus_fname LIKE '%$find%'";
              
    $result = $conn->query($query); 
    $data=[];

    while($row = $result->fetch_assoc()){
        $data[] = $row;
    }

    $conn->close();
    return $data;
}

function deleteCustomer($cuscode){
    $conn = Connect();

    $query = "DELETE FROM customer WHERE cus_code='$cuscode'";
    $result = $conn->query($query); 
    $conn->close();

    return $result ? true : false;
}

function addCustomer($code, $lname, $fname, $initial, $areacode, $phone, $balance){
    $conn = Connect();

    $query = "INSERT INTO customer
                (cus_code, cus_lname, cus_fname, cus_initial, cus_areacode, cus_phone, cus_balance)
              VALUES
                ('$code', '$lname', '$fname', '$initial', '$areacode', '$phone', '$balance')";
    
    $result = $conn->query($query);

    $conn->close();
    return $result ? true : false;
}
