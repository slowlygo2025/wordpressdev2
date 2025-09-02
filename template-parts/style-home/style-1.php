<?php 
$ep = get_post_meta(get_the_ID(),'ero_latest',true);
$epid = get_post_meta(get_the_ID(),'ero_latestid',true);
if(!is_home()){$epid = get_the_ID();}
$status = get_post_meta(get_the_ID(),'ero_status',true);
$type = get_post_meta(get_the_ID(),'ero_type',true);
$sub = get_post_meta($epid,'ero_subepisode',true);
if($sub=='' || $sub=='None'){
	$sub = get_post_meta(get_the_ID(),'ero_sub',true);
	$subln = rwmb_the_value('ero_sub','',get_the_ID(),false);
} else {
	$subln = rwmb_the_value('ero_subepisode','',$epid,false);
	if($subln==''){ $sub = 'Sub'; $subln = 'Sub'; }
}
$hot = get_post_meta(get_the_ID(),'ero_hot',true);
?>
<article class="bs" itemscope="itemscope" itemtype="http://schema.org/CreativeWork">
	<div class="bsx">
		<a href="<?php echo get_permalink($epid); ?>" itemprop="url" title="<?php echo get_the_title($epid); ?>" class="tip" rel="<?php the_ID(); ?>">
		<div class="limit">
			<?php if($status=='Completed'){ if(get_option('removecompleted')==='1') { ?><div class="status <?php echo $status; ?>"><?php echo GOV_lang::get('advanced_search_series_status_completed_label');?></div><?php } } ?>
			<?php if($status!=='Completed' || get_option('removecompleted')!=='1') { if($hot=='Yes') { ?><div class="hotbadge"><i class="fas fa-fire-alt"></i></div><?php } } ?>
			<div class="typez <?php echo $type; ?>"><?php rwmb_the_value('ero_type'); ?></div>
			<div class="ply"><i class="far fa-play-circle"></i></div>
			<div class="bt">
				<?php if($type=='Movie'){ ?><span class="epx"><?php rwmb_the_value('ero_type'); ?></span><?php } else if($ep || $ep=='0') { ?><span class="epx"><?php echo GOV_lang::get('search_ep_label').' '.$ep; ?></span><?php } ?>
				<?php if(get_option('removesub')=='1'){ ?><span class="sb<?php echo ' '.$sub; ?>"><?php echo $subln; ?></span><?php } ?>
			</div>
			<?php echo GOV_anime::get_post_thumbnail(get_the_ID(), "medium_large", 350, 247, [
				'itemprop' => 'image',
				'title' => get_the_title($epid),
				'alt' => get_the_title($epid)
			]); ?>
		</div>
			<div class="tt">
				<?php the_title(); ?>
				<h2 itemprop="headline"><?php echo get_the_title($epid); ?></h2>
			</div>
		</a>
	</div>
</article>