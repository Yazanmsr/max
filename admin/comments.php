<?php
include_once 'include/header.php';
include_once 'class/items_cl.php';
?>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <h1 class="page-header">Manage Comments</h1>
        <?php
        if (isset($_POST['delete_comm'])) {
            $action = new items();
            $test = $action->deleteComment($_POST['comment_id']);
        }
        if (isset($_POST['show_comm'])) {
            $action = new items();
            $test = $action->updateCommState(0, $_POST['comment_id']);
        }
        if (isset($_POST['hide_comm'])) {
            $action = new items();
            $test = $action->updateCommState(1, $_POST['comment_id']);
        }
        ?>

        <div class="panel panel-warning" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="">
            <div class="panel-body no-padding">
                <table class="table table-striped">
                    <tr class="warning">


                        
                        <th></th>
                        <th>Comment Text</th>
                        <th>Delete</th>
                        <th>Show</th>
                        <th>Hide</th>
                    </tr>
                    <?php
                    $commentsModel = new items();
                    $commentsSet = $commentsModel->fetchAllComments();

                    if ($commentsSet) {
                        foreach ($commentsSet as $comment) {
                            $itemModel = new items();
                            $itemSet = $itemModel->fetchItemById($comment['articel_id']);
                            if (preg_match("/http:\/\/([^\s]+)/", $comment['text'])) {
                                $itemModel->deleteComment($comment['id']);
                            } else {
                                if ($comment['state'] == 0) {
                                    $disabledHide = '';
                                    $disabledShow = 'disabled=""';
                                } else {
                                    $disabledHide = 'disabled=""';
                                    $disabledShow = '';
                                }
                                echo '<tr>
                        
                        
                        <td>
                           <table class="table table-striped"> <tr><th>Date</th><td>' . date('d-m-Y h:i A ', strtotime($comment['comm_time'])) . '</td></tr>
                                                  <tr><th>Name</th><td>' . $comment['name'] . '</td></tr>
                                                  <tr><th>Email</th><td>' . $comment['email'] . '</td></tr>
                                                  <tr><th>Article Name</th><td>' . $itemSet[0]['name_ar'] . '</td></tr>
                                                      </table>
                                                      </td>
                                                  <td>' . $comment['text'] . '</td>
                                                  <form method="post" action="">
                                                  <input type="hidden" class="form-control" name="comment_id" value="' . $comment['id'] . '">
                                                  <td><input type="submit"  class="btn btn-info" name="delete_comm" value="Delete" style="width : 100%;padding: 5px;"></td>
                                                  <td><input type="submit" ' . $disabledShow . ' class="btn btn-info" name="show_comm" value="Show" style="width : 100%;padding: 5px;"></td>
                                                  <td><input type="submit" ' . $disabledHide . ' class="btn btn-info" name="hide_comm" value="Hide" style="width : 100%;padding: 5px;"></td>
                                                  </form></tr>
                                                ';
                            }
                        }
                    }
                    ?>
                </table>

            </div></div>
        <?php include_once 'include/footer.php'; ?>