
<!--widget search-->
<div class="widget clearfix">
    <a class="button grey-dark button-3d rounded icon-left full-width" href="products.php"><span><i class="fa fa-cubes"></i>Our Products</span></a>
</div>
<div class="widget clearfix">
    <a class="button grey-dark button-3d rounded icon-left full-width" href="contact.php"><span><i class="fa fa-phone"></i>Contact us</span></a>
</div>




<!--widget newsletter-->
<div class="widget clearfix widget-newsletter">
    <form id="widget-subscribe-form-sidebar" action="include/subscribe-form.php" role="form" method="post" class="form-inline">
        <h4 class="widget-title">Newsletter</h4>
        <small>Stay informed on our latest news!</small>
        <div class="input-group">
            <input type="email" aria-required="true" name="widget-subscribe-form-email" class="form-control required email" placeholder="Enter your Email">
            <span class="input-group-btn">
                <button type="submit" id="widget-subscribe-submit-button" class="btn btn-primary"><i class="fa fa-paper-plane"></i></button>
            </span> </div>
    </form>
    <script type="text/javascript">
        jQuery("#widget-subscribe-form-sidebar").validate({
            submitHandler: function (form) {
                jQuery(form).ajaxSubmit({
                    dataType: 'json',
                    success: function (text) {
                        if (text.response == 'success') {
                            $.notify({
                                message: "You have successfully subscribed to our mailing list."
                            }, {
                                type: 'success'
                            });
                            $(form)[0].reset();

                        } else {
                            $.notify({
                                message: text.message
                            }, {
                                type: 'warning'
                            });
                        }
                    }
                });
            }
        });

    </script>
</div>
<!--end: widget newsletter-->
