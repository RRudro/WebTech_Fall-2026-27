<?php 

class Database{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "section_cc";
    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if($this->conn->connect_error)
            {
                die("Database Connection Failed".$this->conn->connect_error);
            }
        $this->conn->set_charset("utf8mb4");
    }

    public function __destruct()
    {
        if($this->conn)
            {
                $this->conn->close();
            }
    }
    
    public function userExist($username, $email)
    {
        $sql = "SELECT id FROM users WHERE username = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        $exist= $stmt->num_rows()>0;
        $stmt->close();
        return $exist;
    }

    public function signup()
    {
        
    }
}

?>