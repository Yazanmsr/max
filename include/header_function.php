<?php
if (!isset($_SESSION)) {
    session_start();
}
if (!isset($_SESSION['visit_create'])) {
    $_SESSION['visit_create'] = time();
}
include_once 'admin/class/items_cl.php';
include_once 'admin/class/gallery.php';
include_once 'admin/class/news.php';
if (isset($_POST['item_id'])) {
    $i = $_POST['item_id'];
    $_SESSION['cart'][$i][0] = $_POST['item_id'];
    $_SESSION['cart'][$i][1] = $_POST['qty'];
} 
if (isset($_POST['update_cart'])) {
    $i = $_POST['item_id'];
    $_SESSION['cart'][$i][0] = $_POST['item_id'];
    $_SESSION['cart'][$i][1] = $_POST['qty'];
} 
if (isset($_GET['d'])) {
    unset($_SESSION['cart'][$_GET['d']]);
  }
  if (isset($_GET['da'])) {
    unset($_SESSION['cart']);
  }
date_default_timezone_set('UTC');
$sub = '/';
$whitelist = array('127.0.0.1', '::1', '1');
if (!in_array($_SERVER['REMOTE_ADDR'], $whitelist) && $_SESSION['visit_create'] < time() - 10) {
     $sub = '/';
    //require_once 'admin/class/us_visits.php';
    //$visit = new visit();
    // $visit->create();
}

function getpage() {
    $path = $_SERVER['PHP_SELF'];
    $file = basename($path, ".php");
    return $file;
}

include_once 'admin/class/slide.php';
include_once 'admin/class/main_info.php';
$showInfo = new main_info();
$id = 1;
$rows = $showInfo->fetchById($id);
if ($rows) {
    $latitude = $rows[0]['latitude'];
    $longitude = $rows[0]['longitude'];
    $address_eng = $rows[0]['address_eng'];
    $tel = $rows[0]['tel'];
    $fax = $rows[0]['fax'];
    $mobile = $rows[0]['mobile'];
    $poBox = $rows[0]['hours1_eng'];
    $main_email = $rows[0]['main_email'];
    $website_title_ar = $rows[0]['website_title_ar'];
    $website_title_eng = $rows[0]['website_title_eng'];
    $facebook_link = $rows[0]['facebook_link'];
    $twitter_link = $rows[0]['twitter_link'];
    $google_link = $rows[0]['google_link'];
    $youtube_link = $rows[0]['youtube_link'];
    $instagram_link = $rows[0]['instagram_link'];
    $linkedin_link = $rows[0]['linkedin_link'];
    $facebook_state = $rows[0]['facebook_state'];
    $twitter_state = $rows[0]['twitter_state'];
    $youtube_state = $rows[0]['youtube_state'];
    $google_state = $rows[0]['google_state'];
    $instagram_state = $rows[0]['instagram_state'];
    $linkedin_state = $rows[0]['linkedin_state'];
    $contact_info_eng = $rows[0]['contact_infoEng'];
    $contact_email = $rows[0]['contact_email'];
    $reservation_email = $rows[0]['reservation_email'];
    $map_state = $rows[0]['map_state'];
    $header_content_eng = $rows[0]['header_contentEng'];
    $team_state = $rows[0]['team_state'];
    $catalog_state = $rows[0]['catalog_state'];
    $MailChimp_apikey = $rows[0]['MailChimp_apikey'];
    $MailChimp_listid = $rows[0]['MailChimp_listid'];
}

function slug($string, $spaceRepl = "-") {
    $string = str_replace(" ", $spaceRepl, $string);
    return $string;
}

include_once 'admin/class/pages.php';
$itemModel = new items();
$page_info = new pages();
$info = $page_info->fetchById(2);
$description = $info[0]['seo_eng'];
$pagename = getpage();
$re = "?";
switch ($pagename) {
    case 'index':
        $title = "Home";
        break;
    case 'contact':
        $title = "Contact Us";
        break;
    case 'gallery':
        $title = "Our Gallery";
        break;
    case 'checkout':
        $title = "Place Order";
        break;
    case 'about-us':
        $info = $page_info->fetchById(3);
        $description = $info[0]['seo_eng'];
        $title = "About Us";
        break;
    case 'product':
        $item = $itemModel->fetchItemsById($_GET['id']);
        $title = $item[0]['name_eng'];
        $description = $item[0]['seo_eng'] .' - '. $item[0]['short_des_ar'];
        $re = "&";
        break;
    case 'products':
        $re = "&";
        if (isset($_GET['sid'])) {
            $Stype = $itemModel->fetchTypeById($_GET['sid']);
            $title = $Stype[0]['name_eng'];
            $description = $Stype[0]['seo_eng'];
        } elseif (isset($_GET['mid'])) {
            $Mtype = $itemModel->fetchIdMain_type($_GET['mid']);
            $title = $Mtype[0]['name_eng'];
            $description = $Mtype[0]['seo_eng'];
        } else {
            $title = 'Our Products';
        }
        break;
    case 'search':
        if (isset($_GET['q'])) {
            $title = $_GET['q'];
        }
        break;
}

$subType = $itemModel->fetchAllMain_type();
$keywords = $website_title_eng;
if (!empty($subType)) {
    $k = 0;
    foreach ($subType as $catSub) {
        $k++;
        if ($k <= 13) {
            if ($k != 0)
                $keywords .= ',';
            $keywords .= $catSub['name_eng'];
        }
    }
}


?>

