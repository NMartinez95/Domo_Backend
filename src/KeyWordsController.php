<?php

    class KeyWordsController{

        private KeyWordsGateway $gateway;

        public function __construct(KeyWordsGateway $gateway){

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

            $key_word = $this->gateway->get_record($id);

            if(!$key_word){
                http_response_code(404);
                echo json_encode(["message" => "Key Word not found"]);
                return;
            }

            switch($method){

                case "GET":
                    echo json_encode($key_word);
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
                        "message" => "Key Word $id updated",
                        "rows" => $rows
                    ]);

                    break;


                case "DELETE":
                    $rows = $this->gateway->delete_record($id);

                    echo json_encode([
                        "message" => "Key Word $id was deleted",
                        "rows" => $rows
                    ]);

                    break;

                default:
                    http_response_code(405);
                    break;

            }

        }


        private function processCollectionRequest(string $method): void{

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

            if(empty($data["key_word"])){
                $errors[] = "Key Word is required";
            }

            if(empty($data["description"])){
                $errors[] = "Description is required";
            }

            return $errors;

        }

        private function getUpdateValidations(array $data): array{
            $errors = [];
            $not_null = [];

            $final_array = [];

            if(array_key_exists("key_word", $data)){
                if(empty($data["key_word"])){
                    $errors[] = "Key Word can't be empty";
                }
                else{
                    $not_null["key_word"] = $data["key_word"];
                }
            }

            if(array_key_exists("description", $data)){
                if(empty($data["description"])){
                    $errors[] = "Description can't be empty";
                }
                else{
                    $not_null["key_word_description"] = $data["description"];
                }
            }

            $final_array["errors"] = $errors;
            $final_array["not_null"] = $not_null;

            return $final_array;

        }

    }

?>