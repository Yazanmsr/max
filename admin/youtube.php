<?php include_once 'include/header.php'; ?>
<div id="page-wrapper">
   <div class="col-md-12 graphs">
        <h1 class="page-header">Manage Videos</h1>
        <!------- Slides -------->
        <?php
        include_once 'class/youtube.php';
        if (isset($_POST['submit'])) {
        
          if (!empty($_POST['youtube_embed'])) {
            $a =$_POST['youtube_embed'];
          if (strpos($a,'<iframe') !== false && strpos($a,'<iframe') !== false && strpos($a,'</iframe>') !== false && strpos($a,'src="http') !== false && strpos($a,'width="') !== false && strpos($a,'height=') !== false) {
            $photoModel = new video();
            $photoModel->caption_eng = $_POST['caption_eng'];
            $photoModel->caption_ar = $_POST['caption_ar'];
            $photoModel->youtube_embed = $_POST['youtube_embed'];

            $photoModel->index_num = 0;

            $create = $photoModel->create();
            if ($create) {
                $message = '<div class="alert alert-success" role="alert"><strong></strong>Embed Succesfully</div>';
            } else {
              
                $message = '<div class="alert alert-danger" role="alert"><strong></strong> Error Happends!!!</div>';
            }
        }  else {
            $message = '<div class="alert alert-danger" role="alert"><strong></strong> Please Select Correct Video Link</div>';
        }
        }else {
            $message = '<div class="alert alert-danger" role="alert"><strong></strong> Please Select Video Link</div>';
        }
}  


        if (isset($_POST['delete'])) {
            $photo = new video();
            $del = $photo->delete($_POST['video_id']);
            if($del){
               $message = '<div class="alert alert-success" role="alert"><strong></strong>Deleted Succesfully</div>'; 
            }
        }
        if (isset($_POST['update'])) {
            $photoUpdate = new video();
            $photoUpdate->caption_eng = $_POST['caption_eng'];
            $photoUpdate->caption_ar = $_POST['caption_ar'];
            $photoUpdate->index_num = $_POST['index_num'];
            $upd = $photoUpdate->update($_POST['video_id']);
            if($upd){
               $message = '<div class="alert alert-success" role="alert"><strong></strong>Updated Succesfully</div>'; 
            }
        }
        ?>

        <div class="col-md-12 specials-grids">
            <h3></h3>
            <?php
            if (isset($message)) {
                echo $message;
            }
            ?>
            <div class="row">
                <form role="form" action="" method="post" enctype="multipart/form-data">
                    <div class="col-md-6">

                        <input type="text" name="youtube_embed" class="form-control" placeholder="Embed Youtube video"   />
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="caption_eng" class="form-control" placeholder="Caption" />
                    </div>
                    
                        <input type="hidden" name="caption_ar" class="form-control" placeholder="Caption Arabic" />
                    
                    <div class="col-md-2">
                        <input type="submit" name="submit" class="btn btn-info" value="Embed Video"/>
                    </div>

                    <div class="col-md-12">

                    </div>
                </form>

            </div>



            <div class="row">

                <?php
                $videoModel = new video();
                $videoSet = $videoModel->fetchAll();
                if ($videoSet) {
                    $i = 0;
                    foreach ($videoSet as $video) {
                    $new_video = $video['youtube_embed'];
                    $height = '250';
                    $width = '100%';
                    $new_video = preg_replace('/height="(.*?)"/i', 'height="' . $height .'"', $new_video);
                    $new_video = preg_replace('/width="(.*?)"/i', 'width="' . $width .'"', $new_video);
                        echo '<div class="col-sm-6 col-md-6 gallery-grids">
					<div class="thumbnail" style="">
						<a href="" class="b-link-stripe fancybox" data-fancybox-group="gallery"  title="">
                                                '.$new_video.'</a>
						<div class="caption gallery-caption">
                                                <form action="" method="post">
							<p><input type="text" class="form-control" name="caption_eng" id="usr" value="' . $video['caption_eng'] . '" placeholder="Caption"></p>
							<p><input type="hidden" class="form-control" name="caption_ar" id="usr" value="' . $video['caption_ar'] . '" placeholder="Caption Arabic"></p>				
						<p><input type="number" class="form-control" name="index_num" id="usr" value="' . $video['index_num'] . '" style="width:80px">
                                                    <input type="hidden" class="form-control" name="video_id" value="' . $video['id'] . '">
                                                    <input type="submit" class="btn btn-info" name="delete" value="Delete" >
                                                    <input type="submit" class="btn btn-info" name="update" value="Update" >
                                                    </p>
                                               </div>
                                               </form>
					</div>
				</div>';
                    }
                }
                ?>

            </div>

            <?php include_once 'include/footer.php'; ?>