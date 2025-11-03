<?php include_once 'include/header_function.php'; ?>
  <!-- Swiper CSS -->
<?php include_once "head.php";?>



<?php include_once "nav.php";?>

  <!-- Swiper Slider -->
  <div class="swiper mySwiper">
    <div class="swiper-wrapper">
      <?php
        $slideModel = new gallery();
        $slideSet = $slideModel->fetchAll(0, 0);
        if ($slideSet) {
          foreach ($slideSet as $slide) {
            $url = 'data/image/0/' . $slide['photoName'];
      ?>
        <div class="swiper-slide">
          <img class="swiper-slide-img" src="<?php echo $url;?>" alt="">
          <div class="caption">
            <h2><?php echo $slide['caption_eng']; ?></h2>
            <img src="img/logo.png" alt="Logo">
          </div>
        </div>
      <?php }} ?>
    </div>

    <!-- Arrows -->
    <div class="swiper-button-prev"></div>
    <div class="swiper-button-next"></div>
  </div>

  <!-- JS -->
  <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    const swiper = new Swiper(".mySwiper", {
      direction: "vertical",
      loop: true,
      autoplay: {
        delay: 4000,
        disableOnInteraction: false,
      },
      speed: 900,
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
      navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
      },
    });
  </script>















<div role="main" class="main">



<?php include_once 'include/header.php'; ?>


    

    <section class="background-white pt-lg pb-lg">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <?php
                    echo $info[0]['text_eng'];
                    ?>
                    <?php
                    if ($catalog_state == 0) {
                        echo '<div class="text-center"><a href="data/' . str_replace(" ", "-", $website_title_eng . "-catalog.pdf") . '" class="btn btn-primary center" download="">Download Company E-catalog</a></div>';
                    }
                    ?>
                </div>

            </div>
        </div>
    </section>
    <section class="background-grey p-t-25 p-b-25">
        <div class="container">
            <div class="row" id="sections">
                <?php
                $itemModel = new items();

                $itemSet = $itemModel->fetchAllMain_type();
                if ($itemSet) {
                    echo '<h2 class="text-center p-b-5"></h2>';
                    echo '<div class="row">';
                    foreach ($itemSet as $item) {
                        $mainImage = $itemModel->fetchMainImage($item['images_id']);
                        echo '<div class="col-md-4 appear-animation" data-appear-animation="flipInY" data-appear-animation-delay="0" data-appear-animation-duration="1s">
                        <div class="product">
                            <figure class="product-image-area">
                                <a href="products/' . $item['id'] . '/' . slug($item['name_eng']) . '" title="' . $item['name_eng'] . '" class="product-image home-main">
                                    <img src="data/category/' . $item['images_id'] . '/' . $mainImage[0]['photoName'] . '" alt="' . $item['name_eng'] . '">
                                </a>

                                <a href="products/' . $item['id'] . '/' . slug($item['name_eng']) . '" class="product-quickview">
                                    <i class="fa fa-share-square-o"></i>
                                    <span>Check Products</span>
                                </a>
                            </figure>
                            <div class="product-details-area">
                                <h2 class="product-name"><a href="products/' . $item['id'] . '/' . slug($item['name_eng']) . '" title="' . $item['name_eng'] . '">' . $item['name_eng'] . '</a></h2>
                                

                            </div>
                        </div>
                        </div>';
                    }
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </section> 

    <section class="explore-section parallax section section-text-light section-parallax section-center section-overlay-opacity section-overlay-opacity-scale-8 mt-none" data-plugin-parallax data-plugin-options="{'speed': 1.5}" data-image-src="img/back-home.jpg">
        <div class="container">
            <div class="owl-carousel owl-theme nav-bottom rounded-nav" data-plugin-options="{'items': 1, 'loop': false}">
                <div>
                    <h2>Explore <strong>Store</strong></h2>
                    <p>Premium Products, unlimited possibilities...</p>
                    <a href="category" class="btn btn-default custom-text-color-1 text-uppercase font-weight-semibold">Order now</a>
                </div>
                
            </div>
        </div>
    </section>
    <?php
    include_once 'admin/class/gallery.php';
    $photoModel = new gallery();
    $photoSet = $photoModel->fetchAll(0, 100);
    if ($photoSet) {
        echo '<div class="container mb-md">
        <h2 class="slider-title">
            <span class="inline-title">OUR CLIENTS</span>
            <span class="line"></span>
        </h2>

        <div class="owl-carousel owl-theme manual clients-carousel owl-no-narrow">';
        foreach ($photoSet as $photo) {
            echo '<a href="#" title="' . $photo['caption_eng'] . '" class="client">
                <img alt="' . $photo['caption_eng'] . '" src="data/image/100/' . $photo['photoName'] . '" class="img-responsive"> 
              </a>';
        }
        echo '</div>
    </div>';
    }
    ?>


</div>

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


<script src="vendor/rs-plugin/js/jquery.themepunch.tools.min.js"></script>
<script src="vendor/rs-plugin/js/jquery.themepunch.revolution.min.js"></script>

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
