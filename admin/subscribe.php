<?php include_once 'include/header.php'; ?>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <h1 class="page-header">Subscribed Data</h1>
        <div class="md">
            <div class="row">
            <?php
            include_once 'class/subscribe.php';
            if (isset($_POST['delete_email'])) {
                $emailM = new subscribe();
                $del = $emailM->deleteEmail($_POST['email_id']);
                if ($del) {
                    $message1 = '<div class="alert alert-success" role="alert"><strong></strong>Email Successfully Deleted </div>';
                } else {
                    $message1 = '<div class="alert alert-danger" role="alert"><strong></strong> Delete Error!!!</div>';
                }
            }
            if (isset($_POST['delete_mobile'])) {
                $mobileM = new subscribe();
                $del = $mobileM->deleteMobile($_POST['mobile_id']);
                if ($del) {
                    $message2 = '<div class="alert alert-success" role="alert"><strong></strong>Mobile Successfully Deleted </div>';
                } else {
                    $message2 = '<div class="alert alert-danger" role="alert"><strong></strong> Delete Error!!!</div>';
                }
            }
            ?>
            <div class="col-md-12 graphs">
                <div class="alert alert-info" role="alert">
                    <strong>Subscribed Email</strong>
                </div>

                <?php
            if (isset($message1)) {
                echo $message1;
            }
            ?>
                <button class="btn btn-info" onclick="window.location='class/excel.php'">Click here to download this data in excel file</button>
                <br>
                <?php

                        $emailM = new subscribe();
                        $emailSet = $emailM->fetchAllEmail();
                        if (!empty($emailSet)) {
                                       echo '<form action="class/excel.php" method="post">
                    
                </form>';
                            echo '<table class="table table-striped">
                    <tr class="warning">

                        <th>Date</th>
                        <th>Email</th>';
                        
                        if ($_SESSION['type_escape'] == 1) {
                            echo '<th>Delete</th>';
                        }
                        echo '</tr>';
                 
                            foreach ($emailSet as $row) {
                                echo '<tr style="padding: 0px;"><form action="" method="post">';
                                echo '<td style="padding: 0px;">'.$row['date'].'</td>';
                                echo '<td style="padding: 0px;">'.$row['email_sub'].'</td>';
                                echo '<input type="hidden" class="form-control" name="email_id" value="' . $row['id'] . '">';
                                if ($_SESSION['type_escape'] == 1) {
                                    echo '<td style="padding: 0px;"><input type="submit" class="btn btn-info" name="delete_email" value="Delete" style="float:right;padding: 2px;"></td>';
                                }
                                echo '</form></tr>';
                            }
                        }
                        ?>
                </table>
            </div>
           
        </div>
        <?php include_once 'include/footer.php'; ?>