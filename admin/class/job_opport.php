<?php

require_once 'database.php';

class job_opport {

    public $id;
    public $date;
    public $photoName;
    public $path;
    public $tmpName;
    public $info_eng;
    public $info_ar;
    public $title_eng;
    public $title_ar;
    public $shortDes_eng;
    public $shortDes_ar;
    public $index_num;

    public function fetchAll() {
        $database = new database();
        $database->performQuery("select * from job_opport order by index_num DESC");
        $speakers = $database->fetchAll();
        return !empty($speakers) ? $speakers : FALSE;
        echo "<pre>";
        print_r($speakers);
    }

    public function pagination($offset, $limit) {
        $database = new database();
        $database->performQuery("select * from job_opport limit $limit offset $offset");
        return $database->fetchAll();
    }

    public function countImages() {
        $database = new database();
        $database->performQuery("select count(*) as count from job_opport");
        return $database->fetchAll();
    }

    public function fetchById($id) {
        $database = new database();
        $database->performQuery("select * from job_opport where id = $id");
        $photoSet = $database->fetchAll();
        return !empty($photoSet) ? $photoSet : FALSE;
    }

    public function create() {
         $dataid = new database();
        $dataid->performQuery("SELECT MAX(page_id) FROM pages");
        $check_id = $dataid->fetchAll();
        if ($check_id) {
            //print_r($check_id);
            $id_num = $check_id[0]['MAX(page_id)'] + 1;
        } else {
            $id_num = 0;
        }
        $this->page_id = $id_num;
         
        $dataPage = new database();
        $query = "insert into pages(page_id,text_eng , text_ar) values(
                      '$this->page_id', '$this->info_eng', '$this->info_ar')";
        $dataPage->performQuery($query);
if(!empty($this->photoName))   
        move_uploaded_file($this->tmpName, $this->path . $this->photoName); 
            //create record in DB   
            $database = new database();
            $query = "insert into job_opport(page_id , date , info_eng, info_ar, title_eng, title_ar ,shortDes_eng, shortDes_ar ,index_num) 
                values( '$this->page_id', '$this->date', '$this->info_eng', '$this->info_ar', '$this->title_eng', '$this->title_ar','$this->shortDes_eng', '$this->shortDes_ar',"
                    . " '$this->index_num')";
            $database->performQuery($query);
            return $database->lastInsertedId() ? $database->lastInsertedId() : FALSE;
        }
    

    public function delete($id) {
        $database = new database();
        $database->performQuery("delete from job_opport where id = $id");
        return TRUE;
    }

    public function update($id) {
        $database = new database();
        $query = "update job_opport set date = '$this->date',
                  info_eng = '$this->info_eng',
                  info_ar     = '$this->info_ar',
                  shortDes_eng  = '$this->shortDes_eng',
                  shortDes_ar  = '$this->shortDes_ar',
                  title_eng  = '$this->title_eng',
                  title_ar  = '$this->title_ar',
                  index_num  = '$this->index_num'
                  where id = $id";
        $database->performQuery($query);
        return TRUE;
    }

}

?>
