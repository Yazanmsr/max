<?php

require_once 'database.php';

//require_once 'functions/functions_visits.php';
if (in_array($_SERVER['HTTP_HOST'], $weblist)) {

    class items {

        public $item_id;
        public $TypeName_eng;
        public $TypeName_ar;
        public $have_qty;
        public $category;
        public $categoryAr;
        public $photoName;
        public $main_section;
        public $property_id;
        public $item_date;
        public $ItemName_eng;
        public $ItemName_ar;
        public $ItemDes_ar;
        public $ItemDes_eng;
        public $item_type;
        public $index_num;
        public $images_id;
        public $error;
        public $tmpname;
        public $path;
        public $archived;
        public $uploaded_time;
        public $type;
        public $short_des_eng;
        public $short_des_ar;
        public $sold;
        private $useName;
        private $comment;
        private $email;
        private $commTime;
        private $articel_id;
        public $main_name_eng;
        public $main_name_ar;

        public function fetchAllMain_type() {
            $database = new database();
            $database->performQuery("select * from main_type ORDER BY index_num");
            $type = $database->fetchAll();
            return !empty($type) ? $type : FALSE;
        }

        public function fetchIdMain_type($id) {
            $database = new database();
            $database->performQuery("select * from main_type where id = '$id'");
            $type = $database->fetchAll();
            return !empty($type) ? $type : FALSE;
        }

        public function createMain_type() {
            $dataindex = new database();
            $dataindex->performQuery("SELECT MAX(index_num) FROM main_type");
            $checks = $dataindex->fetchAll();

            if ($checks) {
                //print_r($checks);
                $this->index_num = $checks[0]['MAX(index_num)'] + 1;
            } else {
                $this->index_num = 0;
            }
            $database = new database();
            $query = "insert into main_type(name_eng,name_ar, index_num) 
                values( '$this->main_name_eng','$this->main_name_ar', '$this->index_num')";
            $database->performQuery($query);
            return $database->lastInsertedId() ? $database->lastInsertedId() : FALSE;
        }

        public function deleteMain_type($id, $images_id) {
            $database = new database();
            $database->performQuery("delete from main_type where id = $id");
            $database->performQuery("delete from gallery where imgType = '$images_id'");
            return TRUE;
        }

        public function updateMain_type($id) {
            $database = new database();
            $query = "update main_type set name_eng = '$this->main_name_eng',
                  name_ar = '$this->main_name_ar',
                  index_num  = '$this->index_num',
                  images_id = '$this->images_id'
                  where id = $id";
            $database->performQuery($query);
            return TRUE;
        }

        public function fetchAllCat() {
            $database = new database();
            $database->performQuery("select * from types_cat ORDER BY id");
            $photoSet = $database->fetchAll();
            return !empty($photoSet) ? $photoSet : FALSE;
        }

        public function create_type() {
            $database = new database();
            $query = "insert into items_type(name_eng, name_ar, have_qty, category, categoryAr) values(
                      '$this->TypeName_eng', '$this->TypeName_ar', '$this->have_qty', '$this->category', '$this->categoryAr')";
            $database->performQuery($query);
            return $database->lastInsertedId() ? $database->lastInsertedId() : FALSE;
        }

        public function fetchTypeById($id) {
            $database = new database();
            $database->performQuery("select * from items_type where id = '$id'");
            $Set = $database->fetchAll();
            return !empty($Set) ? $Set : FALSE;
        }

        public function update_type($id) {

            $database = new database();
            $query = "update items_type set name_eng = '$this->TypeName_eng',
                  name_ar = '$this->TypeName_ar',
                  category = '$this->category',
                  categoryAr = '$this->categoryAr',
                  have_qty = '$this->have_qty',
                  images_id = '$this->images_id',
                  index_num = '$this->index_num'
                  where id = $id";
            $database->performQuery($query);
            return TRUE;
        }

        public function fetchAllType($a) {
            $database = new database();
            $database->performQuery("select * from items_type where category = '$a' ORDER BY index_num");
            $photoSet = $database->fetchAll();
            return !empty($photoSet) ? $photoSet : FALSE;
            echo "<pre>";
            print_r($photoSet);
        }

        public function fetchAllByName($a, $name) {
            $database = new database();
            $database->performQuery("select * from items_type where category = '$a' and name_eng = '$name'");
            $photoSet = $database->fetchAll();
            return !empty($photoSet) ? $photoSet : FALSE;
            echo "<pre>";
            print_r($photoSet);
        }

        public function fetchAllByNameAr($a, $name) {
            $database = new database();
            $database->performQuery("select * from items_type where category = '$a' and name_ar = '$name'");
            $photoSet = $database->fetchAll();
            return !empty($photoSet) ? $photoSet : FALSE;
            echo "<pre>";
            print_r($photoSet);
        }

        public function deleteType($id, $images_id) {
            $database = new database();
            $database->performQuery("delete from items_type where id = $id");
            $database->performQuery("delete from gallery where imgType = '$images_id'");
            return TRUE;
        }

        public function fetchItemsByType($a, $type) {
            $database = new database();
            $database->performQuery("select * from items where archived = $a and type_id = '$type' ORDER BY index_num");
            $photoSet = $database->fetchAll();
            return !empty($photoSet) ? $photoSet : FALSE;
        }

        public function fetchItemsByTypeC($type) {
            $database = new database();
            $database->performQuery("select * from items where type_id = '$type'");
            $photoSet = $database->fetchAll();
            return !empty($photoSet) ? $photoSet : FALSE;
        }

        public function fetchAllItems($a) {
            $database = new database();
            $database->performQuery("select * from items where archived = $a ORDER BY index_num DESC");
            $photoSet = $database->fetchAll();
            return !empty($photoSet) ? $photoSet : FALSE;
        }

        public function fetchItemsByMain($a, $type) {
            $database = new database();
            $database->performQuery("select * from items where archived = $a and main_section = '$type' ORDER BY index_num");
            $photoSet = $database->fetchAll();
            return !empty($photoSet) ? $photoSet : FALSE;
        }

        public function fetchItemsByMainPagin($a, $type, $limit) {
            $database = new database();
            $database->performQuery("select * from items where archived = $a and main_section = '$type' ORDER BY index_num limit $limit");
            $photoSet = $database->fetchAll();
            return !empty($photoSet) ? $photoSet : FALSE;
        }

        public function countItemsByMain($a, $type) {
            $database = new database();
            $database->performQuery("select count(*) as count from items where archived = $a and main_section = '$type'");
            return $database->fetchAll();
        }

        public function fetchItemsByMainD($a, $type) {
            $database = new database();
            $database->performQuery("select * from items where archived = $a and main_section = '$type' ORDER BY index_num DESC");
            $photoSet = $database->fetchAll();
            return !empty($photoSet) ? $photoSet : FALSE;
        }

        public function fetchItemsById($id) {
            $database = new database();
            $database->performQuery("select * from items where id = '$id'");
            $photoSet = $database->fetchAll();
            return !empty($photoSet) ? $photoSet : FALSE;
        }

        public function fetchNextItems($id) {
            $database = new database();
            $database->performQuery("select * from items where main_section != 'Articles' and id > '$id'");
            $photoSet = $database->fetchAll();
            return !empty($photoSet) ? $photoSet : FALSE;
        }

        public function fetchPrevItems($id) {
            $database = new database();
            $database->performQuery("select * from items where main_section != 'Articles' and id < '$id' ORDER BY id DESC");
            $photoSet = $database->fetchAll();
            return !empty($photoSet) ? $photoSet : FALSE;
        }

        public function fetchNextArticles($id) {
            $database = new database();
            $database->performQuery("select * from items where main_section = 'Articles' and id > '$id'");
            $photoSet = $database->fetchAll();
            return !empty($photoSet) ? $photoSet : FALSE;
        }

        public function fetchPrevArticles($id) {
            $database = new database();
            $database->performQuery("select * from items where main_section = 'Articles' and id < '$id' ORDER BY id DESC");
            $photoSet = $database->fetchAll();
            return !empty($photoSet) ? $photoSet : FALSE;
        }

        public function fetchItemImages($a, $t) {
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

        public function paginationArticlesAll($offset, $limit, $a, $type) {
            $database = new database();
            $database->performQuery("select * from items where archived = $a and main_section = '$type' ORDER BY index_num DESC limit $limit offset $offset");
            return $database->fetchAll();
        }

        public function paginationArticlesBlog($offset, $limit, $a, $type) {
            $database = new database();
            $database->performQuery("select * from items where archived = $a and main_section != '$type' ORDER BY index_num DESC limit $limit offset $offset");
            return $database->fetchAll();
        }

        public function paginationArticlesAllSearch($offset, $limit, $a, $search) {
            $search = strtolower($search);
            $database = new database();
            $search = mysqli_real_escape_string($database->conn, $search);
            $database->performQuery("select * from items where archived = $a and  (des_ar LIKE '%$search%' OR name_ar LIKE '%$search%') ORDER BY index_num DESC limit $limit offset $offset");
            return $database->fetchAll();
        }

        public function itemsSearchAr($search) {
            $search = strtolower($search);
            $database = new database();
            $search = mysqli_real_escape_string($database->conn, $search);
            $database->performQuery("select * from items where archived = '0' and (LOWER(des_ar) LIKE '%$search%') OR (LOWER(name_ar) LIKE '%$search%') ORDER BY index_num DESC");
            return $database->fetchAll();
        }

        public function TypeSearchAr($search) {
            $search = strtolower($search);
            $database = new database();
            $search = mysqli_real_escape_string($database->conn, $search);
            $database->performQuery("select * from items_type where (LOWER(name_ar) LIKE '%$search%') ORDER BY index_num DESC");
            return $database->fetchAll();
        }

        public function MainSearchAr($search) {
            $search = strtolower($search);
            $database = new database();
            $search = mysqli_real_escape_string($database->conn, $search);
            $database->performQuery("select * from main_type where (LOWER(name_ar) LIKE '%$search%') ORDER BY index_num DESC");
            return $database->fetchAll();
        }

        public function CountitemsSearchAr($search) {
            $search = strtolower($search);
            $database = new database();
            $search = mysqli_real_escape_string($database->conn, $search);
            $database->performQuery("select count(*) as count from items where archived = 0 and (LOWER(des_ar) LIKE '%$search%') OR (LOWER(name_ar) LIKE '%$search%')");
            return $database->fetchAll();
        }

        public function CountTypeSearchAr($search) {
            $search = strtolower($search);
            $database = new database();
            $search = mysqli_real_escape_string($database->conn, $search);
            $database->performQuery("select count(*) as count from items_type where (LOWER(name_ar) LIKE '%$search%')");
            return $database->fetchAll();
        }

        public function CountMainSearchAr($search) {
            $search = strtolower($search);
            $database = new database();
            $search = mysqli_real_escape_string($database->conn, $search);
            $database->performQuery("select count(*) as count from main_type where (LOWER(name_ar) LIKE '%$search%')");
            return $database->fetchAll();
        }

        public function itemsSearchEng($search) {
            $search = strtolower($search);
            $database = new database();
            $search = mysqli_real_escape_string($database->conn, $search);
            $database->performQuery("select * from items where archived = '0' and (LOWER(des_eng) LIKE '%$search%') OR (LOWER(name_eng) LIKE '%$search%') ORDER BY index_num DESC");
            return $database->fetchAll();
        }

        public function TypeSearchEng($search) {
            $search = strtolower($search);
            $database = new database();
            $search = mysqli_real_escape_string($database->conn, $search);
            $database->performQuery("select * from items_type where (LOWER(name_eng) LIKE '%$search%') ORDER BY index_num DESC");
            return $database->fetchAll();
        }

        public function MainSearchEng($search) {
            $search = strtolower($search);
            $database = new database();
            $search = mysqli_real_escape_string($database->conn, $search);
            $database->performQuery("select * from main_type where (LOWER(name_eng) LIKE '%$search%') ORDER BY index_num DESC");
            return $database->fetchAll();
        }

        public function CountitemsSearchEng($search) {
            $search = strtolower($search);
            $database = new database();
            $search = mysqli_real_escape_string($database->conn, $search);
            $database->performQuery("select count(*) as count from items where archived = 0 and (LOWER(des_eng) LIKE '%$search%') OR (LOWER(name_eng) LIKE '%$search%')");
            return $database->fetchAll();
        }

        public function CountTypeSearchEng($search) {
            $search = strtolower($search);
            $database = new database();
            $search = mysqli_real_escape_string($database->conn, $search);
            $database->performQuery("select count(*) as count from items_type where (LOWER(name_eng) LIKE '%$search%')");
            return $database->fetchAll();
        }

        public function CountMainSearchEng($search) {
            $search = strtolower($search);
            $database = new database();
            $search = mysqli_real_escape_string($database->conn, $search);
            $database->performQuery("select count(*) as count from main_type where (LOWER(name_eng) LIKE '%$search%')");
            return $database->fetchAll();
        }

        public function paginationArticlesDoc($offset, $limit, $a, $type, $doc) {
            $database = new database();
            $database->performQuery("select * from items where archived = $a and main_section != '$type' and short_des_ar = '$doc' ORDER BY index_num DESC limit $limit offset $offset");
            return $database->fetchAll();
        }

        public function paginationArticlesCat($offset, $limit, $a, $type, $cat) {
            $database = new database();
            $database->performQuery("select * from items where archived = $a and main_section != '$type' and type_id = '$cat' ORDER BY index_num DESC limit $limit offset $offset");
            return $database->fetchAll();
        }

        public function paginationArticlesDocCat($offset, $limit, $a, $type, $doc, $cat) {
            $database = new database();
            $database->performQuery("select * from items where archived = $a and main_section != '$type' and short_des_ar = '$doc' and type_id = '$cat' ORDER BY index_num DESC limit $limit offset $offset");
            return $database->fetchAll();
        }

        public function countArticlesDocCat($a, $type, $doc, $cat) {
            $database = new database();
            $database->performQuery("select count(*) as count from items where archived = '$a' and main_section != '$type' and short_des_ar = '$doc' and type_id = '$cat'");
            return $database->fetchAll();
        }

        public function countArticlesCat($a, $type, $cat) {
            $database = new database();
            $database->performQuery("select count(*) as count from items where archived = '$a' and main_section != '$type' and type_id = '$cat'");
            return $database->fetchAll();
        }

        public function countArticlesDoc($a, $type, $doc) {
            $database = new database();
            $database->performQuery("select count(*) as count from items where archived = '$a' and main_section != '$type' and short_des_ar = '$doc'");
            return $database->fetchAll();
        }

        public function countArticles($a, $type) {
            $database = new database();
            $database->performQuery("select count(*) as count from items where archived = '$a' and main_section = '$type'");
            return $database->fetchAll();
        }

        public function countArticlesBlog($a, $type) {
            $database = new database();
            $database->performQuery("select count(*) as count from items where archived = '$a' and main_section != '$type'");
            return $database->fetchAll();
        }

        public function countArticlesSearch($a, $search) {
            $database = new database();
            $database->performQuery("select count(*) as count from items where archived = '$a'  and (des_ar LIKE '%$search%' OR name_ar LIKE '%$search%')");
            return $database->fetchAll();
        }

        public function countComments($id) {
            $database = new database();
            $database->performQuery("select count(*) as count from comments WHERE articel_id = '$id' and state = 0");
            return $database->fetchAll();
        }

        public function fetchComments($id) {
            $database = new database();
            $database->performQuery("select * from comments WHERE articel_id = '$id' and state = 0 ORDER BY comm_time");
            $photoSet = $database->fetchAll();
            return !empty($photoSet) ? $photoSet : FALSE;
            echo "<pre>";
            print_r($photoSet);
        }

        public function fetchAllComments() {
            $database = new database();
            $database->performQuery("select * from comments ORDER BY comm_time");
            $photoSet = $database->fetchAll();
            return !empty($photoSet) ? $photoSet : FALSE;
        }

        public function AddComm($userName, $userEmail, $userComment, $artId) {
            date_default_timezone_set('UTC');
            $database = new database();
            $this->articel_id = $artId;
            $this->useName = mysqli_real_escape_string($database->conn, $userName);
            $this->email = mysqli_real_escape_string($database->conn, $userEmail);
            $this->comment = mysqli_real_escape_string($database->conn, $userComment);
            $this->commTime = date('d-m-Y h:i A');
            $query = "insert into comments(articel_id, name , email , text , comm_time)
                  values('$this->articel_id', '$this->useName', '$this->email', '$this->comment' , '$this->commTime')";
            $database->performQuery($query);
            return TRUE;
        }

        public function updateCommState($state, $id) {
            $database = new database();
            $this->sold = $state;
            $query = "update comments set 
                  state = '$this->sold'
                  where id = $id";
            $database->performQuery($query);
            return TRUE;
        }

        public function deleteComment($id) {
            $database = new database();
            $database->performQuery("delete from comments where id = $id");
            return TRUE;
        }

        public function fetchItemById($id) {
            $database = new database();
            $database->performQuery("select * from items where id = $id");
            $photoSet = $database->fetchAll();
            return !empty($photoSet) ? $photoSet : FALSE;
        }

        public function articalVisit($id) {
            $database = new database();
            $database->performQuery("select * from items where id = $id");
            $Set = $database->fetchAll();
            $this->sold = $Set[0]['sold'] + 1;
            $query = "update items set sold = '$this->sold'
                  where id = $id";
            $database->performQuery($query);
            return TRUE;
        }

        public function fetchItemsMostVisit($a, $num) {
            $database = new database();
            $database->performQuery("select * from items where archived = $a and main_section = 'Articles' ORDER BY sold DESC limit $num");
            $photoSet = $database->fetchAll();
            return !empty($photoSet) ? $photoSet : FALSE;
        }

        public function fetchItemsNew($a, $num) {
            $database = new database();
            $database->performQuery("select * from items where archived = $a ORDER BY short_des_eng DESC limit $num");
            $photoSet = $database->fetchAll();
            return !empty($photoSet) ? $photoSet : FALSE;
            echo "<pre>";
            print_r($photoSet);
        }

        public function update_item($id) {
            $database = new database();
            $query = "update items set item_date = '$this->item_date',
                  name_eng = '$this->ItemName_eng',
                  name_ar = '$this->ItemName_ar',
                  des_eng = '$this->ItemDes_eng',
                  des_ar = '$this->ItemDes_ar',
                  type_id = '$this->item_type',
                  short_des_eng = '$this->short_des_eng',
                  short_des_ar = '$this->short_des_ar',
                  seo_eng = '$this->seo_eng',
                  seo_ar = '$this->seo_ar'
                  where id = $id";
            $database->performQuery($query);
            return TRUE;
        }

        public function create() {
            $tid = $this->main_section;
            $dataindex = new database();
            $dataindex->performQuery("SELECT MAX(index_num) FROM items WHERE main_section = '$tid'");
            $checks = $dataindex->fetchAll();

            if ($checks) {
                //print_r($checks);
                $this->index_num = $checks[0]['MAX(index_num)'] + 1;
            } else {
                $this->index_num = 0;
            }

            $dataid = new database();
            $dataid->performQuery("SELECT MAX(id) FROM items");
            $check_id = $dataid->fetchAll();
            if ($check_id) {
                //print_r($check_id);
                $id_num = $check_id[0]['MAX(id)'] + 1;
            } else {
                $id_num = 0;
            }
            $item_Data = new database();
            $item_Data->performQuery("SELECT MAX(item_id) FROM items WHERE main_section = '$this->main_section'");
            $check_item = $item_Data->fetchAll();
            if ($check_item) {
                $this->item_id = $check_item[0]['MAX(item_id)'] + 1;
            } else {
                $this->item_id = 1;
            }
            $this->images_id = $this->item_id . $id_num;
            $database = new database();

            $query = "insert into items(item_id, main_section, item_date, name_eng, name_ar, des_eng, des_ar, type_id, images_id, index_num, short_des_eng, short_des_ar,seo_eng , seo_ar)
                values('$this->item_id','$this->main_section','$this->item_date', '$this->ItemName_eng', '$this->ItemName_ar', '$this->ItemDes_eng', '$this->ItemDes_ar', '$this->item_type',"
                    . " '$this->images_id', '$this->index_num', '$this->short_des_eng', '$this->short_des_ar','$this->seo_eng','$this->seo_ar')";
            $database->performQuery($query);
            return $database->lastInsertedId() ? $database->lastInsertedId() : FALSE;
        }

        public function cropImage($maxDim, $source, $dest, $filename) {
        require_once 'functions/cropImage.php';
        }

        public function create_images($file, $typeName, $maxDim) {
            $type = $this->images_id;
            $this->type = $type;
            $allowed = array('png', 'jpg', 'gif', 'jpeg');
            for ($i = 0; $i < count($file['name']); $i++) {
                $filename = basename($file['name'][$i]);
                $extension = pathinfo($filename, PATHINFO_EXTENSION);
                $newfilename = time() . ceil(microtime() * 10000) . '.' . $extension;

                $this->index_num = $i;
                if (in_array(strtolower($extension), $allowed) && $file['error'][$i] == 0) {

                    $last = time();
                    $this->uploaded_time = $last;
                    $this->photoName = $newfilename;
                    $this->tmpName = $file['tmp_name'][$i];

                    if (move_uploaded_file($this->tmpName, $this->path . $this->photoName)) {
                        $source_img = $this->path . $this->photoName;
                        $destination_img = $this->path . $this->photoName;
                        copy($this->path . $this->photoName, $this->path . 'zoom-' . $this->photoName);
                        $this->cropImage($maxDim, $source_img, $destination_img, $this->photoName);
                        //create record in DB   
                        $dataImages = new database();
                        $query = "insert into gallery(photoName, image_url, index_num, uploaded_time, imgType) values(
                      '$this->photoName', '$this->path', '$this->index_num', '$this->uploaded_time', '$this->type')";
                        $dataImages->performQuery($query);
                    }
                }
            }
            return $dataImages->lastInsertedId() ? $dataImages->lastInsertedId() : FALSE;
        }

        public function create_pdf($file, $product) {
            $type = $this->images_id;
            $this->type = $type;
            $allowed = array('pdf');

            $filename = basename($file['name'][0]);
            $extension = pathinfo($filename, PATHINFO_EXTENSION);
            $newfilename = $product . '.' . $extension;


            $this->index_num = 1;
            if (in_array(strtolower($extension), $allowed) && $file['error'][0] == 0) {

                $last = time();
                $this->uploaded_time = $last;
                $this->photoName = $newfilename;
                $this->tmpName = $file['tmp_name'][0];

                if (move_uploaded_file($this->tmpName, $this->path . $this->photoName)) {
                    return TRUE;
                } else {
                    return FALSE;
                }
            }
        }

        public function deleteItem($id, $type) {
            $database = new database();
            $database->performQuery("delete from items where id = $id");
            $dataImages = new database();
            $dataImages->performQuery("delete from gallery where imgType = '$type'");
            return TRUE;
        }

        public function archive($id) {
            $database = new database();
            $this->archived = 1;
            $query = "update items set archived = '$this->archived'
                  where id = $id";
            $database->performQuery($query);
            return TRUE;
        }

        public function restore($id) {
            $database = new database();
            $this->archived = 0;
            $query = "update items set archived = '$this->archived'
                  where id = $id";
            $database->performQuery($query);
            return TRUE;
        }

        public function indexUpdate($id) {

            $database = new database();
            $query = "update items set index_num = '$this->index_num',
                  sold = '$this->sold'
                  where id = $id";
            $database->performQuery($query);
            return TRUE;
        }

        public function update_image($file, $typeName, $maxDim) {
            $images_id = $this->images_id;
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
                $this->index_num = 0;

                if (move_uploaded_file($this->tmpName, $this->path . $this->photoName)) {
                    $source_img = $this->path . $this->photoName;
                    $destination_img = $this->path . $this->photoName;
                    $this->cropImage($maxDim, $source_img, $destination_img, $this->photoName);
                    $dataImages = new database();
                    $dataImages->performQuery("select * from gallery where imgType = '$images_id'");
                    $photoSet = $dataImages->fetchAll();
                    if ($photoSet) {
                        unlink($this->path . '/' . $photoSet[0]['photoName']);
                        $query = "update gallery set photoName = '$this->photoName',
                  uploaded_time = '$this->uploaded_time'
                  where imgType = '$images_id'";
                    } else {
                        $query = "insert into gallery(photoName, image_url, index_num, uploaded_time, imgType) values(
                      '$this->photoName', '$this->path', '$this->index_num', '$this->uploaded_time', '$this->images_id')";
                    }
                    $dataImages->performQuery($query);
                    return TRUE;
                }
            } else {
                return FALSE;
            }
        }

    }

}