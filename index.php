<?php include('include/header.php');?>
<!-- main header end -->

<!-- Banner start -->
<div class="carousel-inner">
      <div class="carousel-item active">

        <img class="bd-placeholder-img" src="assets/img/banner-2.jpg" width="100%" height="550px" >

        <div class="container">
            
          <div class="carousel-caption text-start">
            <h1 style="color:black; background-color: white; text-align: center; border-radius:16px; box-shadow:0px 0px 20px 20px rgba(0,0,0,0.4);">REAL ESTATE MANAGEMENT SYSTEM.</h1>
           <br><br><br>
          </div>
        </div>
      </div>
</div>
<!-- banner end -->
<div class="featured-properties content-area-19">
    <div class="container">
    <div class="main-title">
            <h1>Featured Properties</h1>
            <p>The Listed Down are the Properties Registered In this rental Management system.</p>
        </div>
        <div class="row">
         
                   
                    <?php 
        include 'include/config.php';
        $query1=mysqli_query($con,"select * from admin");
        $admin=mysqli_fetch_array($query1);
        
        $u_name=ucfirst($admin['name']);

$query=mysqli_query($con,"select * from property");
while($res=mysqli_fetch_array($query))
{
$id=$res['id'];
$img=$res['image'];
$price=$res['price'];
$discription=$res['description'];
$location=$res['location'];
$title=$res['title'];



        ?>
                    <!-- property img -->
                    <div class="col-lg-3 col-md-6 col-sm-6 wow fadeInLeft delay-04s">
                <div class="card property-box-2">
                    <!-- property img -->
                  
                    <div class="property-thumbnail" style="float:left;">
                        <a href="properties-details.php?id=<?php echo $id;?>" class="property-img">
                            <img src="admin/images/property_image/<?php echo $img;?>" alt="property-3" class="img-fluid">
                        </a>
                        <div class="property-overlay">
                            <a href="properties-details.php?id=<?php echo $id;?>" class="overlay-link">
                                <i class="fa fa-link"></i>
                            </a>
                            
                            <div class="property-magnify-gallery">
                                <a href="admin/images/property_image/<?php echo $img;?>" class="overlay-link">
                                    <i class="fa fa-expand"></i>
                                </a>
                                <a href="assets/img/property-7.jpg" class="hidden"></a>
                                <a href="assets/img/property-6.jpg" class="hidden"></a>
                            </div>
                        </div>
                    </div>
                    <!-- detail -->
                    <div class="detail">
                        <h5 class="title"><a href="properties-details.php?id=<?php echo $id;?>"><?php echo $title; ?></a></h5>
                        <h4 class="price">
                           Ugx <?php echo $price; ?>
                        </h4>
                        <p><?php echo $location; ?></p>
                    </div>
                    </div>
            </div>
                <?php } ?>
                    <!-- property img -->
                 
        </div>
    </div>
</div>
<!-- Featured properties end -->


<!-- Recent Properties start -->
<div class="recent-properties content-area-2">
    <div class="container">
        <div class="main-title">
            <h1>Recent Properties</h1>
            <p>The listed down are the recently uploaded houses.</p>
        </div>
        <div class="row">
        <?php 
        include 'include/config.php';
        $query1=mysqli_query($con,"select * from admin");
        $admin=mysqli_fetch_array($query1);
        
        $u_name=ucfirst($admin['name']);

$query=mysqli_query($con,"select * from property order by(id) DESC limit 4 ");
while($res=mysqli_fetch_array($query))
{
$discription=$res['description'];
$location=$res['location'];
$id=$res['id'];
$img=$res['image'];
$bedroom=$res['bedroom'];
$bathroom=$res['bathroom'];
$hall=$res['hall'];
$kichan=$res['kichan'];
$balcony=$res['balcony'];
$sqr_price=$res['sqr_price'];
$kithan=$res['kichan'];
$description=$res['description'];
$title=$res['title'];
$price=$res['price'];
$address=$res['address'];
$video=$res['video'];
$property_owner=$res['property_owner'];
$property_type=$res['property_type'];
$lot_size=$res['lot_size'];
$land_area=$res['land_area'];
$sold=$res['sold'];
$address=$res['address'];
$map=$res['location'];



        ?>
            <div class="col-lg-3 col-md-6 col-sm-6 wow fadeInLeft delay-04s">
                <div class="property-box-8">
                    <div class="property-photo">
                        <img src="admin/images/property_image/<?php echo $img;?>" alt="property-6" class="img-fluid">
                        <div class="date-box">For Sale</div>
                    </div>
                    <div class="detail">
                        <div class="heading">
                            <h3>
                                <a href="properties-details.php?id=<?php echo $id;?>"><?php $title; ?></a>
                            </h3>
                            <div class="location">
                                <a href="properties-details.php?id=<?php echo $id;?>">
                                    <i class="flaticon-facebook-placeholder-for-locate-places-on-maps"></i><?php echo $map; ?>,
                                </a>
                            </div>
                        </div>
                        <div class="properties-listing">
                            <span><?php echo $bedroom; ?> Bedrooms</span>
                            <span><?php echo $bathroom; ?> Baths</span>
                            <span><?php echo $lot_size; ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
      
        </div>
    </div>
</div>
<!-- Recent Properties end -->


<!-- Testimonial 2 end -->



<!-- partner start -->

<!-- partner end -->

<!-- Footer start -->
<?php include('include/footer.php');?>