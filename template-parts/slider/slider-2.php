<?php 
$sldr = get_option('sliderx');
if($sldr){ ?>
<div id="slidertwo" class="swiper-container">
                  <div class="swiper-pagination"></div>
                  <div class="paging">
                     <div class="swiper-button-prev prev"><i class="fas fa-chevron-left"></i></div>
                     <div class="swiper-button-next next"><i class="fas fa-chevron-right"></i></div>
                  </div>		
                  <div class="swiper-wrapper">
					<?php
					$featured = new WP_Query( 
						array( 
							'post_type' => 'anime',
							'showposts' => $sldr,
							'meta_key' => 'ero_slider',
							'meta_value' => 1,
							'orderby' =>  'rand',
							'no_found_rows' => 'true',
							'ignore_sticky_posts' => 1
						) ); if ($featured->have_posts()) : while ( $featured->have_posts() ) : $featured->the_post();
					?>	
                     <div class="swiper-slide item">
						 <?php $images = rwmb_meta( 'ero_cover',array( 'size' => 'full' ) ); 
							if ( !empty( $images ) ) {
							foreach ( $images as $image ) { ?>
								<div class="backdrop" style="background-image: url('<?php echo esc_url( $image['url'] ); ?>');"></div>
							<?php }
						} ?>
                        <div class="info">
                           <a class="watch" href="<?php the_permalink(); ?>"><?php echo GOV_lang::get('slider_two_watch_now');?></a> 
                           <h2><a href="<?php the_permalink(); ?>" data-jtitle="<?php the_title(); ?>"><?php the_title(); ?></a></h2>
                           <p><?php the_excerpt(); ?></p>
                        </div>
                     </div>
					<?php endwhile; endif; ?>
                  </div>
               </div>
<?php } ?>