<?php

require_once 'database.php';

class news {

    public $id;
    public $date;
    public $photoName;
    public $path;
    public $tmpName;
    public $info_eng;
    public $info_ar;
    public $link_eng;
    public $link_ar;
    public $index_num;

    public function fetchAll() {
        $database = new database();
        $database->performQuery("select * from news order by date DESC");
        $speakers = $database->fetchAll();
        return !empty($speakers) ? $speakers : FALSE;
        echo "<pre>";
        print_r($speakers);
    }

    public function pagination($offset, $limit) {
        $database = new database();
        $database->performQuery("select * from news limit $limit offset $offset");
        return $database->fetchAll();
    }

    public function countImages() {
        $database = new database();
        $database->performQuery("select count(*) as count from news");
        return $database->fetchAll();
    }

    public function fetchById($id) {
        $database = new database();
        $database->performQuery("select * from news where id = $id");
        $photoSet = $database->fetchAll();
        return !empty($photoSet) ? $photoSet : FALSE;
    }

    public function create() {

if(!empty($this->photoName))   
        move_uploaded_file($this->tmpName, $this->path . $this->photoName); 
            //create record in DB   
            $database = new database();
            $query = "insert into news(date , info_eng, info_ar, link_eng, link_ar ,index_num) 
                values( '$this->date', '$this->info_eng', '$this->info_ar', '$this->link_eng', '$this->link_ar',"
                    . " '$this->index_num')";
            $database->performQuery($query);
            return $database->lastInsertedId() ? $database->lastInsertedId() : FALSE;
        }
    

    public function delete($id) {
        $database = new database();
        $database->performQuery("delete from news where id = $id");
        return TRUE;
    }

    public function update($id) {
        $database = new database();
        $query = "update news set date = '$this->date',
                  info_eng = '$this->info_eng',
                  info_ar     = '$this->info_ar',
                  link_eng  = '$this->link_eng',
                  link_ar  = '$this->link_ar',
                  index_num  = '$this->index_num'
                  where id = $id";
        $database->performQuery($query);
        return TRUE;
    }

}

?>
