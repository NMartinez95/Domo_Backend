<?php

    class OwnerGateway{
        
        private PDO $conn;
        private string $tablename = "owners";

        public function __construct(Database $database){
            $this->conn = $database->getConnection();
        }

        public function getAll(): array{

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

            $sql = "INSERT INTO $tablename (owner_name, owner_email) VALUES (:owner_name, :owner_email)";

            $stmt = $this->conn->prepare($sql);

            $stmt->bindValue(":owner_name", $data["name"], PDO::PARAM_STR);
            $stmt->bindValue(":owner_email", $data["email"], PDO::PARAM_STR);

            $stmt->execute();

            return $this->conn->lastInsertId();

        }

        public function get_record(string $id){

            $tablename = $this->tablename;

            $sql = "SELECT * FROM $tablename WHERE owner_id = :id";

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

            $sql .= " WHERE owner_id = :id";

            $stmt = $this->conn->prepare($sql);

            if(array_key_exists("owner_name", $data)){
                $stmt->bindValue(":owner_name", $data["owner_name"], PDO::PARAM_STR);
            }

            if(array_key_exists("owner_email", $data)){
                $stmt->bindValue(":owner_email", $data["owner_email"], PDO::PARAM_STR);
            }

            $stmt->bindValue(":id", $id, PDO::PARAM_INT);

            $stmt->execute();

            return $stmt->rowCount();


        }

        public function delete_record(string $id){

            $tablename = $this->tablename;

            $sql = "DELETE FROM $tablename WHERE owner_id = :id";

            $stmt = $this->conn->prepare($sql);

            $stmt->bindValue(":id", $id, PDO::PARAM_INT);

            $stmt->execute();

            return $stmt->rowCount();

        }

    }

?>