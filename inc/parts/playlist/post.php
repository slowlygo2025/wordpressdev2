<?php 
defined("ABSPATH") || die("!"); 
?>

<div id="singlepisode">
    <div class="headlist">
        <div class="thumb">
            <a href="<?php echo get_permalink($seri); ?>"><?php echo GOV_anime::get_post_thumbnail((int)$seri, "medium", 70, 60); ?></a>
        </div>
        <div class="det">
            <h3><a href="<?php echo get_permalink($seri); ?>"><?php echo get_the_title($seri); ?></a></h3>
            <span><i><?php echo $status; ?></i><?php if ($epnow) {echo ' - <em class="epnow">?</em> / ' . $totalep;}?></span>
        </div>
    </div>
    <div class="episodelist">
        <ul>

            <?php foreach($episodes as $k => $v){ extract($v);?>
                <li data-id="<?php echo $wp_post->ID; ?>">
                    <a href="<?php echo $episode_url;?>" itemprop="url" title="<?php $episode_title;?>">
                        <div class="thumbnel">
                            <?php echo $thumbnail; ?>
                        </div>
                        <div class="playinfo">
                            <h4><?php echo $episode_title;?></h4>
                            <span><?php echo GOV_lang::get('playlist_eps_label'); ?> <?php echo $episode_number;if ($episode_meta_title) {echo ' - ' . $episode_meta_title;} ?> - <?php echo $time;?></span>
                        </div>
                    </a>
                </li>
            <?php } ?>
            
        </ul>
    </div>
</div>