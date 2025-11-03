<?php

require_once 'database.php';

class members {

    public $id;
    public $photoName;
    public $name_eng;
    public $name_ar;
    public $des_eng;
    public $des_ar;
    public $title_ar;
    public $title_eng;
    public $images_id;
    public $index_num;
    public $error;
    public $tmpname;
    public $path;
    public $archived;
    public $uploaded_time;
    public $type;

    public function fetchAll($a) {
        $database = new database();
        $database->performQuery("select * from members where archived = $a ORDER BY index_num");
        $photoSet = $database->fetchAll();
        return !empty($photoSet) ? $photoSet : FALSE;
        echo "<pre>";
        print_r($photoSet);
    }

    public function fetchmemberImages($a, $t) {
        $database = new database();
        $database->performQuery("select * from gallery where archived = $a and imgType = '$t' ORDER BY index_num");
        $photoSet = $database->fetchAll();
        return !empty($photoSet) ? $photoSet : FALSE;
        echo "<pre>";
        print_r($photoSet);
    }

    public function fetchMainImage($type) {
        $dataindex = new database();
        $dataindex->performQuery("SELECT MIN(index_num) from gallery where imgType = '$type'");
        $checks = $dataindex->fetchAll();

        if ($checks) {
            //print_r($checks);
            $index = $checks[0]['MIN(index_num)'];
        } else {
            $index = 0;
        }
        $database = new database();
        $database->performQuery("select * from gallery where imgType = '$type' and index_num = $index");
        $photoSet = $database->fetchAll();
        return !empty($photoSet) ? $photoSet : FALSE;
    }

    public function pagination($offset, $limit) {
        $database = new database();
        $database->performQuery("select * from gallery limit $limit offset $offset");
        return $database->fetchAll();
    }

    public function countImages() {
        $database = new database();
        $database->performQuery("select count(*) as count from gallery");
        return $database->fetchAll();
    }

    public function fetchById($id) {
        $database = new database();
        $database->performQuery("select * from members where id = $id");
        $photoSet = $database->fetchAll();
        return !empty($photoSet) ? $photoSet : FALSE;
    }

    public function create() {
        $dataindex = new database();
        $dataindex->performQuery("SELECT MAX(index_num) FROM members");
        $checks = $dataindex->fetchAll();

        if ($checks) {
            //print_r($checks);
            $this->index_num = $checks[0]['MAX(index_num)'] + 1;
        } else {
            $this->index_num = 0;
        }
        $dataid = new database();
        $dataid->performQuery("SELECT MAX(id) FROM members");
        $check_id = $dataid->fetchAll();
        if ($check_id) {
            //print_r($check_id);
            $id_num = $check_id[0]['MAX(id)'] + 1;
        } else {
            $id_num = 0;
        }
        $this->images_id = $this->name_eng . $id_num;

        $database = new database();

        $query = "insert into members(name_eng, name_ar, des_eng, des_ar, title_eng, title_ar, images_id, index_num) values(
                      '$this->name_eng', '$this->name_ar', '$this->des_eng', '$this->des_ar', '$this->title_eng',  '$this->title_ar','$this->images_id', '$this->index_num')";
        $database->performQuery($query);
        return $database->lastInsertedId() ? $database->lastInsertedId() : FALSE;
    }
    public function cropImage($maxDim, $source, $dest, $filename) {
        require_once 'functions/cropImage.php';
    }
    public function create_images($file, $typeName,$maxDim) {
        $type = $this->images_id;

        $this->path = "../data/" . $typeName . "/" . $type . "/";
        if (!file_exists($this->path)) {
            mkdir($this->path, 0777, true);
        }
        $this->type = $type;
        $allowed = array('png', 'jpg', 'gif', 'jpeg');

        $filename = basename($file['name']);
        $extension = pathinfo($filename, PATHINFO_EXTENSION);
        $newfilename = time() . ceil(microtime() * 10000) . '.' . $extension;

        if (in_array(strtolower($extension), $allowed) && $file['error'] == 0) {

            $last = time();
            $this->uploaded_time = $last;
            $this->photoName = $newfilename;
            $this->tmpName = $file['tmp_name'];
            if (move_uploaded_file($this->tmpName, $this->path . $this->photoName)) {
                $source_img = $this->path . $this->photoName;
                $destination_img = $this->path . $this->photoName;
                $this->cropImage($maxDim, $source_img, $destination_img, $this->photoName);
                //create record in DB   
                $dataImages = new database();
                $query = "insert into gallery(photoName, image_url, index_num, uploaded_time, imgType) values(
                      '$this->photoName', '$this->path', '$this->index_num', '$this->uploaded_time', '$this->type')";
                $dataImages->performQuery($query);
            }
        }

        return $dataImages->lastInsertedId() ? $dataImages->lastInsertedId() : FALSE;
    }

    public function update_image($file, $images_id, $typeName,$maxDim) {
        $this->path = "../data/" . $typeName . "/" . $images_id . "/";
        if (!file_exists($this->path)) {
            mkdir($this->path, 0777, true);
        }

        $allowed = array('png', 'jpg', 'gif', 'jpeg');
        $filename = basename($file['name']);
        $extension = pathinfo($filename, PATHINFO_EXTENSION);
        $newfilename = time() . ceil(microtime() * 10000) . '.' . $extension;

        if (in_array(strtolower($extension), $allowed) && $file['error'] == 0) {
            $last = time();
            $this->uploaded_time = $last;
            $this->photoName = $newfilename;
            $this->tmpName = $file['tmp_name'];
            if (move_uploaded_file($this->tmpName, $this->path . $this->photoName)) {
                $source_img = $this->path . $this->photoName;
                $destination_img = $this->path . $this->photoName;
                $this->cropImage($maxDim, $source_img, $destination_img, $this->photoName);
                $dataImages = new database();
                $query = "update gallery set photoName = '$this->photoName',
                  uploaded_time = '$this->uploaded_time'
                  where imgType = '$images_id'";
                $dataImages->performQuery($query);
                return TRUE;
            }
        } else {
            return FALSE;
        }
    }

    public function delete($id, $type) {
        $database = new database();
        $database->performQuery("delete from members where id = $id");
        $dataImages = new database();
        $dataImages->performQuery("delete from gallery where imgType = '$type'");
        return TRUE;
    }

    public function archive($id) {
        $database = new database();
        $this->archived = 1;
        $query = "update members set archived = '$this->archived'
                  where id = $id";
        $database->performQuery($query);
        return TRUE;
    }

    public function restore($id) {
        $database = new database();
        $this->archived = 0;
        $query = "update members set archived = '$this->archived'
                  where id = $id";
        $database->performQuery($query);
        return TRUE;
    }

    public function update($id) {

        $database = new database();
        $query = "update members set name_eng = '$this->name_eng',
                  name_ar = '$this->name_ar',
                  des_eng = '$this->des_eng',
                  des_ar = '$this->des_ar',
                  title_ar = '$this->title_ar',
                  title_eng = '$this->title_eng'
                  where id = $id";
        $database->performQuery($query);
        return TRUE;
    }

    public function indexUpdate($id) {

        $database = new database();
        $query = "update members set index_num = '$this->index_num'
                  where id = $id";
        $database->performQuery($query);
        return TRUE;
    }

}
?>

