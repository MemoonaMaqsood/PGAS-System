<?php
session_start(); // This must be FIRST — absolutely nothing before it
// Then: cache control headers if needed
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
?>

<?php
 include "include/header.php";
?>



    <!-- End Header Area -->
    <!-- Start Slider Area -->
    <div class="slider-area ">
        <div class="container-fluid p-0">
            <div class="row no-gutters">
                <div class="col-12">
                    <div class="slider-carousel owl-carousel">
                        <div class="single-slider slider-bg-1 text-center">
                            <div class="slider-inner">
                                <h1>WELCOME TO PAYING GUEST</h1>
                                <h5>Paying guest accommodation is the ability for a guest to rent a portion of a house from the owner or landlord.</h5>
                                <!--a class="btn get-started-btn" href="#">Get Started</a-->
                            </div>
                        </div>
                        <div class="single-slider slider-bg-2 text-center">
                            <div class="slider-inner">
                                <h1>MULTIPLE AVAILABLE ROOMS</h1>
								<h5></h5>                                
                                    <!--a class="btn get-started-btn" href="#">Get Started</a-->
                            </div>
                        </div>
                        <div class="single-slider slider-bg-3 text-center">
                            <div class="slider-inner">
                                <h1>WE PROMOTE YOUR BUSINESS</h1>
								<h5></h5>
                                <!--a class="btn get-started-btn" href="#">Get Started</a-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Slider Area -->
    <!-- Start Hire Us Area -->
    <div class="hire-us-area theme-bg js--sticky-menu">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 col-md-9 col-12">
                    <div class="hire-us-content">
                        <h6>We’ve availabes <span>10</span> rooms for our amazing clients, If you interested?</h6> 
                    </div>  
                </div>
                <div class="col-lg-3 col-md-3  offset-lg-2 col-12 text-right">
                    <a class="btn btn-primary" href="registration.php">Booking now</a>
                </div>
            </div>
        </div>
    </div>
    <!-- End Hire Us Area -->
    <!-- Start Icon Box Area -->
    <div class="icon-box-area pt-70 pb-70" id="feature">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="single-icon-box icon-box-img-1">
                        <div class="icon-box-content">
                            <h6 class="iconbox-content-heading"><i class="far fa-chart-bar"></i> Executive suite</h6><br>
                            <div class="iconbox-content-body">
                                <p>"Executive suite"to describe fully furnished executive style apartments.These rooms are with street view or view to the Liberty square prepared with twin bed or king size bed.</p>
                                <a class="btn btn-inline read-more-btn" href="#"><i class="fas fa-plus-square"></i> Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="single-icon-box icon-box-img-2">
                        <div class="icon-box-content">
                            <h6 class="iconbox-content-heading"><i class="fas fa-cogs"></i> Standard Room</h6><br>
                            <div class="iconbox-content-body">
                                <p>The standard double hotel room is available at many full-service hotels, with the exclusion of facilities that house only suites or extended-stay guests.</p>
                                <a class="btn btn-inline read-more-btn" href="#"><i class="fas fa-plus-square"></i> Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="single-icon-box icon-box-img-3">
                        <div class="icon-box-content">
                            <h6 class="iconbox-content-heading"><i class="fas fa-chart-line"></i> Normal Room</h6><br>
                            <div class="iconbox-content-body">
                                <p>A common room is a type of shared lounge, most often found in halls of residence or dormitories,rest homes, hostels, and even minimum-security prisons.</p>
                                <a class="btn btn-inline read-more-btn" href="#"><i class="fas fa-plus-square"></i> Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Icon Box Area -->
    <!-- Start We are Bemax Area -->
    <div class="bemax-area gray-bg pt-65 pb-25">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-70">
                    <div class="section-title">
                        <h4>Catagories of rooms</h4>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="single-bemax-item d-flex">
                        <div class="Icon">
                             <img src="assets/img/icon2.JPEG" alt="Avatar" class="image">
                        </div>
                        <div class="item-content">
                            <h6><a href="#">Executive suite</a></h6>
                            <p>"Executive suite" to describe fully furnished executive style apartments.These rooms are with street view or view to the Liberty square prepared with twin bed or king size bed.</p>

                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-bemax-item d-flex">
                        <div class="Icon">
                         <img src="assets/img/icon2.JPEG" alt="Avatar" class="image">
                        </div>
                        <div class="item-content">
                            <h6><a href="Standared room.php">Standard Room</a></h6>
                            <p>A standard hotel room is an elongated hotel room designed for two people.The standard double hotel room is available at many full-service hotels, with the exclusion of facilities that house only suites or extended-stay guests.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-bemax-item d-flex">
                        <div class="Icon">
                        <img src="assets/img/icon2.JPEG" alt="Avatar" class="image1">

                        </div>
                        <div class="item-content">
                            <h6><a href="normal room.php">Normal Room</a></h6>
                            <p>A common room is a type of shared lounge, most often found in halls of residence or dormitories,rest homes, hostels.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-bemax-item d-flex">
                        <div class="Icon">
                            <img src="assets/img/icon2.JPEG" alt="Avatar" class="image">
                        </div>
                        <div class="item-content">
                            <h6><a href="furnished room.php">Furnished room</a></h6>
                            <p>Furniture rooms to movable objects intended to support various human activities such as seating (chairs, stools, and sofas), eating (tables), and sleeping beds.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-bemax-item d-flex">
                        <div class="Icon">
                            <img src="assets/img/icon2.JPEG" alt="Avatar" class="image">
                        </div>
                        <div class="item-content">
                            <h6><a href="mordern room.php">Modern Style room</a></h6>
                            <p>Today's modern style is based on a design movement that was birthed around the turn of the 20th century. Modern style furnishings and decor celebrate natural materials and the elimination of unnecessary detailing.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-bemax-item d-flex">
                        <div class="Icon">
                            <img src="assets/img/icon2.JPEG" alt="Avatar" class="image">
                        </div>
                        <div class="item-content">
                            <h6><a href="shared room.php">Shared Rooms</a></h6>
                            <p>Flat or house sharing is commonly defined as two or more people living in accommodation together. Usually each person will have their own bedroom and typically they will share certain communal areas such as kitchens, bathrooms or living rooms.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End We are Bemax Area -->
    <!-- Start Latest Project Area -->
    <div class="latest-project-area black-bg pt-70 pb-70" id="portfolio">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-70">
                    <div class="section-title">
                        <h4>Latest images of room</h4>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="project-carousel owl-carousel text-center">
                        <div class="single-project project-bg-1">
                            <div class="project-inner">
                                <h5><a href="#">Shared Room</a></h5>
                                <p><a href="#">Rent:</a><a href="#">5,000</a></p>
                            </div>
                        </div>
                        <div class="single-project project-bg-2">
                            <div class="project-inner">
                                <h5><a href="#">Standard Room</a></h5>
                                <p><a href="#">Rent:</a><a href="#">16,000</a></p>
                            </div>
                        </div>
                        <div class="single-project project-bg-3">
                            <div class="project-inner">
                                <h5><a href="#">Executive Room</a></h5>
                                <p><a href="#">Rent:</a><a href="#">10,000</a></p>
                            </div>
                        </div>
                        <div class="single-project project-bg-4">
                            <div class="project-inner">
                                <h5><a href="#">Normal  Room</a></h5>
                                <p><a href="#">Rent:</a><a href="#">2500</a></p>
                            </div>
                        </div>
                        <div class="single-project project-bg-5">
                            <div class="project-inner">
                                <h5><a href="#">Furnished Room</a></h5>
                                <p><a href="#">Rent:</a><a href="#">12000</a></p>
                            </div>
                        </div>
                        <div class="single-project project-bg-6">
                            <div class="project-inner">
                                <h5><a href="#">Shared Room</a></h5>
                                <p><a href="#">Rent:</a><a href="#">2000</a></p>
                            </div>
                        </div>
                        <div class="single-project project-bg-7">
                            <div class="project-inner">
                                <h5><a href="#">Modern Style Room</a></h5>
                                <p><a href="#">Rent:</a>,<a href="#">17000</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Latest Project Area -->
    <!-- Start Why Choose Us Area -->
    <div class="choose-us-area pt-70 pb-70" id="page">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-70">
                    <div class="section-title">
                        <h4>Easily Avalaible business room</h4>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <div>
                       <iframe width="560" height="315" src="https://www.youtube.com/embed/1LFIk6Lb73I" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="single-choose-item">
                        <h6><a href="#"><i class="fas fa-cogs"></i> Room Design</a></h6>
                        <p>Design a Room allows you to choose a room in your home, pick a style (like contemporary, traditional, global fusion) and virtually play around with colors, textures, and finishes.</p>
                    </div>
                    <div class="single-choose-item">
                        <h6><a href="#"><i class="fas fa-gem"></i> Room Layouts </a></h6>
                        <p>A good room layout allows people and pets to traverse the space efficiently.like kitchen islands and built-in cabinets, and across pass-through areas like doorways and other entrances.</p>
                    </div>
                    <div class="single-choose-item">
                        <h6><a href="#"><i class="fas fa-briefcase"></i>variety of rooms</a></h6>
                        <p>Hotels offer a variety of amenities in their rooms, usually for a higher price, including: City view or nature view Kitchen Handicapped accessible Outdoor entrance (cabana or villa)Lanai, terrace or balcony</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
  <?php
    include "include/footer.php"
 ?>
<!-- End Footer Area -->

