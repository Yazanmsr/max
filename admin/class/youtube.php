<?php
require_once 'database.php';

class video{  
    
    public $id;
    public $video_name;
    public $caption_eng;
    public $caption_ar;
    public $youtube_embed;
    public $index_num;

    public function fetchAll(){

        $database = new database();
        $database->performQuery("select * from videos ORDER BY index_num");
        $photoSet = $database->fetchAll();
        return !empty($photoSet)? $photoSet : FALSE;
        echo "<pre>";
        print_r($photoSet);
    }
        public function pagination($offset,$limit){
         $database = new database();
         $database->performQuery("select * from videos limit $limit offset $offset");
         return $database->fetchAll();
    }
        public function countImages(){
        $database = new database();
         $database->performQuery("select count(*) as count from videos");
         return $database->fetchAll();
    }
    public function fetchById($id){
        $database = new database();
        $database->performQuery("select * from videos where id = $id");
        $photoSet = $database->fetchAll();
        return !empty($photoSet)? $photoSet : FALSE;
    }
    public function create(){
         //create record in DB   
            $database = new database();
            $query = "insert into videos(caption_eng, caption_ar, youtube_embed, index_num) values(
                       '$this->caption_eng', '$this->caption_ar', '$this->youtube_embed', '$this->index_num')";
            $database->performQuery($query);
            return $database->lastInsertedId() ? $database->lastInsertedId() : FALSE; 
        
    }
    public function delete($id){
        $database = new database();
        $database->performQuery("delete from videos where id = $id");
        return TRUE;
    }
    public function update($id){
        $database = new database();
        $query = "update videos set caption_eng = '$this->caption_eng',
                  caption_ar = '$this->caption_ar',
                  index_num = '$this->index_num'
                  where id = $id";  
        $database->performQuery($query);
       return TRUE;  
    }  
}

?>
