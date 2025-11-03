<?php include_once 'include/header.php'; ?>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <h1 class="page-header">Applicant CV</h1>
        <?php
        include_once 'class/cv_files.php';





        if (isset($_GET['id'])) {
            $newsInfo = new cv_files();
            $newsInfo->delete($_GET['id']);
        }
        ?>







        <div class="panel panel-warning" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="">
            <div class="panel-body no-padding">
                <table class="table table-striped">
                    <tr class="warning">
                        <th>Application date</th>
                        <th>Applicant Name</th>
                        <th>Applicant Email</th>
                        <th>Applicant Phone</th>
                        <th>Requested Job</th>
                        <th>View File</th>
                        
                        <th>Delete</th>
                        
                    </tr>
                    <?php
                    $cv_files = new cv_files();
                    $cv_filesSet = $cv_files->fetchAll();
                    if (!empty($cv_filesSet)) {
                        foreach ($cv_filesSet as $row) {
                            echo '<tr><td>'.date('d-m-Y', strtotime($row['uploaded_time'])).'</td>';
                            echo "<td>{$row['applicant_name']}</td>";
                            echo "<td>{$row['applicant_email']}</td>";
                            echo "<td>{$row['phone']}</td>";
                            echo "<td>{$row['need_job']}</td>";
                            echo "<td><a href='{$row['file_url']}'>View File</a></td>";
                            echo "<td><a href='applicant_CV.php?id={$row['id']}'>Delete</a></td></tr>";
                            
                        }
                    }
                    ?>
                </table>
            </div></div>
        <?php include_once 'include/footer.php'; ?>