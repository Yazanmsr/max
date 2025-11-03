<?php
$typeName = $_GET['page'];
$categoryName = $_GET['page'];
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
            <h4><button class="btn btn-info" id="show">New Articles</button></h4>



            <?php if (isset($message)) echo $message; ?>
            <form  method="post" action="" enctype="multipart/form-data" id="property">




                <?php
                if (!isset($_POST['update_item'])) {
                    echo '<div class="col-md-12">
                                        <label>Select Articles Images</label>
                                        <input name="upl[]" class="btn btn-info" type="file"  multiple >
                                    </div>';
                }
                ?>

                <!-- datetime picker include --> 
                <script type="text/javascript" src="js/jquery.min.js"></script>
                <script type="text/javascript" src="js/moment.js"></script>
                <script type="text/javascript" src="js/bootstrap-datetimepicker.js"></script>
                <link rel="stylesheet" href="css/bootstrap-datetimepicker.css" />
                <!-- end of datetime picker include -->
                <div class="col-md-12">
                    <div class='col-md-4'>

                        <label>Articles Date </label>
                        <div class='input-group date' id='datetimepicker6'>
                            <input type='text' class="form-control" name="item_date" required="" value="<?php echo $item_date; ?>"/>
                            <span class="input-group-addon">
                                <span class="glyphicon glyphicon-calendar"></span>
                            </span>
                        </div>

                        <script type="text/javascript">
                    $(function () {
                        $('#datetimepicker6').datetimepicker();
                        $('#datetimepicker7').datetimepicker({
                            useCurrent: false //Important! See issue #1075
                        });
                        $("#datetimepicker6").on("dp.change", function (e) {
                            $('#datetimepicker7').data("DateTimePicker").minDate(e.date);
                        });
                        $("#datetimepicker7").on("dp.change", function (e) {
                            $('#datetimepicker6').data("DateTimePicker").maxDate(e.date);
                        });
                    });
                        </script>
                    </div>

                    <div class="col-md-4">
                        <label>Article Title (English)</label>
                        <input type="text" name="ItemName_eng" value="<?php echo $ItemName_eng; ?>" class="form-control" placeholder="Article Title (English)" />
                    </div>
                    <div class="col-md-4">
                        <label>Article Title (Arabic)</label>
                        <input type="text" name="ItemName_ar" value="<?php echo $ItemName_ar; ?>" class="form-control" placeholder="Article Title (Arabic)" />
                    </div>
                </div>
                <div class="col-md-6">
                    <label>Short Description (English)</label>
                    <textarea name="short_des_eng" class="form-control" placeholder="Short Description" rows="6"><?php echo $short_des_eng; ?></textarea>                         
                </div>
                <div class="col-md-6">
                    <label>Short Description (Arabic)</label>
                    <textarea name="short_des_ar" class="form-control" placeholder="Short Description" rows="6"><?php echo $short_des_ar; ?></textarea>                         
                </div>
                <div class="col-md-6">
                    <label>Articles Information (English)</label>
                    <textarea name="ItemDes_eng" class="form-control" placeholder="English Information" id="info"><?php echo $des_eng; ?></textarea>
                    <script src="js/ckeditor/ckeditor.js"></script>
                    <script>
            // Replace the <textarea id="editor1"> with a CKEditor
            // instance, using default configuration.
                CKEDITOR.replace('info', {language: 'en'});
                    </script>
                </div>


                <div class="col-md-6">
                    <label>Articles Information (Arabic)</label>
                    <textarea name="ItemDes_ar" class="form-control" placeholder="Arabic Information" id="info2"><?php echo $des_ar; ?></textarea>
                    <script src="js/ckeditor/ckeditor.js"></script>
                    <script>
            // Replace the <textarea id="editor1"> with a CKEditor
            // instance, using default configuration.
                CKEDITOR.replace('info2', {language: 'ar'});
                    </script>
                </div>

                <input type="hidden" name="item_type" value="1"/>
                <input type="hidden" name="main_section" value="<?php echo $typeName; ?>"/>
                <div class="col-md-6">

                    <input type="hidden" name="item_id" value="<?php if (isset($item_id)) echo $item_id; ?>"/>
                    <input type="hidden" class="form-control" name="typeName" value="<?php if (isset($typeName)) echo $typeName; ?>">

                    <br>
                    <?php
                    if (isset($_POST['update_item'])) {
                        echo '<input type="submit" name="update_itemData" class="btn btn-info" value="Save Articles">';
                    } else {
                        echo '<input type="submit" name="new_item" class="btn btn-info" value="Add Articles">';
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
                        <th style="padding: 5px !important;">Title (English)</th>
                        <th style="padding: 5px !important;">Title (Arabic)</th>
                        <th style="padding: 5px !important;">Date</th> 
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
                                       <input type="number" class="form-control" name="index_num" value="' . $item['index_num'] . '" style="margin-bottom: 5px;border-radius: 4px;height: 34px;width:55px;font-weight: 900;">
                                                   <input type="hidden" name="sold" value="1">

       
                      
                                       <input type="submit" class="btn btn-info" name="update_index" value="save" style="width : 55px;padding: 3px;"></td>';
                        if ($mainImage) {
                            echo'<td style="padding: 5px !important;"><img src="../data/' . $typeName . '/' . $item['images_id'] . '/' . $mainImage[0]['photoName'] . '" class="img-responsive zoom-img " style="height:100px;width : 100px;" alt=""></td>';
                        } else {
                            echo'<td style="padding: 5px !important;"><img src="images/t01.png" class="img-responsive zoom-img " style="height:100px;width : 100px;" alt=""></td>';
                        }
                        echo '<td style="padding: 5px !important;">' . $item['name_eng'] . '</td>';
                        $docM = new items();
                        $docSet = $docM->fetchItemsById($item['short_des_ar']);
                        echo '<td style="padding: 5px !important;">' . $item['name_ar'] . '</td>';
                        echo '<td style="padding: 5px !important;">' . date('d-m-Y', strtotime($item['item_date'])) . '</td>
                                    <td style="padding: 5px !important;"><input type="submit" class="btn btn-info" name="update_item" value="Info" style="width : 100%;padding: 3px;">
                                    <a href="itemImages.php?id=' . $item['id'] . '&type=' . $typeName . '&page=' . $categoryName . '" class="btn btn-info" style="width : 100%;padding: 3px;">Images</a>
                                    <td style="padding: 5px !important;"><input type="submit" class="btn btn-info" name="archive" value="Archive" style="width : 100%;padding: 3px;"></td>
                                    <input type="hidden" class="form-control" name="typeName" value="' . $typeName . '">
                                        <input type="hidden" class="form-control" name="item_id" value="' . $item['id'] . '">
                                    <input type="hidden" class="form-control" name="ItemName_eng" value="' . $item['name_eng'] . '">
                                    <input type="hidden" class="form-control" name="images_id" value="' . $item['images_id'] . '">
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
                echo '<table class="table table-striped" >
                  
                    <tr class="warning">

                        <th style="padding: 5px !important;">Name</th>
                        <th style="padding: 5px !important;">Restore</th>';
                if ($_SESSION['type_escape'] == 1) {
                    echo '<th style="padding: 5px !important;">Delete</th>';
                }
                echo '</tr>';



                $itemModel = new items();
                $itemSet = $itemModel->fetchItemsByMain(1, $typeName);
                if ($itemSet) {

                    foreach ($itemSet as $item) {
                        $mainImage = $itemModel->fetchMainImage($item['images_id']);
                        echo '<form action="" method="post">
                                       <tr>   
						
                 
                                    <td style="padding: 5px !important;">' . $item['name_eng'] . '</td>
                                     <td style="padding: 5px !important;"><input type="submit" class="btn btn-info" name="restore" value="Restore"  style="width : 100%;padding: 3px;"></td>
                                                    <input type="hidden" class="form-control" name="item_id" value="' . $item['id'] . '">
                                                                                                 
                                                    <input type="hidden" class="form-control" name="typeName" value="' . $typeName . '">
                                                    <input type="hidden" class="form-control" name="images_id" value="' . $item['images_id'] . '">
                                                        <input type="hidden" class="form-control" name="ItemName_eng" value="' . $item['name_eng'] . '">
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

    </div></div>
