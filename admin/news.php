<?php include_once 'include/header.php'; ?>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <h1 class="page-header">Manage News </h1>
        <?php
        include_once 'class/news.php';
        if (isset($_POST['submit']) || isset($_POST['update'])) {
            $newsInfo = new news();

            $info_eng = $newsInfo->info_eng = $_POST['info_eng'];
            $date = $newsInfo->date = strtotime($_POST['date']);
            $info_ar = $newsInfo->info_ar = $_POST['info_ar'];
            $link_eng = $newsInfo->link_eng = $_POST['link_eng'];
            $link_ar = $newsInfo->link_ar = $_POST['link_ar'];
            $index_num = $newsInfo->index_num = $_POST['index_num'];
            if (isset($_POST['submit']))
                $create = $newsInfo->create();
            if (isset($_POST['update']))
                $create = $newsInfo->update($_POST['news_id']);
            if ($create) {
                $message = '<div class="alert alert-success" role="alert"><strong></strong>Successfully</div>';
            } else {
                $message = '<div class="alert alert-danger" role="alert"><strong></strong> Error Happends!!!</div>';
            }
        }
        $news_id = $info_eng = $info_ar = $link_eng = $link_ar = $date = $index_num = "";
        if (isset($_GET['id_ed'])) {

            $news_id = $_GET['id_ed'];
            $updateNews = new news();
            $rows = $updateNews->fetchById($news_id);
            if ($rows) {

                $date = date('m/d/Y h:i:s A', $rows[0]['date']);
                $info_eng = $rows[0]['info_eng'];
                $info_ar = $rows[0]['info_ar'];
                $link_eng = $rows[0]['link_eng'];
                $link_ar = $rows[0]['link_ar'];
                $index_num = $rows[0]['index_num'];
            }
        }




        if (isset($_GET['id'])) {
            $newsInfo = new news();
            $newsInfo->delete($_GET['id']);
        }
        ?>




        <div class="md">
            <?php
            if (isset($message)) {
                echo $message;
            }
            ?>
            <form role="form" action="news.php" method="post" enctype="multipart/form-data">



                <div class="row">
                    <div class='col-md-4'>
                                <label>News Date</label>
                                    <div class='input-group date' id='datetimepicker6'>

                                        <input type='text' class="form-control" name="date" required="" value="<?php echo $date; ?>" />
                                        <span class="input-group-addon">
                                            <span class="glyphicon glyphicon-calendar"></span>
                                        </span>
                                    </div>
                               
                            </div>
                            <script type="text/javascript">
                                $(function () {
                                    $('#datetimepicker6').datetimepicker();
                                            format: 'L'
                                          
                                });
                            </script>
                            <input type="hidden" name="index_num"  value="0" class="form-control" placeholder="Index Number" />
                    <?php
                    if($lng == 0){
                    echo '<div class="col-md-4">
                        <label>English Link</label>
                        <input type="text" name="link_eng"  value="'.$link_eng.'" class="form-control" placeholder="English Link" />
                    </div>
                    <div class="col-md-4">
                        <label>Arabic Link</label>
                        <input type="text" name="link_ar"  value="'.$link_ar.'" class="form-control" placeholder="Arabic Link" />
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <label>English Info</label>
                        <textarea  name="info_eng"  rows="5" class="form-control" placeholder="English Info" >'.$info_eng.'</textarea>
                    </div>
                    <div class="col-md-6">
                        <label>Arabic Info</label>
                        <textarea name="info_ar" rows="5" class="form-control" placeholder="Arabic Info" >'.$info_ar.'</textarea>
                    </div>
                </div>';
                    }elseif ($lng == 1) {
                        echo '<div class="col-md-8">
                        <label>English Link</label>
                        <input type="text" name="link_eng"  value="'.$link_eng.'" class="form-control" placeholder="English Link" />
                    </div>
                    </div>
                    <div class="row">
                    <div class="col-md-12">
                        <label>English Info</label>
                        <textarea  name="info_eng"  rows="5" class="form-control" placeholder="English Info" >'.$info_eng.'</textarea>
                    </div>
                    </div>
                    <input type="hidden" name="link_ar" value="none" />
                    <input type="hidden" name="info_ar" value="none" />';
                    } else {
                        echo '<div class="col-md-8">
                        <label>Arabic Link</label>
                        <input type="text" name="link_ar"  value="'.$link_ar.'" class="form-control" placeholder="Arabic Link" />
                    </div>
                </div>
                <div class="row">     
                    <div class="col-md-12">
                        <label>Arabic Info</label>
                        <textarea name="info_ar" rows="5" class="form-control" placeholder="Arabic Info" >'.$info_ar.'</textarea>
                    </div>
                </div>
                <input type="hidden" name="link_eng" value="none" />
                <input type="hidden" name="info_eng" value="none" />';
                    }
                    ?>
                <div class="row">
                    <div class="col-md-3">
                        <input type="hidden" name="news_id" class="btn btn-info" value="<?php echo $news_id; ?>"/>
                        <?php
                        if (isset($_GET['id_ed'])) {
                            echo '<input type="submit" name="update" class="btn btn-info" value="Update"/>';
                        } else {
                            echo '<input type="submit" name="submit" class="btn btn-info" value="Add News"/>';
                        }
                        ?>
                        <?php
                        if (isset($_GET['id_ed'])) {
                            echo '<input type="submit" name="cancel" class="btn btn-info" value="Cancel">';
                        }
                        ?>


                    </div>
                </div>
            </form>
        </div>   


        <div class="panel panel-warning" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="">
            <div class="panel-body no-padding">
                <table class="table table-striped">
                    <tr class="warning">
                        <th>Date</th>
                        <?php
                        if ($lng == 0) {
                        echo '<th>English info</th>';
                         echo '<th>Arabic info</th>'; 
                        } elseif ($lng == 1) {
                        echo '<th>English info</th>';
                        }else {
                          echo '<th>Arabic info</th>';  
                        }
                        ?>
                        
                        
                        <th>Delete</th>
                        <th>Edit</th>
                    </tr>
                    <?php
                    $news = new news();
                    $newsSet = $news->fetchAll();
                    if (!empty($newsSet)) {
                        foreach ($newsSet as $row) {
                            echo "<td>".date('d F ,Y',$row['date'])."</td>";
                            if ($lng == 0) {
                        echo "<td>{$row['info_eng']}</td>";
                        echo "<td>{$row['info_ar']}</td>";
                        }elseif($lng == 1) {
                          echo "<td>{$row['info_eng']}</td>";
                        } else {
                          echo "<td>{$row['info_ar']}</td>"; 
                        }
                            
                         
                            
                            echo "<td><a href='news.php?id={$row['id']}'>Delete</a></td>";
                            echo "<td><a href='news.php?id_ed={$row['id']}'>Edit</a></td></tr>";
                        }
                    }
                    ?>
                </table>
            </div></div>
        <?php include_once 'include/footer.php'; ?>