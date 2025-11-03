<?php include 'include/header.php'; 
$msg = '';
$err = 1;
if (isset($_POST["widget-contact-form-email"])) {
    $to =  $contact_email;
    include 'include/contact-form-reservation.php';
}
?>
<div role="main" class="main">
    <section class="page-header">
        <div class="container">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>

                <li class="active">Checkout</li>
            </ul>
        </div>
    </section>
    <div class="checkout">
        <div class="container">
            <h1 class="h2 heading-primary mt-lg mb-md clearfix">
                Place Order
            </h1>



            <div class="row">
                <div class="col-md-4">

                    <?php
                    if (!empty($msg)) { 
                    echo $msg;
                }
                    if (!empty($_SESSION['cart'])) {
                        
                        echo '<div class="form-col">
									<h3>Name &amp; Address</h3>
 <form id="widget-contact-form" action="" role="form" method="post">
									<div class="row">
										<div class="col-xs-6 col-md-6">
											<div class="form-group">
												<label>First Name<span class="required">*</span></label>
												<input type="text" class="form-control" name="widget-contact-form-first-name" required>
											</div>
										</div>
                                                                            <div class="col-xs-6 col-md-6">
											<div class="form-group">
												<label>Last Name<span class="required">*</span></label>
												<input type="text" class="form-control" name="widget-contact-form-last-name" required>
											</div>
										</div>
										
									</div>

									<div class="row">
										
										<div class="col-xs-6 col-md-6">
											<div class="form-group">
												<label>Company</label>
												<input type="text" class="form-control" name="widget-contact-form-company">
											</div>
										</div>
                                                                            <div class="col-xs-6 col-md-6">
											<div class="form-group">
												<label>Telephone<span class="required">*</span></label>
												<input type="text" class="form-control" name="widget-contact-form-phone" required>
											</div>
										</div>
									</div>

									<div class="row">
										<div class="col-xs-12 col-md-12">
											<div class="form-group wide">
												<label>Email<span class="required">*</span></label>
												<input type="email" class="form-control" name="widget-contact-form-email" required>
											</div>
										</div>
									</div>

									<div class="row">
										<div class="col-xs-12 col-md-12">
											<div class="form-group wide">
												<label>Address<span class="required">*</span></label>
												<input type="text" class="form-control" name="widget-contact-form-address" required>
											</div>
										</div>
										
									</div>

									<div class="row">
										<div class="col-xs-6 col-md-6">
											<div class="form-group">
												<label>City<span class="required">*</span></label>
												<select class="form-control" name="widget-contact-form-city">
													<option value="Amman">Amman</option>
													<option value="Zarqa">Zarqa</option>
													<option value="Irbid">Irbid</option>
                                                                                                        <option value="Madaba">Madaba</option>
													<option value="Balqa">Balqa</option>
													<option value="Karak">Karak</option>
                                                                                                        <option value="Tafilah">Tafilah</option>
													<option value="Mafraq">Mafraq</option>
													<option value="Jarash">Jarash</option>
                                                                                                        <option value="Ajloun">Ajloun</option>
													<option value="Ma`an">Ma`an</option>
													<option value="Aqabah">Aqabah</option>
												</select>
											</div>
										</div>
                                                                            <div class="col-xs-6 col-md-6">
											<div class="form-group">
												<label>Zip/Postal Code </label>
												<input type="text" class="form-control" name="widget-contact-form-postal" >
											</div>
										</div>
										
									</div>
<input type="text" class="hidden" id="widget-contact-form-antispam" name="widget-contact-form-antispam" value="" />
                    <button class="btn btn-primary" type="submit" id="form-submit">Place Order Now</button>
                                                                      </form>
								</div>
							</div>
							<div class="col-md-8">
								<div class="form-col">
									<h3>Shopping Cart</h3>
					<div class="cart-table-wrap">';
                        echo '<table class="cart-table">
										<thead>
											<tr>
												<th></th>
												<th></th>
												<th>Product Name</th>
                                                                                                <th>Unit Price</th>
												<th>Qty</th>
                                                                                                <th>Subtotal</th>
											</tr>
										</thead>
										<tbody>';
                        $i = 0;
                        foreach ($_SESSION['cart'] as $item_cart) {
                            $itemCart = $itemModel->fetchItemById($item_cart[0]);
                            $Image = $itemModel->fetchMainImage($itemCart[0]['images_id']);
                            echo '<tr>
												<td class="product-action-td">
													<a href="?d=' . $item_cart[0] . '" title="Remove product" class="btn-remove"><i class="fa fa-times"></i></a>
												</td>
												<td class="product-image-td">
													<a href="'.$sub.'product/' . $item_cart[0] . '/' . slug($itemCart[0]['name_eng']) . '" title="' . $itemCart[0]['name_eng'] . '">
														<img src="'.$sub.'data/' . $itemCart[0]['main_section'] . '/' . $itemCart[0]['images_id'] . '/' . $Image[0]['photoName'] . '" alt="' . $itemCart[0]['name_eng'] . '">
													</a>
												</td>
												<td class="product-name-td">
													<h2 class="product-name"><a href="'.$sub.'product/' . $item_cart[0] . '/' . slug($itemCart[0]['name_eng']) . '" title="' . $itemCart[0]['name_eng'] . '">' . $itemCart[0]['name_eng'] . '</a></h2>
												</td>
                                                                                                <td>'.$itemCart[0]['short_des_eng'].' JOD</td>
												
												<td>
                                                                                                
													<div class="product-actions">
														<form  method="post" action="" id="cartform'.$i.'" name="update_cart" >
														 <input type="hidden" name="item_id" value="' . $item_cart[0] . '"/>
                                                                                                                     <div class="product-detail-qty-cart">
                                                                                                              <input type="number" value="' . $item_cart[1] . '" name="qty" class="qty-input">                                    
                                                                                                                  </div>
                                                                                                               <button type="submit" form="cartform'.$i++.'" name="update_cart" class="addtocart" value="Update"><i class="fa fa-pencil"></i></i> Update</button>
														</form> 
													</div>
                                                                                                        
												</td>
                                                                                                <td>
													<span class="text-primary">'.$item_cart[1]*$itemCart[0]['short_des_eng'].' JOD</span>
												</td>
												
											</tr>';
                        }
                        echo '</tbody>
										<tfoot>
											<tr>
												<td colspan="6" class="clearfix">
                                                                                                        <a href="category" class="btn btn-default hover-primary btn-continue">Continue Shopping</a>
                                                                                                        <a href="?da=1" class="btn btn-default hover-primary btn-clear">Clear Shopping Cart</a>
                                                                                                        <div class="cart-totals-checkout">
                                                        Total: <span>'.$x .' JOD</span>
                                                    </div>
												</td>
											</tr> 
										</tfoot>	
									</table></div>
								</div>';
                    } else {
                        echo 'There is No Items in Shopping Cart.';
                    }
                    ?>


                </div>

            </div>
        </div>
    </div>

    <div class="modal fade shop-login-modal" tabindex="-1" role="dialog" aria-labelledby="myLoginModal">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">

                <form action="#">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true"><i class="fa fa-times"></i></span></button>
                        <h4 class="modal-title" id="myLoginModal">Login to your Account</h4>
                    </div>

                    <div class="modal-body">
                        <div class="form-group">
                            <label class="mb-xs">Email Address <span class="required">*</span></label>
                            <input type="email" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label class="mb-xs">Password <span class="required">*</span></label>
                            <input type="password" class="form-control" required>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <a href="#" class="btn btn-link pull-left" data-toggle="modal" data-target=".shop-fpass-modal" data-dismiss="modal">Forget Your Password?</a>
                        <input type="submit" class="btn btn-primary" value="Login">
                    </div>
                </form>

            </div>
        </div>
    </div>

    <div class="modal fade shop-fpass-modal" tabindex="-1" role="dialog" aria-labelledby="myRecoverModal">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">

                <form action="#">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true"><i class="fa fa-times"></i></span></button>
                        <h4 class="modal-title" id="myRecoverModal">Recover your password</h4>
                    </div>

                    <div class="modal-body">
                        <p>Please enter your email address below. You will receive a link to reset your password.</p>
                        <div class="form-group">
                            <label class="mb-xs">Email Address <span class="required">*</span></label>
                            <input type="email" class="form-control" required>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <a href="#" class="btn btn-link pull-left" data-toggle="modal" data-target=".shop-login-modal" data-dismiss="modal"><i class="fa fa-angle-double-left mr-xs"></i>Back to Login</a>
                        <input type="submit" class="btn btn-primary" value="Recover">
                    </div>
                </form>

            </div>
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

<script src="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.js"></script>
<script src="vendor/elevatezoom/jquery.elevatezoom.js"></script>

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
