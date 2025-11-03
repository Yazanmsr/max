<?php include_once 'include/header.php'; ?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.2/jquery.min.js"></script>

<script>
    $(document).ready(function () {
        $("#types").hide();
        $("#typesI").hide();
        $("#property").hide();

    });
</script>
<?php

$all_pages = array('Articles');
$categoryModel = new items();
$categorySet = $categoryModel->fetchAllMain_type();
if ($categorySet) {
    if ($lng == 0 or $lng == 1) {
    foreach ($categorySet as $category) {
        array_push($all_pages, $category['name_eng']);
    }
    } else {
      foreach ($categorySet as $category) {
        array_push($all_pages, $category['name_ar']);
    }   
    }
}
if (isset($_GET['page']) && in_array($_GET['page'], $all_pages)) {
    $page_name = "items";
    //$mainType = $_GET['type'];
} else {
    echo '<script type="text/javascript">location.href = "index.php";</script>';
}






function RemoveDirectory($directory) {
    foreach (glob("{$directory}/*") as $file) {
        if (is_dir($file)) {
            RemoveDirectory($file);
        } else {
            unlink($file);
        }
    }
    rmdir($directory);
    return TRUE;
}


$pdftype = 'TDS';
$property_id = $item_date = $ItemName_eng = $ItemName_ar = $des_eng = $des_ar = $item_id = $message = $short_des_eng = $short_des_ar = $seo_eng = $seo_ar ="";
if (isset($_POST['new_item'])) {
    echo '<script>
$(document).ready(function(){

        $("#property").show();
         $("#show").hide();
});
</script>';

    $main_section = $_POST['main_section'];

    $ItemName_eng = htmlspecialchars($_POST['ItemName_eng'], ENT_QUOTES);
    $ItemName_ar = htmlspecialchars($_POST['ItemName_ar'], ENT_QUOTES);
    $des_eng = htmlspecialchars($_POST['ItemDes_eng'], ENT_QUOTES);
    $des_ar = htmlspecialchars($_POST['ItemDes_ar'], ENT_QUOTES);
    $type_id = $_POST['item_type'];
    $short_des_eng = htmlspecialchars($_POST['short_des_eng'], ENT_QUOTES);
    $short_des_ar = htmlspecialchars($_POST['short_des_ar'], ENT_QUOTES);
    $seo_eng = htmlspecialchars($_POST['seo_eng'], ENT_QUOTES);
    $seo_ar = htmlspecialchars($_POST['seo_ar'], ENT_QUOTES);


    if (!empty($_POST['ItemName_eng']) && !empty($_POST['ItemName_ar'])) {
        $itemsModel = new items();
        $itemsModel->main_section = $main_section;
        $itemsModel->property_id = $property_id;
      
        $ItemName_eng = $itemsModel->ItemName_eng = htmlspecialchars($_POST['ItemName_eng'], ENT_QUOTES);
        $ItemName_ar = $itemsModel->ItemName_ar = htmlspecialchars($_POST['ItemName_ar'], ENT_QUOTES);
        $des_ar = $itemsModel->ItemDes_ar = $_POST['ItemDes_ar'];
        $des_eng = $itemsModel->ItemDes_eng = $_POST['ItemDes_eng'];
        $itemsModel->short_des_eng = $short_des_eng = htmlspecialchars($_POST['short_des_eng'], ENT_QUOTES);
        $itemsModel->short_des_ar = $short_des_ar = htmlspecialchars($_POST['short_des_ar'], ENT_QUOTES);
        $itemsModel->seo_eng = $seo_eng = htmlspecialchars($_POST['seo_eng'], ENT_QUOTES);
        $itemsModel->seo_ar = $seo_ar = htmlspecialchars($_POST['seo_ar'], ENT_QUOTES);

        if ($_POST['item_type'] != 0) {
            $item_id = $itemsModel->item_type = $_POST['item_type'];
            $create = $itemsModel->create();
            if ($create) {
                $path = $itemsModel->path = "../data/" . $_POST['typeName'] . "/" . $itemsModel->images_id . "/";
                if (!file_exists($path)) {
                    mkdir($path, 0777, true);
                }
                echo '<script>
$(document).ready(function(){
        $("#types").hide();
        $("#typesI").hide();
        $("#property").hide();
        $("#show").show();
});
</script>';
                $property_id = $item_date = $ItemName_eng = $ItemName_ar = $des_eng = $des_ar = $item_id = $message = $short_des_eng = $short_des_ar = $seo_eng = $seo_ar = "";
                $message = '<div class="alert alert-success" role="alert"><strong></strong> Create Successfully</div>';
            } else {
                $message = '<div class="alert alert-danger" role="alert"><strong>Error!!</strong> While Creating</div>';
            }
            if (isset($_FILES['upl']) && !empty($_FILES['upl']['name'][0])) {
                $create_images = $itemsModel->create_images($_FILES['upl'], $_POST['typeName'],500);
                if ($create_images) {

                    $message . $message = '<div class="alert alert-success" role="alert"><strong></strong>Create Successfully</div>';
                } else {
                    $message = $message . '<div class="alert alert-danger" role="alert"><strong>Error!!</strong> While Creating</div>';
                }
            }
            if (isset($_FILES['uplpdf']) && !empty($_FILES['uplpdf']['name'][0])) {
                   if ($lng == 0 or $lng == 1) {
                    $create_pdf = $itemsModel->create_pdf($_FILES['uplpdf'] ,str_replace(" ","-",$_POST['ItemName_eng'])."-".$pdftype);
                } else {
                    $create_pdf = $itemsModel->create_pdf($_FILES['uplpdf'] ,str_replace(" ","-",$_POST['ItemName_ar'])."-".$pdftype);
                }
                    if ($create_pdf) {

                        $message . $message = '<div class="alert alert-success" role="alert"><strong></strong>Create Successfully</div>';
                    } else {
                        $message = $message . '<div class="alert alert-danger" role="alert"><strong>Error!!</strong> While Creating</div>';
                    }
                }
        } else {
            $message = '<div class="alert alert-danger" role="alert"><strong>Error!!</strong> Please Select Type</div>';
        }
    } else {
        $message = '<div class="alert alert-danger" role="alert"><strong>Error!!</strong> Please Fill Data</div>';
    }
}
if (isset($_POST['update_item'])) {
    echo '<script>
$(document).ready(function(){
         $("#show").hide();
        $("#property").show();  
});
</script>';

    $itemModel = new items();
    $item_id = $_POST['item_id'];
    $data = $itemModel->fetchItemById($_POST['item_id']);

    $item_date = $data[0]['item_date'];
    $ItemName_eng = $data[0]['name_eng'];
    $ItemName_ar = $data[0]['name_ar'];
    $des_eng = $data[0]['des_eng'];
    $des_ar = $data[0]['des_ar'];
    $type_id = $data[0]['type_id'];
    $short_des_ar = $data[0]['short_des_ar'];
    $short_des_eng = $data[0]['short_des_eng'];
    $seo_ar = $data[0]['seo_ar'];
    $seo_eng = $data[0]['seo_eng'];
    $images_id = $data[0]['images_id'];
}
if (isset($_POST['update_itemData'])) {
    echo '<script>
$(document).ready(function(){
         $("#show").hide();
        $("#property").show();
  
});
</script>';

    if (!empty($_POST['ItemName_eng']) && !empty($_POST['ItemName_ar'])) {
        $itemsModel = new items();
        $itemsModel->property_id = $property_id;

        $ItemName_eng = $itemsModel->ItemName_eng = htmlspecialchars($_POST['ItemName_eng'], ENT_QUOTES);
        $ItemName_ar = $itemsModel->ItemName_ar = htmlspecialchars($_POST['ItemName_ar'], ENT_QUOTES);
        $des_ar = $itemsModel->ItemDes_ar = $_POST['ItemDes_ar'];
        $des_eng = $itemsModel->ItemDes_eng = $_POST['ItemDes_eng'];
        $itemsModel->short_des_eng = $short_des_eng = htmlspecialchars($_POST['short_des_eng'], ENT_QUOTES);
        $itemsModel->short_des_ar = $short_des_ar = htmlspecialchars($_POST['short_des_ar'], ENT_QUOTES);
        $itemsModel->seo_eng = $seo_eng = htmlspecialchars($_POST['seo_eng'], ENT_QUOTES);
        $itemsModel->seo_ar = $seo_ar = htmlspecialchars($_POST['seo_ar'], ENT_QUOTES);





        if ($_POST['item_type'] != 0) {
            $item_id = $itemsModel->item_type = $_POST['item_type'];

            $update_item = $itemsModel->update_item($_POST['item_id']);
            if ($update_item) {
                if (isset($_FILES['uplpdf']) && !empty($_FILES['uplpdf']['name'][0])) {
                $itemsModel->path = "../data/" . $_POST['typeName'] . "/" . $_POST['images_id'] . "/";
                if ($lng == 0 or $lng == 1) {
                    $create_pdf = $itemsModel->create_pdf($_FILES['uplpdf'] ,str_replace(" ","-",$_POST['ItemName_eng'])."-".$pdftype);
                } else {
                    $create_pdf = $itemsModel->create_pdf($_FILES['uplpdf'] ,str_replace(" ","-",$_POST['ItemName_ar'])."-".$pdftype);
                }
                    if ($create_pdf) {

                        $message . $message = '<div class="alert alert-success" role="alert"><strong></strong>Create Successfully</div>';
                    } else {
                        $message = $message . '<div class="alert alert-danger" role="alert"><strong>Error!!</strong> While Creating</div>';
                    }
                }else {
                $currentname = "../data/" . $_POST['typeName'] . "/" . $_POST['images_id'] . "/". $_POST['pdfname'];
                if (file_exists($currentname)) { 
                    if ($lng == 0 or $lng == 1) {
                    $newname = "../data/" . $_POST['typeName'] . "/" . $_POST['images_id'] . "/".str_replace(" ","-",$_POST['ItemName_eng'])."-".$pdftype.".pdf";
                } else {
                    $newname = "../data/" . $_POST['typeName'] . "/" . $_POST['images_id'] . "/".str_replace(" ","-",$_POST['ItemName_ar'])."-".$pdftype.".pdf";
                }
                    if($currentname != $newname){
                    rename($currentname, $newname);
                    }                    
                }
            }
                echo '<script>
        $(document).ready(function(){
        $("#types").hide();
        $("#typesI").hide();
        $("#property").hide();
        $("#show").show();  
        });
        </script>';
                $property_id = $ItemName_eng = $ItemName_ar = $des_eng = $des_ar = $item_id = $message = $short_des_eng = $short_des_ar = $seo_eng = $seo_ar ="";
                $message = '<div class="alert alert-success" role="alert"><strong></strong> Updated Successfully</div>';
            } else {
                $message = '<div class="alert alert-danger" role="alert"><strong></strong> Error While Updating!!!</div>';
            }
        } else {
            $message = '<div class="alert alert-danger" role="alert"><strong>Error!!</strong> Please Select Type</div>';
        }
    } else {
        $message = '<div class="alert alert-danger" role="alert"><strong>Error!!</strong> Please Fill Data</div>';
    }
}
if (isset($_POST['delete_item'])) {
    $delete_item = new items();
    $file = '../data/' . $_POST['typeName'] . '/' . $_POST['images_id'];
    $del = $delete_item->deleteItem($_POST['item_id'], $_POST['images_id']);



    if (RemoveDirectory($file) && $del) {
        $message = '<div class="alert alert-success" role="alert"><strong></strong> Successfully Deleted </div>';
    } else {
        $message = '<div class="alert alert-danger" role="alert"><strong></strong> Delete Error!!!</div>';
    }
}

if (isset($_POST['archive'])) {
    $item = new items();

    $archive = $item->archive($_POST['item_id']);
    if ($archive) {
        $message = '<div class="alert alert-success" role="alert"><strong></strong> Successfully Archived </div>';
    } else {
        $message = '<div class="alert alert-danger" role="alert"><strong></strong> Archived Error!!!</div>';
    }
}

if (isset($_POST['restore'])) {
    $item = new items();

    $restore = $item->restore($_POST['item_id']);
    if ($restore) {
        $message = '<div class="alert alert-success" role="alert"><strong></strong> Successfully Restored </div>';
    } else {
        $message = '<div class="alert alert-danger" role="alert"><strong></strong> Restored Error!!!</div>';
    }
}

if (isset($_POST['update_index'])) {
    $indexUpdate = new items();
    if (isset($_POST['sold'])) {
        $indexUpdate->sold = $_POST['sold'];
    } else {
        $indexUpdate->sold = '0';
    }
    $indexUpdate->index_num = $_POST['index_num'];
    $update = $indexUpdate->indexUpdate($_POST['item_id']);
    if ($update) {
        $message = '<div class="alert alert-success" role="alert"><strong></strong> Updated Successfully</div>';
    } else {
        $message = '<div class="alert alert-danger" role="alert"><strong></strong> Error While Updating!!!</div>';
    }
}
?>

<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="row">
<?php
echo '<h1 class="page-header" style="margin-left: 20px">Manage ' . $_GET['page'] . '</h1>';
?>

            <?php
            if ($_GET['page'] != 'Articles') {
                echo '<ul id="myTab" class="nav nav-tabs" role="tablist" style="margin-left: 20px">';
                $categoryModel = new items();
                $categorySet = $categoryModel->fetchAllMain_type();
                if ($categorySet) {
 if ($lng == 0 or $lng == 1) {
                    foreach ($categorySet as $category) {
                        echo '<li role="presentation"';
                        if ($_GET['page'] == $category['name_eng']) {
                            echo 'class="active"';
                        }
                        echo '><a href="items.php?page=' . $category['name_eng'] . '"  role="tab"  aria-controls="' . $category['name_eng'] . '" aria-expanded="true">' . $category['name_eng'] . '</a></li>';
                    }
 } else {
     foreach ($categorySet as $category) {
                        echo '<li role="presentation"';
                        if ($_GET['page'] == $category['name_ar']) {
                            echo 'class="active"';
                        }
                        echo '><a href="items.php?page=' . $category['name_ar'] . '"  role="tab"  aria-controls="' . $category['name_ar'] . '" aria-expanded="true">' . $category['name_ar'] . '</a></li>';
                    }
 }
                }
                echo '</ul>';
            }
            ?>

            <div class="grid_3 grid_5">

                <div class="but_list">
                    <div class="bs-example bs-example-tabs" role="tabpanel" data-example-id="togglable-tabs">

<?php
if (isset($_GET['page'])) {
    if ($_GET['page'] != 'Articles') {
        include_once 'items/Products.php';
    } else {
        include_once 'items/Articles.php';
    }
}
?>

                    </div>
                </div>
            </div>
        </div>





<?php include_once 'include/footer.php'; ?>


