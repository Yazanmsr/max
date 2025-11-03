<?php include 'include/header.php'; ?>
<?php 
include_once '../admin/class/gallery.php'; 
$photoModel = new gallery();
$photoSet = $photoModel->fetchAll(0, 1);
?>
<div role="main" class="main">
			<section class="page-header">
				<div class="container">
					<ul class="breadcrumb">
						<li><a href="#">الرئيسيه</a></li>

						<li class="active">معرض الصور</li>
					</ul>
				</div>
			</section>


<div class="container">

        <div class="row">
            <div class="col-md-12">
               <div class="masonry-loader masonry-loader-showing">
                    <div class="masonry lightbox" data-plugin-masonry data-plugin-options="{'delegate': 'a.lightbox-portfolio', 'type': 'image','itemSelector': '.masonry-item', 'gallery': {'enabled': true}}">
                        <?php
                        include_once '../admin/class/gallery.php';
                        $photoModel = new gallery();
                        $photoSet = $photoModel->fetchAll(0, 1);
                        if ($photoSet) {
                            foreach ($photoSet as $photo) {
                                echo '<div class="masonry-item">
						<a href="'.$sub.'data/image/1/' . $photo['photoName'] . '" class="lightbox-portfolio">
						<span class="thumb-info thumb-info-centered-info thumb-info-no-borders">
						<span class="thumb-info-wrapper img-thumbnail-hover-icon">
													<img src="'.$sub.'data/image/1/' . $photo['photoName'] . '" class="img-responsive" alt="' . $photo['caption_ar'] . '">
						</span>
					</span>
					</a>
					</div>';
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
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

<!-- Theme Custom -->
<script src="../js/custom.js"></script>

<!-- Theme Initialization Files -->
<script src="../js/theme.init.js"></script>


</body>
</html>

