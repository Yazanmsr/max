<?php

require_once 'database.php';

class subscribe {

    public $id;
    public $mobile_num;
    public $email_sub;
    public $date;

    
 

    public function fetchAllMobile() {
        $database = new database();
        $database->performQuery("select * from mobile_nums ORDER BY id DESC");
        $result = $database->fetchAll();
        return !empty($result) ? $result : FALSE;
        echo "<pre>";
        print_r($result);
    }
    public function fetchAllEmail() {
        $database = new database();
        $database->performQuery("select * from email_subs ORDER BY id DESC");
        $result = $database->fetchAll();
        return !empty($result) ? $result : FALSE;
        echo "<pre>";
        print_r($result);
    }
public function deleteEmail($id) {
        $database = new database();
        $database->performQuery("delete from email_subs where id = $id");
        return TRUE;
    }
    public function deleteMobile($id) {
        $database = new database();
        $database->performQuery("delete from mobile_nums where id = $id");
        return TRUE;
    }
        public function CreateMobile() { 
            $database = new database();
            $query = "insert into mobile_nums(mobile_num, date) 
                values( '$this->mobile_num', '$this->date')";
            $database->performQuery($query);
            return $database->lastInsertedId() ? $database->lastInsertedId() : FALSE;
        }
    public function CreateEmail() { 
            $database = new database();
            $query = "insert into email_subs(email_sub, date) 
                values( '$this->email_sub', '$this->date')";
            $database->performQuery($query);
            return $database->lastInsertedId() ? $database->lastInsertedId() : FALSE;
        }

}
?>


