<?php include_once 'include/header.php'; ?>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <h1 class="page-header">Manage Main Website Info </h1>

        <?php
        include_once 'class/main_info.php';
        if (isset($_POST['submit'])) {

            $mainInfo = new main_info();

            if (isset($_FILES['uplpdf']) && !empty($_FILES['uplpdf']['name'][0])) {
                
                            if($lng == 0 || $lng == 1){
                            $create_pdf = $mainInfo->create_pdf($_FILES['uplpdf'], str_replace(" ","-",$_POST['website_title_eng'])."-catalog");
                            } else {
                                $create_pdf = $mainInfo->create_pdf($_FILES['uplpdf'], str_replace(" ","-",$_POST['website_title_ar'])."-catalog");
                            }
                            
                
                if ($create_pdf) {
                    $message = '<div class="alert alert-success" role="alert"><strong></strong>Catalog Upload Successfully</div>';
                } else {
                    $message = '<div class="alert alert-danger" role="alert"><strong></strong> Error While Uploading Catalog!!!</div>';
 
                }
            } else {
                $message = "";
            }
            $mainInfo->latitude = htmlspecialchars($_POST['latitude'], ENT_QUOTES);
            $mainInfo->longitude = htmlspecialchars($_POST['longitude'], ENT_QUOTES);
            $mainInfo->address_ar = $_POST['address_ar'];
            $mainInfo->address_eng = $_POST['address_eng'];
            $mainInfo->tel = $_POST['tel'];
            $mainInfo->fax = $_POST['fax'];
            $mainInfo->mobile = $_POST['mobile'];
            $mainInfo->main_email = $_POST['main_email'];
            $mainInfo->website_title_eng = $_POST['website_title_eng'];
            $mainInfo->website_title_ar = $_POST['website_title_ar'];
            $mainInfo->facebook_link = $_POST['facebook_link'];
            $mainInfo->google_link = $_POST['google_link'];
            $mainInfo->twitter_link = $_POST['twitter_link'];
            $mainInfo->youtube_link = $_POST['youtube_link'];
            $mainInfo->instagram_link = $_POST['instagram_link'];
            $mainInfo->linkedin_link = $_POST['linkedin_link'];
            $mainInfo->facebook_state = $_POST['facebook_state'];
            $mainInfo->twitter_state = $_POST['twitter_state'];
            $mainInfo->google_state = $_POST['google_state'];
            $mainInfo->youtube_state = $_POST['youtube_state'];
            $mainInfo->instagram_state = $_POST['instagram_state'];
            $mainInfo->linkedin_state = $_POST['linkedin_state'];
            $mainInfo->contact_infoAr = $_POST['contact_infoAr'];
            $mainInfo->contact_infoEng = $_POST['contact_infoEng'];
            $mainInfo->contact_email = $_POST['contact_email'];
            $mainInfo->map_state = $_POST['map_state'];
            $mainInfo->catalog_state = $_POST['catalog_state'];
            $mainInfo->header_contentAr = $_POST['header_contentAr'];
            $mainInfo->header_contentEng = $_POST['header_contentEng'];
            $mainInfo->MailChimp_apikey = $_POST['MailChimp_apikey'];
            $mainInfo->MailChimp_listid = $_POST['MailChimp_listid'];
            $id = 1;
            if (!empty($_POST['contact_map'])) {
                $mainInfo->contact_map = $_POST['contact_map'];
                $update_map = $mainInfo->update_map($id);
            }
            $update = $mainInfo->update($id);
            if ($update || $update_map) {
                $message = $message .'<div class="alert alert-success" role="alert"><strong></strong>Info Update Successfully</div>';
            } else {
                $message = $message .'<div class="alert alert-danger" role="alert"><strong></strong> Error Happends!!!</div>';
            }
        }

        $showInfo = new main_info();
        $id = 1;
        $rows = $showInfo->fetchById($id);
        if ($rows) {
            $latitude = $rows[0]['latitude'];
            $longitude = $rows[0]['longitude'];
            $address_ar = $rows[0]['address_ar'];
            $address_eng = $rows[0]['address_eng'];
            $tel = $rows[0]['tel'];
            $fax = $rows[0]['fax'];
            $mobile = $rows[0]['mobile'];
            $main_email = $rows[0]['main_email'];
            $website_title_eng = $rows[0]['website_title_eng'];
            $website_title_ar = $rows[0]['website_title_ar'];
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
            $contact_infoAr = $rows[0]['contact_infoAr'];
            $contact_infoEng = $rows[0]['contact_infoEng'];
            $contact_email = $rows[0]['contact_email'];
            $map_state = $rows[0]['map_state'];
            $catalog_state = $rows[0]['catalog_state'];
            $header_contentAr = $rows[0]['header_contentAr'];
            $header_contentEng = $rows[0]['header_contentEng'];
            $MailChimp_apikey = $rows[0]['MailChimp_apikey'];
            $MailChimp_listid = $rows[0]['MailChimp_listid'];
        }
        ?>







        <div class="md">
            <?php
            if (isset($message)) {
                echo $message;
            }
            ?>
            <form role="form" action="" method="post"  enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6">
                        <div class="label label-primary" ><h3>Main</h3></div>
                        <div class="row">
                            <div class="col-md-8">
                                <label>Select Company Catalog (File Type .pdf)</label>
                                <input name="uplpdf[]" class="btn btn-info" type="file" >
                            </div>
                            <div class="col-md-4" >
                                <label>Company Catalog State</label>
                                <div class="radio-inline">
                                    <label> <input  <?php if ($catalog_state == 0) echo 'checked=""'; ?> type="radio" name="catalog_state" value="0"> Active</label>
                                </div>
                                <div class="radio-inline">
                                    <label><input  <?php if ($catalog_state == 1) echo 'checked=""'; ?>  type="radio" name="catalog_state" value="1"> Disable</label>
                                </div>
                            </div>


                        </div>
                        <div class="row">
                            <?php
                            if($lng == 0){
                            echo '<div class="col-md-6">
                                <label for="usr">Company Name (English): </label><input type="text" name="website_title_eng" value="'.$website_title_eng.'" class="form-control" placeholder="Website Title" />
                            </div>
                            <div class="col-md-6">
                                <label for="usr">Company Name (Arabic): </label><input type="text" name="website_title_ar" value="'.$website_title_ar.'" class="form-control" placeholder="Website Title" />
                            </div>';
                            }elseif ($lng == 1) {
                                echo '<div class="col-md-12">
                                <label for="usr">Company Name (English): </label><input type="text" name="website_title_eng" value="'.$website_title_eng.'" class="form-control" placeholder="Website Title" />
                            </div>
                            <input type="hidden" name="website_title_ar" value"none"/>';           
                            } else {
                                echo '<div class="col-md-12">
                                <label for="usr">Company Name (Arabic): </label><input type="text" name="website_title_ar" value="'.$website_title_ar.'" class="form-control" placeholder="Website Title" />
                            </div>
                            <input type="hidden" name="website_title_eng" value"none"/>';
                            }
                            ?>
                        </div>
                        
                        

                        

                        <div class="row">
                            <div class="col-md-12">
                                <input type="submit" name="submit" class="btn btn-info" value="Update" />
                            </div>
                        </div>
                        <div class="label label-primary" ><h3>Contact Information</h3></div>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="usr">Tel Number :</label>
                                <input type="text" name="tel"  value="<?php echo $tel; ?>" class="form-control" placeholder="Tel Number" />
                            </div>

                            <div class="col-md-6">
                                <label for="usr">Fax Number :</label>
                                <input type="text" name="fax" value="<?php echo $fax; ?>" class="form-control" placeholder="Fax Number" />
                            </div>

                            <div class="col-md-6">
                                <label for="usr">Mobile Number :</label>
                                <input type="text" name="mobile"  value="<?php echo $mobile; ?>" class="form-control" placeholder="Mobile Number" />
                            </div>



                            <div class="col-md-6">
                                <label for="usr">E-mail :</label>
                                <input type="text" name="main_email"  value="<?php echo $main_email; ?>" class="form-control" placeholder="E-mail" />
                            </div>
                        </div>
                        <div class="row">

                        <?php
                        if($lng == 0){
                            echo '<div class="col-md-6">
                                <label for="usr">Address (English):</label>
                                <input type="text" class="form-control" name="address_eng" value="'.$address_eng.'" placeholder="English">
                            </div>
                            <div class="col-md-6">
                                <label for="usr">Address (Arabic):</label>
                                <input type="text" class="form-control" name="address_ar" value="'.$address_ar.'" placeholder="Arabic">
                            </div>';
                        }elseif ($lng == 1) {
                        echo '<div class="col-md-12">
                                <label for="usr">Address (English):</label>
                                <input type="text" class="form-control" name="address_eng" value="'.$address_eng.'" placeholder="English">
                            </div><input type="hidden" name="address_ar" value="none" />';
                        } else {
                          echo '<div class="col-md-12">
                                <label for="usr">Address (Arabic):</label>
                                <input type="text" class="form-control" name="address_ar" value="'.$address_ar.'" placeholder="Arabic">
                            </div><input type="hidden" name="address_eng" value="none" />';  
                        }
                        ?>
                        </div>
                        
                         <?php
                          if($lng == 0){
                            echo '<div class="row">
                           <div class="col-md-12">
                                <label for="usr">Contact Other Info (English) :</label>
                                <textarea class="form-control" name="contact_infoEng" id="editor1" rows="5" cols="20">'.$contact_infoEng.'</textarea>
                            </div>
                        </div>
                        
                        <div class="row">
                        <div class="col-md-12">
                                <label for="usr">Contact Other Info (Arabic) :</label>
                                <textarea class="form-control" name="contact_infoAr" id="editor2" rows="5" cols="20">'.$contact_infoAr.'</textarea>
                            </div>
                        </div>';
                          }elseif ($lng == 1) {
                              echo '<div class="row">
                           <div class="col-md-12">
                                <label for="usr">Contact Other Info (English) :</label>
                                <textarea class="form-control" name="contact_infoEng" id="editor1" rows="5" cols="20">'.$contact_infoEng.'</textarea>
                            </div>
                        </div><input type="hidden" name="contact_infoAr" value="none" />';  
                            } else {
                                echo '<div class="row">
                        <div class="col-md-12">
                                <label for="usr">Contact Other Info (Arabic) :</label>
                                <textarea class="form-control" name="contact_infoAr" id="editor2" rows="5" cols="20">'.$contact_infoAr.'</textarea>
                            </div>
                        </div><input type="hidden" name="contact_infoEng" value="none" />';  
                            }
                          ?>
                        <script src="js/ckeditorBasic/ckeditor.js"></script>
                        
                        <div class="row">
                            <?php
                            if($lng == 0){
                        echo '<div class="col-md-12">
                                <label for="usr">About Footer Page (English):</label>
                                <textarea class="form-control" name="header_contentEng" id="arabic1" rows="5" cols="20">'.$header_contentEng.'</textarea>
                            </div>
                            <div class="col-md-12">
                                <label for="usr">About Footer Page (Arabic):</label>
                                <textarea class="form-control" name="header_contentAr" id="arabic1" rows="5" cols="20">'.$header_contentAr.'</textarea>
                            </div> ';
                            }elseif ($lng == 1) {
                                echo '<div class="col-md-12">
                                <label for="usr">About Footer Page (English):</label>
                                <textarea class="form-control" name="header_contentEng" id="arabic1" rows="5" cols="20">'.$header_contentEng.'</textarea>
                            </div><input type="hidden" name="header_contentAr" value="none" />';
                            } else {
                               echo '<div class="col-md-12">
                                <label for="usr">About Footer Page (Arabic):</label>
                                <textarea class="form-control" name="header_contentAr" id="arabic1" rows="5" cols="20">'.$header_contentAr.'</textarea>
                            </div><input type="hidden" name="header_contentEng" value="none" />'; 
                            }
                            ?>
                        </div>
                        <script>
                            CKEDITOR.replace('editor1', {language: 'en'});
                        </script>
                        <script>
                            CKEDITOR.replace('editor2', {language: 'ar'});
                        </script>

                        <div class="row">
                            <div class="col-md-12">
                                <input type="submit" name="submit" class="btn btn-info" value="Update" />
                            </div>
                        </div>
                    </div> 
                    <div class="col-md-6">
                        <div class="label label-primary" ><h3>Social Media</h3></div>
                        <div class="row">

                            <div class="col-md-12">

                                <img src="images/facebook.png" style="margin: 0 5px 5px 0;height: 25px;"/><label for="usr">Facebook Link : </label>
                                <div class="radio-inline">
                                    <label> <input  <?php if ($facebook_state == 0) echo 'checked=""'; ?>  type="radio" name="facebook_state" value="0"> Active</label>
                                </div>
                                <div class="radio-inline">
                                    <label><input  <?php if ($facebook_state == 1) echo 'checked=""'; ?>  type="radio" name="facebook_state" value="1"> Disable</label>
                                </div>
                                <input type="text" name="facebook_link" value="<?php echo $facebook_link; ?>" class="form-control" placeholder="Facebook Link" />
                            </div>
                            <div class="col-md-12">
                                <img src="images/google.png" style="margin: 0 5px 5px 0;height: 25px;"/><label for="usr">Google Link : </label>
                                <div class="radio-inline">
                                    <label> <input  <?php if ($google_state == 0) echo 'checked=""'; ?>  type="radio" name="google_state" value="0"> Active</label>
                                </div>
                                <div class="radio-inline">
                                    <label><input  <?php if ($google_state == 1) echo 'checked=""'; ?>  type="radio" name="google_state" value="1"> Disable</label>
                                </div>
                                <input type="text" name="google_link"  value="<?php echo $google_link; ?>" class="form-control" placeholder="Google Link" />
                            </div>

                            <div class="col-md-12">
                                <img src="images/twitter.png" style="margin: 0 5px 5px 0;height: 25px;"/><label for="usr">Twitter Link : </label>
                                <div class="radio-inline">
                                    <label> <input   <?php if ($twitter_state == 0) echo 'checked=""'; ?>  type="radio" name="twitter_state" value="0"> Active</label>
                                </div>
                                <div class="radio-inline">
                                    <label><input  <?php if ($twitter_state == 1) echo 'checked=""'; ?>  type="radio" name="twitter_state" value="1"> Disable</label>
                                </div>
                                <input type="text" name="twitter_link" value="<?php echo $twitter_link; ?>" class="form-control" placeholder="Twitter Link" />
                            </div>
                            <div class="col-md-12">
                                <img src="images/youtube.png" style="margin: 0 5px 5px 0;height: 25px;"/><label for="usr">Youtube Link : </label>
                                <div class="radio-inline">
                                    <label> <input  <?php if ($youtube_state == 0) echo 'checked=""'; ?>  type="radio" name="youtube_state" value="0"> Active</label>
                                </div>
                                <div class="radio-inline">
                                    <label><input  <?php if ($youtube_state == 1) echo 'checked=""'; ?>  type="radio" name="youtube_state" value="1"> Disable</label>
                                </div>
                                <input type="text" name="youtube_link"  value="<?php echo $youtube_link; ?>" class="form-control" placeholder="Youtube Link" />
                            </div>
                            <div class="col-md-12">
                                <img src="images/instagram.png" style="margin: 0 5px 5px 0;height: 25px;"/><label for="usr">Instagram Link : </label>
                                <div class="radio-inline">
                                    <label> <input   <?php if ($instagram_state == 0) echo 'checked=""'; ?> type="radio" name="instagram_state" value="0"> Active</label>
                                </div>
                                <div class="radio-inline">
                                    <label><input  <?php if ($instagram_state == 1) echo 'checked=""'; ?>  type="radio" name="instagram_state" value="1"> Disable</label>
                                </div>
                                <input type="text" name="instagram_link"  value="<?php echo $instagram_link; ?>" class="form-control" placeholder="Instagram Link" />
                            </div>
                            <div class="col-md-12">
                                <img src="images/linkedin.png" style="margin: 0 5px 5px 0;height: 25px;"/><label for="usr">Linkedin Link : </label>
                                <div class="radio-inline">
                                    <label> <input  <?php if ($linkedin_state == 0) echo 'checked=""'; ?> type="radio" name="linkedin_state" value="0"> Active</label>
                                </div>
                                <div class="radio-inline">
                                    <label><input  <?php if ($linkedin_state == 1) echo 'checked=""'; ?>  type="radio" name="linkedin_state" value="1"> Disable</label>
                                </div>
                                <input type="text" name="linkedin_link"  value="<?php echo $linkedin_link; ?>" class="form-control" placeholder="Pinterest Link" />
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <input type="submit" name="submit" class="btn btn-info" value="Update" />
                            </div>
                        </div>
                        <div class="label label-primary" ><h3>Contact Us Form Email</h3></div>
                        <div class="row">
                            <div class="col-md-12">
                                <label for="usr">Contact Us Email :</label><input type="text" name="contact_email"  value="<?php echo $contact_email; ?>" class="form-control" placeholder="Contact Email" />
                            </div>
                        </div>
                        <div class="label label-primary" ><h3>MailChimp Signup Form Connect</h3></div>
                        <div class="row">


                            <div class="col-md-6">
                                <label for="usr">MailChimp Api Key : </label><input type="text" name="MailChimp_apikey" value="<?php echo $MailChimp_apikey; ?>" class="form-control" placeholder="Api Key" />
                            </div>
                            <div class="col-md-6">
                                <label for="usr">MailChimp List Id  :</label><input type="text" name="MailChimp_listid"  value="<?php echo $MailChimp_listid; ?>" class="form-control" placeholder="List Id" />
                            </div>
                            <div class="col-md-12">
                                
                            <label>Note : to create account visit <a href="http://www.mailchimp.com" target="_blank">www.mailchimp.com</a>
                                and get <a href="https://kb.mailchimp.com/integrations/api-integrations/about-api-keys" target="_blank">API key</a>, <a href="https://kb.mailchimp.com/lists/manage-contacts/find-your-list-id" target="_blank">List Id</a></label>
                        </div>
                        </div>
                        <div class="label label-primary" ><h3>Map Information</h3></div>
                        
                        <div class="row">
                            
                           <div class="col-md-12">
                                <label for="usr">Address (Google Map):</label> 
                                <input type="text" name="latitude"  value="<?php echo $latitude; ?>" class="form-control" placeholder="Office Map" />
                            </div>
                            
                        </div>
                        <input type="hidden" name="longitude"  value="0"/>
                        <input type="hidden" name="map_state"  value="0"/>
                        <!--<div class="row">
                            <div class="col-md-12" >
                                <div class="radio-inline">
                                    <label> <input  <?php if ($map_state == 0) echo 'checked=""'; ?> type="radio" name="map_state" value="0"> Active Factory Map</label>
                                </div>
                                <div class="radio-inline">
                                    <label><input  <?php if ($map_state == 1) echo 'checked=""'; ?>  type="radio" name="map_state" value="1"> Disable Factory Map</label>
                                </div>
                            </div>
                        </div> -->
                        <div class="row">
                            <div class="col-md-12">

                                <input type="submit" name="submit" class="btn btn-info" value="Update" />
                            </div>
                        </div>
                    </div>
                </div> 
            </form>
        </div>   





        <?php include_once 'include/footer.php'; ?>