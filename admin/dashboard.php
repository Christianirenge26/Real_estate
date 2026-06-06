<?php
include('include/header.php');
include 'include/config.php';
?>
    <!-- Header -->
	
    <section>
       
	   <!-- Left Sidebar -->
<?php include('include/sidebar.php');?>
        <!-- #END# Left Sidebar -->

         
            <!-- #END# Widgets -->
            <div class="row clearfix">
                <!-- Visitors -->
                <section class="content">
        <div class="container-fluid">



            <!-- Image Gallery -->
            <div class="block-header">
                <h2>
                    PROPERTY IMAGE GALLERY
                </h2>
                
                <div class="body">
                            <button type="button" class="btn btn-default waves-effect m-r-20" data-toggle="modal" data-target="#defaultModal">CHANGE PROFILE</button>
                
                        </div>
                        <div class="modal fade" id="defaultModal" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="defaultModalLabel">Update Your Profile</h4>
                        </div>
                        <div class="modal-body">
                        <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            <h2 style='float:left;'>PROFILE</h2>
<?php
     if(isset($_POST['submit2'])){
    $fileName=$_FILES['file']['name'];
    $fileType=$_FILES['file']['type'];
    $fileSize=$_FILES['file']['size'];
    $fileTemp=$_FILES['file']['tmp_name'];
    $fileErro=$_FILES['file']['error'];
    $fileExt=explode(".",$fileName);
    $AllowedExt=array('png','jpg','jpeg','gif');
    $ActualAlowedExt=strtolower(end($fileExt));
    if(in_array($ActualAlowedExt,$AllowedExt)){
      if($fileErro===0){
        if($fileSize<50000000){
          $fileNewName=uniqid("",true).".".$ActualAlowedExt;
          $destination='images/'.$fileNewName;
          $upload=move_uploaded_file($fileTemp,$destination);
          if($upload){
          
      $qry=mysqli_query($con, "update admin set profile='".$destination."' where email='".$_SESSION['email']."'");
      if($qry){
         header('location:dashboard.php');
 
      }else{
         echo "<font color='red' size='+16'>Failed.</font>";
 
      }
     }else{
       echo "<font color='red' size='+16'>Something went wrong while uploading your file!</font>";
 
     }
     }else{
       echo "<font color='red' size='+16'>Muxmum file size</font>";
 
     }
      }else{
       echo "<font color='red' size='+16'>There is an error</font>";
 
      }
    
     }else{
       echo "Unsuported File Format";
     }
 

}
?>
                            
                        </div>
                        <div class="body">
                            <form id="form_advanced_validation" method="POST" enctype="multipart/form-data">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="file" name="file" class="form-control" name="profile" maxlength="50" minlength="3" required>
                                        
                                    </div>
                                    <div class="help-info">Use 500 * 500 resoulutions</div>
                                </div>
                                
                               
                           
                        </div>
                    </div>
                </div>
            </div>
                        </div>
                        <div class="modal-footer">
                            <input type="submit" name="submit2" class="btn btn-link waves-effect btn-primary" value="UPDATE">
                            <button type="button" class="btn btn-link waves-effect" data-dismiss="modal">CLOSE</button>
                        </div>
                    </div>
                    </form>
                </div>
            </div>
                           
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            <h2>
                                GALLERY
                                <small>All these property pictures are uploaded and approved by our Agents</small>
                            </h2>


                        </div>
                        <div class="body">
                            <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                            <?php
                                        $i=1;


$query=mysqli_query($con,"select * from property");
while($res=mysqli_fetch_array($query))
{
$id=$res['id'];
$img=$res['image'];
?>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <a href="images/property_image/<?php echo $img;?>" data-sub-html="Demo Description">
                                        <img class="img-responsive thumbnail" src="images/property_image/<?php echo $img;?>">
                                      
                                    </a>
                                    <button class="btn btn-info"><?php echo $res['title']; ?></button>
                                </div>
                                <?php } ?>
                               
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

                <!-- #END# Visitors -->
            </div>
        </div>
    </section>
<?php include'include/footer.php';?>
	
    