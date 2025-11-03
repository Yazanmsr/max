<?php include_once 'include/header.php'; ?>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <h1 class="page-header">Manage Partners</h1>
        <div class="md">
            <?php
            $type = 100;
            $typeName = "image";
            $pageName = "partners";
            $allowed = array('png', 'jpg', 'gif', 'jpeg');

            include_once 'class/gallery.php';
            $last = time();
            if (isset($_SESSION["upload_state"])) {
                if ($_SESSION["upload_state"] == 'done') {
                    $message = '<div class="alert alert-success" role="alert"><strong></strong>partner ' . $typeName . 's Uploaded Successfully</div>';
                }
                if ($_SESSION["upload_state"] == 'no') {
                    $message = '<div class="alert alert-danger" role="alert"><strong>Error!!</strong> Please Select Correct partner ' . $typeName . ' Files</div>';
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
                        $create = $photoModel->create($type, $typeName,300);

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
                    $message = '<div class="alert alert-success" role="alert"><strong></strong>Partner ' . $typeName . ' Successfully Deleted </div>';
                } else {
                    $message = '<div class="alert alert-danger" role="alert"><strong></strong> Delete Error!!!</div>';
                }
            }

            if (isset($_POST['archive'])) {
                $photo = new gallery();

                $archive = $photo->archive($_POST['photo_id']);
                if ($archive) {
                    $message = '<div class="alert alert-success" role="alert"><strong></strong>Partner ' . $typeName . ' Successfully Archived </div>';
                } else {
                    $message = '<div class="alert alert-danger" role="alert"><strong></strong> Archived Error!!!</div>';
                }
            }

            if (isset($_POST['restore'])) {
                $photo = new gallery();

                $restore = $photo->restore($_POST['photo_id']);
                if ($restore) {
                    $message = '<div class="alert alert-success" role="alert"><strong></strong>Partner ' . $typeName . ' Successfully Restored </div>';
                } else {
                    $message = '<div class="alert alert-danger" role="alert"><strong></strong> Restored Error!!!</div>';
                }
            }

            if (isset($_POST['update'])) {
                $photoUpdate = new gallery();
                $photoUpdate->caption_eng = $_POST['caption_eng'];
                $photoUpdate->caption_ar = $_POST['caption_ar'];
                $photoUpdate->index_num = $_POST['index_num'];
                $photoUpdate->website_link = $_POST['website_link'];
                $update = $photoUpdate->update($_POST['photo_id']);
                if ($update) {
                    $message = '<div class="alert alert-success" role="alert"><strong></strong>Partner ' . $typeName . ' Updated Successfully</div>';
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
            <div class="col-md-8 graphs" >
                <div class="md">
                    <div class="alert alert-info" role="alert">
                        <strong>Active Partner <?php echo $typeName; ?>s</strong>
                    </div>
                    <div class="col-sm-6 col-md-6 gallery-grids">
                        <div class="upload">
                            <div class="login-form">
                                <form id="upload" method="post" action="" enctype="multipart/form-data">
                                    <div id="drop">
                                        <a>Upload</a>
                                        <p>Select or Drop Partner <?php echo $typeName; ?>s</p>
                                        <input type="file" name="upl[]" multiple />
                                    </div>
                                    <ul>
                                        <!-- The file uploads will be shown here -->
                                    </ul>
                                </form>
                            </div>
                            <div class="button" id="button">
                                <!--<div class="cancel"><a href="gallery.php">Cancel</a></div>-->
                                <div class="done"><a href="<?php echo $pageName; ?>.php">Done</a></div>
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
                            echo '<div class="col-sm-6 col-md-6 gallery-grids">
					<div class="thumbnail" style="background:#A8D1B1;">
						<img src="../data/' . $typeName . '/' . $type . '/' . $photo['photoName'] . '" class="img-responsive zoom-img " alt="">				
						<div class="caption gallery-caption">
                                                <form action="" method="post">
                                                <p>Image Sort : <input type="number" class="form-control1" name="index_num"  value="' . $photo['index_num'] . '" style="margin-bottom: 5px;border-radius: 4px;height: 34px;width:35%;font-weight: 900;text-align:center;">';
                            if ($lng == 0) {
                                echo '<p><input type="text" class="form-control" name="caption_eng" value="' . $photo['caption_eng'] . '" placeholder="Caption English"></p>
							<p><input type="text" class="form-control" name="caption_ar" value="' . $photo['caption_ar'] . '" placeholder="Caption Arabic"></p>';
                            } elseif ($lng == 1) {
                                echo '<p><input type="text" class="form-control" name="caption_eng" value="' . $photo['caption_eng'] . '" placeholder="Caption English"></p>
		<input type="hidden" class="form-control" name="caption_ar" value="' . $photo['caption_ar'] . '" placeholder="Caption Arabic">';
                            } else {
                                echo '<input type="hidden" class="form-control" name="caption_eng" value="' . $photo['caption_eng'] . '" placeholder="Caption English">
							<p><input type="text" class="form-control" name="caption_ar" value="' . $photo['caption_ar'] . '" placeholder="Caption Arabic"></p>';
                            }
                            echo '<p><input type="text" class="form-control" name="website_link" value="' . $photo['website_link'] . '" placeholder="Website Link"></p>
                                                    <input type="hidden" class="form-control" name="photo_id" value="' . $photo['id'] . '">
                                                    <input type="hidden" class="form-control" name="photo_name" value="' . $photo['photoName'] . '">                                             
                                                    <input type="submit" class="btn btn-info" name="update" value="Update" style="width : 49%">
                                                    <input type="submit" class="btn btn-info" name="archive" value="Archive" style="width : 49%" >';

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
					<p style="text-align:center;">No Partner ' . $typeName . 's</p>
				</div>';
                    }
                    ?>
                </div>
            </div>
            <div class="col-md-4 graphs" style="border-left: thick solid #06D995;">
                <div class="md">
                    <div class="alert alert-info" role="alert">
                        <strong>Archived Partner <?php echo $typeName; ?>s</strong>
                    </div>
                    <?php
                    $photoModel = new gallery();
                    $photoSet = $photoModel->fetchAll(1, $type);
                    if ($photoSet) {
                        $i = 0;
                        foreach ($photoSet as $photo) {
                            echo '<div class="col-sm-6 col-md-12 gallery-grids">
					<div class="thumbnail">
						<img src="../data/' . $typeName . '/' . $type . '/' . $photo['photoName'] . '" class="img-responsive zoom-img " alt="" style="opacity: 0.50;">				
						<div class="caption gallery-caption">
                                                <form action="" method="post">';
                            if ($lng == 0) {
                                echo '<p><input type="text" class="form-control" name="caption_eng" value="' . $photo['caption_eng'] . '" placeholder="Caption English" readonly></p>
							<p><input type="text" class="form-control" name="caption_ar" value="' . $photo['caption_ar'] . '" placeholder="Caption Arabic" readonly></p>';
                            } elseif ($lng == 1) {
                                echo '<p><input type="text" class="form-control" name="caption_eng" value="' . $photo['caption_eng'] . '" placeholder="Caption English" readonly></p>
		<input type="hidden" class="form-control" name="caption_ar" value="' . $photo['caption_ar'] . '" placeholder="Caption Arabic">';
                            } else {
                                echo '<input type="hidden" class="form-control" name="caption_eng" value="' . $photo['caption_eng'] . '" placeholder="Caption English">
							<p><input type="text" class="form-control" name="caption_ar" value="' . $photo['caption_ar'] . '" placeholder="Caption Arabic" readonly></p>';
                            }
                            echo '<p><input type="text" class="form-control" name="website_link" value="' . $photo['website_link'] . '" placeholder="Website Link" readonly></p>
                                                    <input type="hidden" class="form-control" name="photo_id" value="' . $photo['id'] . '">
                                                    <input type="hidden" class="form-control" name="photo_name" value="' . $photo['photoName'] . '">
                                                    
                                                    
                                                    <input type="submit" class="btn btn-info" name="restore" value="Restore" style="width : 100%">';
                            if ($_SESSION['type_escape'] == 1) {
                                echo '<input type="submit" class="btn btn-info" name="delete" value="Delete" style="width : 100%">';
                            }
                            echo '</p>
                                               </div>
                                               </form>
					</div>
				</div>';
                        }
                    } else {
                        echo '<div class="col-sm-6 col-md-12 gallery-grids">
					<p style="text-align:center;">No Archived Partner ' . $typeName . 's</p>
				</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
        <?php include_once 'include/footer.php'; ?>