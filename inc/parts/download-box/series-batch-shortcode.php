<?php
defined("ABSPATH") || die("!");
?>
<div class="bixbox">
    <div class="releases">
        <h3><?php echo GOV_lang::get('series_download_sc', ["post_title" => get_the_title($anime_id)]); ?></h3>
    </div>
    <div class="mctnx">
        <?php echo theme_sora_client(do_shortcode($downloadx)); ?>
    </div>
</div>
