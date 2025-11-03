<footer id="footer">
    <div class="container">
        <div class="row">
            <div class="footer-ribbon">
                <span>تواصل معنا</span>
            </div>

            <div class="col-md-3">
                <img alt="" src="<?php echo $sub; ?>img/logo-footer.png" class="img-responsive pb-md">
                <h4><?php echo $website_title_ar; ?></h4>
                <p><?php echo $header_content_ar; ?>
                    <a href="<?php echo $sub; ?>ar/about-us"> المزيد ...</a></p>
            </div>
            <div class="col-md-3">
                <div class="contact-details" dir="rtl">
                    <h4>معلومات الإتصال</h4>
                    <ul class="contact">
                        <li><i class="fa fa-map-marker"></i><strong>العنوان:</strong><p dir="ltr"><?php echo $address_ar; ?></p></li>
                        <li><i class="fa fa-phone"></i> <strong>الهاتف:</strong><p dir="ltr"><?php echo $tel; ?></p></li>
                        <li><i class="fa fa-fax"></i> <strong>الفاكس:</strong><p dir="ltr"><?php echo $fax; ?></p></li>
                        <li><i class="fa fa-mobile"></i> <strong>الموبايل:</strong><p dir="ltr"><?php echo $mobile; ?></p></li>
                        <li><i class="fa fa-envelope-o"></i> <strong>الإيميل:</strong><p dir="ltr"><?php echo $main_email; ?></p></li> 
                    </ul>
                </div>
            </div>
            <div class="col-md-3">
                <h4>أقسام المنتجات</h4>
                <ul class="features">
                    <?php
                    $MainType = $itemModel->fetchAllMain_type();
                    if ($MainType) {
                        foreach ($MainType as $catMain) {

                            echo '<li><i class="fa fa-check text-color-primary"></i><a href="'.$sub.'ar/products/' . $catMain['id'] . '/' . slug($catMain['name_ar']) . '">' . $catMain['name_ar'] . '</a></li>';
                        }
                    }
                    ?>
                </ul>
            </div>
            <div class="col-md-3">
                <div class="newsletter">
                    <h4>كن أول من يعلم</h4>
                    <p class="newsletter-info">احصل على أحدث المعلومات حول الأحداث ،<br>
المبيعات والعروض. اشترك في النشرة الإخبارية اليوم</p>

                    <div class="alert alert-success hidden" id="newsletterSuccess">
                        <strong>نجحت!</strong> لقد أضفت بريدك الإلكتروني إلى القائمة لدينا.
                    </div>

                    <div class="alert alert-danger hidden" id="newsletterError"></div>


                    <p>أدخل بريدك الإلكتروني:</p>
                    <form id="newsletterForm" action="<?php echo $sub; ?>include/newsletter-subscribe.php" method="POST">
                        <div class="input-group">
                            <input class="form-control" placeholder="البريد الإلكتروني" name="newsletterEmail" id="newsletterEmail" type="text">
                            <span class="input-group-btn">
                                <button class="btn btn-primary" type="submit">إرسال</button>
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
