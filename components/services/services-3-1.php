<!-- service start -->
<?php


$services = array();
$services[] = array("name" => "DEEP CLEANING", "in_stock" => true);
$services[] = array("name" => "PEST CONTROL SERVICES", "image" => "img/service/1-img.jpg");
$services[] = array("name" => "POST CONSTRUCTION CLEANING", "image" => "img/service/1-img.jpg");
$services[] = array("name" => "WATER TANK CLEANING & DISINFECTION", "in_stock" => true);
$services[] = array("name" => "KITCHEN DUCT & FOOD PROCESSING AREA CLEANING", "image" => "img/service/1-img.jpg");
$services[] = array("name" => "COMMERCIAL CLEANING", "image" => "img/service/1-img.jpg");
$services[] = array("name" => "CARPET CLEANING", "image" => "img/service/1-img.jpg");
$services[] = array("name" => "WINDOW & SIGNBOARD CLEANING", "image" => "img/service/1-img.jpg");
$services[] = array("name" => "HIGH PRESSURE WASHING FOR HARD SURFACE CLEANING", "image" => "img/service/1-img.jpg");
$services[] = array("name" => "FLOOR CARE & RESTORATION", "image" => "img/service/1-img.jpg");
$services[] = array("name" => "RESIDENTIAL CLEANING", "image" => "img/service/1-img.jpg");
$services[] = array("name" => "GARBAGE CHUTE CLEANING", "image" => "img/service/1-img.jpg");
$services[] = array("name" => "SWIMMING POOL CLEANING & DISINFECTION", "image" => "img/service/1-img.jpg");
$services[] = array("name" => "CHANDELIER CLEANING", "image" => "img/service/1-img.jpg");
$services[] = array("name" => "CURTAIN STEAM CLEANING", "image" => "img/service/1-img.jpg");
$services[] = array("name" => "MATTRESS STEAM CLEANING", "image" => "img/service/1-img.jpg");
$services[] = array("name" => "UPHOLSTERY STEAM CLEANING", "image" => "img/service/1-img.jpg");

//add your code below this line

                  //echo $service['in_stock'];

?>

<section class="service pt-95 pb-70 bg-light-white">
    <div class="container">
        <div class="row">

            <?php foreach($services as $service){ ?>

            <div class="col-lg-4 col-md-6">
                <div class="service-2-each shadow-2 mb-30">
                    <div class="service2-img">
                        <a href="#">
                            <img src="img/service/1-img.jpg" alt="Firows Hospitality Cleaning">
                        </a>
                        <span class="icon transform-h-center shadow-blue bg-blue">
                      <img src="img/service/1_wt.png" alt="Firows Hospitality Cleaning">
                  </span>
                    </div>
                    <div class="service2-content" style="min-height: 200px;">
                        <h3><a href="#" class="fs-22 f-700"><?php echo $service['name']; ?></a></h3>
                        <span class="line bg-blue"></span>
                    </div>
                </div>
            </div>

            <?php } ?>

        </div>
    </div>
</section>
<!-- service end -->