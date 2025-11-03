<?php include_once 'include/header.php'; ?>

<?php 
include_once 'class/slide.php';
include_once 'class/pages.php'; 
    $id = $name = $text_eng = $text_ar ="";
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $page = new pages();
        if($row = $page->fetchById($id)){
             $text_eng = $row[0]['text_eng'];
             $text_ar = $row[0]['text_ar'];
             $seo_eng = $row[0]['seo_eng'];
             $seo_ar = $row[0]['seo_ar'];
        }  else {
        $page->create($id);    
        }  
        if(isset($_GET['name']))
        $name = $_GET['name'];
    }
    if(isset($_POST['submit_page'])){
        $page_update = new pages();
        $text_eng = $page_update->text_eng = $_POST['text_eng'];
        $text_ar = $page_update->text_ar = $_POST['text_ar'];
        $seo_eng = $page_update->seo_eng = $_POST['seo_eng'];
        $seo_ar = $page_update->seo_ar = $_POST['seo_ar'];
        $update = $page_update->update($id);
        if ($update) {
                $message = '<div class="alert alert-success" role="alert"><strong></strong>Text Update Successfully</div>';  
            }else {
                $message = '<div class="alert alert-danger" role="alert"><strong></strong> Error Happends!!!</div>';
            }
    }
?>     
     <div id="page-wrapper">
    <div class="col-md-12 graphs">
        <h1 class="page-header">Manage Pages / <?php echo  $name;?></h1>
          <?php
            if (isset($message)) {
                echo $message;
            }
            ?>
        <form action="" method="post">
            <?php
            if($lng == 0){
            echo'<h3>English</h3>
            <textarea class="form-control" name="text_eng" id="english" rows="30" cols="10">'.$text_eng.'</textarea>';
            if($seo){
                    echo '<br><h4>Seo Meta Description (English)</h4><textarea class="form-control" name="seo_eng" rows="3" cols="10" maxlength="300">'.$seo_eng.'</textarea>';
                }
            echo '<br>
            <h3>Arabic</h3>
            <textarea class="form-control" name="text_ar" id="arabic" rows="30" cols="80">'.$text_ar.'</textarea>';
            if($seo){
                    echo '<br><h4>Seo Meta Description (Arabic)</h4><textarea class="form-control" name="seo_ar" rows="3" cols="10" maxlength="300">'.$seo_ar.'</textarea>';
                }
            }elseif ($lng == 1) {
                echo'<h3>English</h3>
            <textarea class="form-control" name="text_eng" id="english" rows="30" cols="500">'.$text_eng.'</textarea>
            <input type="hidden" name="text_ar" value="none" />';
                if($seo){
                    echo '<br><h4>Seo Meta Description (English)</h4><textarea class="form-control" name="seo_eng" rows="3" cols="10" maxlength="300">'.$seo_eng.'</textarea>
                          <input type="hidden" name="seo_ar" value="" />';
                }
            }else {
                echo'<h3>Arabic</h3>
            <textarea class="form-control" name="text_ar" id="arabic" rows="30" cols="500">'.$text_ar.'</textarea>
            <input type="hidden" name="text_eng" value="none" />';
                if($seo){
                    echo '<br><h4>Seo Meta Description (Arabic)</h4><textarea class="form-control" name="seo_ar" rows="3" cols="10" maxlength="300">'.$seo_ar.'</textarea>
                          <input type="hidden" name="seo_eng" value="" />';
                }
            }
            ?>
            
            <br>
         <input type="submit" name="submit_page" class="btn btn-info" value="Save"/>
<script src="js/ckeditor/ckeditor.js"></script>
            <script>
                // Replace the <textarea id="editor1"> with a CKEditor
                // instance, using default configuration.
                CKEDITOR.replace( 'english' ,{language: 'en'} );
            </script>
            <script>
                // Replace the <textarea id="editor1"> with a CKEditor
                // instance, using default configuration.
                CKEDITOR.replace( 'arabic' ,{language: 'ar'});
            </script>
            
        </form>
				
<div class="clearfix"> </div>
<!-- script for tabs -->
<div class="md">
            <?php
            $type = 5;
            $typeName = "Media";
            $pageName = "pages";
            $allowed = array('png', 'jpg', 'gif', 'jpeg');

            include_once 'class/gallery.php';
            $last = time();
            if (isset($_SESSION["upload_state"])) {
                if ($_SESSION["upload_state"] == 'done') {
                    $message = '<div class="alert alert-success" role="alert"><strong></strong>' . $typeName . 's Uploaded Successfully</div>';
                }
                if ($_SESSION["upload_state"] == 'no') {
                    $message = '<div class="alert alert-danger" role="alert"><strong>Error!!</strong> Please Select Correct ' . $typeName . ' Files</div>';
                }
            }
            if (isset($_FILES['upl'])) {
                for ($i = 0; $i < count($_FILES['upl']['name']); $i++) {
                    $filename = basename($_FILES['upl']['name'][$i]);
                    $extension = pathinfo($filename, PATHINFO_EXTENSION);
                    $newfilename = time() . ceil(microtime() * 10000) . '.' . $extension;

                    if (in_array(strtolower($extension), $allowed) && $_FILES['upl']['error'][$i] == 0) {
                        $photoModel = new gallery();
                        $photoModel->uploaded_time = $last;
                        $photoModel->photoName = $newfilename;
                        $photoModel->tmpName = $_FILES['upl']['tmp_name'][$i];
                        $create = $photoModel->create($type, $typeName,1000);

                        if ($create) {
                            $_SESSION["upload_state"] = "done";
                        } else {
                            $_SESSION["upload_state"] = "no";
                        }
                    } else {
                        $_SESSION["upload_state"] = "no";
                    }
                }
            }

            if (isset($_POST['delete'])) {
                $photo = new gallery();
                $file = '../data/' . $typeName . '/' . $type . '/' . $_POST['photo_name'];
                $del = $photo->delete($_POST['photo_id']);
                if (unlink($file) && $del) {
                    $message = '<div class="alert alert-success" role="alert"><strong></strong>' . $typeName . ' Successfully Deleted </div>';
                } else {
                    $message = '<div class="alert alert-danger" role="alert"><strong></strong> Delete Error!!!</div>';
                }
            }

            if (isset($_POST['archive'])) {
                $photo = new gallery();

                $archive = $photo->archive($_POST['photo_id']);
                if ($archive) {
                    $message = '<div class="alert alert-success" role="alert"><strong></strong>' . $typeName . ' Successfully Archived </div>';
                } else {
                    $message = '<div class="alert alert-danger" role="alert"><strong></strong> Archived Error!!!</div>';
                }
            }

            if (isset($_POST['restore'])) {
                $photo = new gallery();

                $restore = $photo->restore($_POST['photo_id']);
                if ($restore) {
                    $message = '<div class="alert alert-success" role="alert"><strong></strong>' . $typeName . ' Successfully Restored </div>';
                } else {
                    $message = '<div class="alert alert-danger" role="alert"><strong></strong> Restored Error!!!</div>';
                }
            }

            if (isset($_POST['update'])) {
                $photoUpdate = new gallery();
                $photoUpdate->caption_eng = $_POST['caption_eng'];
                $photoUpdate->caption_ar = $_POST['caption_ar'];
                $photoUpdate->index_num = $_POST['index_num'];
                $update = $photoUpdate->update($_POST['photo_id']);
                if ($update) {
                    $message = '<div class="alert alert-success" role="alert"><strong></strong>' . $typeName . ' Updated Successfully</div>';
                } else {
                    $message = '<div class="alert alert-danger" role="alert"><strong></strong> Error While Updating!!!</div>';
                }
            }

            if (isset($message)) {
                echo $message;
                unset($_SESSION["upload_state"]);
            }
            ?>
        </div>

        <div class="row">
            <div class="col-md-12 graphs" >
                <div class="md">
                    <div class="alert alert-info" role="alert">
                        <strong>Media Files</strong>
                    </div>
                    <div class="col-sm-12 col-md-12 gallery-grids">
                        <div class="upload">
                            <div class="login-form">
                                <form id="upload" method="post" action="" enctype="multipart/form-data">
                                     <div id="drop">
                                        <a style="padding: 20px 0px;">Upload</a>
                                        <p>Select or Drop <?php echo $typeName; ?>s</p>
                                        <input type="file" name="upl[]" multiple />
                                    </div>
                                    <ul>
                                        <!-- The file uploads will be shown here -->
                                    </ul>
                                </form>
                            </div>
                            <div class="button" id="button">
                                <!--<div class="cancel"><a href="gallery.php">Cancel</a></div>-->
                                <div class="done"><a href="<?php echo $pageName.'.php?id='.$id.'&name='.$name; ?>">Done</a></div>
                                <div class="clear"> </div>
                            </div>
                            <script>
                                $("#button").hide();
                            </script>
                            <!-- JavaScript Includes -->
                            <script src="js/jquery.knob.js"></script>
                            <!-- JavaScript Includes -->
                            <!-- jQuery File Upload Dependencies -->
                            <script src="js/jquery.ui.widget.js"></script>
                            <script src="js/jquery.iframe-transport.js"></script>
                            <script src="js/jquery.fileupload.js"></script>
                            <!-- jQuery File Upload Dependencies -->
                            <!-- Main JavaScript file -->
                            <script src="js/script.js"></script>
                            <!-- Main JavaScript file -->
                        </div> 
                    </div>

<?php
$photoModel = new gallery();
$photoSet = $photoModel->fetchAll(0, $type);
if ($photoSet) {
    $i = 0;
    foreach ($photoSet as $photo) {
        echo '<div class="col-sm-2 col-md-2 gallery-grids">
					<div class="thumbnail">
						<img src="../data/' . $typeName . '/' . $type . '/' . $photo['photoName'] . '" class="img-responsive" alt="" style="height: 150px">				
						<div class="caption gallery-caption">
                                                <form action="" method="post">
                                                				
                                                    <input type="hidden" class="form-control" name="photo_id" value="' . $photo['id'] . '">
                                                    <input type="hidden" class="form-control" name="photo_name" value="' . $photo['photoName'] . '">';                                             
 

        if ($_SESSION['type_escape'] == 1) {
            echo '<input type="submit" class="btn btn-info" name="delete" value="Delete" style="width : 100%">';
        }
        echo'</p>
                                               </div>
                                               </form>
					</div>
				</div>';
    }
} else {
    echo '<div class="col-sm-6 col-md-6 gallery-grids">
					<p style="text-align:center;">No ' . $typeName . 's</p>
				</div>';
}
?>
                
            
                </div></div></div>
<?php include_once 'include/footer.php'; ?>