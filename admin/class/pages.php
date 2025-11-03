<?php

require_once 'database.php';

class pages {

    public $id;
    public $page_id;
    public $text_eng;
    public $text_ar;
    public $seo_eng;
    public $seo_ar;

    public function countImages() {
        $database = new database();
        $database->performQuery("select count(*) as count from pages");
        return $database->fetchAll();
    }

    public function fetchById($id) {
        $database = new database();
        $database->performQuery("select * from pages where page_id = $id");
        $photoSet = $database->fetchAll();
        return !empty($photoSet) ? $photoSet : FALSE;
    }

    public function create($file) {

        $this->page_id = $file;  
        $database = new database();
        $query = "insert into pages(page_id,text_eng , text_ar,seo_eng , seo_ar) values(
                      '$this->page_id', '$this->text_eng', '$this->text_ar','$this->seo_eng', '$this->seo_ar')";
        $database->performQuery($query);
        return $database->lastInsertedId() ? $database->lastInsertedId() : FALSE;
    }

    public function delete($id) {
        $database = new database();
        $database->performQuery("delete from pages where id = $id");
        return TRUE;
    }

    public function update($id) {
        $database = new database();
        $query = "update pages set text_eng  = '$this->text_eng',
                  text_ar  = '$this->text_ar',
                  seo_eng  = '$this->seo_eng',
                  seo_ar  = '$this->seo_ar'
                  where page_id = $id";
        $database->performQuery($query);
        return TRUE;
    }

}



