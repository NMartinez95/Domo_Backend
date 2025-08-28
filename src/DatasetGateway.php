<?php 

    class DatasetGateway{

        private PDO $conn;
        private string $tablename = "dataset";
        private string $tablename2 = "dept";
        private string $tablename3 = "owners";

        public function __construct(Database $database){
            $this->conn = $database->getConnection();
        }

        public function get_all(): array{

            $tablename = $this->tablename;
            $tablename2 = $this->tablename2;
            $tablename3 = $this->tablename3;

            $sql = "SELECT A.dataset_name, A.dataset_description, B.department_name, C.owner_name FROM $tablename AS A 
                    LEFT JOIN $tablename2 AS B ON A.dataset_department = department_id
                    LEFT JOIN $tablename3 AS C ON A.dataset_owner = C.owner_id";

            $query = $this->conn->query($sql);

            $data = [];

            while($row = $query->fetch(PDO::FETCH_ASSOC)){
                $data[] = $row;
            }

            return $data;

        }

        public function create(array $data) : string{

            $sql = "INSERT INTO dataset (dataset_name, dataset_description, dataset_department, dataset_owner)
                    VALUES (:dataset_name, :dataset_description, :dataset_department, :dataset_owner)";

            $stmt = $this->conn->prepare($sql);

            $stmt->bindValue(":dataset_name", $data["name"], PDO::PARAM_STR);
            $stmt->bindValue(":dataset_description", $data["description"], PDO::PARAM_STR);
            $stmt->bindValue(":dataset_department", $data["department"], PDO::PARAM_INT);
            $stmt->bindValue(":dataset_owner", $data["owner"], PDO::PARAM_INT);

            $stmt->execute();

            return $this->conn->lastInsertId();


        }

        public function get_record(string $id){

            $tablename = $this->tablename;
            $tablename2 = $this->tablename2;
            $tablename3 = $this->tablename3;

            $sql = "SELECT A.dataset_name, A.dataset_description, B.department_name, C.owner_name FROM $tablename AS A 
                    LEFT JOIN $tablename2 AS B ON A.dataset_department = department_id
                    LEFT JOIN $tablename3 AS C ON A.dataset_owner = C.owner_id
                    WHERE dataset_id = :id";

            $stmt = $this->conn->prepare($sql);

            $stmt->bindValue(":id", $id, PDO::PARAM_INT);

            $stmt->execute();

            $data = $stmt->fetch(PDO::FETCH_ASSOC);

            return $data;

        }

        public function update_record(array $data, string $id){

            $sql_update = "";

            $sql = "UPDATE dataset SET ";
            
            foreach($data as $key => $value){
                $sql.= $key."=:".$key.",";
            }

            $sql = substr($sql, 0, -1);

            $sql .= " WHERE dataset_id = :id";

            $stmt = $this->conn->prepare($sql);


            if(array_key_exists("dataset_name", $data)){
                $stmt->bindValue(":dataset_name", $data["dataset_name"], PDO::PARAM_STR);
            }

            if(array_key_exists("dataset_description", $data)){
                $stmt->bindValue(":dataset_description", $data["dataset_description"], PDO::PARAM_STR);
            }

            if(array_key_exists("dataset_department", $data)){
                $stmt->bindValue(":dataset_department", $data["dataset_department"], PDO::PARAM_INT);
            }

            if(array_key_exists("dataset_owner", $data)){
                $stmt->bindValue(":dataset_owner", $data["dataset_owner"], PDO::PARAM_INT);
            }

            $stmt->bindValue(":id", $id, PDO::PARAM_INT);

            $stmt->execute();

            return $stmt->rowCount();

        }

        public function delete_record(string $id){
            
            $sql = "DELETE FROM dataset WHERE dataset_id = :id";

            $stmt = $this->conn->prepare($sql);

            $stmt->bindValue(":id", $id, PDO::PARAM_INT);

            $stmt->execute();

            return $stmt->rowCount();

        }

    }


?>