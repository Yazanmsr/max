<?php include 'include/header.php'; 
$msg = '';
$err = 1;
if (isset($_POST["widget-contact-form-email"])) {
    $to =  $contact_email;
    include '../include/contact-form-reservation.php';
}
?>
<div role="main" class="main">
    <section class="page-header">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="#">الرئيسيه</a></li>
            <li class="active">أرسل طلبك إلينا</li>
        </ul>
    </div>
</section>
    <div class="checkout">
        <div class="container">
            <h1 class="h2 heading-primary mt-lg mb-md clearfix">
                أرسل طلبك إلينا
            </h1>



            <div class="row">
                <div class="col-md-4">

                    <?php
                    if (!empty($msg)) { 
                    echo $msg;
                }
                    if (!empty($_SESSION['cart'])) {
                        echo '<div class="form-col">
									<h3>الإسم &amp; العنوان</h3>
 <form id="widget-contact-form" action="/include/contact-form-reservation.php" role="form" method="post">
									<div class="row">
										<div class="col-xs-6 col-md-6 float-right">
											<div class="form-group">
												<label>الإسم الأول<span class="required">*</span></label>
												<input type="text" class="form-control" name="widget-contact-form-first-name" required>
											</div>
										</div>
                                                                            <div class="col-xs-6 col-md-6 float-right">
											<div class="form-group">
												<label>الأسم الأخير<span class="required">*</span></label>
												<input type="text" class="form-control" name="widget-contact-form-last-name" required>
											</div>
										</div>
										
									</div>

									<div class="row">
										
										<div class="col-xs-6 col-md-6 float-right">
											<div class="form-group">
												<label>الشركه</label>
												<input type="text" class="form-control" name="widget-contact-form-company">
											</div>
										</div>
                                                                            <div class="col-xs-6 col-md-6 float-right">
											<div class="form-group">
												<label>الهاتف<span class="required">*</span></label>
												<input type="text" class="form-control" name="widget-contact-form-phone" required>
											</div>
										</div>
									</div>

									<div class="row">
										<div class="col-xs-12 col-md-12">
											<div class="form-group wide">
												<label>الإيميل<span class="required">*</span></label>
												<input type="email" class="form-control" name="widget-contact-form-email" required>
											</div>
										</div>
									</div>

									<div class="row">
										<div class="col-xs-12 col-md-12">
											<div class="form-group wide">
												<label>العنوان<span class="required">*</span></label>
												<input type="text" class="form-control" name="widget-contact-form-address" required>
											</div>
										</div>
										
									</div>

									<div class="row">
										<div class="col-xs-6 col-md-6 float-right">
											<div class="form-group">
												<label>المدينه<span class="required">*</span></label>
												<select class="form-control" name="widget-contact-form-city">
													<option value="Amman">عمان</option>
													<option value="Zarqa">الزرقاء</option>
													<option value="Irbid">إربد</option>
                                                                                                        <option value="Madaba">مأدبا</option>
													<option value="Balqa">البلقاء</option>
													<option value="Karak">الكرك</option>
                                                                                                        <option value="Tafilah">الطفيله</option>
													<option value="Mafraq">المفرق</option>
													<option value="Jarash">جرش</option>
                                                                                                        <option value="Ajloun">عجلون</option>
													<option value="Ma`an">معان</option>
													<option value="Aqabah">العقبه</option>
												</select>
											</div>
										</div>
                                                                            <div class="col-xs-6 col-md-6 float-right">
											<div class="form-group">
												<label>الرمز البريدي </label>
												<input type="text" class="form-control" name="widget-contact-form-postal" >
											</div>
										</div>
										
									</div>
<input type="text" class="hidden" id="widget-contact-form-antispam" name="widget-contact-form-antispam" value="" />
                    <button class="btn btn-primary" type="submit" id="form-submit">إرسال الطلب</button>
                                                                      </form>
								</div>
							</div>
							<div class="col-md-8">
								<div class="form-col">
									<h3>سلة التسوق</h3>
					<div class="cart-table-wrap">';
                        echo '<table class="cart-table">
										<thead>
											<tr>
												<th></th>
												<th></th>
												<th>أسم المنتج</th>
                                                                                                <th>سعر المنتج</th>
												<th>الكميه</th>
                                                                                                <th>الإجمالي الفرعي</th>
											</tr>
										</thead>
										<tbody>';
                        $i = 0;
                        foreach ($_SESSION['cart'] as $item_cart) {
                            $itemCart = $itemModel->fetchItemById($item_cart[0]);
                            $Image = $itemModel->fetchMainImage($itemCart[0]['images_id']);
                            echo '<tr>
												<td class="product-action-td">
													<a href="?d=' . $item_cart[0] . '" title="حذف المنتج" class="btn-remove"><i class="fa fa-times"></i></a>
												</td>
												<td class="product-image-td">
													<a href="'.$sub.'ar/product/' . $item_cart[0] . '/' . slug($itemCart[0]['name_ar']) . '" title="' . $itemCart[0]['name_ar'] . '">
														<img src="'.$sub.'data/' . $itemCart[0]['main_section'] . '/' . $itemCart[0]['images_id'] . '/' . $Image[0]['photoName'] . '" alt="' . $itemCart[0]['name_ar'] . '">
													</a>
												</td>
												<td class="product-name-td">
													<h2 class="product-name"><a href="'.$sub.'ar/product/' . $item_cart[0] . '/' . slug($itemCart[0]['name_ar']) . '" title="' . $itemCart[0]['name_ar'] . '">' . $itemCart[0]['name_ar'] . '</a></h2>
												</td>
                                                                                                <td dir="rtl">'.$itemCart[0]['short_des_eng'].' د.أ</td>
												
												<td>
                                                                                                
													<div class="product-actions">
														<form  method="post" action="" id="cartform'.$i.'" name="update_cart" >
														 <input type="hidden" name="item_id" value="' . $item_cart[0] . '"/>
                                                                                                                     <div class="product-detail-qty-cart">
                                                                                                              <input type="number" value="' . $item_cart[1] . '" name="qty" class="qty-input">                                    
                                                                                                                  </div>
                                                                                                               <button type="submit" form="cartform'.$i++.'" name="update_cart" class="addtocart" value="Update"><i class="fa fa-pencil"></i></i> تعديل</button>
														</form> 
													</div>
                                                                                                        
												</td>
                                                                                                <td>
													<span class="text-primary" dir="rtl">'.$item_cart[1]*$itemCart[0]['short_des_eng'].' د.أ</span>
												</td>
												
											</tr>';
                        }
                        echo '</tbody>
										<tfoot>
											<tr>
												<td colspan="6" class="clearfix">
                                                                                                        <a href="category" class="btn btn-default hover-primary btn-continue">مواصلة التسوق</a>
                                                                                                        <a href="?da=1" class="btn btn-default hover-primary btn-clear">تفريغ عربة التسوق</a>
                                                                                                        <div class="cart-totals-checkout">
                                                        المجموع: <span>'.$x .' د.أ</span>
                                                    </div>
												</td>
											</tr> 
										</tfoot>	
									</table></div>
								</div>';
                    } else {
                        echo 'لا يوجد منتجات في السله.';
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

<script src="../vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.js"></script>
<script src="../vendor/elevatezoom/jquery.elevatezoom.js"></script>

<!-- Demo -->
<script src="../js/demos/demo-shop-9.js"></script>

<!-- Theme Custom -->
<script src="../js/custom.js"></script>

<!-- Theme Initialization Files -->
<script src="../js/theme.init.js"></script>
</body>
</html>
