<div class="wrap linkilo-loading-screen">
    <h1 class="wp-heading-inline"><?php _e('Summary','linkilo'); ?></h1>
    <hr class="wp-header-end">
    <div id="poststuff">
        <div id="post-body" class="metabox-holder">
            <div id="post-body-content" style="position: relative;">
                <div>
                    <h3>
                        <?php //_e('Processing Site Links...', 'linkilo'); ?>
                        <?php _e('Retrieving your links...', 'linkilo'); ?>    
                    </h3>
                    <span class="linkilo-loading-status-message">
                        <?php //_e('Please don\'t close this tab otherwise the process will stop and have to be continued later.', 'linkilo'); ?>
                        <?php _e('Please let this process run and do not close this tab until it is completed. <br> Otherwise you will need to perform the scan again.', 'linkilo'); ?>
                    </span>
                </div>
                <div class="syns_div linkilo_report_need_prepare">
                    <h4 class="linkilo_progress_panel_msg hide"><?php _e('Synchronizing your data..','linkilo'); ?></h4>
                    <div class="linkilo_progress_panel">
                        <div class="progress_count" style="width: 0%"><span class="linkilo-loading-status"></span></div>
                    </div>
                    <div class="linkilo_progress_panel_center" > Loading </div>
                </div>
            </div>
        </div>
    </div>
</div>
