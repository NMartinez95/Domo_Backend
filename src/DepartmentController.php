<?php

    class DepartmentController{
       
        private DepartmentGateway $gateway;

        public function __construct(DepartmentGateway $gateway){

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

        private function processResourceRequest(string $method, string $id): void {

            $dataset = $this->gateway->get_record($id);

            if(!$dataset){
                http_response_code(404);
                echo json_encode(["message" => "Department not found"]);
                return;
            }

            switch($method){
                case "GET":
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
                        "message" => "Department $id updated",
                        "rows" => $rows
                    ]);

                    break;

                case "DELETE":
                    $rows = $this->gateway->delete_record($id);

                    echo json_encode([
                        "message" => "Department $id was deleted",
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
                    echo json_encode($this->gateway->getAll());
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
                        "message" => "Department Created",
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
                $errors[] = "Department name is required";
            }

            return $errors;

        }

        private function getUpdateValidations(array $data): array{
            $errors = [];
            $not_null = [];

            $final_array = [];

            if(array_key_exists("name", $data)){
                if(empty($data["name"])){
                    $errors[] = "Department name can't be empty";
                }
                else{
                    $not_null["department_name"] = $data["name"];
                }
            }

            $final_array["errors"] = $errors;
            $final_array["not_null"] = $not_null;

            return $final_array;

        }


    }

?>