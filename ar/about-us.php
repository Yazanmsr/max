<?php include 'include/header.php'; ?>
<div role="main" class="main">
    <section class="page-header">
        <div class="container">
            <ul class="breadcrumb">
                <li><a href="#">الرئيسيه</a></li>

                <li class="active">من نحن</li>
            </ul>
        </div>
    </section>

    <div class="container about-container">



        <div class="row">
            <div class="col-md-9 col-md-push-3" dir="rtl">
                <h3 class="h1 heading-primary"><strong>من</strong> نحن</h3>
                <?php
                $page_info = new pages();
                $info = $page_info->fetchById(3);
                echo $info[0]['text_ar'];
                ?>
            </div>
            <aside class="col-md-3 col-md-pull-9 sidebar shop-sidebar">               
                <?php include 'include/side-bar.php'; ?>
            </aside>

        </div>



    </div>

</div>

<?php include 'include/footer.php'; ?>
</div>

<!-- Vendor -->
<script src="../vendor/jquery/jquery.min.js"></script>
<script src="../vendor/jquery.appear/jquery.appear.min.js"></script>
<script src="../vendor/jquery.easing/jquery.easing.min.js"></script>
<script src="../vendor/jquery-cookie/jquery-cookie.min.js"></script>
<script src="../vendor/bootstrap/js/bootstrap.min.js"></script>
<script src="../vendor/common/common.min.js"></script>
<script src="../vendor/jquery.validation/jquery.validation.min.js"></script>
<script src="../vendor/jquery.easy-pie-chart/jquery.easy-pie-chart.min.js"></script>
<script src="../vendor/jquery.gmap/jquery.gmap.min.js"></script>
<script src="../vendor/jquery.lazyload/jquery.lazyload.min.js"></script>
<script src="../vendor/isotope/jquery.isotope.min.js"></script>
<script src="../vendor/owl.carousel/owl.carousel.min.js"></script>
<script src="../vendor/magnific-popup/jquery.magnific-popup.min.js"></script>
<script src="../vendor/vide/vide.min.js"></script>

<!-- Theme Base, Components and Settings -->
<script src="../js/theme.js"></script>



<!-- Current Page Vendor and Views -->
<script src="../js/views/view.contact.js"></script>



<!-- Demo -->
<script src="../js/demos/demo-shop-9.js"></script>

<!-- Theme Custom -->
<script src="../js/custom.js"></script>

<!-- Theme Initialization Files -->
<script src="../js/theme.init.js"></script>
</body>
</html>
