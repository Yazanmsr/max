<?php include_once 'include/header.php';
include_once 'class/main_info.php';
        if (isset($_POST['update_state'])) {
            $mainInfo = new main_info();
            $update = $mainInfo->update_team($_POST['team_state']);
        }
        $showInfo = new main_info();
        $rows = $showInfo->fetchById(1);
        if ($rows) {
            $team_state = $rows[0]['team_state'];
        }
        ?>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <h1 class="page-header">Manage Office Members </h1>
        <div class="md">
            <?php
            $type = 0;
            $typeName = "member";
            $pageName = "our_team";
            $name_eng = $name_ar = $title_ar = $title_eng = $des_eng = $des_ar = $member_id = $image_dir = $images_id = $message = "";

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

            include_once 'class/our_team.php';
            if (isset($_POST['new_member'])) {
                $name_eng = $_POST['name_eng'];
                $name_ar = $_POST['name_ar'];
                $title_eng = $_POST['title_eng'];
                $title_ar = $_POST['title_ar'];
                $des_ar = $_POST['des_ar'];
                $des_eng = $_POST['des_eng'];
                $title_eng = $_POST['title_eng'];
                $title_ar = $_POST['title_ar'];
                if (!empty($_POST['name_eng']) && !empty($_POST['name_ar'])) {
                    $memberModel = new members();
                    $name_eng = $memberModel->name_eng = $_POST['name_eng'];
                    $name_ar = $memberModel->name_ar = $_POST['name_ar'];
                    $des_ar = $memberModel->des_ar = $_POST['des_ar'];
                    $des_eng = $memberModel->des_eng = $_POST['des_eng'];
                    $title_ar = $memberModel->title_ar = $_POST['title_ar'];
                    $title_eng = $memberModel->title_eng = $_POST['title_eng'];

                    if (isset($_FILES['upl']) && !empty($_FILES['upl']['name'])) {
                        $create = $memberModel->create();
                        if ($create) {
                            $create_image = $memberModel->create_images($_FILES['upl'], $typeName,500);
                            if ($create_image) {
                                $name_eng = $name_ar = $title_ar= $title_eng = $des_eng = $des_ar = "";
                                $message = '<div class="alert alert-success" role="alert"><strong></strong>Member Create Successfully</div>';
                            } else {
                                $message = $message . '<div class="alert alert-danger" role="alert"><strong>Error!!</strong> While Uploding Image</div>';
                            }
                        } else {
                            $message = '<div class="alert alert-danger" role="alert"><strong>Error!!</strong> While Creating</div>';
                        }
                    } else {
                        $message = '<div class="alert alert-danger" role="alert"><strong>Error!!</strong> Please Select Member Image</div>';
                    }
                } else {
                    $message = '<div class="alert alert-danger" role="alert"><strong>Error!!</strong> Please Fill Member Data</div>';
                }
            }
            if (isset($_POST['update'])) {
                $member_update = new members();
                $member = $member_update->fetchById($_POST['member_id']);
                $name_eng = $member[0]['name_eng'];
                $name_ar = $member[0]['name_ar'];
                $des_ar = $member[0]['des_ar'];
                $des_eng = $member[0]['des_eng'];
                $title_eng = $member[0]['title_eng'];
                $title_ar = $member[0]['title_ar'];
                $member_id = $_POST['member_id'];
                $images_id = $member[0]['images_id'];
                $mainImage = $member_update->fetchMainImage($member[0]['images_id']);
                $image_dir = '../data/' . $typeName . '/' . $member[0]['images_id'] . '/' . $mainImage[0]['photoName'];
            }
            if (isset($_POST['update_member'])) {
                $name_eng = $_POST['name_eng'];
                $name_ar = $_POST['name_ar'];
                $des_ar = $_POST['des_ar'];
                $des_eng = $_POST['des_eng'];
                $title_eng = $_POST['title_eng'];
                $title_ar = $_POST['title_ar'];
                $member_id = $_POST['member_id'];
                if (!empty($_POST['name_eng']) && !empty($_POST['name_ar'])) {
                    $memberModel = new members();
                    $name_eng = $memberModel->name_eng = $_POST['name_eng'];
                    $name_ar = $memberModel->name_ar = $_POST['name_ar'];
                    $des_ar = $memberModel->des_ar = $_POST['des_ar'];
                    $des_eng = $memberModel->des_eng = $_POST['des_eng'];
                    $title_ar = $memberModel->title_ar = $_POST['title_ar'];
                    $title_eng = $memberModel->title_eng = $_POST['title_eng'];
                    $images_id = $_POST['images_id'];

                    $update = $memberModel->update($_POST['member_id']);
                    if ($update) {
                        $message = '<div class="alert alert-success" role="alert"><strong></strong>Member Update Successfully</div>';
                        $name_eng = $name_ar = $title_ar= $title_eng = $des_eng = $des_ar = "";
                    } else {
                        $message = '<div class="alert alert-danger" role="alert"><strong>Error!!</strong> While Updating</div>';
                    }
                    if (isset($_FILES['upl']) && !empty($_FILES['upl']['name'])) {

                        // unlink image
                        $update_image = $memberModel->update_image($_FILES['upl'],$images_id,$typeName,500);
                        if ($update_image) {
                            unlink($_POST['image_dir']);
                            $message = $message . '<div class="alert alert-success" role="alert"><strong></strong>Image Update Successfully</div>';
                        } else {
                            $message = $message . '<div class="alert alert-danger" role="alert"><strong>Error!!</strong> While Updating Image</div>';
                        }
                    }
                } else {
                    $message = '<div class="alert alert-danger" role="alert"><strong>Error!!</strong> Please Fill Member Data</div>';
                }
            }
            if (isset($_POST['delete'])) {
                $delete_member = new members();
                $file = '../data/' . $typeName . '/' . $_POST['images_id'];
                $del = $delete_member->delete($_POST['member_id'], $_POST['images_id']);



                if (RemoveDirectory($file) && $del) {
                    $message = '<div class="alert alert-success" role="alert"><strong></strong>' . $typeName . ' Successfully Deleted </div>';
                } else {
                    $message = '<div class="alert alert-danger" role="alert"><strong></strong> Delete Error!!!</div>';
                }
            }

            if (isset($_POST['archive'])) {
                $member = new members();

                $archive = $member->archive($_POST['member_id']);
                if ($archive) {
                    $message = '<div class="alert alert-success" role="alert"><strong></strong>' . $typeName . ' Successfully Archived </div>';
                } else {
                    $message = '<div class="alert alert-danger" role="alert"><strong></strong> Archived Error!!!</div>';
                }
            }

            if (isset($_POST['restore'])) {
                $member = new members();

                $restore = $member->restore($_POST['member_id']);
                if ($restore) {
                    $message = '<div class="alert alert-success" role="alert"><strong></strong>' . $typeName . ' Successfully Restored </div>';
                } else {
                    $message = '<div class="alert alert-danger" role="alert"><strong></strong> Restored Error!!!</div>';
                }
            }
            if (isset($_POST['update_index'])) {
    $indexUpdate = new members();

    $indexUpdate->index_num = $_POST['index_num'];
    $update = $indexUpdate->indexUpdate($_POST['member_id']);
    if ($update) {
        $message = '<div class="alert alert-success" role="alert"><strong></strong>Member Updated Successfully</div>';
    } else {
        $message = '<div class="alert alert-danger" role="alert"><strong></strong> Error While Updating!!!</div>';
    }
}


            if (isset($message)) {
                echo $message;
            }
            ?>
        </div>
        <div class="row">
            <div class="col-md-12">

                <div class="login-form">
                    <form  method="post" action="" enctype="multipart/form-data">

                        <div class="col-md-8">
                            <?php
                            if($lng == 0){
                            echo '<div class="col-md-6">
                                <label>English Member Name</label>
                                <input type="text" name="name_eng"  value="'.$name_eng.'" class="form-control" placeholder="Member Name" />
                            </div>
                            <div class="col-md-6">
                                <label>Arabic Member Name</label>
                                <input type="text" name="name_ar" value="'.$name_ar.'" class="form-control" placeholder="Member Name" />
                            </div>
                            <!--<div class="col-md-6">
                                <label>English Member Title</label>
                            <input type="text" class="form-control" name="title_eng" value="'.$title_eng.'" placeholder="Member Title" />
                               </div>
                             <div class="col-md-6">
                                <label>Arabic Member Title</label>
                            <input type="text" class="form-control" name="title_ar" value="'.$title_ar.'" placeholder="Member Title" />
                               </div> -->
                               <input type="hidden" value="" name="title_eng">
                               <input type="hidden" value="" name="title_ar">
                            <div class="col-md-6">
                                <label>English Member Description</label>
                                <textarea name="des_eng"  class="form-control" placeholder="Member Description" >'.$des_eng.'</textarea>
                            </div>
                            <div class="col-md-6">
                                <label>Arabic Member Description</label>
                                <textarea name="des_ar" class="form-control"  placeholder="Member Description">'.$des_ar.'</textarea>
                            </div>';
                            } elseif($lng == 1) {
                                echo '<div class="col-md-12">
                                <label>English Member Name</label>
                                <input type="text" name="name_eng"  value="'.$name_eng.'" class="form-control" placeholder="Member Name" />
                            </div>
                            <div class="col-md-12">
                                <label>English Member Title</label>
                            <input type="text" class="form-control" name="title_eng"  value="'.$title_eng.'" placeholder="Member Title" />
                               </div>
                               <div class="col-md-12">
                                <label>English Member Description</label>
                                <textarea name="des_eng"  class="form-control" placeholder="Member Description" >'.$des_eng.'</textarea>
                            </div>
                               <input type="hidden" name="name_ar" value="none" />
                               <input type="hidden" name="title_ar" value="none" />
                               <input type="hidden" name="des_ar" value="none" />';
                            }else {
                               echo' <div class="col-md-12">
                                <label>Arabic Member Name</label>
                                <input type="text" name="name_ar" value="'.$name_ar.'" class="form-control" placeholder="Member Name" />
                            </div>
                             <div class="col-md-12">
                                <label>Arabic Member Title</label>
                            <input type="text" class="form-control" name="title_ar" value="'.$title_ar.'" placeholder="Member Title" />
                               </div>
                               <div class="col-md-12">
                                <label>Arabic Member Description</label>
                                <textarea name="des_ar" class="form-control"  placeholder="Member Description">'.$des_ar.'</textarea>
                            </div>
                            <input type="hidden" name="name_eng" value="none" />
                            <input type="hidden" name="title_eng" value="none" />
                            <input type="hidden" name="des_eng" value="none" />';
                            }
                            
                             ?>


                        <script src="js/ckeditorBasic/ckeditor.js"></script>
                        <script>
                            // Replace the <textarea id="editor1"> with a CKEditor
                            // instance, using default configuration.
                            CKEDITOR.replace('english', {language: 'en'});
                        </script>
                        <script>
                            // Replace the <textarea id="editor1"> with a CKEditor
                            // instance, using default configuration.
                            CKEDITOR.replace('arabic', {language: 'en'});
                        </script>
                            <input type="hidden" class="form-control" name="member_id" value="<?php echo $member_id; ?>"/>
                            <input type="hidden" class="form-control" name="images_id" value="<?php echo $images_id; ?>"/>
                            <input type="hidden" class="form-control" name="image_dir" value="<?php echo $image_dir; ?>"/>
                            <div class="col-md-2">
                                <br>
                                <?php
                                if (isset($_POST['update'])) {
                                    echo '<input type="submit" name="update_member" class="btn btn-info" value="Save Member">';
                                } else {
                                    echo '<input type="submit" name="new_member" class="btn btn-info" value="Add Member">';
                                }
                                ?>
                            </div>
                        </div> 
                         <div class="col-md-4">
                            <label>Select Member Image</label>
                            <input name="upl" class="btn btn-info" type="file" id="files" />
                            <?php if(!empty($image_dir)){
                               echo '<img src ="'.$image_dir.'" id="image" style="height: 100px;margin-left: 50px"/>'; 
                            }   else {
                                echo '<img id="image" style="height: 100px;margin-left: 50px"/>';
                                
                              }             
                            ?>
                <script>
                    document.getElementById("files").onchange = function () {
                        var reader = new FileReader();

                        reader.onload = function (e) {
                            // get loaded data and render thumbnail.
                            document.getElementById("image").src = e.target.result;
                        };

                        // read the image file as a data URL.
                        reader.readAsDataURL(this.files[0]);
                    };
                </script>
                        </div>
                    </form>
                </div>


            </div>
        </div>
        <div class="row">
            <div class="col-md-8 graphs" >
                <div class="md">
                    <div class="alert alert-info" role="alert">
                        <strong>Active <?php echo $typeName; ?>s</strong>
                    </div>


                    <?php
                    $memberModel = new members();
                    $memberSet = $memberModel->fetchAll(0);
                    if ($memberSet) {


                        echo '<table class="table table-striped" >
                                  <tr class="warning">
                        <th style="padding: 5px !important;">#</th>
                        <th style="padding: 5px !important;">Image</th>
                        <th style="padding: 5px !important;">Name</th>
                        <th style="padding: 5px !important;">Description</th>      
                        <th style="padding: 5px !important;width:100px;"></th></tr>';
                         $i= 1;
                        foreach ($memberSet as $member) {
                            $mainImage = $memberModel->fetchMainImage($member['images_id']);
                            
                                echo '<form action="" method="post"><tr>
                                  <td style="padding: 5px !important;">
                                  
                                       <input type="number" class="form-control" name="index_num" value="' . $member['index_num'] . '" style="margin-bottom: 5px;border-radius: 4px;height: 34px;width:55px;font-weight: 900;">
                                       <input type="submit" class="btn btn-info" name="update_index" value="save" style="width : 55px;padding: 3px;"></td>
                                 <td style="padding: 5px !important;"><img src="../data/' . $typeName . '/' . $member['images_id'] . '/' . $mainImage[0]['photoName'] . '" class="img-responsive zoom-img " width="120" alt=""></td>';
                                 if ($lng == 0 or $lng == 1) {
                                     echo '<td style="padding: 5px !important;">' . $member['name_eng'] . '</td>
                                         <td style="padding: 5px !important;">' . $member['des_eng'] . '</td>';
                                 } else {
                                     echo '<td style="padding: 5px !important;">' . $member['name_ar'] . '</td>
                                         <td style="padding: 5px !important;">' . $member['des_ar'] . '</td>';
                                 }
					  
                                              echo '<input type="hidden" class="form-control" name="member_id" value="' . $member['id'] . '">
                                                    <input type="hidden" class="form-control" name="images_id" value="' . $member['images_id'] . '">  
                                                    <td style="padding: 5px !important;"><input type="submit" class="btn btn-info" name="update" value="Update" style="width : 100%"> 
                                                    <input type="submit" class="btn btn-info" name="archive" value="Archive" style="width : 100%"> ';

                                if ($_SESSION['type_escape'] == 1) {
                                    echo '<input type="submit" class="btn btn-info" name="delete" value="Delete" style="width : 100%">';
                                }
                                echo'</td></tr></form>';
                            
                        }
                        echo'</table>';
                    } else {
                        echo '<div class="col-sm-6 col-md-6 gallery-grids">
					<p style="text-align:center;">No ' . $typeName . 's</p>
				</div>';
                    }
                    ?>
                </div>
            </div>
            <div class="col-md-4 graphs" style="border-left: thick solid #06D995;">
                <div class="md">
                    <div class="alert alert-info" role="alert">
                        <strong>Archived <?php echo $typeName; ?>s</strong>
                    </div>
                    <?php
                    $memberModel = new members();
                    $memberSet = $memberModel->fetchAll(1);
                    if ($memberSet) {


                        echo '<table class="table table-striped" >
                                  <tr class="warning">
                        <th style="padding: 5px !important;">#</th>
                        
                        <th style="padding: 5px !important;">Name</th>
                        <th style="padding: 5px !important;width:75px;"></th>     
                        <th style="padding: 5px !important;width:75px;"></th></tr>';
                        $i = 1;
                        foreach ($memberSet as $member) {
                            $mainImage = $memberModel->fetchMainImage($member['images_id']);
                            
                                echo '<tr>
                                  <td style="padding: 5px !important;">' . $i++ . '</td>';
                                if ($lng == 0 or $lng == 1) {
                                     echo '<td style="padding: 5px !important;">' . $member['name_eng'] . '</td>';
                                } else {
                                     echo '<td style="padding: 5px !important;">' . $member['name_ar'] . '</td>';
                                }
					  echo '<form action="" method="post">
                                              <input type="hidden" class="form-control" name="member_id" value="' . $member['id'] . '">
                                                    <input type="hidden" class="form-control" name="images_id" value="' . $member['images_id'] . '">  
                                                    <td style="padding: 5px !important;"> 
                                                    <input type="submit" class="btn btn-info" name="restore" value="Restore" style="width : 100%"> </td>';

                                if ($_SESSION['type_escape'] == 1) {
                                    echo '<td style="padding: 5px !important;"><input type="submit" class="btn btn-info" name="delete" value="Delete" style="width : 100%"></td>';
                                }
                                echo'</form></tr>';
                           
                        }
                        echo'</table>';
                    } else {
                        echo '<div class="col-sm-6 col-md-6 gallery-grids">
					<p style="text-align:center;">No Archived ' . $typeName . 's</p>
				</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
<?php include_once 'include/footer.php'; ?>
