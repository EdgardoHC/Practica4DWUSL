<?php
include_once '../model/Categories.php';
include_once '../model/DAOCategories.php';


$dao = new DAOCategories();
$cat = new Categories();
$result = null;
$data = array();


if($_SERVER["REQUEST_METHOD"=='POST']){
    if(isset($_POST['key'])){
        $key = $_POST['key'];
        switch($key){
            case 'getTabla':
                $result=$dao->getTabla();
                break;
        }
    }
    echo $result;
}
