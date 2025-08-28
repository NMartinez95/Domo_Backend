<?php 

    class DatasetColumnsGateway{

        private PDO $conn;
        private string $tablename = "dataset_columns";
        private string $tablename2 = "dataset";
        private string $tablename3 = "key_words";

        public function __construct(Database $database){
            $this->conn = $database->getConnection();
        }

        public function get_all(): array{

            $tablename = $this->tablename;
            $tablename2 = $this->tablename2;
            $tablename3 = $this->tablename3;

            $sql = "SELECT B.dataset_name, A.column_name, A.column_type, C.key_word FROM $tablename AS A 
                    INNER JOIN $tablename2 AS B ON A.dataset_id = B.dataset_id
                    INNER JOIN $tablename3 AS C ON A.key_word_id = C.key_word_id";

            $query = $this->conn->query($sql);

            $data = [];

            while($row = $query->fetch(PDO::FETCH_ASSOC)){
                $data[] = $row;
            }

            return $data;

        }

        public function get_all_from_dataset(string $dataset_id): array{

            $tablename = $this->tablename;
            $tablename3 = $this->tablename3;

            $sql = "SELECT A.column_name, A.column_type, B.key_word FROM $tablename AS A
                    INNER JOIN $tablename3 AS B ON A.key_word_id = B.key_word_id
                    WHERE dataset_id = $dataset_id";

            $query = $this->conn->query($sql);

            $data = [];

            while($row = $query->fetch(PDO::FETCH_ASSOC)){
                $data[] = $row;
            }

            return $data;

        }

        public function create_bulk(array $data){

            $insert_ids = [];
            $tablename = $this->tablename;

            $sql = "INSERT INTO $tablename(dataset_id, column_name, column_type, key_word_id)
                    VALUES(:dataset_id, :column_name, :column_type, :key_word_id)";
            
            foreach($data as $column){
                $stmt = $this->conn->prepare($sql);

                $stmt->bindValue(":dataset_id", $column["dataset_id"], PDO::PARAM_INT);
                $stmt->bindValue(":column_name", $column["name"], PDO::PARAM_STR);
                $stmt->bindValue(":column_type", $column["type"], PDO::PARAM_STR);
                $stmt->bindValue(":key_word_id", $column["key_word"], PDO::PARAM_INT);

                $stmt->execute();

                $insert_ids[] = $this->conn->lastInsertId();
            }

            return $insert_ids;

        }

        public function get_record(string $id){

            $tablename = $this->tablename;

            $sql = "SELECT * FROM $tablename WHERE column_id = :id";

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

            $sql .= " WHERE column_id = :id";

            $stmt = $this->conn->prepare($sql);

            if(array_key_exists("dataset_id", $data)){
                $stmt->bindValue(":dataset_id", $data["dataset_id"], PDO::PARAM_INT);
            }

            if(array_key_exists("column_name", $data)){
                $stmt->bindValue(":column_name", $data["column_name"], PDO::PARAM_STR);
            }

            if(array_key_exists("column_type", $data)){
                $stmt->bindValue(":column_type", $data["column_type"], PDO::PARAM_STR);
            }

            if(array_key_exists("key_word_id", $data)){
                $stmt->bindValue(":key_word_id". $data["key_word_id"], PDO::PARAM_INT);
            }

            $stmt->bindValue(":id", $id, PDO::PARAM_INT);

            $stmt->execute();

            return $stmt->rowCount();



        }

        public function delete_record(string $id){

            $tablename = $this->tablename;

            $sql = "DELETE FROM $tablename WHERE column_id = :id";

            $stmt = $this->conn->prepare($sql);

            $stmt->bindValue(":id", $id, PDO::PARAM_INT);

            $stmt->execute();

            return $stmt->rowCount();

        }

        public function delete_all_from_dataset(string $dataset_id){

            $tablename = $this->tablename;

            $sql = "DELETE FROM $tablename WHERE dataset_id = :id";

            $stmt = $this->conn->prepare($sql);

            $stmt->bindValue(":id", $dataset_id, PDO::PARAM_INT);

            $stmt->execute();

            return $stmt->rowCount();
        }


        // public function create(array $data){

        //     $tablename = $this->tablename;

        //     $sql = "INSERT INTO $tablename(dataset_id, column_name, column_type, key_word_id)
        //             VALUES(:dataset_id, :column_name, :column_type, :key_word_id)";

        //     $stmt = $this->conn->prepare($sql);

        //     $stmt->bindValue(":dataset_id", $data["dataset_id"], PDO::PARAM_INT);
        //     $stmt->bindValue(":column_name", $data["name"], PDO::PARAM_STR);
        //     $stmt->bindValue(":column_type", $data["type"], PDO::PARAM_STR);
        //     $stmt->bindValue(":key_word_id", $data["key_word"], PDO::PARAM_INT);

        //     $stmt->execute();

        //     return $this->conn->lastInsertId();

        // }

        // public function createFromDataset(array $data, string $id){

        //     $tablename = $this->tablename;

        //     $sql = "INSERT INTO $tablename(dataset_id, column_name, column_type, key_word_id)
        //             VALUES(:dataset_id, :column_name, :column_type, :key_word_id)";

        //     $stmt = $this->conn->prepare($sql);

        //     $stmt->bindValue(":dataset_id", $id, PDO::PARAM_INT);
        //     $stmt->bindValue(":column_name", $data["name"], PDO::PARAM_STR);
        //     $stmt->bindValue("column_type", $data["type"], PDO::PARAM_STR);
        //     $stmt->bindValue("key_word_id", $data["key_word"], PDO::PARAM_INT);

        //     $stmt->execute();

        //     return $this->conn->lastInsertId();

        // }

    }

?>