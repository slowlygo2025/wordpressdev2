<?php defined("ABSPATH") || die("!"); ?>
<div class='ongoingseries'><ul>
<?php 
while ($ongoing_items->have_posts()): 
    $ongoing_items->the_post();
    $ep = get_post_meta(get_the_ID(), 'ero_latest', true);
    $epid = get_post_meta(get_the_ID(), 'ero_latestid', true);?>
<li>
    <a href="<?php echo get_permalink($epid); ?>" title="<?php echo get_the_title($epid); ?>">
        <span class="l"><i class="fas fa-angle-right" aria-hidden="true"></i> <?php the_title();?></span>
        <?php if ($ep) {?><span class="r"><?php echo GOV_lang::get('widget_episode_label'); ?> <?php echo $ep; ?></span><?php }?>
    </a>
</li>
<?php endwhile; ?>
</ul></div>