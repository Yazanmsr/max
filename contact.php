<?php include 'include/header.php'; 
$msg = '';
$err = 1;
if (isset($_POST["widget-contact-form-email"])) {
    $to =  $contact_email;
    include 'include/contact-form.php';
}
?>
<section class="page-header">
				<div class="container">
					<ul class="breadcrumb">
						<li><a href="#">Home</a></li>
						<li class="active">Contact Us</li>
					</ul>
				</div>
			</section>
<!-- CONTENT -->
<section>
    <div class="container">
        
        
        <div class="row">
            
            <div class="col-md-6">
                <?php
                $height = '350';
                $width = '100%';
                $latitude = htmlspecialchars_decode($latitude);
                $latitude = preg_replace('/height=".{4}/', 'height="' . $height . '"', $latitude);
                $latitude = preg_replace('/width=".{4}/', 'width="' . $width . '"', $latitude);
                echo '<h3 class="text-uppercase">Company Address</h3>'.$latitude;
                $longitude = htmlspecialchars_decode($longitude);
                $longitude = preg_replace('/height=".{4}/', 'height="' . $height . '"', $longitude);
                $longitude = preg_replace('/width=".{4}/', 'width="' . $width . '"', $longitude);
                if($map_state == 0){
                //echo '<br><br><h3 class="text-uppercase m-t-30">Second Branch</h3>'.$longitude;
                }
                ?>
                <div class="contact-info">                            
                    <div class="col-md-6">

                        <div class="float-left">                      
                            <strong><?php echo $website_title_eng; ?></strong>
                            <br>

                            <abbr title="Address"><i class="fa fa-map-marker"></i></abbr><b dir="ltr"><?php echo $address_eng; ?></b><br>
                            <abbr title="Phone" ><i class="fa fa-phone"></i></abbr><b dir="ltr"><?php echo $tel; ?></b><br>
                            <abbr title="Fax"><i class="fa fa-fax"></i></abbr><b dir="ltr"><?php echo $fax; ?></b><br>
                            <abbr title="Mobile"><i class="fa fa-mobile"></i></abbr><b dir="ltr"><?php echo $mobile; ?></b><br>
                            <abbr title="Email"><i class="fa fa-envelope-o"></i></abbr><b dir="ltr"><?php echo $main_email; ?></b>                                             

                        </div>    
                        
                    </div>
                    <div class="col-md-6">
                        <?php echo $contact_info_eng; ?>
                    </div>
<div class="col-md-12">
    <ul class="social-icons colored">
                                <?php
                                    if ($facebook_state == 0)
                                        echo '<li class="social-icons-facebook"><a href="' . $facebook_link . '" target="_blank"><i class="fa fa-facebook"></i></a></li>';
                                    if ($youtube_state == 0)
                                        echo '<li class="social-icons-youtube"><a href="' . $youtube_link . '" target="_blank"><i class="fa fa-youtube"></i></a></li>';
                                    if ($twitter_state == 0)
                                        echo '<li class="social-icons-twitter"><a href="' . $twitter_link . '" target="_blank"><i class="fa fa-twitter"></i></a></li>';
                                    if ($google_state == 0)
                                        echo '<li class="social-icons-google"><a href="' . $google_link . '" target="_blank"><i class="fa fa-google-plus"></i></a></li>';
                                    if ($instagram_state == 0)
                                        echo '<li class="social-icons-instagram"> <a href="' . $instagram_link . '" target="_blank"><i class="fa fa-instagram"></i></a></li>';
                                    if ($linkedin_state == 0)
                                        echo '<li class="social-icons-linkedin"><a href="' . $linkedin_link . '" target="_blank"><i class="fa fa-linkedin"></i></a></li>';
                                    ?>

                            </ul>
                        </div>

                </div>

             



            </div>

            <div class="col-md-6">
                <?php
                if (!empty($msg)) { 
                    echo $msg;
                }
                ?>
                <h3 class="text-uppercase">Contact Us</h3>
                <form id="widget-contact-form" action="/include/contact-form.php" role="form" method="post">
                    <div class="row">
                        <div class="form-group col-sm-12">
                            <label for="name">Name</label>
                            <input type="text" aria-required="true" name="widget-contact-form-name" class="form-control required name" placeholder="Enter your Name">
                        </div>

                    </div>
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label for="email">Email</label>
                            <input type="email" aria-required="true" name="widget-contact-form-email" class="form-control required email" placeholder="Enter your Email">
                        </div>
                        <div class="form-group col-sm-6">
                            <label for="name">Phone</label>
                            <input type="text" aria-required="true" name="widget-contact-form-phone" class="form-control required" placeholder="Enter your Phone">
                        </div>

                    </div>
                    <div class="row">
                        <div class="form-group col-sm-12">
                            <label for="subject">Your Subject</label>
                            <input type="text" name="widget-contact-form-subject" class="form-control required" placeholder="Subject...">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea type="text" name="widget-contact-form-message" rows="5" class="form-control required" placeholder="Enter your Message"></textarea>
                    </div>
                    <input type="text" class="hidden" id="widget-contact-form-antispam" name="widget-contact-form-antispam" value="" />
                    <button class="btn btn-primary" type="submit" id="form-submit"><i class="fa fa-paper-plane"></i>&nbsp;Send Message</button>
                </form>
                <script type="text/javascript">
                    jQuery("#widget-contact-form").validate({

                        submitHandler: function (form) {

                            jQuery(form).ajaxSubmit({
                                success: function (text) {
                                    if (text.response == 'success') {
                                        $.notify({
                                            message: "We have <strong>successfully</strong> received your Message and will get Back to you as soon as possible."
                                        }, {
                                            type: 'success'
                                        });
                                        $(form)[0].reset();

                                    } else {
                                        $.notify({
                                            message: text.message
                                        }, {
                                            type: 'danger'
                                        });
                                    }
                                }
                            });
                        }
                    });

                </script>
                
                
                
            </div>
        </div>
    </div>
</section>
<!-- END: CONTENT -->
<?php include 'include/footer.php'; ?>
</div>
<!-- Vendor -->
		<script src="vendor/jquery/jquery.min.js"></script>
		<script src="vendor/jquery.appear/jquery.appear.min.js"></script>
		<script src="vendor/jquery.easing/jquery.easing.min.js"></script>
		<script src="vendor/jquery-cookie/jquery-cookie.min.js"></script>
		<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
		<script src="vendor/common/common.min.js"></script>
		<script src="vendor/jquery.validation/jquery.validation.min.js"></script>
		<script src="vendor/jquery.easy-pie-chart/jquery.easy-pie-chart.min.js"></script>
		<script src="vendor/jquery.gmap/jquery.gmap.min.js"></script>
		<script src="vendor/jquery.lazyload/jquery.lazyload.min.js"></script>
		<script src="vendor/isotope/jquery.isotope.min.js"></script>
		<script src="vendor/owl.carousel/owl.carousel.min.js"></script>
		<script src="vendor/magnific-popup/jquery.magnific-popup.min.js"></script>
		<script src="vendor/vide/vide.min.js"></script>
		
		<!-- Theme Base, Components and Settings -->
		<script src="js/theme.js"></script>



		<!-- Current Page Vendor and Views -->
		<script src="js/views/view.contact.js"></script>



		<!-- Demo -->
		<script src="js/demos/demo-shop-9.js"></script>
		
		<!-- Theme Custom -->
		<script src="js/custom.js"></script>
		
		<!-- Theme Initialization Files -->
		<script src="js/theme.init.js"></script>
                </body>
</html>