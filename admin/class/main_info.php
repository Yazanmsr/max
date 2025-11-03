<?php

require_once 'database.php';

class main_info {

    public $id;
    public $latitude;
    public $longitude;
    public $address_eng;
    public $address_ar;
    public $tel;
    public $fax;
    public $mobile;
    public $main_email;
    public $hours1_eng;
    public $hours2_eng;
    public $hours3_eng;
    public $hours1_ar;
    public $hours2_ar;
    public $hours3_ar;
    public $website_title_eng;
    public $website_title_ar;
    public $facebook_link;
    public $twitter_link;
    public $google_link;
    public $youtube_link;
    public $instagram_link;
    public $linkedin_link;
    public $facebook_state;
    public $twitter_state;
    public $google_state;
    public $youtube_state;
    public $instagram_state;
    public $linkedin_state;
    public $contact_map;
    public $contact_infoAr;
    public $contact_infoEng;
    public $contact_email;
    public $reservation_email;
    public $about_us_ar;
    public $about_us_eng;
    public $header_contentEng;
    public $header_contentAr;
    public $map_state;
    public $catalog_state;
    public $MailChimp_listid;
    public $MailChimp_apikey;
    public $tmpName;
    public $photoName;
    public $team_state;

    public function create_pdf($file, $product) {


        $allowed = array('pdf');

        $filename = basename($file['name'][0]);
        $extension = pathinfo($filename, PATHINFO_EXTENSION);
        $newfilename = $product . '.' . $extension;



        if (in_array(strtolower($extension), $allowed) && $file['error'][0] == 0) {

            $last = time();

            $this->photoName = $newfilename;
            $this->tmpName = $file['tmp_name'][0];

            if (move_uploaded_file($this->tmpName, '../data/' . $this->photoName)) {
                return TRUE;
            } else {
                return FALSE;
            }
        }
    }
    public function update_team($y) {
        $this->team_state = $y;
        $database = new database();
        $query = "update main_info set team_state = '$this->team_state'
                  where id = 1";
        if ($database->performQuery($query))
            return TRUE;
    }
    public function fetchAll() {
        $database = new database();
        $database->performQuery("select * from main_info");
        $contact_person = $database->fetchAll();
        return !empty($contact_person) ? $contact_person : FALSE;
        echo "<pre>";
        print_r($speakers);
    }

    public function fetchById($id) {
        $database = new database();
        $database->performQuery("select * from main_info where id = $id");
        $Set = $database->fetchAll();
        return !empty($Set) ? $Set : FALSE;
    }

    public function fetchByName($name) {
        $database = new database();
        $database->performQuery("select $name from main_info where id = 1");
        $Set = $database->fetchAll();
        return !empty($Set) ? $Set : FALSE;
    }

    public function update($id) {

        $database = new database();

        $query = "update main_info set website_title_eng = '$this->website_title_eng',
                  website_title_ar = '$this->website_title_ar',
                  latitude = '$this->latitude',
                  longitude = '$this->longitude',
                  address_eng = '$this->address_eng',
                  address_ar = '$this->address_ar',
                  tel = '$this->tel',
                  fax = '$this->fax',
                  mobile = '$this->mobile',
                  main_email = '$this->main_email',
                  hours1_eng = '$this->hours1_eng',
                  hours2_eng = '$this->hours2_eng',
                  hours3_eng = '$this->hours3_eng',
                  hours1_ar = '$this->hours1_ar',
                  hours2_ar = '$this->hours2_ar',
                  hours3_ar = '$this->hours3_ar',
                  map_state = '$this->map_state',
                  catalog_state = '$this->catalog_state',
                  facebook_link = '$this->facebook_link',
                  google_link = '$this->google_link',
                  twitter_link = '$this->twitter_link',
                  youtube_link = '$this->youtube_link',
                  instagram_link = '$this->instagram_link',
                  linkedin_link = '$this->linkedin_link',
                  facebook_state = '$this->facebook_state',
                  google_state = '$this->google_state',
                  twitter_state = '$this->twitter_state',
                  youtube_state = '$this->youtube_state',
                  instagram_state= '$this->instagram_state',
                  linkedin_state = '$this->linkedin_state',
                  contact_infoAr = '$this->contact_infoAr',
                  contact_infoEng = '$this->contact_infoEng',
                  contact_email = '$this->contact_email',
                  reservation_email = '$this->reservation_email',
                  header_contentEng = '$this->header_contentEng',
                  header_contentAr = '$this->header_contentAr',
                  MailChimp_apikey = '$this->MailChimp_apikey',
                  MailChimp_listid = '$this->MailChimp_listid'
                  where id = $id";
        if ($database->performQuery($query))
            return TRUE;
    }

    public function update_map($id) {
        $database = new database();
        $query = "update main_info set 
                  contact_map = '$this->contact_map'
                  where id = $id";
        if ($database->performQuery($query))
            return TRUE;
    }

    public function update_about($id) {
        $database = new database();
        $query = "update main_info set 
                  about_us_ar = '$this->about_us_ar',
                  about_us_eng = '$this->about_us_eng'
                  where id = $id";
        if ($database->performQuery($query))
            return TRUE;
    }

}
