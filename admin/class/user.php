<?php
require_once 'database.php';

class user{    
    
    public $userId;
    public $username;
    public $password;
    public $firstName;
    public $lastName;
    public $lastLogin;
    public $type;
    
    public function fetchAll(){
        $database = new database();
        $database->performQuery("select * from users");
        $userSet = $database->fetchAll();
        return !empty($userSet)? $userSet : FALSE;
    }
    public function fetchById($id){
        $database = new database();
        $database->performQuery("select * from users where user_id = $id");
        $userSet = $database->fetchAll();
        return !empty($userSet)? $userSet : FALSE;
    }
    public function create(){
        $database = new database();
        $this->password = md5($this->password);
        $query = "insert into users(username, password, first_name, last_name ,last_login ,type )
                  values('$this->username', '$this->password', '$this->firstName',
                         '$this->lastName', '$this->lastLogin' , '$this->type')";
        $database->performQuery($query);
        $lastId = $database->lastInsertedId();
        return $lastId ? $lastId : FALSE;
    }
    public function delete($userId){
        $database = new database();
        $database->performQuery("delete from users where user_id = $userId");
        return TRUE;
    }
    public function update($userId){
        $database = new database($userId);
        $this->password = md5($this->password);
        $query = "update users set username = '$this->username',
                  first_name = '$this->firstName',
                  last_name  = '$this->lastName',
                  type  = '$this->type'
                  where user_id = $userId";               
        $database->performQuery($query);
        return TRUE;
        
    }
        public function update_pass($userId){
        $database = new database($userId);
        $this->password = md5($this->password);
        $query = "update users set  password   = '$this->password'
                  where user_id = $userId";               
        $database->performQuery($query);
        return TRUE;
        
    }
        public function updateLogin($userId){
        $database = new database($userId);
        $query = "update users set last_login = '$this->lastLogin'   
                  where user_id = $userId";               
        $database->performQuery($query);
        return TRUE;
        
    }
    public static function auth($user, $pass){
        $database = new database();
        $username = mysqli_real_escape_string($database->conn , $user);
        $password = md5(mysqli_real_escape_string($database->conn , $pass));
        $database->performQuery("select user_id from users where username = '$username'
                                 and password = '$password'");
        $userSet = $database->fetchAll();
        return !empty($userSet) ? $userSet : FALSE;
        
    }
    public static function check_pass($user, $pass){
        $database = new database();
        
        $pass = md5(mysqli_real_escape_string($database->conn , $pass));
        $database->performQuery("select * from users where user_id = '$user'
                                 and password = '$pass'");
        $userSet = $database->fetchAll();
        return !empty($userSet) ? $userSet : FALSE;
        
    }
}

//$x = new user();
//
//$x->username  = "ahmad";
//$x->password  = "123456";
//$x->firstName = "mohammad";
//$x->lastName  = "hafez";
//
////echo $x->create();
//
//var_dump(user::auth('admin', '123'));
?>
