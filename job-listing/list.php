			<section class="bg-light">
				<div class="container">
				<div class="row justify-content-center">
						<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
							<div class="sec_title position-relative text-center mb-5">
								<h6 class="text-muted mb-0">Job List</h6>
								<h2 class="ft-bold"><?= $titleHead ?></h2>
							</div>
						</div>
					</div>
					<div class="row">
					
						<?php
							include_once 'left-sidebar.php';
						?>
						
						
						<!-- Item Wrap Start -->
						<div class="col-lg-8 col-md-12 col-sm-12">
							
		
						
							<!-- All jobs -->
							<div class="row">
								<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
									
									<!-- Single job -->
									<?php
                    foreach ($result as $i => $val) {
                        ?>
									<div class="job_grid d-block border rounded px-3 pt-3 pb-2">
										<div class="jb-list01">
											<div class="jb-list-01-title"><h5 class="ft-medium mb-1"><a href="<?= SITE_HOST . '/job/' . $service->slugify($val['title']).'-at-'.$service->slugify($val['company']). '-' . $val['jk'].'jktk'.$val['tk'] ?>">   <?= $val['title'] ?></a></h5></div>
											<div class="jb-list-01-info d-block mb-3">
												<span class="text-muted mr-2"><i class="lni lni-apartment mr-1"></i><?= $val['company'] ?></span>
												<span class="text-muted mr-2"><i class="lni lni-map-marker mr-1"></i><?= $val['location'] ?></span>
										
												<?php 
											if ($val['salary'] != ''){
												echo '<span class="text-muted mr-2"><i class="lni lni-money-protection mr-1"></i>'.$val['salary'].'</span>';
											}
										?>
												<span class="text-muted mr-2"><i class="lni lni-calendar mr-1"></i><?= $val['post_time'] ?></span>
										
											</div>
											<div class="jb-list-01-title">
												<p><?= preg_replace('/[[:^print:]]/', '', $val['sumary']); ?></p>
												<button class="btn rounded theme-bg theme-cl fs-sm ft-medium"><a href="<?= SITE_HOST . '/job/' . $service->slugify($val['title']).'-at-'.$service->slugify($val['company']). '-' . $val['jk'].'jktk'.$val['tk'] ?>">View Details</a></span>
	
											</div>
										</div>
									</div>
									<?php } ?>
									
								
					
								</div>
							</div>
							

							
						</div>
						
					</div>
										<div class="row">
								<div class="col-lg-12 col-md-12 col-sm-12">
									<ul class="pagination">
		

										
										<?php
                                for ($i = 1; $i < 11; $i++) {
                                    if (isset($_GET['page'])) {
                                        if ($i == $_GET['page']) {
                                            echo '<li class="page-item active"><a class="page-link" href="#.">' . $i . '</a></li>';
                                        } else {
                                            echo '<li class="page-item"><a class="page-link" href="' . SITE_HOST . '/list/' . $id . '/?page=' . $i . '">' . $i . '</a></li>';
                                        }
                                    } else {
                                        if ($i == 1) {
                                            echo '<li class="page-item active"><a href="#.">' . $i . '</a></li>';
                                        } else {
                                            echo '<li class="page-item"><a class="page-link" href="' . SITE_HOST . '/list/' . $id . '/?page=' . $i . '">' . $i . '</a></li>';
                                        }
                                    }
                                }
                                ?>
								
									</ul>
								</div>
							</div>
				</div>
			</section>