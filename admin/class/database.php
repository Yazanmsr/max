<?php
require_once 'config.php';
$weblist = array('localhost','maximumpowerjo.com','www.maximumpowerjo.com');
class database{
    public $conn;
    public $lastQuery;
    public $recordSet = array();

    public function __construct() {
        $this->openConnection();
    }

    public function openConnection(){
        $this->conn = mysqli_connect(DBSERVER, DBUSER, DBPASS, DBNAME);
        $this->conn->set_charset("utf8");
        if(!$this->conn){
            die("Cannot Connect to Server");
        }else{
            //echo "Connection Established";
        }
    }
    
    public function performQuery($query){
        $this->lastQuery = mysqli_query($this->conn, $query);
//        if($this->lastQuery){
//            return $this->lastQuery;
//        }else{
//            return FALSE;
//        }
        return $this->lastQuery ? $this->lastQuery : FALSE;
    }
    
    public function fetchAll(){        
        while ($row = mysqli_fetch_assoc($this->lastQuery)){
            $this->recordSet[] = $row;
        }
        return !empty($this->recordSet) ? $this->recordSet : FALSE;
    }
    // return last auto increment field from database table
    public function lastInsertedId(){
        return mysqli_insert_id($this->conn);
    }
}
