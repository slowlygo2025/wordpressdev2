<?php
defined("ABSPATH") || die("!");
?>
<div class="bixbox">
    <div class="releases">
        <h3><?php echo GOV_lang::get('series_download_sc', ["post_title" => get_the_title($anime_id)]); ?></h3>
    </div>
    <div class="mctnx">
        <?php foreach ($dlgroup as $dlg) {
        if (!isset($dlg['ab_eptitle'])) {
            $dlg['ab_eptitle'] = "";
        }

        if (!isset($dlg['ab_resolution'])) {
            $dlg['ab_resolution'] = [];
        }

        ?>
        <div class="soraddlx soradlg">
            <div class="sorattlx"><h3><?php echo $dlg['ab_eptitle']; ?></h3></div>
            <?php
            $linkgroup = $dlg['ab_resolution'];
            foreach ($linkgroup as $lig) {
                if (!isset($lig['ab_downloadlink'])) {
                    continue;
                }
                ?>
                <div class="soraurlx">
                    <strong><?php echo $lig['ab_pixel']; ?></strong>
                    <?php
                    $alinkgroup = $lig['ab_downloadlink'];
                    foreach ($alinkgroup as $aig) {
                        if (!isset($aig['ab_linkurl']) || !$aig['ab_linkurl']) {
                            continue;
                        }

                        if (!isset($aig['ab_hostingname'])) {
                            $aig['ab_hostingname'] = themesia_get_host_name($aig['ab_linkurl']);
                        }

                    ?>
                        <a href="<?php echo theme_sora_client_url($aig['ab_linkurl']); ?>" target="_blank"<?php if(get_option("reldisable")){ echo ' rel="nofollow noopener noreferrer"'; } ?>><?php echo $aig['ab_hostingname']; ?></a>
                    <?php }?>
                </div>
            <?php }?>
        </div>
        
        <?php }?>
    </div>
</div>