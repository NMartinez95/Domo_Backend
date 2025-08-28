<?php

    class DatasetColumnsController{

        private DatasetColumnsGateway $gateway;

        public function __construct(DatasetColumnsGateway $gateway){

            $this->gateway = $gateway;

        }

        public function processRequest(string $method, ?string $id): void {

            if($id){

                $this->processResourceRequest($method, $id);

            }
            else{

                $this->processCollectionRequest($method);
                
            }

        }

        private function processResourceRequest(string $method, string $id): void{

            $column = $this->gateway->get_record($id);

            if(!$column){
                http_response_code(404);
                echo json_encode(["message" => "Column not found"]);
                return;
            }

            switch($method){
                case "GET":
                    echo json_encode($column);
                    break;

                case "PATCH":
                    $data = (array) json_decode(file_get_contents("php://input"), true);

                    $aux_array = $this->getUpdateValidations($data);

                    $errors = $aux_array["errors"];
                    $not_null = $aux_array["not_null"];

                    if(!empty($errors) || empty($not_null)){
                        http_response_code(422);

                        if(!empty($errors)){
                            echo json_encode(["errors" => $errors]);
                        }
                        elseif(empty($not_null)){
                            echo json_encode(["errors" => "No value was provided"]);
                        }
                        
                        break;
                    }

                    $rows = $this->gateway->update_record($not_null, $id);

                    echo json_encode([
                        "message" => "Dataset $id updated",
                        "rows" => $rows
                    ]);


                    break;

                case "DELETE":
                    $rows = $this->gateway->delete_record($id);

                    echo json_encode([
                        "message" => "Dataset $id was deleted",
                        "rows" => $rows
                    ]);

                    break;

                default:
                    http_response_code(405);
                    break;
            }

        }

        private function processCollectionRequest(string $method): void {

            switch($method){
                case "GET":
                    echo json_encode($this->gateway->get_all());
                    break;

                case "POST":
                    $data = (array) json_decode(file_get_contents("php://input"), true);

                    $aux = $this->getCreateValidationErrors($data);

                    $errors = $aux["errors"];
                    $succesful = $aux["succesful"];

                    if(!empty($succesful)){
                        $id = $this->gateway->create_bulk($succesful);
                        http_response_code(201);

                        if(empty($errors)){
                            $errors = "No errors in upload";
                        }


                        echo json_encode([
                            "message" => "Columns created",
                            "id" => $id,
                            "Errors" => $errors
                        ]);

                    }
                    else{
                        http_response_code(422);
                        echo json_encode([
                        "Errors" => $errors
                    ]);

                    }


                    break;

                default:
                    http_response_code(405);
                    break;
            }

        }

  
        private function getCreateValidationErrors(array $data): array{

            $column_errors = [];
            $successful = [];
            $final_array = [];

            if(empty($data)){
                http_response_code(422);
                echo json_encode(["error" => "Array is empty"]);
            }


            if(array_keys($data) === (range(0, count($data) - 1) === false)){
                http_response_code(422);
                echo json_encode(["error" => "Expecting array of elements."]);
            }
            else{

                foreach($data as $column){

                    $errors = [];

                    if(empty($column["dataset_id"])){
                        $errors[] = "Dataset is required";
                    }
                    else{
                        if (filter_var($column["dataset_id"], FILTER_VALIDATE_INT) === false){
                            $errors[] = "Dataset's id must be a integer";
                        }
                    }

                    if(empty($column["name"])){
                        $errors[] = "Column name is required";
                    }

                    if(empty($column["type"])){
                        $errors[] = "Column type is required";
                    }

                    if(empty($column["key_word"])){
                        $errors[] = "Key word id is required";
                    }
                    else{
                        if (filter_var($column["key_word"], FILTER_VALIDATE_INT) === false){
                            $errors[] = "Key word's id must be a integer";
                        }
                    }

                    if (!empty($errors)){
                        $column_errors[] = $errors;
                    }
                    else{
                        $successful[] = $column;
                    }
                }

                $final_array["errors"] = $column_errors;
                $final_array["succesful"] = $successful;

                return $final_array;

            }

        }

        private function getUpdateValidations(array $data): array{
            $errors = [];
            $not_null = [];

            $final_array = [];

            if(array_key_exists("dataset_id", $data)){

                if(empty($data["dataset_id"])){
                    $errors[] = "Dataset ID can't be empty";
                }
                else{

                    if (filter_var($data["dataset_id"], FILTER_VALIDATE_INT) === false){
                        $errors[] = "Dataset's id must be a integer";
                    }
                    else{
                        $not_null["dataset_id"] = $data["dataset_id"];
                    }
                    
                }

            }

            if(array_key_exists("name", $data)){

                if(empty($data["name"])){
                    $errors[] = "Column name can't be empty";
                }
                else{
                    $not_null["column_name"] = $data["name"];
                }

            }

            if(array_key_exists("type", $data)){

                if(empty($data["type"])){
                    $errors[] = "Column type can't be empty";
                }
                else{
                    $not_null["column_type"] = $data["type"];
                }

            }

            if(array_key_exists("key_word", $data)){

                if(empty($data["key_word"])){
                    $errors[] = "Key Word's ID can't be empty";
                }
                else{

                    if (filter_var($data["key_word"], FILTER_VALIDATE_INT) === false){
                        $errors[] = "Key Word's id must be a integer";
                    }
                    else{
                        $not_null["key_word_id"] = $data["key_word"];
                    }
                    
                }

            }

            $final_array["errors"] = $errors;
            $final_array["not_null"] = $not_null;

            return $final_array;

        }

    }

?>