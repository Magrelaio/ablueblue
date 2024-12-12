  <?php
$datenow = time();
$basedatejob = $jobDetail['pubDate'];
$datepostjob = date("Y-m-d", $basedatejob);
$datepostxjob = date("Y-m-d", $basedatejob);
$datevalidjobx = $jobDetail['expDate'];

$datevalidjobx = date("Y-m-d", $datevalidjobx);


$extractzip = filter_var($jobDetail['location'], FILTER_SANITIZE_NUMBER_INT);
if(strlen($extractzip) < 5  ) {
    $extractzip = $jobDetail["zip"];
}

$location_link = explode(",", $jobDetail['location']);
$location_link = $location_link[0];

?>
<div class="clearfix"></div>
<!-- Header Container / End -->



<!-- Titlebar
================================================== -->
<div class="single-page-header" data-background-image="<?= SITE_HOST?>/images/single-job.jpg">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div class="single-page-header-inner">
					<div class="left-side">
						<div class="header-details">
							<h3><?=$jobDetail['title']?> Job at <?= $jobDetail['company'] ?>, <?= $jobDetail['location'] ?></h3>
							<h5><?=$jobDetail['crypted'] ?></h5>
							<ul>
								<li><i class="icon-material-outline-business"></i> <?= $jobDetail['company'] ?></li>
								<li><i class="icon-material-outline-location-on"></i> <?= $jobDetail['location'] ?></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>


<!-- Page Content
================================================== -->
<div class="container">
	<div class="row">
		
		<!-- Content -->
		<div class="col-xl-8 col-lg-8 content-right-offset">

			<div class="single-page-section">
				<h3 class="margin-bottom-25">Job Description</h3>
				 <?=$jobDetail['description']?>
				 
				 <h3 class="margin-bottom-25">Job Tags</h3>
				 <?=$jobDetail['tags']?>
			</div>
<script type="application/ld+json">{"@context":"https://schema.org/","@type":"JobPosting","title":"<?=$jobDetail['title'].' at '.$jobDetail['company'].' '.$jobDetail['location']?>","description":" <?=$jobDetail['title']?> job at <?=$jobDetail['company']?>. <?=$jobDetail['location']?>. <?=str_replace('"','',$jobDetail['description'])?>","identifier":{"@type":"PropertyValue","name":"<?=$jobDetail['title'].' at '.$jobDetail['company'].' '.$jobDetail['location']?>","value":"<?=$property?>"},"datePosted":"<?=$datepostjob?>","validThrough":"<?=$datevalidjobx?>","employmentType":["FULL_TIME"],"hiringOrganization":{"@type":"Organization","name":"<?= $jobDetail['company'] ?>"},"jobLocation":{"@type":"Place","address":{"@type":"PostalAddress","addressLocality":"<?=$jobDetail['location']?>","addressRegion":"<?=$jobDetail['location']?>","postalCode":"<?=$extractzip?>","addressCountry":"<?=$jobDetail['country']?>"}}<?php 

if ($jobDetail['salary'] != ''){
	$sallary = str_replace('–',' ',$jobDetail['salary']);
	$sallary = explode(' ', $sallary);
	//$sallary = explode('-', $jobDetail['salary']);
	if (!isset($jobDetail['unit'])){
		$unit = end($sallary);
	}
	
	foreach ($sallary as $sal) {
		if (preg_match('~[0-9]+~', $sal)) {
			$gaji = $sal;
			break;
		}
	}
	
	if (substr_count($gaji, '.') == 1) {
		$gaji = explode('.', $gaji);
		$gaji = $gaji[0];
		
	}
	

	#$gaji = str_replace(",","",$gaji);
	$gaji = filter_var($gaji, FILTER_SANITIZE_NUMBER_INT);
	//$gaji =  filter_var($gaji, FILTER_SANITIZE_NUMBER_FLOAT);

	//print_r($matches);
	echo ',"baseSalary":{"@type":"MonetaryAmount","currency":"'.$jobDetail['currency'].'","value":{"@type":"QuantitativeValue","value":'.$gaji.',"unitText":"'.$unit.'"}}';
}
?>}</script>	
			

			<div class="single-page-section">
				<h3 class="margin-bottom-25">Similar Jobs</h3>

					<div class="listings-container margin-top-35">
				
				<!-- Job Listing -->
				
				 <?php
                        $m=0;
                        foreach ($result as $i=>$val){

					
						$location_link = explode(",", $val['location']);
						$location_link = $location_link[0];
						
						$basedate = $val['pubDate'];
						$datepost = date("Y-m-d", $basedate);
						//$datevalid = time() + (864000*3);
						//$datevalid = date("Y-m-d", $datevalid);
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
						
						if ($val["title"] == '') { 
							unlink(__DIR__ . "/cache-data/{$val["uid"]}.json");
						}
						
						if(ENKRIPSI == True){
							$val['uid'] = $val['crypted'];
						}

                        if($m===5){break;}
							if ($val["title"] != '' ) { 
                            	$m++;

                        ?>
									
					<div class="job-listing">
					<!-- Job Listing Details -->
					<div class="job-listing-details">
						

						<!-- Details -->
						<div class="job-listing-description">
							<h4 class="job-listing-company"><?= $val['company'] ?></h4>
							<h3 class="job-listing-title"><a href="<?= SITE_HOST . '/job/' . URLify::slug ($val['title']).'-at-'.URLify::slug ($val['company']). '-'.URLify::slug ($val['location']). '-' . $val['uid']?>" ><?= $val['title'].' Job at '.$val['company']?></a></h3>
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
									echo '<li><i class="icon-material-outline-account-balance-wallet"></i>  '.$val['salary'].'</li>';
								}
							?>
							
							<li><i class="icon-material-outline-access-time"></i> <?= $datestamp ?></li>
						</ul>
					</div>
					</div>
				<?php } }?>
									
									
					


				

			</div>

				</div>
		</div>
		

		<!-- Sidebar -->
		<div class="col-xl-4 col-lg-4">
			<div class="sidebar-container">

				<a href="#small-dialog" class="apply-now-button popup-with-zoom-anim">Apply Now <i class="icon-material-outline-arrow-right-alt"></i></a>
					
				<!-- Sidebar Widget -->
				<div class="sidebar-widget">
					<div class="job-overview">
						<div class="job-overview-headline">Job Summary</div>
						<div class="job-overview-inner">
							<ul>
								<li>
									<i class="icon-material-outline-location-on"></i>
									<span>Location</span>
									<h5><?=$jobDetail['location'] ?></h5>
								</li>
								<li>
									<i class="icon-material-outline-business-center"></i>
									<span>Job Type</span>
									<h5>Full Time</h5>
								</li>
								<?php 
									if ($jobDetail['salary'] != ''){
									echo '<li>
									<i class="icon-material-outline-local-atm"></i>
									<span>Salary</span>
									<h5>'.$jobDetail['salary'].'</h5>
								</li>';
									}
									?>
								
								<li>
									<i class="icon-material-outline-access-time"></i>
									<span>Date Posted</span>
									<h5><?=$datepostxjob ?></h5>
								</li>
								<li>
									<i class="icon-material-outline-access-time"></i>
									<span>Expiration date</span>
									<h5><?=$datevalidjobx?></h5>
								</li>
							</ul>
						</div>
					</div>
				</div>

				

			</div>
		</div>

	</div>
</div>

