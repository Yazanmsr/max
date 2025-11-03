<?php
$categoryModel = new items();
$categorySet = $categoryModel->fetchAllMain_type();
if ($categorySet) {
    if ($lng == 0 or $lng == 1) {
        foreach ($categorySet as $category) {
            if ($category['name_eng'] == $_GET['page']) {
                $typeName = $category['id'];
                $categoryName = $category['name_eng'];
            }
        }
    } else {
        foreach ($categorySet as $category) {
            if ($category['name_ar'] == $_GET['page']) {
                $typeName = $category['id'];
                $categoryName = $category['name_ar'];
            }
        }
    }
}
?>
<script>
    $(document).ready(function () {
        $("#show").click(function () {
            $("#property").show();
            $("#show").hide();
        });
    });
</script>
<div id="myTabContent" class="tab-content">
    <div role="tabpanel" class="tab-pane fade in active" id="Sound" aria-labelledby="Sound-tab">

        <div class="col-md-12 graphs">
            <h4><button class="btn btn-info" id="show">New Item</button></h4>



            <?php if (isset($message)) echo $message; ?>
            <form  method="post" action="" enctype="multipart/form-data" id="property">

                <?php
                $TypesModel = new items();
                $typeSet = $TypesModel->fetchAllType($typeName);
                if (!isset($_POST['update_item'])) {
                    if ($typeSet) {
                        echo '<div class="col-md-4">';
                    } else {
                        echo '<div class="col-md-4">';
                    }
                    echo '<label>Select Item Images</label>
                                        <input name="upl[]" class="btn btn-info" type="file"  multiple >
                                    </div>';
                }
                
                  echo '<div class="col-md-8">';
                  if (!isset($_POST['update_item'])) {
                  echo '<label>Select Product Catalog (File Type .pdf)</label>';
                  } else {
                  if ($lng == 0 or $lng == 1) {
                  $currentnamepdf = "../data/" . $typeName . "/" . $images_id . "/" . str_replace(" ", "-", $ItemName_eng) . "-" . $pdftype . ".pdf";
                  } else {
                  $currentnamepdf = "../data/" . $typeName . "/" . $images_id . "/" . str_replace(" ", "-", $ItemName_ar) . "-" . $pdftype . ".pdf";
                  }
                  if (file_exists($currentnamepdf)) {
                  if ($lng == 0 or $lng == 1) {
                  echo '<label>' . str_replace(" ", "-", $ItemName_eng) . "-" . $pdftype . ".pdf</label>";
                  } else {
                  echo '<label>' . str_replace(" ", "-", $ItemName_ar) . "-" . $pdftype . ".pdf</label>";
                  }
                  } else {
                  echo '<label>Select Product Catalog (File Type .pdf)</label>';
                  }
                  }
                  echo '<input name="uplpdf[]" class="btn btn-info" type="file" >
                  </div>';
                 

                if ($typeSet) {
                    if (isset($_POST['update_item'])) {
                        echo '<div class="col-md-12">';
                    } else {
                        echo '<div class="col-md-12">';
                    }
                    
                    echo '<label>Item Sub Category</label>
                <select class="form-control" name="item_type">';
                    if (isset($_POST['update_item']) || !empty($type_id)) {
                        $TypeM = new items();
                        $typeSet2 = $TypeM->fetchTypeById($type_id);
                        if ($lng == 0 or $lng == 1) {
                            echo '<option value="' . $type_id . '">' . $typeSet2[0]['name_eng'] . '</option>';
                        } else {
                            echo '<option value="' . $type_id . '">' . $typeSet2[0]['name_ar'] . '</option>';
                        }
                    } else {
                        echo '<option value="0">Select</option>';
                    }



                    foreach ($typeSet as $type) {
                        if ($type_id != $type['id']) {
                            if ($lng == 0 or $lng == 1) {
                                echo '<option value="' . $type['id'] . '">' . $type['name_eng'] . '</option>';
                            } else {
                                echo '<option value="' . $type['id'] . '">' . $type['name_ar'] . '</option>';
                            }
                        }
                    }
                    echo '</select> 
        </div>';
                } else {
                    echo '<input type="hidden" name="item_type" value="1"/>';
                }
                ?> 

                <?php
                if ($lng == 0) {
                    echo '<div class="col-md-6">
                    <label>Item Name (English)</label>
                    <input type="text" name="ItemName_eng" value="' . $ItemName_eng . '" class="form-control" placeholder="Item Name" />
                </div>
                <div class="col-md-6">
                    <label>Item Name (Arabic)</label>
                    <input type="text" name="ItemName_ar" value="' . $ItemName_ar . '" class="form-control" placeholder="Item Name" />
                </div>';
                } elseif ($lng == 1) {
                    echo '<div class="col-md-12">
                    <label>Item Name (English)</label>
                    <input type="text" name="ItemName_eng" value="' . $ItemName_eng . '" class="form-control" placeholder="Item Name" />
                </div><input type="hidden" name="ItemName_ar" value="none" />';
                } else {
                    echo '<div class="col-md-12">
                    <label>Item Name (Arabic)</label>
                    <input type="text" name="ItemName_ar" value="' . $ItemName_ar . '" class="form-control" placeholder="Item Name" />
                </div><input type="hidden" name="ItemName_eng" value="none" />';
                }
                ?>
                <div class="row-sm">
                <div class="col-md-6">
                    <label>Item Price</label>
                    <div class="input-group">                        
                        <span class="input-group-addon">JOD</span>
                        <input type="number" value="<?php echo $short_des_eng; ?>" min="0" step="0.01" data-number-to-fixed="2" data-number-stepfactor="100" class="form-control currency" id="c2"  name="short_des_eng" />
                    </div>
                </div>
                    
                <div class="col-md-6">
                    <label>Item Barcode</label>
                    <input type="number" name="short_des_ar" value="<?php echo $short_des_ar; ?>" class="form-control" placeholder="Item Barcode"/>                          
                </div>
                    </div>
                <?php
                if ($lng == 0) {
                    echo '<div class="col-md-6">
                    <label>Item Information (English)</label>
                    <textarea name="ItemDes_eng" class="form-control" placeholder="English Description" id="info2">' . $des_eng . '</textarea>
                </div>
                <div class="col-md-6">
                    <label>Item Information (Arabic)</label>
                    <textarea name="ItemDes_ar" class="form-control" placeholder="Arabic Description" id="info">' . $des_ar . '</textarea>       
                </div>';
                } elseif ($lng == 1) {
                    echo '<div class="col-md-12">
                    <label>Item Information (English)</label>
                    <textarea name="ItemDes_eng" class="form-control" placeholder="English Description" id="info2">' . $des_eng . '</textarea>
                </div><input type="hidden" name="ItemDes_ar" value="none" />';
                } else {
                    echo '<div class="col-md-12">
                    <label>Item Information (Arabic)</label>
                    <textarea name="ItemDes_ar" class="form-control" placeholder="Arabic Description" id="info">' . $des_ar . '</textarea>       
                </div><input type="hidden" name="ItemDes_eng" value="none" />';
                }
                ?>
                <?php
                if ($seo) {
                    if ($lng == 0) {
                        echo '<div class="col-md-6"><br>
                        
                    <textarea class="form-control" name="seo_eng" rows="3" cols="10" maxlength="300" placeholder="Seo Meta Description (English)">' . $seo_eng . '</textarea>
                </div>
                <div class="col-md-6"><br>
                    <textarea class="form-control" name="seo_ar" rows="3" cols="10" maxlength="300" placeholder="Seo Meta Description (Arabic)">' . $seo_ar . '</textarea>       
                </div>';
                    } elseif ($lng == 1) {
                        echo '<div class="col-md-12"><br>
                    <textarea class="form-control" name="seo_eng" rows="3" cols="10" maxlength="300" placeholder="Seo Meta Description (English)">' . $seo_eng . '</textarea>
                </div><input type="hidden" name="seo_ar" value="" />';
                    } else {
                        echo '<div class="col-md-12"><br>
                    <textarea class="form-control" name="seo_ar" rows="3" cols="10" maxlength="300" placeholder="Seo Meta Description (Arabic)">' . $seo_ar . '</textarea>      
                </div><input type="hidden" name="seo_eng" value="" />';
                    }
                }
                ?>

                <script src="js/ckeditor/ckeditor.js"></script>
                <script>
                CKEDITOR.replace('info2', {language: 'en'});
                </script>
                <script>
                    CKEDITOR.replace('info', {language: 'ar'});
                </script>

                <input type="hidden" name="main_section" value="<?php echo $typeName; ?>"/>

                <div class="col-md-6">
                    <?php
                    echo '<input type="hidden" name="pdfname" value="';
                    if ($lng == 0 or $lng == 1) {
                        if (isset($ItemName_eng))
                            echo str_replace(" ", "-", $ItemName_eng) . "-" . $pdftype . '.pdf';
                    } else {
                        if (isset($ItemName_ar))
                            echo str_replace(" ", "-", $ItemName_ar) . "-" . $pdftype . '.pdf';
                    }
                    echo '">';
                    ?>
                    <input type="hidden" name="item_id" value="<?php if (isset($item_id)) echo $item_id; ?>"/>
                    <input type="hidden" class="form-control" name="typeName" value="<?php if (isset($typeName)) echo $typeName; ?>">
                    <input type="hidden" class="form-control" name="images_id" value="<?php if (isset($images_id)) echo $images_id; ?>">

                    <br>
                    <?php
                    if (isset($_POST['update_item'])) {
                        echo '<input type="submit" name="update_itemData" class="btn btn-info" value="Save Item">';
                    } else {
                        echo '<input type="submit" name="new_item" class="btn btn-info" value="Add Item">';
                    }
                    ?>
                </div>
            </form>

        </div>
        <script>
            $(document).ready(function () {

                $("#showT").click(function () {
                    $("#types").show();
                    $("#typesI").show();
                    $("#showT").hide();
                });

            });
        </script>



        <div class="col-md-8 graphs" >
            <div class="md">
                <div class="alert alert-info" role="alert">
                    <strong>Active <?php echo $categoryName; ?></strong>
                </div>
                <?php
                echo '<table class="table table-striped" >
                  
                    <tr class="warning">
                        <th style="padding: 5px !important;">Sort</th>
                        <th style="padding: 5px !important;">Image</th>
                        <th style="padding: 5px !important;">Name Arabic</th>                           
                        <th style="padding: 5px !important;">Name English</th>
                        <th style="padding: 5px !important;">Update</th>
                        <th style="padding: 5px !important;">Archive</th>';
                if ($_SESSION['type_escape'] == 1) {
                    echo '<th style="padding: 5px !important;">Delete</th>';
                }
                echo '</tr>';


                $itemModel = new items();
                $itemSet = $itemModel->fetchItemsByMain(0, $typeName);
                if ($itemSet) {

                    foreach ($itemSet as $item) {
                        $mainImage = $itemModel->fetchMainImage($item['images_id']);
                        echo '<form action="" method="post">
                                       <tr>   
                                       <td style="padding: 5px !important;">
                                       <input type="number" class="form-control" name="index_num" value="' . $item['index_num'] . '" style="margin-bottom: 5px;border-radius: 4px;height: 34px;width:60px;font-weight: 900;">
                                                   <input type="hidden" name="sold" value="1">

       
                      
                                       <input type="submit" class="btn btn-info" name="update_index" value="save" style="width : 60px;padding: 3px;"></td>';
                        if ($mainImage) {
                            echo'<td style="padding: 5px !important;"><img src="../data/' . $typeName . '/' . $item['images_id'] . '/' . $mainImage[0]['photoName'] . '" class="img-responsive zoom-img " style="height:50px;width : 100px;" alt=""></td>';
                        } else {
                            echo'';
                        }
                        if ($lng == 0 or $lng == 1) {
                            echo '<td style="padding: 5px !important;">' . $item['name_ar'] . '</td>';
                            echo '<td style="padding: 5px !important;">' . $item['name_eng'] . '</td>';
                        } else {
                            echo '<td style="padding: 5px !important;">' . $item['name_ar'] . '</td>';
                        }

                        echo '
                                    <td style="padding: 5px !important;"><input type="submit" class="btn btn-info" name="update_item" value="Info" style="width : 100%;padding: 3px;">
                                    <a href="itemImages.php?id=' . $item['id'] . '&type=' . $typeName . '&page=' . $categoryName . '" class="btn btn-info" style="width : 100%;padding: 3px;">Images</a>
                                    <td style="padding: 5px !important;"><input type="submit" class="btn btn-info" name="archive" value="Archive" style="width : 100%;padding: 3px;"></td>
                                    <input type="hidden" class="form-control" name="typeName" value="' . $typeName . '">
                                        <input type="hidden" class="form-control" name="item_id" value="' . $item['id'] . '">';
                        if ($lng == 0 or $lng == 1) {
                            echo '<input type="hidden" class="form-control" name="ItemName_eng" value="' . $item['name_eng'] . '">';
                        } else {
                            echo '<input type="hidden" class="form-control" name="ItemName_eng" value="' . $item['name_ar'] . '">';
                        }
                        echo '<input type="hidden" class="form-control" name="images_id" value="' . $item['images_id'] . '">
                                     ';
                        if ($_SESSION['type_escape'] == 1) {
                            echo '<td style="padding: 5px !important;"><input type="submit" class="btn btn-info" name="delete_item" value="Delete" style="width : 100%;padding: 3px;"></td>';
                        }
                        echo'</tr></form>';
                    }
                    echo '</table>';
                } else {
                    echo '</table><div class="col-sm-12 col-md-12 gallery-grids">
					<p style="text-align:center;">No ' . $categoryName . '</p>
				</div>';
                }
                ?>

            </div>
        </div>
        <div class="col-md-4 graphs" style="border-left: thick solid #06D995;">
            <div class="md">
                <div class="alert alert-info" role="alert">
                    <strong>Archived <?php echo $categoryName; ?></strong>
                </div>
                <?php
                $typeModel = new items();
                $itemSet = $itemModel->fetchItemsByMain(1, $typeName);

                if ($itemSet) {
                    echo '<table class="table table-striped" >
                  
                    <tr class="warning">

                        <th style="padding: 5px !important;">Name</th>
                        <th style="padding: 5px !important;">Restore</th>';
                    if ($_SESSION['type_escape'] == 1) {
                        echo '<th style="padding: 5px !important;">Delete</th>';
                    }
                    echo '</tr>';

                    foreach ($itemSet as $item) {
                        $mainImage = $itemModel->fetchMainImage($item['images_id']);
                        echo '<form action="" method="post">
                                       <tr>';
                        if ($lng == 0 or $lng == 1) {
                            echo '<td style="padding: 5px !important;">' . $item['name_eng'] . '</td>';
                        } else {
                            echo '<td style="padding: 5px !important;">' . $item['name_ar'] . '</td>';
                        }

                        echo ' <td style="padding: 5px !important;"><input type="submit" class="btn btn-info" name="restore" value="Restore"  style="width : 100%;padding: 3px;"></td>
                                                    <input type="hidden" class="form-control" name="item_id" value="' . $item['id'] . '">
                                                                                                 
                                                    <input type="hidden" class="form-control" name="typeName" value="' . $typeName . '">
                                                    <input type="hidden" class="form-control" name="images_id" value="' . $item['images_id'] . '">';
                        if ($lng == 0 or $lng == 1) {
                            echo '<input type="hidden" class="form-control" name="ItemName_eng" value="' . $item['name_eng'] . '">';
                        } else {
                            echo '<input type="hidden" class="form-control" name="ItemName_eng" value="' . $item['name_ar'] . '">';
                        }

                        if ($_SESSION['type_escape'] == 1) {
                            echo '<td style="padding: 5px !important;"><input type="submit" class="btn btn-info" name="delete_item" value="Delete" style="width : 100%;padding: 3px;"></td>';
                        }
                        echo'</tr></form>';
                    }
                    echo '</table>';
                } else {
                    echo '<table class="table table-striped" >
                  
                    <tr class="warning">

                        <th style="padding: 5px !important;">Name</th>
                        <th style="padding: 5px !important;">Restore</th>';
                    if ($_SESSION['type_escape'] == 1) {
                        echo '<th style="padding: 5px !important;">Delete</th>';
                    }
                    echo '</tr></table>';
                    echo '<div class="col-sm-12 col-md-12 gallery-grids">
					<p style="text-align:center;">No ' . $categoryName . '</p>
				</div>';
                }
                ?>

            </div>
        </div>
    </div></div>
