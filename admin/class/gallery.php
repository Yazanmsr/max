<?php

require_once 'database.php';

class gallery {

    public $id;
    public $photoName;
    public $caption_eng;
    public $caption_ar;
    public $error;
    public $tmpname;
    public $path;
    public $index_num;
    public $archived;
    public $uploaded_time;
    public $type;
    public $website_link;

    public function fetchAll($a, $t) {
        $database = new database();
        $database->performQuery("select * from gallery where archived = $a and imgType = '$t' ORDER BY index_num");
        $photoSet = $database->fetchAll();
        return !empty($photoSet) ? $photoSet : FALSE;
        echo "<pre>";
        print_r($photoSet);
    }

    public function fetchAllimages($offset, $limit) {
        $database = new database();
        $database->performQuery("select * from gallery limit $limit offset $offset");
        $photoSet = $database->fetchAll();
        return !empty($photoSet) ? $photoSet : FALSE;
    }

    public function fetchMainImage($a, $type) {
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
        $database->performQuery("select * from gallery where archived = $a and imgType = '$type' and index_num = '$index'");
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
        $database->performQuery("select * from gallery where id = $id");
        $photoSet = $database->fetchAll();
        return !empty($photoSet) ? $photoSet : FALSE;
    }
    public function cropImage($maxDim, $source, $dest, $filename) {
        require_once 'functions/cropImage.php';
    }

    public function create($type, $typeName, $maxDim) {
        $this->path = "../data/" . $typeName . "/" . $type . "/";
        if (!file_exists($this->path)) {
            mkdir($this->path, 0777, true);
        }
        $database = new database();
        $this->type = $type;
        if (move_uploaded_file($this->tmpName, $this->path . $this->photoName)) {
            $source_img = $this->path . $this->photoName;
            $destination_img = $this->path . $this->photoName;
            copy($this->path . $this->photoName, $this->path . 'zoom-' . $this->photoName);
            $this->cropImage($maxDim, $source_img, $destination_img, $this->photoName);
            $max = $this->getMP();
            for ($g = 0; $g <= 100; $g++) {
                $database = new database();
                $database->performQuery("select * from gallery where index_num = $g and imgType = '$type'");
                $checks = $database->fetchAll();
                if ($checks) {
                    // $i++;
                } else {
                    $this->index_num = $g;

                    break;
                }
            }
            //create record in DB   



            $query = "insert into gallery(photoName, caption_eng, caption_ar, image_url, index_num, uploaded_time, imgType) values(
                      '$this->photoName', '$this->caption_eng', '$this->caption_ar', '$this->path', '$this->index_num', '$this->uploaded_time', '$this->type')";
            $database->performQuery($query);
            return $database->lastInsertedId() ? $database->lastInsertedId() : FALSE;
        }
    }

    public function getMP() {
        $dataPageid = new database();
        $dataPageid->performQuery("SELECT MAX(page_id) FROM pages");
        $checkPage_id = $dataPageid->fetchAll();
        if ($checkPage_id) {
            //print_r($check_id);
            $Pageid_num = $checkPage_id[0]['MAX(page_id)'] + 1;
        } else {
            $Pageid_num = 5;
        }
        return $Pageid_num;
    }

    public function delete($id) {
        $database = new database();
        $database->performQuery("delete from gallery where id = $id");
        return TRUE;
    }

    public function archive($id) {
        $database = new database();
        $this->archived = 1;
        $query = "update gallery set archived = '$this->archived'
                  where id = $id";
        $database->performQuery($query);
        return TRUE;
    }

    public function restore($id) {
        $database = new database();
        $this->archived = 0;
        $query = "update gallery set archived = '$this->archived'
                  where id = $id";
        $database->performQuery($query);
        return TRUE;
    }

    public function update($id) {
        $database = new database();
        $query = "update gallery set caption_eng = '$this->caption_eng',
                  caption_ar = '$this->caption_ar',
                  index_num = '$this->index_num',
                  website_link = '$this->website_link'
                  where id = $id";
        $database->performQuery($query);
        return TRUE;
    }

}

?>
