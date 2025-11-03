<?php require_once 'include/header.php'; ?>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <h1 class="page-header">
            Change Password
            <small></small>
        </h1>

        <?php
        require_once 'class/user.php';
          $user_id = $_SESSION['user_id_escape'];         
        if (isset($_POST['submit'])) {
            $user = new user();
            if (!empty($_POST['old_pass']) && !empty($_POST['new_pass']) && !empty($_POST['conf_pass'])) {
                if ($user->check_pass($user_id, $_POST['old_pass'])) {
                    if ($_POST['new_pass'] == $_POST['conf_pass']) {
                        $user->password = $_POST['new_pass'];
                        if (!empty($_POST['user_id'])) {
                            $update = $user->update_pass($_POST['user_id']);
                            if ($update)
                                $message = '<div class="alert alert-success" role="alert"><strong></strong>Successfully</div>';
                        } else {
                            $message = '<div class="alert alert-danger" role="alert"><strong></strong> Error Happends!!!</div>';
                        }
                    } else {
                        $message = '<div class="alert alert-danger" role="alert"><strong></strong>The Passwords Does not Match</div>';
                    }
                } else {
                    $message = '<div class="alert alert-danger" role="alert"><strong></strong>Old Password is Wrong</div>';
                }
            } else {
                $message = '<div class="alert alert-danger" role="alert"><strong></strong>Please Fill Data</div>';
            }
        }
        ?>
        <div class="row">
            <div class="col-md-12">
                <h2></h2>
<?php
if (isset($message)) {
    echo $message;
}
?>
                <form role="form" action="change-pass.php" method="POST">
                    <div class="form-group">
                        <div class="col-md-4">
                            <label for="usr">Old Password: </label>
                            <input type='password' class='form-control' name='old_pass' id='usr' value='<?php echo $old_pass; ?>'>
                        </div>
                        <div class="col-md-4">                    
                            <label for="usr">New Password:</label>
                            <input type="password" class="form-control" name="new_pass" id="usr" value="<?php echo $new_pass; ?>">

                        </div>
                        <div class="col-md-4">
                            <label for="usr">Confirm Password:</label>
                            <input type="password" class="form-control" name="conf_pass" id="usr" value="<?php echo $conf_pass; ?>">
                        </div>
                        <div class="col-md-4">
                            <input type="hidden"  name="user_id"  value="<?php echo $user_id; ?>">
                            <input type="submit" name="submit" class="form-control btn-info" value="Submit"/>
                        </div>
                    </div>




                </form>


            </div>
        </div>

<?php include_once 'include/footer.php'; ?>