<!-- Client logos start -->
<section class="partners pt-80 pb-90">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="fancy-head text-center relative z-5 mb-45 wow fadeInDown" style="visibility: visible; animation-name: fadeInDown;">
                    <!-- <h1 class=""><span class="blue counter">1000</span>+ Happy Clients</h1> -->
                    <h1 class=""> <span class="blue counter">19</span>+ Happy Clients</h1>
                </div>
            </div>
        </div>

       <!--  <div class="row">
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="partner">
                    <div class="partner-logo flex-center">
                        <img src="<?php //echo $url; ?>img/clients/1.png" alt="Firows Hospitality Cleaning">
                    </div>
                    <div class="partner-name">
                        <h5><a href="#">Themeforest Pvt Ltd</a></h5>

                    </div>
                </div>
            </div>            
        </div> -->



        <div class="row">

           
			
			<?php
			
				include "connection.html";
			
				$sql="SELECT * FROM clients";
			
				$query=mysqli_query($con,$sql);
			
				while($row=mysqli_fetch_array($query)){
					
					?>
			
						<div class="col-xl-3 col-lg-4 col-md-6">
                            <div class="partner">
                                <div class="partner-logo flex-center">                                  
									<img width="180" height="120" src="file/uploads/clients/<?php echo $row['imagepath'] ?>" alt="Firows Hospitality Cleaning">
                                </div>
                                <div class="partner-name">
                                    <h5><a href="#"><?php echo $row['clientname'] ?></a></h5>

                                </div>
                            </div>
                        </div>  
			
					<?php
					
				}
			
			
			?>

           

        </div>

       
        
    </div>
</section>
<!-- Client logos end -->