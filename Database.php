<?php

class Database
{
    private $host   = "localhost";
    private $user   = "root";
    private $pass   = "";          // Laragon default: password kosong
    private $dbname = "simaset";
    private $conn;

    public function connect()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        $this->conn->set_charset("utf8mb4");
        return $this->conn;
    }

    
    public function close()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
