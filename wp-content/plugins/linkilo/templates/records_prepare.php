<div class="wrap">
    <h1 class="wp-heading-inline"><?php _e("Summary","linkilo"); ?></h1>
    <hr class="wp-header-end">
    <div id="poststuff">
        <div id="post-body" class="metabox-holder">
            <div id="post-body-content" style="position: relative;">
                <p><?php _e("Prepare data, completed","linkilo"); ?>: <span class=linkilo-loading-status><?php echo $st['status']; ?></span></p>
                <div class="syns_div linkilo_report_need_prepare">
                    <h4 class="linkilo_progress_panel_msg hide"><?php _e('Synchronizing your data..','linkilo'); ?></h4>
                    <div class="linkilo_progress_panel" data-total="<?php echo $st['remained']?>">
                        <div class="progress_count" style='width: <?php echo $st['w']; ?>%'><span class=linkilo-loading-status><?php echo $st['status']; ?></span></div>
                    </div>
                    <div class="linkilo_progress_panel_center" > <?php _e('Loading', 'linkilo'); ?> </div>
                </div>
            </div>
        </div>
    </div>
</div>