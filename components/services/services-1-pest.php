<?php include 'services-list-array-pest.html'; ?>
<section class="service pt-95 pb-100 bg-light-white">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <!-- <p class="sub-head blue f-700 mb-5"><span>............</span>OUR BEST SERVICES<span>............</span></p> -->
                <h1 class="mb-45">Our Best Pest Control Services For You</h1>
                <img src="img/other/brush.png" class="service-cg-icon" alt="Firows Hospitality Cleaning">
            </div>
        </div>
        <div class="row align-items-center">

        <?php foreach($services as $service){ ?>
            

            <div class="col-lg-4 col-xl-3 col-md-6 wow fadeInUp" >
                    <div class="service-each shadow-2 mb-30 transition-4 text-center" style="min-height: 250px;">
                        <a 
                        href="services/pest-control/<?php echo $service['link']; ?>"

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

	   <!-- Faq area start -->
	   <div class="col-lg-12 text-center">
                <!-- <p class="sub-head blue f-700 mb-5"><span>............</span>OUR BEST SERVICES<span>............</span></p> -->
                <h2 class="mb-45 fs-30">Pest Control Company in Qatar</h2>
            </div>
	    
<section class="faq pb-70">
 <div class="container">
   <div class="row">
  
     <div class="col-xl-12">                                       
       <div class="faq-boxes">
         <div id="accordion">
           <div class="card" style="background-color: #eef4f8;">
             <div class="card-header collapsed" id="headingOne" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne" role="button">
               <h5 class="mb-0">
                 Where can I get a pest control company in Qatar for termite control at my office? 
                <i class="fas fa-plus"></i>
              </h5>
            </div>

            <div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
                 <div class="card-body">
                  
                  <p>Termites can bring serious loss to the furniture as well as the building’s structure and thus if you need a professional pest control company in Qatar for termite control then we are here to help you out. </p>
		<p>With our termite inspectors who are master termite certified from Clemson University and advanced Tamarac radar system to find every possible harbouring area of the termite in your office walls, you are guaranteed to get a 100% termite control at your office or anywhere. </p>
                
                  

                </div>
          </div>
		  <div class="card-header collapsed" id="headingTwo" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo" role="button">
               <h5 class="mb-0">
                 Do you also offer pest control service for restaurants and indoor dining?
                <i class="fas fa-plus"></i>
              </h5>
            </div>

            <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
                 <div class="card-body">
                  
                  <p>When it comes to restaurants, it is natural for the owner to be sensitive about the need to get rid of pests that may cause any damage or erosion to the food materials and that’s why we offer the top-notch pest control service in Qatar to remove all the ants, mice, cockroach, flies or any other pests present in your kitchen or dining area. </p>
                  

                </div>
          </div>
		  <div class="card-header collapsed" id="headingThree" data-toggle="collapse" data-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree" role="button">
               <h5 class="mb-0">
                Is getting a disinfection and sterilization service for my residence be harmful to the children or pets in the house?
                <i class="fas fa-plus"></i>
              </h5>
            </div>

            <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">
                 <div class="card-body">
                  
                 <p>Not at all! Here, at firowshophospitality, we offer world-class disinfection and sterilization service to our clients using non-allergic, harmless and safe chemicals which as 100% safe for human and pets as well as kills 99.99% of harmful bacteria and virus within half minute thus offering long-lasting protection to the residents without leaving any wet residue on the surfaces.</p>
                  

                </div>
          </div>
        </div>
        

   </div>
 </div>


</div>

</div>
</div>
</section>
<!-- Faq area end -->
     		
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
