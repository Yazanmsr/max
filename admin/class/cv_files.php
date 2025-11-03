<?php

require_once 'database.php';

class cv_files {

    public $id;
    public $fileName;
    public $applicant_name;
    public $applicant_email;
    public $error;
    public $tmpname;
    public $path;
    public $phone;
    
    public $uploaded_time;
    public $need_job;
    

    public function fetchAll() {
        $database = new database();
        $database->performQuery("select * from cv_files ORDER BY uploaded_time");
        $photoSet = $database->fetchAll();
        return !empty($photoSet) ? $photoSet : FALSE;
        echo "<pre>";
        print_r($photoSet);
    }

    public function pagination($offset, $limit) {
        $database = new database();
        $database->performQuery("select * from cv_files limit $limit offset $offset");
        return $database->fetchAll();
    }

    public function countImages() {
        $database = new database();
        $database->performQuery("select count(*) as count from cv_files");
        return $database->fetchAll();
    }

    public function fetchById($id) {
        $database = new database();
        $database->performQuery("select * from cv_files where id = $id");
        $photoSet = $database->fetchAll();
        return !empty($photoSet) ? $photoSet : FALSE;
    }

    public function create() {
        $this->path = "/data/cvFiles/";
        
         if (!file_exists($this->path)) {
    mkdir($this->path , 0777, true);
}
    
          $database = new database();
          
          
        if (move_uploaded_file($this->tmpName, $this->path . $this->fileName)) {
           
            //create record in DB   
         
            $query = "insert into cv_files(fileName, applicant_name, applicant_email, file_url, phone, uploaded_time, need_job) values(
                      '$this->fileName', '$this->applicant_name', '$this->applicant_email', '$this->path', '$this->phone', '$this->uploaded_time', '$this->need_job')";
            $database->performQuery($query);
            return $database->lastInsertedId() ? $database->lastInsertedId() : FALSE;
        }
    }

    public function delete($id) {
        $database = new database();
        $database->performQuery("delete from cv_files where id = $id");
        return TRUE;
    }




}

?>
