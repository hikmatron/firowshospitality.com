<!--service start -->
<?php include 'services-list-array-pest.html'; ?>

<section class="service pt-95 pb-50 bg-light-white">
    <div class="container">
        <div class="row mb-40 align-items-end">
            <div class="col-lg-9 col-md-12 text-center text-lg-left">
                <p class="sub-head blue text-center text-lg-left f-700 mb-5"><span class="d-sm-inline-block d-lg-none">............</span>OUR SERVICES<span>............</span></p>
                <h2 class="h1">Our Best Pest Control Services For You</h2>
            </div>
            <div class="col-lg-3 col-md-12 text-center text-lg-right">
                <div class="blog-nav mb-10 mt-md-25">
                    <a href="#" class="service-nav-icon left">
                        <i class='fas fa-chevron-left'></i>
                    </a>
                    <a href="#" class="service-nav-icon ml-10 right">
                        <i class='fas fa-chevron-right'></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="owl-carousel owl-theme service-slider">

                


                    <?php foreach($services as $service){ ?>

                        <div class="item">
                            <div class="service-2-each shadow-2 mb-50" style="min-height: 400px;">
                                <div class="service2-img">
                                    <a href="services/pest-control/<?php echo $service['link']; ?>">
                                        <img src="img/service/<?php echo $service['image']; ?>" alt="Firows Hospitality Cleaning">
                                    </a>
                                    <span class="icon transform-h-center shadow-blue bg-blue">
                                  <img src="img/service/1_wt.png" alt="Firows Hospitality Cleaning">
                              </span>
                                </div>
                                <div class="service2-content align-items-center">
                                    <h3><a href="services/pest-control/<?php echo $service['link']; ?>" class="fs-22 f-700"><?php echo $service['name']; ?></a></h3>
                                    <!-- <p class="mb-15">Lorem ipsum dolor sit amet consectetur adi pisicing elit, sed do eiusmod tempor</p> -->
                                    <span class="line bg-blue"></span>
                                </div>
                            </div>
                        </div>
                        

                       

                    

                    <?php } ?>

                   

                   
                </div>
            </div>
        </div>
    </div>
</section>
<!-- service end