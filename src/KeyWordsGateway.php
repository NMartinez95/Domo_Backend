<?php

    class KeyWordsGateway{

        private PDO $conn;
        private string $tablename = "key_words";

        public function __construct(Database $database){
            $this->conn = $database->getConnection();
        }
        
        public function get_all(): array{

            $tablename = $this->tablename;

            $sql = "SELECT * FROM $tablename";

            $query = $this->conn->query($sql);

            $data = [];

            while($row = $query->fetch(PDO::FETCH_ASSOC)){
                $data[] = $row;
            }

            return $data;

        }

        public function create(array $data): string{
            
            $tablename = $this->tablename;

            $sql = "INSERT INTO $tablename (key_word, key_word_description)
                    VALUES(:key_word, :key_word_description)";

            $stmt = $this->conn->prepare($sql);

            $stmt->bindValue(":key_word", $data["key_word"], PDO::PARAM_STR);
            $stmt->bindValue(":key_word_description", $data["description"], PDO::PARAM_STR);

            $stmt->execute();

            return $this->conn->lastInsertId();
        }

        public function get_record(string $id){

            $tablename = $this->tablename;

            $sql = "SELECT * FROM $tablename WHERE key_word_id = :id";

            $stmt = $this->conn->prepare($sql);

            $stmt->bindValue(":id", $id, PDO::PARAM_INT);

            $stmt->execute();

            $data = $stmt->fetch(PDO::FETCH_ASSOC);

            return $data;

        }

        public function update_record(array $data, string $id){
            $tablename = $this->tablename;

            $sql_update = "";

            $sql = "UPDATE $tablename SET ";

            foreach($data as $key => $value){
                $sql.= $key."=:".$key.",";
            }

            $sql = substr($sql, 0, -1);

            $sql .= " WHERE key_word_id = :id";

            $stmt = $this->conn->prepare($sql);

            if(array_key_exists("key_word", $data)){
                $stmt->bindValue(":key_word", $data["key_word"], PDO::PARAM_STR);
            }

            if(array_key_exists("key_word_description", $data)){
                $stmt->bindValue(":key_word_description", $data["key_word_description"], PDO::PARAM_STR);
            }

            $stmt->bindValue(":id", $id, PDO::PARAM_INT);

            $stmt->execute();

            return $stmt->rowCount();  
        }

        public function delete_record(string $id){

            $tablename = $this->tablename;

            $sql = "DELETE FROM $tablename WHERE key_word_id = :id";

            $stmt = $this->conn->prepare($sql);

            $stmt->bindValue(":id", $id, PDO::PARAM_INT);

            $stmt->execute();

            return $stmt->rowCount();

        }

    }

?>