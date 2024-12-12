<?php
	if (count($popular_arr['searches']) != 0) {
?>
<div class="sidebar-normal">
                            <div>
                                <h6 class="medium-heading mb-15">Popular Search</h6>
                                <ul class="form-group">
								<?php
									foreach ($popular_arr['searches'] as $popular){
								?>
								<li><a href="<?=SITE_HOST?>/job-category/<?=$popular['slug']?>"><span class="text-small"><?=$popular['text']?></span></a></li>
                                    
							<?php } ?>
	
                                </ul>
                            </div>
                        </div>
<?php } ?>			




						
