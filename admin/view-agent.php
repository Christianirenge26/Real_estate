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
            <div class="block-header">
                <h2>
                REAL ESTATE MANAGEMENT SYSTEM
                   
                    <small> The following are the approved agents of this system.</a></small>
                </h2>
            </div>
            <!-- Basic Examples -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            <h2>
                               PROPERTY AGENTS
                            </h2>
                            <ul class="header-dropdown m-r--5">
                                <li class="dropdown">
                                    <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                        <i class="material-icons">more_vert</i>
                                    </a>
                                    <ul class="dropdown-menu pull-right">
                                        <li><a href="add-agent.php">Add Agent</a></li>
                                      
                                    </ul>
                                </li>
                            </ul>
                        </div>
                        <div class="body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Profile</th>
                                            <th>Name</th>
                                            <th>Contact</th>
                                            <th>Email</th>
                                            <th>Password</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>#</th>
                                            <th>Profile</th>
                                            <th>Name</th>
                                            <th>Contact</th>
                                            <th>Email</th>
                                            <th>Password</th>
                                            <th>Action</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        <?php 
                                        $sele=mysqli_query($con,"select * from admin where status='2'" );
                                        $count=0;
                                        while($row=mysqli_fetch_array($sele)){
                                            $count++;
                                        ?>
                                        <tr>
                                            <td><?php echo  $count; ?></td>
                                            <td><?php if(empty($row['profile'])){
                                                 ?>
                                                <img src="images/user.png" alt="" width="48" height="48" style="border-radius:50%; margin: 5px; border: 2px solid blue;">
                                                 <?php

                                            }elseif(!empty($row['profile'])){
                                                ?>
                                                <img src="<?php echo  $row['profile']; ?>" alt="" width="48" height="48" style="border-radius:50%; margin: 5px; border: 2px solid blue;">

                                                <?php
                                            } ?></td>
                                            <td><?php echo  $row['name']; ?></td>
                                            <td><?php echo  $row['email']; ?></td>
                                            <td><?php echo  $row['acontact']; ?></td>
                                            <td><?php echo  $row['password']; ?></td>
                                            <td><a href="dele-agent.php?id=<?php echo  $row['a_id']; ?>">Suspend</a></td>
                                        </tr>
                                    <?php } ?>
                                      
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>




            <!-- Basic Examples -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            <h2 style="color:red;">
                               SUSPENDED PROPERTY AGENTS
                            </h2>
                            <ul class="header-dropdown m-r--5">
                                <li class="dropdown">
                                    <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                        <i class="material-icons">more_vert</i>
                                    </a>
                                    <ul class="dropdown-menu pull-right">
                                        <li><a href="add-agent.php">Add Agent</a></li>
                                      
                                    </ul>
                                </li>
                            </ul>
                        </div>
                        <div class="body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Profile</th>
                                            <th>Name</th>
                                            <th>Contact</th>
                                            <th>Email</th>
                                            <th>Password</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>#</th>
                                            <th>Profile</th>
                                            <th>Name</th>
                                            <th>Contact</th>
                                            <th>Email</th>
                                            <th>Password</th>
                                            <th>Action</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        <?php 
                                        $sele=mysqli_query($con,"select * from admin where status='3'");
                                        $count=0;
                                        while($row=mysqli_fetch_array($sele)){
                                            $count++;
                                        ?>
                                        <tr>
                                            <td><?php echo  $count; ?></td>
                                            <td><?php if(empty($row['profile'])){
                                                 ?>
                                                <img src="images/user.png" alt="" width="48" height="48" style="border-radius:50%; margin: 5px; border: 2px solid blue;">
                                                 <?php

                                            }elseif(!empty($row['profile'])){
                                                ?>
                                                <img src="<?php echo  $row['profile']; ?>" alt="" width="48" height="48" style="border-radius:50%; margin: 5px; border: 2px solid blue;">

                                                <?php
                                            } ?></td>
                                            <td><?php echo  $row['name']; ?></td>
                                            <td><?php echo  $row['email']; ?></td>
                                            <td><?php echo  $row['acontact']; ?></td>
                                            <td><?php echo  $row['password']; ?></td>
                                            <td><a href="unsuspend-agent.php?id=<?php echo  $row['a_id']; ?>">Un Suspend</a></td>
                                        </tr>
                                    <?php } ?>
                                      
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


           </div>
    </section>
<?php include'include/footer.php';?>
	