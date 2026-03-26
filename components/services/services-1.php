<?php include 'services-list-array.html'; ?>
<section class="service pt-95 pb-100 bg-light-white">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <!-- <p class="sub-head blue f-700 mb-5"><span>............</span>OUR BEST SERVICES<span>............</span></p> -->
                <h1 class="mb-45">Our Best Cleaning Services For You</h1>
                <img src="img/other/brush.png" class="service-cg-icon" alt="Firows Hospitality Cleaning">
            </div>
        </div>
        <div class="row align-items-center">

        <?php foreach($services as $service){ ?>
            

            <div class="col-lg-4 col-xl-3 col-md-6 wow fadeInUp" >
                    <div class="service-each shadow-2 mb-30 transition-4 text-center" style="min-height: 250px;">
                        <a 
                        href="services/cleaning/<?php echo $service['link']; ?>"

                        class="black">

                        <div class="service-icn bg-light-white flex-center">

                            <img src="img/service/1.png" alt="Firows Hospitality Cleaning">

                        </div>
                        <div class="service-text ">
                            <h3 class="fs-20 f-700 mb-10">
                                <?php echo $service['name']; ?>
                            </h3>

                            <span class="line-servcie transition-4 bg-blue mt-5"></span>
                        </div>
                    </a>
                </div>
            </div>

       

        <?php } ?>

        

    </div>
       <!--  <div class="row align-items-center mt-20">
            <div class="col-md-8 text-center text-md-left">
                <h2 class="fs-28 f-700 mb-5">And More Cleaning Solutions..</h2>
                <p class="mb-0">Lorem ipsum dolor sit amet consectetur adipisicin</p>
            </div>
            <div class="col-md-4 text-center text-md-right mt-sm-15">
                <a href="#" class="btn btn-blue shine-btn btn-md">View All</a>
            </div>
        </div> -->
    </div>
</section>
