<?php include_once 'include/header.php'; ?>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <h1 class="page-header">Manage Categories</h1>
        <?php
        include_once 'class/items_cl.php';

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

        $main_id = $main_name_eng = $main_name_ar = $image_dir = "";
        if (isset($_POST['create_main'])) {
            $main_name_eng = $_POST['main_name_eng'];
            $main_name_ar = $_POST['main_name_ar'];


            if (!empty($_POST['main_name_eng']) && !empty($_POST['main_name_ar'])) {
                $Info = new items();
                $main_name_eng = $Info->main_name_eng = htmlspecialchars($_POST['main_name_eng'], ENT_QUOTES);
                $main_name_ar = $Info->main_name_ar = htmlspecialchars($_POST['main_name_ar'], ENT_QUOTES);

                $create = $Info->createMain_type();
                if ($create) {
                    $main_name_eng = $main_name_ar = "";
                    $messageMain = '<div class="alert alert-success" role="alert"><strong></strong>Successfully Create Main Category</div>';
                } else {
                    $messageMain = '<div class="alert alert-danger" role="alert"><strong></strong> Error Happends!!!</div>';
                }
            } else {
                $messageMain = '<div class="alert alert-danger" role="alert"><strong></strong>Please Fill Main Category Data</div>';
            }
        }

        if (isset($_POST['update_main'])) {
            if (!empty($_POST['main_name_eng']) && !empty($_POST['main_name_ar'])) {
                $Model = new items();
                $Model->main_name_eng = $_POST['main_name_eng'];
                $Model->main_name_ar = $_POST['main_name_ar'];
                $Model->index_num = $_POST['index_num'];
                $Model->images_id = "c" . $_POST['main_id'];
                $data = $Model->updateMain_type($_POST['main_id']);
                if ($data) {
                    $messageMain = '<div class="alert alert-success" role="alert"><strong></strong>Main Category Updated Successfully</div>';
                    if (isset($_FILES['uplcat']) && !empty($_FILES['uplcat']['name'])) {
                        $update_image = $Model->update_image($_FILES['uplcat'], 'category',800);
                        if ($update_image) {
                            $messageMain = $messageMain . '<div class="alert alert-success" role="alert"><strong></strong> Image Update Successfully</div>';
                        } else {
                            $messageMain = $messageMain . '<div class="alert alert-danger" role="alert"><strong>Error!!</strong> While Updating Image</div>';
                        }
                    }
                } else {
                    $messageMain = '<div class="alert alert-danger" role="alert"><strong></strong> Error While Updating!!!</div>';
                }
            } else {
                $messageMain = '<div class="alert alert-danger" role="alert"><strong></strong>Please Fill Main Category Data</div>';
            }
        }

        if (isset($_POST['delete_main'])) {
            $delete_type = new items();
            $check = $delete_type->fetchAllType($_POST['main_id']);
            if (!$check) {
                $delete = new items();
                $del = $delete->deleteMain_type($_POST['main_id'], $_POST['images_id']);
                if ($del) {
                    if (!empty($_POST['images_id'])) {
                        unlink($_POST['image_dir']);
                    }
                    $messageMain = '<div class="alert alert-success" role="alert"><strong></strong>Main Category Successfully Deleted </div>';
                } else {
                    $messageMain = '<div class="alert alert-danger" role="alert"><strong></strong> Delete Error!!!</div>';
                }
            } else {
                $messageMain = '<div class="alert alert-danger" role="alert"><strong>Error!!!</strong> This Main Category Have Sub Category</div>';
            }
        }
        $TypeName_eng = $TypeName_ar = $have_qty = "";
        if (isset($_POST['new_type'])) {
            $typeModel = new items();
            $TypeName_eng = $_POST['TypeName_eng'];
            $TypeName_ar = $_POST['TypeName_ar'];
            $category = $_POST['category'];

            if (!empty($_POST['TypeName_ar']) && !empty($_POST['TypeName_eng'])) {
                $typeModel->TypeName_eng = $TypeName_eng;
                $typeModel->TypeName_ar = $TypeName_ar;
                $typeModel->category = $category;


                $create_type = $typeModel->create_type();
                if ($create_type) {
                    $TypeName_eng = $TypeName_ar = $have_qty = "";
                    $messageMain = '<div class="alert alert-success" role="alert"><strong></strong>Sub Category Create Successfully</div>';
                } else {
                    $messageMain = '<div class="alert alert-danger" role="alert"><strong>Error!!</strong> While Creating</div>';
                }
            } else {
                $messageMain = '<div class="alert alert-danger" role="alert"><strong></strong> Please Fill Sub Category Data</div>';
            }
        }

        if (isset($_POST['update_type'])) {

            $typeModel = new items();
            $typeModel->TypeName_eng = $_POST['TypeName_eng'];
            $typeModel->TypeName_ar = $_POST['TypeName_ar'];
            $typeModel->category = $_POST['category'];
            $typeModel->index_num = $_POST['index_num'];
            $typeModel->images_id = "c" . $_POST['category'] . $_POST['type_id'];

            $data = $typeModel->update_type($_POST['type_id']);
            if ($data) {
                $messageMain = '<div class="alert alert-success" role="alert"><strong></strong>Sub Category Updated Successfully</div>';
                if (isset($_FILES['upltype']) && !empty($_FILES['upltype']['name'])) {
                    $update_image = $typeModel->update_image($_FILES['upltype'], 'category',800);
                    if ($update_image) {
                        $messageMain = $messageMain . '<div class="alert alert-success" role="alert"><strong></strong>Image Update Successfully</div>';
                    } else {
                        $messageMain = $messageMain . '<div class="alert alert-danger" role="alert"><strong>Error!!</strong> While Updating Image</div>';
                    }
                }
            } else {
                $messageMain = '<div class="alert alert-danger" role="alert"><strong></strong> Error While Updating Sub Category!!!</div>';
            }
        }
        if (isset($_POST['delete_type'])) {
            $delete_type = new items();
            $check = $delete_type->fetchItemsByTypeC($_POST['type_id']);
            if (!$check) {
                $del = $delete_type->deleteType($_POST['type_id'], $_POST['images_id']);
                if ($del) {
                    if (!empty($_POST['images_id'])) {
                        unlink($_POST['image_dir']);
                    }
                    $messageMain = '<div class="alert alert-success" role="alert"><strong></strong>Sub Category Successfully Deleted </div>';
                } else {
                    $messageMain = '<div class="alert alert-danger" role="alert"><strong></strong> Sub Category Delete Error!!!</div>';
                }
            } else {
                $messageMain = '<div class="alert alert-danger" role="alert"><strong>Error!!!</strong> This Sub Category Have Items</div>';
            }
        }
        ?>

        <div class="row">
            <div class="col-md-12">
                <h4>Manage Main Category</h4>
                <?php if (isset($messageMain)) echo $messageMain; ?>
                <form  method="POST" action="">
                    <?php
                    if ($lng == 0) {
                        echo '<div class="col-md-4">
                        <label>Category Name (English)</label>
                        <input type="text" name="main_name_eng"  value="' . $main_name_eng . '" class="form-control" placeholder="Category Name (English)" />           
                    </div>

                    <div class="col-md-4">
                        <label>Category Name (Arabic)</label>
                        <input type="text" name="main_name_ar"  value="' . $main_name_ar . '" class="form-control" placeholder="Category Name (Arabic)" />           
                    </div>';
                    } elseif ($lng == 1) {
                        echo '<div class="col-md-8">
                        <label>Category Name (English)</label>
                        <input type="text" name="main_name_eng"  value="' . $main_name_eng . '" class="form-control" placeholder="Category Name (English)" />           
                    </div><input type="hidden" name="main_name_ar" value="none" />';
                    } else {
                        echo '<div class="col-md-8">
                        <label>Category Name (Arabic)</label>
                        <input type="text" name="main_name_ar"  value="' . $main_name_ar . '" class="form-control" placeholder="Category Name (Arabic)" />           
                    </div><input type="hidden" name="main_name_eng" value="none" />';
                    }
                    ?>
                    <div class="col-md-4">
                        <br>
                        <input type="submit" name="create_main" class="btn btn-info" value="Add Main Category" style="width: 100%">

                    </div>
                </form>
                <div class="md">
                    <table class="table table-striped" >    
                        <?php
                        $categoryModel = new items();
                        $categorySet = $categoryModel->fetchAllMain_type();
                        if ($categorySet) {

                            foreach ($categorySet as $category) {
                                if ($lng == 0 or $lng == 1) {
                                echo '<tr class="warning">
                            <th  colspan="6" style="padding: 5px !important;text-align:center;background: #040303;color: #fff;">Manage ' . $category['name_eng'] . ' Category</th>      
                        </tr>';
                                } else {
                                    echo '<tr class="warning">
                            <th  colspan="6" style="padding: 5px !important;text-align:center;background: #040303;color: #fff;">Manage ' . $category['name_ar'] . ' Category</th>      
                        </tr>';
                                }
                                echo '<tr class="warning">
                            <th style="padding: 5px !important;">Sort</th>';
                                if ($lng == 0) {
                                    echo '<th style="padding: 5px !important;">Name (English)</th>
                            <th style="padding: 5px !important;">Name (Arabic)</th>';
                                } elseif ($lng == 1) {
                                    echo '<th style="padding: 5px !important;">Name (English)</th>';
                                } else {
                                    echo '<th style="padding: 5px !important;">Name (Arabic)</th>';
                                }
                                echo '<th style="padding: 5px !important;">Category ّImage</th>
                            <th style="padding: 5px !important;">Update</th>';
                                if ($_SESSION['type_escape'] == 1) {
                                    echo '<th style="padding: 5px !important;">Delete</th>';
                                }
                                echo '
                        </tr>';
                                echo '
                                   
                                    <form action="" method="POST" enctype="multipart/form-data">
                                    <tr>  
                                    <td style="padding: 5px !important;">
                                    <input type="number" class="form-control" name="index_num" value="' . $category['index_num'] . '" style="margin-bottom: 5px;border-radius: 4px;height: 34px;width:55px;font-weight: 900;"></td>';
                                if($lng == 0){
                                    echo '<td style="padding: 5px !important;"><input type="text" name="main_name_eng"  value="' . $category['name_eng'] . '" class="form-control" placeholder="Category Name (English)"/> </td>
                                    <td style="padding: 5px !important;"><input type="text" name="main_name_ar"  value="' . $category['name_ar'] . '" class="form-control" placeholder="Category Name (Arabic)"/> </td>';                                   
                                }elseif ($lng == 1) {
                                    echo '<td style="padding: 5px !important;"><input type="text" name="main_name_eng"  value="' . $category['name_eng'] . '" class="form-control" placeholder="Category Name (English)"/> </td>
                                    <input type="hidden" name="main_name_ar"  value="' . $category['name_ar'] . '" class="form-control" placeholder="Category Name (Arabic)"/> '; 
                                } else {
                                    echo '<input type="hidden" name="main_name_eng"  value="' . $category['name_eng'] . '" class="form-control" placeholder="Category Name (English)"/> 
                                    <td style="padding: 5px !important;"><input type="text" name="main_name_ar"  value="' . $category['name_ar'] . '" class="form-control" placeholder="Category Name (Arabic)"/> </td>'; 
                                }                
                                     echo '<input type="hidden" class="form-control" name="main_id" value="' . $category['id'] . '">
                                        <input type="hidden" class="form-control" name="images_id" value="' . $category['images_id'] . '"/>';
                                $MainPhoto = $categoryModel->fetchItemImages(0, 'c' . $category['id']);
                                if ($MainPhoto) {
                                    $image_dirM = '../data/category/' . $category['images_id'] . '/' . $MainPhoto[0]['photoName'];
                                    echo '<input type="hidden" class="form-control" name="image_dir" value="' . $image_dirM . '"/>';
                                } else {
                                    $image_dirM = "";
                                    echo '<input type="hidden" class="form-control" name="image_dir" value=""/>';
                                }

                                echo'<td style="padding: 5px !important;"><input name="uplcat" class="btn btn-info" type="file"  id="files' . $category['id'] . '">';
                                if (!empty($image_dirM)) {
                                    echo '<img src ="' . $image_dirM . '" id="image' . $category['id'] . '" style="height: 100px;"/>';
                                } else {
                                    echo '<img id="image' . $category['id'] . '" style="height: 100px;"/>';
                                }

                                echo '<script>
                    document.getElementById("files' . $category['id'] . '").onchange = function () {
                        var reader = new FileReader();

                        reader.onload = function (e) {
                            // get loaded data and render thumbnail.
                            document.getElementById("image' . $category['id'] . '").src = e.target.result;
                        };

                        // read the image file as a data URL.
                        reader.readAsDataURL(this.files[0]);
                    };
                </script></td>
                <td style="padding: 5px !important;"><input type="submit" class="btn btn-info" name="update_main" value="Update" style="width : 100%;padding: 3px;"></td>';
                                if ($_SESSION['type_escape'] == 1) {
                                    echo '<td style="padding: 5px !important;"><input type="submit" class="btn btn-info" name="delete_main" value="Delete" style="width : 100%;padding: 3px;"></td>';
                                }
                                echo '</tr></form>';
                                $TypesModel = new items();
                                $typeSet = $TypesModel->fetchAllType($category['id']);

                                echo '<tr style="background: #b5b4b4;">
                        <form action="" method="post">
                        <td></td>';
                                if($lng == 0){
                        echo '<td style="padding: 5px !important;"><input type="text" name="TypeName_eng"   class="form-control" placeholder="Sub Category Name (English)" /></td>
                                    <td style="padding: 5px !important;"><input type="text" name="TypeName_ar"  class="form-control" placeholder="Sub Category Name (Arabic)" /></td>';
                                }elseif ($lng == 1) {
                                    echo '<td style="padding: 5px !important;"><input type="text" name="TypeName_eng"   class="form-control" placeholder="Sub Category Name (English)" /></td>
                                   <input type="hidden" name="TypeName_ar"  class="form-control" placeholder="Sub Category Name (Arabic)" />'; 
                                } else {
                                     echo '<input type="hidden" name="TypeName_eng"   class="form-control" placeholder="Sub Category Name (English)" />
                                    <td style="padding: 5px !important;"><input type="text" name="TypeName_ar"  class="form-control" placeholder="Sub Category Name (Arabic)" /></td>';
                                }
                                    echo '<td colspan="3"style="padding: 5px !important;"><input type="submit" class="btn btn-info" name="new_type" value="Add Sub Category" style="width : 100%;padding: 3px;"></td>
                                    <input type="hidden" class="form-control" name="category" value="' . $category['id'] . '">
                                        
                                    </form></tr>';
                                if ($typeSet) {

                                    foreach ($typeSet as $type) {
                                        echo '<form action="" method="post" enctype="multipart/form-data">
                                    <tr>  
                                    <td style="padding: 5px !important;">
                                       <input type="number" class="form-control" name="index_num" value="' . $type['index_num'] . '" style="margin-bottom: 5px;border-radius: 4px;height: 34px;width:55px;font-weight: 900;"></td>';
                                        if($lng == 0){
                                    echo '<td style="padding: 5px !important;"><input type="text" name="TypeName_eng"  value="' . $type['name_eng'] . '" class="form-control" placeholder="Sub Category Name (English)"/></td>
                                    <td style="padding: 5px !important;"><input type="text" name="TypeName_ar"  value="' . $type['name_ar'] . '" class="form-control" placeholder="Sub Category Name (Arabic)"/></td>';
                                        }elseif ($lng == 1) {
                                            echo '<td style="padding: 5px !important;"><input type="text" name="TypeName_eng"  value="' . $type['name_eng'] . '" class="form-control" placeholder="Sub Category Name (English)"/></td>
                                    <input type="hidden" name="TypeName_ar"  value="' . $type['name_ar'] . '" class="form-control" placeholder="Sub Category Name (Arabic)"/>';
                                        } else {
                                            echo '<input type="hidden" name="TypeName_eng"  value="' . $type['name_eng'] . '" class="form-control" placeholder="Sub Category Name (English)"/>
                                    <td style="padding: 5px !important;"><input type="text" name="TypeName_ar"  value="' . $type['name_ar'] . '" class="form-control" placeholder="Sub Category Name (Arabic)"/></td>';
                                        }
                                     echo '<input type="hidden" class="form-control" name="type_id" value="' . $type['id'] . '">
                                     <input type="hidden" class="form-control" name="category" value="' . $category['id'] . '">
                                     <input type="hidden" class="form-control" name="images_id" value="' . $type['images_id'] . '"/>';
                                        $MainPhoto = $categoryModel->fetchItemImages(0, 'c' . $category['id'] . $type['id']);
                                        if ($MainPhoto) {
                                            $image_dirS = '../data/category/' . $category['images_id'] . $type['id'] . '/' . $MainPhoto[0]['photoName'];
                                            echo '<input type="hidden" class="form-control" name="image_dir" value="' . $image_dirS . '"/>';
                                        } else {
                                            $image_dirS = "";
                                            echo '<input type="hidden" class="form-control" name="image_dir" value=""/>';
                                        }


                                        echo'<td style="padding: 5px !important;"><input name="upltype" class="btn btn-info" type="file" id="files' . $category['id'] . $type['id'] . '">';
                                        if (!empty($image_dirS)) {
                                            echo '<img src ="' . $image_dirS . '" id="image' . $category['id'] . $type['id'] . '" style="height: 100px;"/>';
                                        } else {
                                            echo '<img id="image' . $category['id'] . $type['id'] . '" style="height: 100px;"/>';
                                        }
                                        echo ' <script>
                    document.getElementById("files' . $category['id'] . $type['id'] . '").onchange = function () {
                        var reader = new FileReader();

                        reader.onload = function (e) {
                            // get loaded data and render thumbnail.
                            document.getElementById("image' . $category['id'] . $type['id'] . '").src = e.target.result;
                        };

                        // read the image file as a data URL.
                        reader.readAsDataURL(this.files[0]);
                    };
                </script></td>
                <td style="padding: 5px !important;"><input type="submit" class="btn btn-info" name="update_type" value="Update" style="width : 100%;padding: 3px;"></td>';
                                        if ($_SESSION['type_escape'] == 1) {
                                            echo '<td style="padding: 5px !important;"><input type="submit" class="btn btn-info" name="delete_type" value="Delete" style="width : 100%;padding: 3px;"></td>';
                                        }
                                        echo'</tr></form>';
                                    }
                                    echo '</div>';
                                }
                            }
                        } else {
                            echo '';
                        }
                        ?>
                    </table>
                </div>
            </div>




        </div>   



        <?php include_once 'include/footer.php'; ?>