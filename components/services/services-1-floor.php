<section class="service pt-95 pb-100 bg-light-white">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1 class="mb-45">Our Best Floor Polishing Services For You</h1>
                <img src="img/other/brush.png" class="service-cg-icon" alt="Firows Hospitality Cleaning">
            </div>
        </div>
        <div class="row align-items-center">

        <?php foreach($services as $service){ ?>
            

            <div class="col-lg-4 col-xl-3 col-md-6 wow fadeInUp" >
                    <div class="service-each shadow-2 mb-30 transition-4 text-center" style="min-height: 250px;">
                        <a 
                        href="services/floor/<?php echo $service['link']; ?>"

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
       
    </div>
</section>
