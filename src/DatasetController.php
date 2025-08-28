<?php

    class DatasetController{

        private DatasetGateway $gateway;
        private DatasetColumnsGateway $columns_gateway;

        public function __construct(DatasetGateway $gateway, DatasetColumnsGateway $columns_gateway){

            $this->gateway = $gateway;
            $this->columns_gateway = $columns_gateway;

        }

        public function processRequest(string $method, ?string $id): void {
            
            if($id){
                
                if (!ctype_digit($id)) {
                    http_response_code(400);
                    echo json_encode(["message" => "Invalid ID format. Expected an integer."]);
                }
                else{
                    $this->processResourceRequest($method, $id);
                }

                

            }
            else{

                $this->processCollectionRequest($method);

            }

        }

        private function processResourceRequest(string $method, string $id): void {

            $dataset = $this->gateway->get_record($id);

            if(!$dataset){
                http_response_code(404);
                echo json_encode(["message" => "Dataset not found"]);
                return;
            }

            switch($method){
                case "GET":
                    $dataset_columns = $this->columns_gateway->get_all_from_dataset($id);
                    $dataset["Columns"] = $dataset_columns;
                    echo json_encode($dataset);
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
                    $column_rows = $this->columns_gateway->delete_all_from_dataset($id);

                    echo json_encode([
                        "message" => "Dataset $id and its information was deleted",
                        "dataset affected" => $rows,
                        "dataset columns affected" => $column_rows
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

                    $errors = $this->getCreateValidationErrors($data);

                    if(!empty($errors)){
                        http_response_code(422);
                        echo json_encode(["errors" => $errors]);
                        break;
                    }

                    $id = $this->gateway->create($data);

                    http_response_code(201);
                    echo json_encode([
                        "message" => "Dataset created",
                        "id" => $id
                    ]);


                    break;
                
                default:
                    http_response_code(405);
                    break;
            }

        }



        private function getCreateValidationErrors(array $data): array{
            
            $errors = [];

            if(empty($data["name"])){
                $errors[] = "Name is required";
            }

            if(empty($data["description"])){
                $errors[] = "Description is required";
            }

            if(empty($data["department"])){
                $errors[] = "Department is required";
            }else{
                if (filter_var($data["department"], FILTER_VALIDATE_INT) === false){
                    $errors[] = "Department's id must be a integer";
                }
            }

            if(empty($data["owner"])){
                $errors[] = "Owner is required";
            }else{
                if (filter_var($data["owner"], FILTER_VALIDATE_INT) === false){
                    $errors[] = "Owner's id must be a integer";
                }
            }


            return $errors;

        }

        private function getUpdateValidations(array $data): array{
            $errors = [];
            $not_null = [];

            $final_array = [];

            if(array_key_exists("name", $data)){

                if(empty($data["name"])){
                    $errors[] = "Name can't be empty";
                }
                else{
                    $not_null["dataset_name"] = $data["name"];
                }

            }

            if(array_key_exists("description", $data)){

                if(empty($data["description"])){
                    $errors[] = "Description can't be empty";
                }
                else{
                    $not_null["dataset_description"] = $data["description"];
                }

            }

            if(array_key_exists("department", $data)){

                if(empty($data["department"])){
                    $errors[] = "Department can't be empty";
                }
                else{

                    if (filter_var($data["department"], FILTER_VALIDATE_INT) === false){
                        $errors[] = "Department's id must be a integer";
                    }
                    else{
                        $not_null["dataset_department"] = $data["department"];
                    }
                    
                }

            }

            if(array_key_exists("owner", $data)){

                if(empty($data["owner"])){
                    $errors[] = "Owner can't be empty";
                }
                else{

                    if (filter_var($data["owner"], FILTER_VALIDATE_INT) === false){
                        $errors[] = "Owner's id must be a integer";
                    }
                    else{
                        $not_null["dataset_owner"] = $data["owner"];
                    }
                }

            }


            $final_array["errors"] = $errors;
            $final_array["not_null"] = $not_null;

            return $final_array;

        }

    }

 ?>