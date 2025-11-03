<?php
require_once 'database.php';

class slide{  
    
    public $id;
    public $photoName;

    public $caption_eng;
    public $caption_ar;
    public $error;
    public $tmpname;
    public $path;
    public $index_num;

    public function fetchAll(){
        $database = new database();
        $database->performQuery("select * from slide ORDER BY index_num");
        $photoSet = $database->fetchAll();
        return !empty($photoSet)? $photoSet : FALSE;
        echo "<pre>";
        print_r($photoSet);
    }
        public function pagination($offset,$limit){
         $database = new database();
         $database->performQuery("select * from slide limit $limit offset $offset");
         return $database->fetchAll();
    }
        public function countImages(){
        $database = new database();
         $database->performQuery("select count(*) as count from slide");
         return $database->fetchAll();
    }
    public function fetchById($id){
        $database = new database();
        $database->performQuery("select * from slide where id = $id");
        $photoSet = $database->fetchAll();
        return !empty($photoSet)? $photoSet : FALSE;
    }
    public function create(){

        
        if(move_uploaded_file($this->tmpName, $this->path.$this->photoName)){
         //create record in DB   
            $database = new database();
            $query = "insert into slide(photoName, caption_eng, caption_ar, image_url, index_num) values(
                      '$this->photoName', '$this->caption_eng',  '$this->caption_ar','$this->path', '$this->index_num')";
            $database->performQuery($query);
            return $database->lastInsertedId() ? $database->lastInsertedId() : FALSE; 
        }
    }
    public function delete($id){
        $database = new database();
        $database->performQuery("delete from slide where id = $id");
        return TRUE;
    }
    public function update($id){
        $database = new database();
        $query = "update slide set caption_eng = '$this->caption_eng',
                  caption_ar = '$this->caption_ar',
                  index_num = '$this->index_num'
                  where id = $id";  
        $database->performQuery($query);
       return TRUE;
        
    }  
}

?>
