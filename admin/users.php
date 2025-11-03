<?php include_once 'include/header.php'; ?>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <h1 class="page-header">
            Manage Users
            <small></small>
        </h1>

        <?php
        $user_id = $firstname = $lastname = $username = $password = "";
        $type = 0;
        require_once 'class/user.php';
        if (isset($_POST['create'])) {

            if (!empty($_POST['first_name']) && !empty($_POST['last_name']) && !empty($_POST['username']) && !empty($_POST['password'])) {
                $user = new user();
                $user->firstName = $_POST['first_name'];
                $user->lastName = $_POST['last_name'];
                $user->username = $_POST['username'];
                $user->password = $_POST['password'];
                $user->type = $_POST['type'];
                $user->lastLogin = "Never";
                $create = $user->create();

                if ($create) {
                    $message = '<div class="alert alert-success" role="alert"><strong></strong>Successfully Create New User</div>';
                    $user_id = $firstname = $lastname = $username = $password = "";
                    $type = 0;
                } else {
                    $message = '<div class="alert alert-danger" role="alert"><strong></strong>Error Happaned</div>';
                }
            } else {
                $message = '<div class="alert alert-danger" role="alert"><strong></strong>Please Fill Data</div>';
            }
        }
        if (isset($_POST['update_value'])) {
            $user_id = $_POST['user_id'];
            $updateUser = new user();
            $rows = $updateUser->fetchById($user_id);
            if ($rows) {
                $firstname = $rows[0]['first_name'];
                $lastname = $rows[0]['last_name'];
                $username = $rows[0]['username'];
                $password = $rows[0]['password'];
                $type = $rows[0]['type'];
            }
        }
        if (isset($_POST['update'])) {

            if (!empty($_POST['first_name']) && !empty($_POST['last_name']) && !empty($_POST['username']) && !empty($_POST['password'])) {
                $user = new user();
                $rows = $user->fetchById($_POST['user_id']);
                $user->firstName = $_POST['first_name'];
                $user->lastName = $_POST['last_name'];
                $user->username = $_POST['username'];
                $user->type = $_POST['type'];
                if($_POST['password'] != $rows[0]['password']){
                $user->password = $_POST['password'];
                $user->update_pass($_POST['user_id']);
                }
                $update = $user->update($_POST['user_id']);
                if ($update) {
                    $message = '<div class="alert alert-success" role="alert"><strong></strong>Successfully Updated</div>';
                    $user_id = $firstname = $lastname = $username = $password = "";
                    $type = 0;
                } else {
                    $message = '<div class="alert alert-danger" role="alert"><strong></strong>Error Happaned</div>';
                }
            } else {
                $message = '<div class="alert alert-danger" role="alert"><strong></strong>Please Fill Data</div>';
            }
        }

        if (isset($_POST['delete'])) {
            $user_id = $_POST['user_id'];
            $deleteUser = new user();
            $deleted = $deleteUser->delete($user_id);
            if ($deleted) {
                $message = '<div class="alert alert-success" role="alert"><strong></strong>Successfully Delete</div>';
            } else {
                $message = '<div class="alert alert-danger" role="alert"><strong></strong>Error Happaned</div>';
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
                <form role="form" action="" method="POST">
                    <div class="form-group">
                        <div class="col-md-3">
                            <label for="usr">First Name:</label>
                            <input type='text' class='form-control' name='first_name' id='usr' value='<?php echo $firstname; ?>'>
                        </div>
                        <div class="col-md-3">                    
                            <label for="usr">Last Name:</label>
                            <input type="text" class="form-control" name="last_name" id="usr" value="<?php echo $lastname; ?>">

                        </div>
                        <div class="col-md-6">                   
                            <label for="usr">Type:</label><br><br>
                            <div class="radio-inline"><label><input type="radio"  name="type" value="0" <?php if ($type == 0) echo 'checked=""'; ?>> Standard</label></div>   
                            <div class="radio-inline"><label><input type="radio"  name="type"  value="1" <?php if ($type == 1) echo 'checked=""'; ?>> Administrator</label></div>
                        </div>

                        <div class="col-md-6">
                            <label for="usr">Username:</label>
                            <input type="text" class="form-control" name="username" id="usr" value="<?php echo $username; ?>">
                        </div>
                        
                        <div class="col-md-6">
                                <label for="comment">Password:</label>
                                <input type="password" class="form-control" name="password" id="usr" value="<?php echo $password; ?>">
                            </div>

                        <div class="col-md-12">
                            <input type="hidden"  name="user_id"  value="<?php echo $user_id; ?>">

                            <?php
                            if (isset($_POST['update_value'])) {
                                echo '<input type="submit" class="btn btn-info" name="update" value="Update">';
                            } else {
                                echo '<input type="submit" class="btn btn-info" name="create" value="Add User">';
                            }
                            ?>
                            <?php
                            if (isset($_POST['update_value'])) {
                                echo '<input type="submit" name="cancel" class="btn btn-info" value="Cancel">';
                            }
                            ?>

                        </div>
                    </div>



                </form>


            </div>
        </div>
        <div class="panel panel-warning" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="">
            <div class="panel-body no-padding">
                <table class="table table-striped">
                    <tr class="warning">
                        <th>Name</th>            
                        <th>Username</th>
                        <th>Type</th>
                        <th>Last Login</th>
                        <th>Update</th>
                        <th>Delete</th>

                    </tr>
                    <?php
                    $users = new user();
                    $usersSet = $users->fetchAll();
                    if ($usersSet) {
                        foreach ($usersSet as $user) {
                            echo "<tr><td>{$user['first_name']} {$user['last_name']}</td>";
                            echo "<td>{$user['username']}</td>";
                            if ($user['type'] == 0)
                                echo "<td>Standard</td>";
                            if ($user['type'] == 1)
                                echo "<td>Administrator</td>";
                            echo "<td>{$user['last_login']}</td>";
                            echo '<form action="" method="post">
                                <input type="hidden"  name="user_id"  value="' . $user['user_id'] . '">
                                 <td><input type="submit" class="btn btn-info" name="update_value" value="Update" style="width : 100%"></td>
                                 <td><input type="submit" class="btn btn-info" name="delete" value="Delete" style="width : 100%"></td>
                            </form></tr>';
                        }
                    }
                    ?>
                </table>
            </div>
        </div>



<?php include_once 'include/footer.php'; ?>