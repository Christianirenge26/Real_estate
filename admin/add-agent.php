<?php
include 'include/config.php';
include('include/header.php');?>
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

        <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            <h2 style='float:left;'>ADD PROPERTY AGENT</h2>

                            <?php
                            if(isset($_POST['submit1'])){
                                $firsname=$_POST['firsname'];
                                $email=$_POST['email'];
                                $number=$_POST['number'];
                                $password=$_POST['password'];
                               $insert=mysqli_query($con,"insert into admin(id,name,email,acontact,password,status) value(null,'".$firsname."','".$email."','".$number."','".$password."','2')");
                               if($insert){
                                   echo "<h2 style='float:right; margin-right:30px;'> <font color='green'> Agent Added Successfully. </font></h2>";
                               }else{
                                echo "<h2 style='float:right;  margin-right:30px;'> <font color='red'> Failed. </font></h2>";

                               }
                            }
                            ?>
                            <ul class="header-dropdown m-r--5">
                                <li class="dropdown">
                                    <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                        <i class="material-icons">more_vert</i>
                                    </a>
                                    <ul class="dropdown-menu pull-right">
                                        <li><a href="view-agent.php">View Agents</a></li>
                                      
                                    </ul>
                                </li>
                            </ul>
                        </div>
                        <div class="body">
                            <form id="form_advanced_validation" method="POST">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="firsname" maxlength="50" minlength="3" required>
                                        <label class="form-label">Agent's Name</label>
                                    </div>
                                    <div class="help-info">Must be fieled</div>
                                </div>
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="email" class="form-control" name="email" required>
                                        <label class="form-label">Agent Email</label>
                                    </div>
                                    <div class="help-info">example@gmail.com</div>
                                </div>

                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="number" class="form-control" name="number" required>
                                        <label class="form-label">Number</label>
                                    </div>
                                    <div class="help-info">Numbers only</div>
                                </div>


                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="password" class="form-control" name="password" min="10" max="200" required>
                                        <label class="form-label"></label>
                                    </div>
                                    <div class="help-info">Must be 10 - 20</div>
                                </div>
                               
                                <button class="btn btn-primary waves-effect" name="submit1" type="submit">SUBMIT</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </section>
<?php include'include/footer.php';?>
	