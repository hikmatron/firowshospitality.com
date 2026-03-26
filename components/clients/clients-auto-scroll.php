<!-- clients logo start -->
<section class="clients relative o-hidden pt-60 pb-60">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="owl-carousel owl-theme clients-slider">
					
					<?php
			
						include "connection.html";

						$sql="SELECT * FROM clients";

						$query=mysqli_query($con,$sql);

						while($row=mysqli_fetch_array($query)){

							?>
					
								<div class="item">
                                    <div class="each-client-img">
                                        <img src="file/uploads/clients/<?php echo $row['imagepath'] ?>" alt="Firows Hospitality Cleaning">
                                    </div>
                                </div>  
							<?php

						}


					?>
                   
                   

                </div>
            </div>
        </div>
    </div>
    <img src="img/other/clean.png" class="client-bg-icon2" alt="Firows Hospitality Cleaning">
</section>
<!-- clients logo end -->