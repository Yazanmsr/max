<?php
include 'include/header.php';
if (isset($_GET['q'])) {
    $cid = $_GET['q'];
    $result =  0;
    $itemSetEng = $itemModel->itemsSearchEng($cid);
    if($itemSetEng){
    $countModel = $itemModel->CountitemsSearchEng($cid);
    $result = $countModel[0]['count'];
    }
    $TypeSetEng = $itemModel->TypeSearchEng($cid);
    if($TypeSetEng){
    $countModel = $itemModel->CountTypeSearchEng($cid);
    $result =  $result + $countModel[0]['count'];
    }
    $MainSetEng = $itemModel->MainSearchEng($cid);
    if($MainSetEng){
    $countModel = $itemModel->CountMainSearchEng($cid);
    $result =  $result + $countModel[0]['count'];
    }
    $itemSetAr = $itemModel->itemsSearchAr($cid);
    if($itemSetAr){
    $countModel = $itemModel->CountitemsSearchAr($cid);
    $result = $countModel[0]['count'];
    }
    $TypeSetAr = $itemModel->TypeSearchAr($cid);
    if($TypeSetAr){
    $countModel = $itemModel->CountTypeSearchAr($cid);
    $result =  $result + $countModel[0]['count'];
    }
    $MainSetAr = $itemModel->MainSearchAr($cid);
    if($MainSetAr){
    $countModel = $itemModel->CountMainSearchAr($cid);
    $result =  $result + $countModel[0]['count'];
    }
    $name = $_GET['q'];
} else {
    echo '<script type="text/javascript">location.href = "index.php";</script>';
}
?>
<div role="main" class="main">
<section class="page-header">
				<div class="container">
					<ul class="breadcrumb">
						<li><a href="#">Home</a></li>

						<li><a href="#">Search Results</a></li>
                                                <li class="active"><?php echo $name; ?></li>
					</ul>
				</div>
			</section>




    <div class="container">

        <div class="row">


           <div class="col-md-9 col-md-push-3">
                
                <?php
                echo '<h4 class="heading-primary p-b-5">'.$result.' Search Results For "' . $name . '"</h4>';
                echo '<ul class="simple-post-list">';
                if ($itemSetEng) {
                    foreach ($itemSetEng as $item) {
                        echo '<li>
				<div class="post-info">
				<a href="/product/'. $item['id'] .'/' . slug($item['name_eng']) .'">' . $item['name_eng'] . '</a>
				</div>
			      </li>';
                    }
                }
            
                if ($TypeSetEng) {
                    foreach ($TypeSetEng as $item) {
                        echo '<li>
				<div class="post-info">
				<a href="/products/' . $item['category'] . '/' . $item['id'] . '/' . slug($item['name_eng']) . '">' . $item['name_eng'] . '</a>
				</div>
			      </li>';
                    }
                }
                if ($MainSetEng) {
                    foreach ($MainSetEng as $item) {
                        echo '<li>
				<div class="post-info">
				<a href="/products/' . $item['id'] . '/' . slug($item['name_eng']) . '">' . $item['name_eng'] . '</a>
				</div>
			      </li>';
                    }
                }
                if ($itemSetAr) {
                    foreach ($itemSetAr as $item) {
                        echo '<li>
				<div class="post-info">
				<a href="/ar/product/'. $item['id'] .'/' . slug($item['name_ar']) .'">' . $item['name_ar'] . '</a>
				</div>
			      </li>';
                    }
                }
               
                if ($TypeSetAr) {
                    foreach ($TypeSetAr as $item) {
                        echo '<li>
				<div class="post-info">
				<a href="/ar/products/' . $item['category'] . '/' . $item['id'] . '/' . slug($item['name_ar']) . '">' . $item['name_ar'] . '</a>
				</div>
			      </li>';
                    }
                }
                if ($MainSetAr) {
                    foreach ($MainSetAr as $item) {
                        echo '<li>
				<div class="post-info">
				<a href="/ar/products/' . $item['id'] . '/' . slug($item['name_eng']) . '">' . $item['name_ar'] . '</a>
				</div>
			      </li>';
                    }
                }
                echo '</ul>';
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






		<!-- Google Analytics: Change UA-XXXXX-X to be your site's ID. Go to http://www.google.com/analytics/ for more information.
		<script>
			(function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
			(i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
			m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
			})(window,document,'script','//www.google-analytics.com/analytics.js','ga');
		
			ga('create', 'UA-12345678-1', 'auto');
			ga('send', 'pageview');
		</script>
		 -->


	</body>
</html>
