<div id="myTabContent" class="tab-content">
    <div role="tabpanel" class="tab-pane fade in active" id="Sound" aria-labelledby="Sound-tab">
<?php if (isset($_POST['edit_page'])) {
echo '<div class="md">
    <form action="" method="post">
                 <div class="col-md-12"> 
                <h4>' . $ServiceName_eng . ' Page <input type="submit" name="submit_page" class="btn btn-info" value="Save"/></h4> 
        
            <h3>English</h3>
            <textarea class="form-control" name="text_eng" id="english" rows="30" cols="500">
                ' . $text_eng. '
            </textarea>
            <br>
            <h3>Arabic</h3>
            <textarea class="form-control" name="text_ar" id="arabic" rows="30" cols="80">
                 ' .$text_ar. '
            </textarea>
            <br>
         
<script src="js/ckeditor/ckeditor.js"></script>
            <script>
                // Replace the <textarea id="editor1"> with a CKEditor
                // instance, using default configuration.
                CKEDITOR.replace( "english" ,{language: "en"} );
            </script>
            <script>
                // Replace the <textarea id="editor1"> with a CKEditor
                // instance, using default configuration.
                CKEDITOR.replace( "arabic" ,{language: "en"});
            </script>
            <input type="hidden" name="page_id"  value="' . $page_id . '"/> 
                <input type="hidden" name="ServiceName_eng"  value="'.$ServiceName_eng.'" />
        
                  </div> 
                  </form>
            </div>';
            }
        
        if (isset($_POST['edit_service']) || $edit_on == 1) {

            echo '<form  method="post" action="" enctype="multipart/form-data">
                
                <div class="md">
                 <div class="col-md-12"> 
                <h4>' . $ServiceName_eng . ' Service</h4>
                   <div class="col-md-6">           
                    <div class="row">
                                  <div class="col-md-6">
                                    <label>Main Tittle (English)</label>
                                    <input type="text" name="ServiceName_eng"  value="'.$ServiceName_eng.'" class="form-control" placeholder="English Name" />
                                </div>
                                <div class="col-md-6">
                                    <label>Main Tittle (Arabic)</label>
                                    <input type="text" name="ServiceName_ar" value="'.$ServiceName_ar.'" class="form-control" placeholder="Arabic Name" />
                                </div>
                                        <div class="col-md-6">
                                    <label>Main Description (English)</label>
                                    <textarea name="ServiceDes_eng"  class="form-control" placeholder="English Description">'.$ServiceDes_eng.'</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label>Main Description (Arabic)</label>
                                    <textarea name="ServiceDes_ar" class="form-control" placeholder="Arabic Description" >'.$ServiceDes_ar.'</textarea>
                                </div>
                                  </div>
                                  
                    <div class="row">
                                        <div class="col-md-6">
                                    <label>Button Tittle (English)</label>
                                    <input type="text" name="buttonName_eng"  value="'.$buttonName_eng.'" class="form-control" placeholder="English Name" />
                                </div>
                                <div class="col-md-6">
                                    <label>Button Tittle (Arabic)</label>
                                    <input type="text" name="buttonName_ar" value="'.$buttonName_ar.'" class="form-control" placeholder="Arabic Name" />
                                </div>
                                        <div class="col-md-6">
                                    <label>Button Description (English)</label>
                                    <textarea name="buttonDes_eng"  class="form-control" placeholder="English Description">'.$buttonDes_eng.'</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label>Button Description (Arabic)</label>
                                    <textarea name="buttonDes_ar" class="form-control" placeholder="Arabic Description" >'.$buttonDes_ar.'</textarea>
                                </div>
                                 </div>  
                     </div>
                                 <div class="col-md-6">';



            echo '<input type="hidden" name="service_id" value="' . $pac_id . '"  />
                    <input type="hidden" name="image_dir" value="' . $image_dir . '"  />
                    <input type="hidden" name="page_id"  value="' . $page_id . '"/>  
                    <input type="hidden" name="images_id"  value="' . $images_id . '"/> 
 <div class="row">
                <label>Select Service Image (Dimensions : 940 * 380 px)</label>

                <input name="upl" class="btn btn-info" type="file" id="files" />
                <img src ="' . $image_dir . '" id="image"  class="img-responsive"/>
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
            <div class="row">
                        <input type="submit" class="btn btn-info" name="update_service" value="Save Service" style="padding: 3px;margin: 0 auto;">

                    </div>
            </div>       
                    
                        
                    

      
</form>
                    
               </div> 
            </div>
            
            
';
            
        }
        ?>



        <div class="col-md-12 graphs" >
            <h4>Services</h4>
<?php if (isset($message)) echo $message; ?>
            <div class="md">

<?php
$serviceModel = new service();
$serviceSet = $serviceModel->fetchAllpac();
if ($serviceSet) {

    foreach ($serviceSet as $service) {

        $itemsPacModel = new service();
      

      

        echo '<div class="col-md-6"><table class="table table-striped" style="height:400px;" >';

        echo '<tr class="warning">
                                            <th style="padding: 5px !important;text-align: center;background-color: rgb(22, 10, 35);color:#fff;" colspan="5">' . $service['name_eng'] . '</th>
                                            </tr>';
       $imageSet = new service();
        $image = $imageSet->fetchMainImage($service['images_id']);
        echo '<tr>
                  <th style="padding: 5px !important;text-align: center;background-color: rgb(22, 10, 35);color:#fff;" colspan="5">                                     
                                           <img src="' . $image[0]['image_url'] . $image[0]['photoName'] . '" class="img-responsive" style="height:200px;" >
                                            ';
        echo '</th></tr>';
    

        
        echo '<tr class="warning">
               
                                            <th style="padding: 5px !important;background-color: #5D2120;color:#fff;">Main Tittle : </th>
                                                <th style="padding: 5px !important;background-color: #5D2120;color:#fff;" colspan="1">' . $service['name_eng'] . '</th>
                                                    <th style="padding: 5px !important;background-color: #5D2120;color:#fff;" colspan="1">Button Tittle : </th>
                                                    <th style="padding: 5px !important;background-color: #5D2120;color:#fff;" colspan="5">' . $service['buttonName_eng'] . '</th>
                                            </tr>
                                            ';
 
        echo '<form action="" method="post">
                                                  <input type="hidden" class="form-control" name="service_id" value="' . $service['id'] . '">
                                                  <input type="hidden" class="form-control" name="ServiceName_eng" value="' . $service['name_eng'] . '">
                                                  <input type="hidden" class="form-control" name="ServiceName_ar" value="' . $service['name_ar'] . '">
                                                  <input type="hidden" class="form-control" name="page_id" value="' . $service['page_id'] . '">
                                                  <input type="hidden" name="images_id"  value="' . $service['images_id'] . '"/> 
                                                  <input type="hidden" class="form-control" name="image_dir" value="' . $image[0]['image_url'] . $image[0]['photoName'] . '">
                                                  <tr>';


        echo '<td style="padding: 5px !important;background-color: #ECE9DB;"colspan="1">
                                       <input type="number" class="form-control" name="index_num" value="' . $service['index_num'] . '" style="margin-bottom: 5px;border-radius: 4px;height: 34px;width:55px;font-weight: 900;">
                                       <input type="submit" class="btn btn-info" name="update_index" value="save" style="width : 55px;padding: 3px;"></td>';
        echo '<td style="padding: 5px !important;background-color: #ECE9DB;" colspan="1" ><input type="submit" class="btn btn-info" name="edit_service" value="Edit Main Info" style="width : 100%;height: 63px;padding: 3px;"></td>';
        echo '<td style="padding: 5px !important;background-color: #ECE9DB;" colspan="2" ><input type="submit" class="btn btn-info" name="edit_page" value="Edit Service Page" style="width : 100%;height: 63px;padding: 3px;"></td>';

        if ($service['archived'] == 1) {
            echo '<td style="padding: 5px !important;background-color: #ECE9DB;"  colspan="2"><input type="submit" class="btn btn-info" name="restore" value="Restore" style="width : 100%;padding: 3px;">';
        } else {
            echo '<td style="padding: 5px !important;background-color: #ECE9DB;"  colspan="2"><input type="submit" class="btn btn-info" name="archive" value="Archive" style="width : 100%;padding: 3px;">';
        }
        if ($_SESSION['type_escape'] == 1) {
            echo '<input type="submit" class="btn btn-info" name="delete_service" value="Delete" style="width : 100%;padding: 3px;">';
        }
        echo '</td></tr></form></table></div>';
    }
}
?>

            </div>
        </div>



    </div>
</div>
</div>