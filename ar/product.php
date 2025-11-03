<?php include 'include/header.php'; 
$item = $itemModel->fetchItemsById($_GET['id']);
$main = $itemModel->fetchIdMain_type($item[0]['main_section']);
?>
<div role="main" class="main">
<section class="page-header">
        <div class="container">
            <ul class="breadcrumb">
                <li><a href="<?php echo $sub; ?>ar/home">الرئيسيه</a></li>

                <li><a href="#"><?php echo $main[0]['name_ar']; ?></a></li>
                <li class="active"><?php echo $item[0]['name_ar']; ?></li>
            </ul>
        </div>
    </section>

    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="product-view">
                    <div class="product-essential">
                        <?php
                        $ImageSet = $itemModel->fetchItemImages(0, $item[0]['images_id']);
                        echo '<div class="row">
                                  <div class="product-img-box col-sm-5"> ';
                                if ($ImageSet) {
                                     $img_url = $sub . 'data/' . $item[0]['main_section'] . '/' . $item[0]['images_id'] . '/' . $ImageSet[0]['photoName'];
                                  echo '<div class="product-img-box-wrapper">
                                    <div class="product-img-wrapper">
                                        <img id="product-zoom" src="'.$sub . 'data/' . $item[0]['main_section'] . '/' . $item[0]['images_id'] . '/' . $ImageSet[0]['photoName'] . '" data-zoom-image="'.$sub . 'data/' . $item[0]['main_section'] . '/' . $item[0]['images_id'] . '/zoom-' . $ImageSet[0]['photoName'] . '" alt="' . $item[0]['name_ar'] . '">
                                    </div>
                                    

                                    <a href="#" class="product-img-zoom" title="Zoom">
                                        <span class="glyphicon glyphicon-search"></span>
                                    </a>
                                </div>';
                                    
                                }
                                echo '<div class="owl-carousel manual" id="productGalleryThumbs">';
                                if ($ImageSet and isset($ImageSet[1]['photoName'])) {

                                    foreach ($ImageSet as $image) {

                                        echo '<div class="product-img-wrapper">
                                        <a href="'.$sub . 'data/' . $item[0]['main_section'] . '/' . $item[0]['images_id'] . '/' . $image['photoName'] . '" data-image="'.$sub . 'data/' . $item[0]['main_section'] . '/' . $item[0]['images_id'] . '/' . $image['photoName'] . '" data-zoom-image="'.$sub . 'data/' . $item[0]['main_section'] . '/' . $item[0]['images_id'] . '/zoom-' . $image['photoName'] . '" class="product-gallery-item">
                                            <img src="'.$sub . 'data/' . $item[0]['main_section'] . '/' . $item[0]['images_id'] . '/' . $image['photoName'] . '" alt="' . $item[0]['name_ar'] . '">
                                        </a>
                                    </div>';
                                    }
                                }
                                echo '</div>
			            </div>
                             <div class="product-details-box col-sm-7">
                                
                                <h1 class="product-name">
                                    ' . $item[0]['name_ar'] . '
                                </h1>
                                <div class="product-short-desc">
                                    ' . $item[0]['des_ar'] . '
                                </div>';
                                if (!empty($item['short_des_eng'])) {
                                echo '<div class="product-detail-info">
                                    <div class="product-price-box">                                
                                        <span class="product-price">'.$item[0]['short_des_eng'].' د.أ</span>
                                    </div>                                   
                                </div>';
                                }
                                echo '<div class="product-actions">
                                <form  method="post" action="" id="cartform" name="add_cart" >
                        <input type="hidden" name="item_id" value="'.$item[0]['id'].'"/>
                            <input type="hidden" name="img_url" value="'.$img_url.'"/>
                                <div class="product-detail-qty">
                                        <input type="text" value="1" name="qty" class="vertical-spinner" id="product-vqty">
                                    </div>
                                <input type="hidden" name="item_name" value="'.$item[0]['name_ar'].'"/>
                                                  
                        <button type="submit" form="cartform"  class="addtocart" value="أضف إلى السلة"><i class="fa fa-shopping-cart"></i> أضف إلى السلة</button>
                    </form>                                    
                                
                                    
                                </div>
                                <div class="product-share-box">
                                    <div class="addthis_inline_share_toolbox"></div>

                                </div>
                            </div>
                            
                     
		</div>
                <hr class="space-xs">';
                        ?>
                        
                    </div>
                    
                </div>

                
            </div>
            
        </div>
    </div>

</div>

<?php include 'include/footer.php'; ?>
</div>

<!-- Vendor -->
<script src="<?php echo $sub; ?>vendor/jquery/jquery.min.js"></script>
<script src="<?php echo $sub; ?>vendor/jquery.appear/jquery.appear.min.js"></script>
<script src="<?php echo $sub; ?>vendor/jquery.easing/jquery.easing.min.js"></script>
<script src="<?php echo $sub; ?>vendor/jquery-cookie/jquery-cookie.min.js"></script>
<script src="<?php echo $sub; ?>vendor/bootstrap/js/bootstrap.min.js"></script>
<script src="<?php echo $sub; ?>vendor/common/common.min.js"></script>
<script src="<?php echo $sub; ?>vendor/jquery.validation/jquery.validation.min.js"></script>
<script src="<?php echo $sub; ?>vendor/jquery.easy-pie-chart/jquery.easy-pie-chart.min.js"></script>
<script src="<?php echo $sub; ?>vendor/jquery.gmap/jquery.gmap.min.js"></script>
<script src="<?php echo $sub; ?>vendor/jquery.lazyload/jquery.lazyload.min.js"></script>
<script src="<?php echo $sub; ?>vendor/isotope/jquery.isotope.min.js"></script>
<script src="<?php echo $sub; ?>vendor/owl.carousel/owl.carousel.min.js"></script>
<script src="<?php echo $sub; ?>vendor/magnific-popup/jquery.magnific-popup.min.js"></script>
<script src="<?php echo $sub; ?>vendor/vide/vide.min.js"></script>

<!-- Theme Base, Components and Settings -->
<script src="<?php echo $sub; ?>js/theme.js"></script>



<!-- Current Page Vendor and Views -->
<script src="<?php echo $sub; ?>js/views/view.contact.js"></script>

<script src="<?php echo $sub; ?>vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.js"></script>
<script src="<?php echo $sub; ?>vendor/elevatezoom/jquery.elevatezoom.js"></script>

<!-- Demo -->
<script src="<?php echo $sub; ?>js/demos/demo-shop-9.js"></script>

<!-- Theme Custom -->
<script src="<?php echo $sub; ?>js/custom.js"></script>

<!-- Theme Initialization Files -->
<script src="<?php echo $sub; ?>js/theme.init.js"></script>


<script type="text/javascript" src="http://s7.addthis.com/js/300/addthis_widget.js#pubid=ra-581b726c069c6315"></script>
</body>
</html>
