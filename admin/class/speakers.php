<?php

require_once 'database.php';

class speakers {

    public $id;
    public $photoName;
    public $path;
    public $tmpName;
    public $name_eng;
    public $name_ar;
    public $position_eng;
    public $position_ar;
    public $info_eng;
    public $info_ar;
    public $facebook_link;
    public $linkedin_link;
    public $twitter_link;
    public $google_link;

    public function fetchAll() {
        $database = new database();
        $database->performQuery("select * from speakers");
        $speakers = $database->fetchAll();
        return !empty($speakers) ? $speakers : FALSE;
        echo "<pre>";
        print_r($speakers);
    }

    public function pagination($offset, $limit) {
        $database = new database();
        $database->performQuery("select * from speakers limit $limit offset $offset");
        return $database->fetchAll();
    }

    public function countImages() {
        $database = new database();
        $database->performQuery("select count(*) as count from speakers");
        return $database->fetchAll();
    }

    public function fetchById($id) {
        $database = new database();
        $database->performQuery("select * from speakers where id = $id");
        $photoSet = $database->fetchAll();
        return !empty($photoSet) ? $photoSet : FALSE;
    }

    public function create() {

if(!empty($this->photoName))   
        move_uploaded_file($this->tmpName, $this->path . $this->photoName); 
            //create record in DB   
            $database = new database();
            $query = "insert into speakers(name_eng, name_ar, position_eng, position_ar , info_eng ,
                info_ar , image_url , photoName , facebook_link , linkedin_link , twitter_link , google_link) 
                values( '$this->name_eng', '$this->name_ar', '$this->position_eng', '$this->position_ar',"
                    . " '$this->info_eng', '$this->info_ar', '$this->path' , '$this->photoName' "
                    . ", '$this->facebook_link', '$this->linkedin_link', '$this->twitter_link', '$this->google_link')";
            $database->performQuery($query);
            return $database->lastInsertedId() ? $database->lastInsertedId() : FALSE;
        }
    

    public function delete($id) {
        $database = new database();
        $database->performQuery("delete from speakers where id = $id");
        return TRUE;
    }

    public function update($id) {
        $database = new database();
        $query = "update speakers set name_eng = '$this->name_eng',
                  name_ar     = '$this->name_ar',
                  position_eng  = '$this->position_eng',
                  position_ar  = '$this->position_ar',
                  info_eng  = '$this->info_eng',
                  info_ar  = '$this->info_ar',
                  image_url  = '$this->path.$this->photoName', 
                  photoName  = '$this->photoName',
                  facebook_link  = '$this->facebook_link',
                  linkedin_link  = '$this->linkedin_link',
                  twitter_link  = '$this->twitter_link',
                  google_link  = '$this->google_link'
                  where id = $id";
        $database->performQuery($query);
        return TRUE;
    }

}

?>
