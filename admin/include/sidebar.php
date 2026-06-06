     <style>
		i{
			color:indigo;
		}
		
	 </style>

     <?php
$email=$_SESSION['email'];
$query=mysqli_query($con,"select * from admin where email='$email'");
$res1=mysqli_fetch_array($query);
$name=$res1['name'];
     ?>
                                      
		<aside id="leftsidebar" class="sidebar">
            <!-- User Info -->
            <div class="user-info">


                <div class="image">
                    <?php if(empty($res1['profile'])){
                                                 ?>
                                                <img src="images/user.png" alt="" width="48" height="48" style="border-radius:50%; margin: 5px; border: 2px solid blue;">
                                                 <?php

                                            }elseif(!empty($res1['profile'])){
                                                ?>
                                                <img src="<?php echo  $res1['profile']; ?>" alt="" width="48" height="48" style="border-radius:50%; margin: 5px; border: 2px solid blue;">

                                                <?php
                                            } ?>
                </div>
                <div class="info-container">
                    <div class="name" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><?php echo $name;?></div>
                    <div class="email"><?php echo $email;?></div>
                    <div class="btn-group user-helper-dropdown">
                        <i class="material-icons" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">keyboard_arrow_down</i>
                        <ul class="dropdown-menu pull-right">
                            <li><a href="javascript:void(0);"><i class="material-icons">person</i>Profile</a></li>
                           
                            <li role="separator" class="divider"></li>
                            <li><a href="logout.php"><i class="material-icons">input</i>Sign Out</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- #User Info -->
            <!-- Menu -->
            <div class="menu">
                <ul class="list">
                    <li class="header">MAIN NAVIGATION</li>
                    <li>
                        <a href="dashboard.php" class="menu-toggle">
                            <i class="material-icons">home</i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li>
                        <a href="add_property.php" class="menu-toggle">
                            <i class="material-icons">home</i>
                            <span>Add Property</span>
                        </a>
                    </li>

                     <li>
                        <a href="view_property_image.php" class="menu-toggle">
                            <i class="material-icons">home</i>
                            <span>Add Property Images</span>
                        </a>
                    </li>


                    <li>
                        <a href="view_property.php" class="menu-toggle">
                            <i class="material-icons">home</i>
                            <span>View Property</span>
                        </a>
                    </li>
                    <?php 
                    include 'config.php';
                    $sele=mysqli_query($con,"select * from admin where status='1' and email='".$_SESSION['email']."'");
                    if($row=mysqli_fetch_array($sele)){

                    ?>
									                    
                    <li>
                        <a href="add-agent.php" class="menu-toggle">
                            <i class="material-icons">home</i>
                            <span>Add agent</span>
                        </a>
                    </li>
							
                    <li>
                        <a href="view-agent.php" class="menu-toggle">
                            <i class="material-icons">home</i>
                            <span>view agent</span>
                        </a>
                    </li>
                    <?php } ?>
                    
                    <li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">content_copy</i>
                            <span>Leave the System</span>
                        </a>
                        <ul class="ml-menu">
                          
                            <li>
                                <a href="logout.php">Logout</a>
                            </li>
                           
                        </ul>
                    </li>
             
                </ul>
            </div>
            <!-- #Menu -->
            
			<!-- Footer -->
            <div class="legal">
                <div class="copyright">
                    &copy; <?php echo date('Y'); ?> <a href="javascript:void(0);">Real Estate System</a>.
                </div>
               
            </div>
            <!-- #Footer -->
        </aside>