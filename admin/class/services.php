<?php

require_once 'database.php';

class service { 
    public $id;
    public $ServiceName_eng;
    public $ServiceName_ar;
    public $ServiceDes_eng;
    public $ServiceDes_ar;
    public $buttonName_eng;
    public $buttonName_ar;
    public $buttonDes_eng;
    public $buttonDes_ar;
    public $photoName;
    public $page_id;
    public $index_num;
    public $images_id;
    public $error;
    public $tmpname;
    public $path;
    public $archived;
    public $uploaded_time;
    public $type;
    
    
        public function fetchAllItemsPac($a) {
        $database = new database();
        $database->performQuery("select * from service_items where service_id = '$a' ORDER BY id");
        $photoSet = $database->fetchAll();
        return !empty($photoSet) ? $photoSet : FALSE;
        echo "<pre>";
        print_r($photoSet);
    }
        public function fetchAllpac() {
        $database = new database();
        $database->performQuery("select * from services_def ORDER BY index_num");
        $photoSet = $database->fetchAll();
        return !empty($photoSet) ? $photoSet : FALSE;
        echo "<pre>";
        print_r($photoSet);
    }
            public function fetchAllactive($a) {
        $database = new database();
        $database->performQuery("select * from services_def where archived = '$a' ORDER BY index_num");
        $photoSet = $database->fetchAll();
        return !empty($photoSet) ? $photoSet : FALSE;
        echo "<pre>";
        print_r($photoSet);
    }
    public function deleteType($id) {
        $database = new database();
        $database->performQuery("delete from items_type where id = $id");
        return TRUE;
    }
    public function fetchItemsByType($a ,$type) {
        $database = new database();
        $database->performQuery("select * from items where archived = $a and type_id = '$type' ORDER BY index_num");
        $photoSet = $database->fetchAll();
        return !empty($photoSet) ? $photoSet : FALSE;
        echo "<pre>";
        print_r($photoSet);
    }
        public function fetchItemsByTypeC($type) {
        $database = new database();
        $database->performQuery("select * from items where type_id = $type ORDER BY index_num");
        $photoSet = $database->fetchAll();
        return !empty($photoSet) ? $photoSet : FALSE;
        echo "<pre>";
        print_r($photoSet);
    }

    public function fetchItemImages($a, $t) {
        $database = new database();
        $database->performQuery("select * from gallery where archived = $a and imgType = '$t' ORDER BY index_num");
        $photoSet = $database->fetchAll();
        return !empty($photoSet) ? $photoSet : FALSE;
        echo "<pre>";
        print_r($photoSet);
    }
    public function fetchHotelById($id) {
        $database = new database();
        $database->performQuery("select * from hotels where id = $id");
        $photoSet = $database->fetchAll();
        return !empty($photoSet) ? $photoSet : FALSE;
    }
        public function fetchServiceById($id) {
        $database = new database();
        $database->performQuery("select * from services_def where id = '$id'");
        $photoSet = $database->fetchAll();
        return !empty($photoSet) ? $photoSet : FALSE;
    }
    public function fetchMainImage($type) {
        $dataindex = new database();
        $dataindex->performQuery("SELECT MIN(index_num) from gallery where imgType = '$type'");
        $checks = $dataindex->fetchAll();

        if ($checks) {
            //echo '<pre>';
            //print_r($checks);
            $index = $checks[0]['MIN(index_num)'];
        } else {
            $index = 0;
        }
        $database = new database();
        $database->performQuery("select * from gallery where imgType = '$type' and index_num = '$index'");
        $photoSet = $database->fetchAll();
        return !empty($photoSet) ? $photoSet : FALSE;
    }

    public function fetchItemById($id) {
        $database = new database();
        $database->performQuery("select * from items where id = $id");
        $photoSet = $database->fetchAll();
        return !empty($photoSet) ? $photoSet : FALSE;
    }
    
    public function update_service($id) {      
        $database = new database();
        $query_update = "update services_def set name_eng = '$this->ServiceName_eng',
                  name_ar = '$this->ServiceName_ar',
                  des_eng = '$this->ServiceDes_eng',
                  des_ar = '$this->ServiceDes_ar',
                  buttonName_eng  = '$this->buttonName_eng',
                  buttonName_ar = '$this->buttonName_ar',
                  buttonDes_eng = '$this->buttonDes_eng',
                  buttonDes_ar = '$this->buttonDes_ar',
                  images_id = '$this->images_id'
                  where id = $id";
       
        $database->performQuery($query_update);
        return TRUE;
    }


    public function create() {
        
        $dataindex = new database();
        $dataindex->performQuery("SELECT MAX(index_num) FROM services_def");
        $checks = $dataindex->fetchAll();

        if ($checks) {
            //print_r($checks);
            $this->index_num = $checks[0]['MAX(index_num)'] + 1;
        } else {
            $this->index_num = 0;
        }
        
        $dataid = new database();
        $dataid->performQuery("SELECT MAX(id) FROM services_def");
        $check_id = $dataid->fetchAll();
        if ($check_id) {
            //print_r($check_id);
            $id_num = $check_id[0]['MAX(id)'] + 1;
        } else {
            $id_num = 0;
        }
        $dataPageid = new database();
        $dataPageid->performQuery("SELECT MAX(page_id) FROM pages");
        $checkPage_id = $dataPageid->fetchAll();
        if ($checkPage_id) {
            //print_r($check_id);
            $Pageid_num = $checkPage_id[0]['MAX(page_id)'] + 1;
        } else {
            $Pageid_num = 5;
        }
        $this->images_id = 'Services'.$id_num;
        $this->page_id = $Pageid_num;
        $database = new database();
        $query = "insert into services_def(name_eng, name_ar, des_eng, des_ar, buttonName_eng, buttonName_ar, buttonDes_eng, buttonDes_ar, page_id, images_id, index_num) values(
                      '$this->ServiceName_eng', '$this->ServiceName_ar', '$this->ServiceDes_eng', '$this->ServiceDes_ar', "
                . " '$this->buttonName_eng', '$this->buttonName_ar', '$this->buttonDes_eng', '$this->buttonDes_ar','$this->page_id', '$this->images_id', '$this->index_num')";
        $database->performQuery($query);
        return $database->lastInsertedId() ? $database->lastInsertedId() : FALSE;
    }
    
  public function create_images($file) {
       
        $this->path = "../data/Services/".$this->images_id."/";
        if (!file_exists($this->path)) {
            mkdir($this->path, 0777, true);
        }
        $this->type = $this->images_id;
        $allowed = array('png', 'jpg', 'gif', 'jpeg');
        
            $filename = basename($file['name']);
            $extension = pathinfo($filename, PATHINFO_EXTENSION);
            $newfilename = time() . ceil(microtime() * 10000) . '.' . $extension;
            $this->index_num = 0;
            if (in_array(strtolower($extension), $allowed) && $file['error'] == 0) {

                $last = time();
                $this->uploaded_time = $last;
                $this->photoName = $newfilename;
                $this->tmpName = $file['tmp_name'];
                if (move_uploaded_file($this->tmpName, $this->path . $this->photoName)) {

                    //create record in DB   
                    $dataImages = new database();
                    $query = "insert into gallery(photoName, image_url, index_num, uploaded_time, imgType) values(
                      '$this->photoName', '$this->path', '$this->index_num', '$this->uploaded_time', '$this->type')";
                    $dataImages->performQuery($query);
                }
            }
        
        return $dataImages->lastInsertedId() ? $dataImages->lastInsertedId() : FALSE;
    } 
   

    public function deleteImage($id) {
        $dataImages = new database();
        $dataImages->performQuery("delete from gallery where imgType = '$id'");
        return TRUE;
    }
     public function deleteService($id) {
        $database = new database();
        $database->performQuery("delete from services_def where id = $id");
        $dataImages = new database();
        return TRUE;
    }

    public function archive($id) {
        $database = new database();
        $this->archived = 1;
        $query = "update services_def set archived = '$this->archived'
                  where id = $id";
        $database->performQuery($query);
        return TRUE;
    }

    public function restore($id) {
        $database = new database();
        $this->archived = 0;
        $query = "update services_def set archived = '$this->archived'
                  where id = $id";
        $database->performQuery($query);
        return TRUE;
    }

        public function indexUpdate($id) {

        $database = new database();
        $query = "update services_def set index_num = '$this->index_num'
                  where id = $id";
        $database->performQuery($query);
        return TRUE;
    }

}
?>

