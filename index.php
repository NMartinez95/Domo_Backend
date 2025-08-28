<?php

/** Gets the full url of the request**/
$parts = explode("/", $_SERVER["REQUEST_URI"]);



/** Imports automatically all the classes' php files if the classes are used **/
spl_autoload_register(function($class){
    require __DIR__ . "/src/$class.php";
});


set_error_handler("ErrorHandler::handleError");


/** Set a generic expection handler using the ErrorHandler class in the ErrorHandler.php file **/
set_exception_handler("ErrorHandler::handleException");

/** To make sure the information returned is in json **/
header("Content-type: application/json; charset=UTF-8");

if($parts[1] != "Domo_Backend"){
    http_response_code(404);
    exit; 
}

$route = $parts[3] ?? null;
$id = $parts[4] ?? null;
$extra_info = $parts[5] ?? null;

// var_dump($parts);


// print_r($_SERVER["REQUEST_METHOD"]);

$database = new Database("localhost", "domo", "root", "");


if($route){

    switch($route){

        case "datasets":
            $dataset_gateway = new DatasetGateway($database);
            $dataset_columns_gateway = new DatasetColumnsGateway($database);
            $dataset_controller = new DatasetController($dataset_gateway, $dataset_columns_gateway);

            $dataset_controller->processRequest($_SERVER["REQUEST_METHOD"], $id);
            
            break;
        
        case "departments":
            $dept_gateway = new DepartmentGateway($database);
            $dept_controller = new DepartmentController($dept_gateway);

            $dept_controller->processRequest($_SERVER["REQUEST_METHOD"], $id);

            break;

        case "owners":
            $owner_gateway = new OwnerGateway($database);
            $owner_controller = new OwnerController($owner_gateway);

            $owner_controller->processRequest($_SERVER["REQUEST_METHOD"], $id);

            break;

        case "columns":
            $columns_gateway = new DatasetColumnsGateway($database);
            $columns_controller = new DatasetColumnsController($columns_gateway);

            $columns_controller->processRequest($_SERVER["REQUEST_METHOD"], $id);
            
            break;

        case "kwords":
            $key_words_gateway = new KeyWordsGateway($database);
            $key_words_controller = new KeyWordsController($key_words_gateway);

            $key_words_controller->processRequest($_SERVER["REQUEST_METHOD"], $id);

            break;

        default:
            http_response_code(404);
            echo json_encode([
                "Error" => "Route doesn't exist"
            ]);
            break;

    }

}
else{
    http_response_code(404);
        echo json_encode([
                "Error" => "Route doesn't exist"
    ]);
}


// echo json_encode([
//     "Method" => $_SERVER["REQUEST_METHOD"]
// ]);


?>