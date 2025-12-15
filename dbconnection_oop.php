<?php
    class DBconnection{
        private string $servername = "localhost";
        private string $username = "root";
        private string $password = "1234";
        private string $dbname = "project_pbd";
        private mysqli $dbconn;

        public function __construct() {
            $this->init_connect(); // langsung koneksi saat objek dibuat
        }

        public function init_connect(): mysqli {
           $this->dbconn = new mysqli(
                $this->servername, 
                $this->username, 
                $this->password, 
                $this->dbname
            );

           if ($this->dbconn->connect_error) {
                die("koneksi gagal: ". $this->dbconn->connect_error);
           }
           return $this->dbconn;
        }

        public function send_query(string $query):array {
            $result = $this->dbconn->query($query);

            if($this->dbconn->error) {
                return ["status"=>"error", "message"=>$this->dbconn->error, "data"=>[]];
            } else if ($result === true) {
                return ["status"=>"success","message"=> "Query executed succesfully","data"=> []];
            } else {
                return ["status"=>"success","message"=> "Query executed succesfully","data"=>
                $result->fetch_all(MYSQLI_ASSOC)];
            }
        }

        public function getConnection():mysqli {
            return $this->dbconn;
        }

        public function close_connection(): void {
            if ($this->dbconn) {
                $this->dbconn->close();
            }
        }
    }
?> 