<?php include_once 'include/header.php'; ?>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <h1 class="page-header">Manage Job Opportunities </h1>
        <?php
        include_once 'class/job_opport.php';
        if (isset($_POST['submit']) || isset($_POST['update'])) {
            $job_opportInfo = new job_opport();

            $info_eng = $job_opportInfo->info_eng = $_POST['info_eng'];
            $date = $job_opportInfo->date = $_POST['date'];
            $info_ar = $job_opportInfo->info_ar = $_POST['info_ar'];

            $title_eng = $job_opportInfo->title_eng = $_POST['title_eng'];
            $title_ar = $job_opportInfo->title_ar = $_POST['title_ar'];
            $index_num = $job_opportInfo->index_num = $_POST['index_num'];
            if (isset($_POST['submit']))
                $create = $job_opportInfo->create();
            if (isset($_POST['update']))
                $create = $job_opportInfo->update($_POST['job_opport_id']);
            if ($create) {
                $message = '<div class="alert alert-success" role="alert"><strong></strong>Successfully</div>';
            } else {
                $message = '<div class="alert alert-danger" role="alert"><strong></strong> Error Happends!!!</div>';
            }
        }
        $job_opport_id = $info_eng = $info_ar = $title_eng = $title_ar = $date = $index_num = "";
        if (isset($_GET['id_ed'])) {

            $job_opport_id = $_GET['id_ed'];
            $updatejob_opport = new job_opport();
            $rows = $updatejob_opport->fetchById($job_opport_id);
            if ($rows) {

                $date = $rows[0]['date'];
                $info_eng = $rows[0]['info_eng'];
                $info_ar = $rows[0]['info_ar'];
                $title_eng = $rows[0]['title_eng'];
                $title_ar = $rows[0]['title_ar'];
                $index_num = $rows[0]['index_num'];
            }
        }




        if (isset($_GET['id'])) {
            $job_opportInfo = new job_opport();
            $job_opportInfo->delete($_GET['id']);
        }
        ?>




        <div class="md">
            <?php
            if (isset($message)) {
                echo $message;
            }
            ?>
            <form role="form" action="job_opport.php" method="post" enctype="multipart/form-data">



                <div class="row">
                        <div class='col-md-3'>
        <div class="form-group"><label>Job Opportunity Date : </label>
            <div class='input-group date' id='datetimepicker6'>
                
                <input type='text' value="<?php echo $date; ?>" class="form-control" name="date" required=""/>
                <span class="input-group-addon">
                    <span class="glyphicon glyphicon-calendar"></span>
                </span>
            </div>
        </div>
    </div>
                  <script type="text/javascript">
    $(function () {
        $('#datetimepicker6').datetimepicker();
        $('#datetimepicker7').datetimepicker({
            useCurrent: false //Important! See issue #1075
        });
        $("#datetimepicker6").on("dp.change", function (e) {
            $('#datetimepicker7').data("DateTimePicker").minDate(e.date);
        });
        $("#datetimepicker7").on("dp.change", function (e) {
            $('#datetimepicker6').data("DateTimePicker").maxDate(e.date);
        });
    });
</script>
                    <div class="col-md-3">
                        <label>Sort Number: </label>
                        <input type="number" name="index_num"  value="<?php echo $index_num; ?>" class="form-control" placeholder="Sort Number" />
                    </div>
                    <div class="col-md-3">
                        <label>Title (English): </label>
                        <input type="text" name="title_eng"  value="<?php echo $title_eng; ?>" class="form-control" placeholder="English" />
                    </div>
                    <div class="col-md-3">
                        <label>Title (Arabic): </label>
                        <input type="text" name="title_ar"  value="<?php echo $title_ar; ?>" class="form-control" placeholder="Arabic" />
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <label>Full Description (English): </label>
                        <textarea  name="info_eng" id="english" rows="5" class="form-control" placeholder="English" ><?php echo $info_eng; ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label>Full Description (Arabic): </label>
                        <textarea name="info_ar" id="arabic" rows="5" class="form-control" placeholder="Arabic" ><?php echo $info_ar; ?></textarea>
                    </div>
                    <script src="js/ckeditor/ckeditor.js"></script>
            <script>
                // Replace the <textarea id="editor1"> with a CKEditor
                // instance, using default configuration.
                CKEDITOR.replace( 'english' ,{language: 'en'} );
            </script>
            <script>
                // Replace the <textarea id="editor1"> with a CKEditor
                // instance, using default configuration.
                CKEDITOR.replace( 'arabic' ,{language: 'ar'});
            </script>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <input type="hidden" name="job_opport_id" class="btn btn-info" value="<?php echo $job_opport_id; ?>"/>
                        <?php
                        if (isset($_GET['id_ed'])) {
                            echo '<input type="submit" name="update" class="btn btn-info" value="Update"/>';
                        } else {
                            echo '<input type="submit" name="submit" class="btn btn-info" value="Add Job Opportunity"/>';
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
                        <th>English Title</th>
                        <th>Arabic Title</th>
                        
                        <th>Sort Number</th>
                        <th>Delete</th>
                        <th>Edit</th>
                    </tr>
                    <?php
                    $job_opport = new job_opport();
                    $job_opportSet = $job_opport->fetchAll();
                    if (!empty($job_opportSet)) {
                        foreach ($job_opportSet as $row) {
                            echo "<td>{$row['date']}</td>";
                            echo "<td>{$row['title_eng']}</td>";
                            echo "<td>{$row['title_ar']}</td>";
                            echo "<td>{$row['index_num']}</td>";
                            echo "<td><a href='job_opport.php?id={$row['id']}'>Delete</a></td>";
                            echo "<td><a href='job_opport.php?id_ed={$row['id']}'>Edit</a></td></tr>";
                        }
                    }
                    ?>
                </table>
            </div></div>
        <?php include_once 'include/footer.php'; ?>