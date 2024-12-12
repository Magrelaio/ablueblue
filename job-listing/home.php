
<div class="clearfix"></div>
<!-- Header Container / End -->



<!-- Intro Banner
================================================== -->
<!-- add class "disable-gradient" to enable consistent background overlay -->
<div class="intro-banner" data-background-image="images/home-background.jpg">
	<div class="container">
		
		<!-- Intro Headline -->
		<div class="row">
			<div class="col-md-12">
				<div class="banner-headline">
					<h3>
						
						<br>
					</h3>
				</div>
			</div>
		</div>
		



	</div>
</div>


<!-- Content



<!-- Features Jobs -->
<div class="section gray margin-top-45 padding-top-65 padding-bottom-75">
	<div class="container">
		<div class="row">
			<div class="col-xl-12">
				
				<!-- Section Headline -->
				<div class="section-headline margin-top-0 margin-bottom-35">
					<h3>Featured Jobs</h3>
				</div>
				
				<div class="listings-container margin-top-35">
				
				<!-- Job Listing -->
				
					<?php
								$datenow = time();
  
  
                    foreach ($result as $i => $val) {

						if ($val["title"] == '') { 
							unlink(__DIR__ . "/cache-data/{$val["uid"]}.json");
						}
						$basedate = substr($val['pubDate'], 0, 10);
						$datepost = date("Y-m-d", $basedate);
						$datevalid = $basedate + (864000*3);
						$datevalid = date("Y-m-d", $datevalid);
						$datestamp = floor((time() - $basedate) / 86400);
						if ($datestamp == 0){
							$datestamp = 'Today';
						}
						if ($datestamp != 0 && $datestamp <= 29){
							$datestamp = $datestamp.' days ago';
						}
						
						if ($datestamp != 0 && $datestamp >= 30){
							$datestamp = '30+ days ago';
						}
						
						if(ENKRIPSI == True){
							$val['uid'] = $val['crypted'];
						}
						
						$location_link = explode(",", $val['location']);
						$location_link = $location_link[0];

						if ($val["title"] != '') { 
						
                        ?>
						<div class="job-listing">
						

					<!-- Job Listing Details -->
					<div class="job-listing-details">
						

						<!-- Details -->
						<div class="job-listing-description">
							<h4 class="job-listing-company"><?=$val['company']?></h4>
							<h3 class="job-listing-title"><a href="<?= SITE_HOST . '/job/' . URLify::slug ($val['title']).'-at-'.URLify::slug ($val['company']). '-'.URLify::slug ($val['location']). '-' . $val['uid']?>"><?= $val['title']?> at <?=$val['company']?></a></h3>
							<p class="job-listing-text"><?= preg_replace('/[[:^print:]]/', '', $val['sumary']); ?></p>
						</div>

					</div>

					<!-- Job Listing Footer -->
					<div class="job-listing-footer">
						<ul>
							<li><i class="icon-material-outline-location-on"></i> <?= $val['location'] ?></li>
							<li><i class="icon-material-outline-business-center"></i> Full Time</li>
							<?php 
								if ($val['salary'] != ''){
									echo '<li><i class="icon-material-outline-account-balance-wallet"></i> '.$val['salary'].'</li>';
								}
							?>
							<li><i class="icon-material-outline-access-time"></i> <?= $datestamp ?></li>
						</ul>
					</div>
					</div>
						

									<?php } }?>
									
									
				


				

			</div>
				<!-- Jobs Container / End -->

			</div>
		</div>
	</div>
</div>
<!-- Featured Jobs / End -->


