<footer id="footer">
    <div class="container">
        <div class="row">
            <div class="footer-ribbon">
                <span>Get in Touch</span>
            </div>

            <div class="col-md-3">
                <img alt="" src="<?php echo $sub; ?>img/logo-footer.png" class="img-responsive pb-md">
                <h4><?php echo $website_title_eng; ?></h4>
                <p><?php echo $header_content_eng; ?>
                    <a href="<?php echo $sub; ?>about-us"> More ...</a></p>
            </div>
            <div class="col-md-3">
                <div class="contact-details">
                    <h4>Contact Information</h4>
                    <ul class="contact">
                        <li><i class="fa fa-map-marker"></i><strong>Address:</strong><p dir="ltr"><?php echo $address_eng; ?></p></li>
                        <li><i class="fa fa-phone"></i> <strong>Phone:</strong><p dir="ltr"><?php echo $tel; ?></p></li>
                        <li><i class="fa fa-fax"></i> <strong>Fax:</strong><p dir="ltr"><?php echo $fax; ?></p></li>
                        <li><i class="fa fa-mobile"></i> <strong>Mobile:</strong><p dir="ltr"><?php echo $mobile; ?></p></li>
                        <li><i class="fa fa-envelope-o"></i> <strong>Email:</strong><p dir="ltr"><?php echo $main_email; ?></p></li> 
                    </ul>
                </div>
            </div>
            <div class="col-md-3">
                <h4>Main Category</h4>
                <ul class="features">
                    <?php
                    $MainType = $itemModel->fetchAllMain_type();
                    if ($MainType) {
                        foreach ($MainType as $catMain) {

                            echo '<li><i class="fa fa-check text-color-primary"></i><a href="'.$sub.'products/' . $catMain['id'] . '/' . slug($catMain['name_eng']) . '">' . $catMain['name_eng'] . '</a></li>';
                        }
                    }
                    ?>
                </ul>
            </div>
            <div class="col-md-3">
                <div class="newsletter">
                    <h4>Be the First to Know</h4>
                    <p class="newsletter-info">Get all the latest information on Events,<br> Sales and Offers. Sign up for newsletter today.</p>

                    <div class="alert alert-success hidden" id="newsletterSuccess">
                        <strong>Success!</strong> You've been added to our email list.
                    </div>

                    <div class="alert alert-danger hidden" id="newsletterError"></div>


                    <p>Enter your e-mail Address:</p>
                    <form id="newsletterForm" action="<?php echo $sub; ?>include/newsletter-subscribe.php" method="POST">
                        <div class="input-group">
                            <input class="form-control" placeholder="Email Address" name="newsletterEmail" id="newsletterEmail" type="text">
                            <span class="input-group-btn">
                                <button class="btn btn-primary" type="submit">Submit</button>
                            </span>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-copyright">
        <div class="container">
            
            <ul class="social-icons">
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
            
            <p class="copyright-text">© Copyright 2018 <?php echo $website_title_eng; ?>. All Rights Reserved. </p>
        </div>
    </div>
</footer>
