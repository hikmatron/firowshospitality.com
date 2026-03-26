<!-- gallery start -->
<section class="gallery pt-90 pb-90">
    <div class="container">
        <div class="row">
			
          
			
			<?php
			
				include "connection.html";
			
				$sql="SELECT * FROM gallery";
			
				$query=mysqli_query($con,$sql);
			
				while($row=mysqli_fetch_array($query)){
					
					?>
						
						<div class="col-lg-4">
							<div class="each-work center-plus mb-30">
								<div class="work-image">
									<img src="file/uploads/gallery/<?php echo $row['imagepath'] ?>" alt="Firows Hospitality Cleaning">
								</div>
								<a href="file/uploads/gallery/<?php echo $row['imagepath'] ?>" class="plus-btn transition-2 gallery-links" title="<?php echo $row['name'] ?>"> <span class="h-line"></span>
									<span class="v-line"></span>
								</a>
							</div>
						</div>
			

			
					<?php
					
				}
			
			
			?>

            
        </div>
    </div>
</section>
<!-- gallery end -->