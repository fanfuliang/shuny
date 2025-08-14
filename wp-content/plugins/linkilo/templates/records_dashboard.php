<?php
$codes = Linkilo_Build_Console::getAllErrorCodes();
$codes = (!empty($codes)) ? '&codes=' . implode(',', $codes) : '';


$count_all_urls = get_transient( 'linkilo_dash_all_urls' );
$count_total_links_found = get_transient( 'linkilo_dash_total_links' );
$count_total_internal_links = get_transient( 'linkilo_dash_total_internal_links' );
$count_orphan_pages = get_transient( 'linkilo_dash_orphan_pages' );
$count_page_wo_internal_link = get_transient( 'linkilo_dash_page_wo_in_links' );
$count_page_w_internal_link = get_transient( 'linkilo_dash_page_w_in_links' );
$count_page_wo_external_link = get_transient( 'linkilo_dash_page_wo_ex_links' );
$count_link_cannibalization = get_transient( 'linkilo_dash_link_cannibalization' );

$count_external = get_transient( 'linkilo_dash_chart_external' );
$count_external_nofollow = get_transient( 'linkilo_dash_chart_external_nofollow' );
$count_sponsored = get_transient( 'linkilo_dash_chart_sponsored' );
$count_user_link = get_transient( 'linkilo_dash_chart_user_link' );
?>
<!-- Line301 -->
<!-- Page Container -->
<div class="page-container">
    <!-- Page Content -->
    <div class="page-content">
        <!-- Page Inner -->
        <div class="page-inner no-page-title">
            <div id="main-wrapper">
                <div class="content-header">
                    <h1 class="page-title">
                        <?php 
                        $page_heading = (LINKILO_STATUS_HAS_RUN_SCAN == 1)? "Summary" : "Initial Setup"; 
                        echo $page_heading; 
                        ?>  
                    </h1>
                    <h4 class="float-right mt-3">
                        <?php 
                        echo _e(ucwords('linkilo version')."&nbsp", 'linkilo');
                        $plugin_data = get_plugin_data( LINKILO_PLUGIN_DIR_PATH . 'linkilo.php' );
                        echo $plugin_data['Version'];
                        ?>
                    </h4>
                </div>
                <!-- include function here -->
                <?php include_once 'records_tabs.php'; ?>
                <?php if(LINKILO_STATUS_HAS_RUN_SCAN){?>
                    <div class="row" style="display:flex !important;">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row mb-4" style="display:flex !important;">
                                        <div class="col-lg-12">
                                            <h4 class="mb-4" style="color: #3B82F6;"><?php _e('General Statistics', 'linkilo'); ?></h4>
                                        </div>
                                        <div class="col-lg-3 col-md-6">
                                            <div class="ds-stat" style="background-color: #EBF4FF;padding: 15px;border-radius: 10px;">
                                                <a href="<?php echo admin_url('admin.php?page=linkilo&type=links'); ?>"><span class="ds-stat-name"><?php _e('All URLs','linkilo'); ?></span>
                                                    <h3 class="ds-stat-number" style="color: #3B82F6;"><?php echo $count_all_urls; //echo Linkilo_Build_Console::getPostCount(); ?></h3>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6">
                                            <div class="ds-stat" style="background-color: #c2f5d5;padding: 15px;border-radius: 10px;">
                                                <a href="<?php echo admin_url('admin.php?page=linkilo&type=links'); ?>"> 
                                                    <span class="ds-stat-name"> 
                                                        <?php _e('Total Links Found', 'linkilo'); ?> 
                                                    </span> 
                                                    <h3 class="ds-stat-number" style="color: #22c55e;">
                                                        <?php echo $count_total_links_found; //echo Linkilo_Build_Console::getLinksCount(); ?>
                                                    </h3> 
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6">
                                            <div class="ds-stat" style="background-color: #ffe7bd;padding: 15px;border-radius: 10px;">
                                                <a href="<?php echo admin_url('admin.php?page=linkilo&type=links&orderby=linkilo_links_incoming_internal_count&order=desc'); ?>"> 
                                                    <span class="ds-stat-name"> 
                                                        <?php _e('Total internal links', 'linkilo'); ?> 
                                                    </span>  
                                                    <h3 class="ds-stat-number" style="color: #F59E0B;"> 
                                                        <?php echo $count_total_internal_links; //echo Linkilo_Build_Console::getInternalLinksCount(); ?> 
                                                    </h3> 
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6">
                                            <div class="ds-stat" style="background-color: #fcd3d3;padding: 15px;border-radius: 10px;">
                                                <a href="<?php echo admin_url('admin.php?page=linkilo&type=links&orphaned=1'); ?>"> 
                                                    <span class="ds-stat-name">
                                                        <?php _e('Orphan pages','linkilo'); ?>
                                                    </span>
                                                    <h3 class="ds-stat-number" style="color: #EF4444;">
                                                        <?php echo $count_orphan_pages; //echo Linkilo_Build_Console::getOrphanedPostsCount(); ?> 
                                                    </h3> 
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row" style="display:flex !important;">
                                        <div class="col-lg-3 col-md-6">
                                            <div class="ds-stat" style="background-color: #bed39396;padding: 15px;border-radius: 10px;">
                                                <a href="<?php echo admin_url('admin.php?page=linkilo&type=links&filter_type=1&link_type=incoming-internal&link_min_count=0&link_max_count=0'); ?>"> 
                                                    <span class="ds-stat-name">
                                                        <?php _e('Pages without internal links','linkilo'); ?> 
                                                    </span>
                                                    <h3 class="ds-stat-number" style="color: #60850e;">
                                                        <?php echo $count_page_wo_internal_link; //echo Linkilo_Build_Console::getPageCountInternalLinks("inc_f"); ?> 
                                                    </h3> 
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6">
                                            <div class="ds-stat" style="background-color: #7d71ae3d;padding: 15px;border-radius: 10px;">
                                                <a href="<?php echo admin_url('admin.php?page=linkilo&type=links&filter_type=1&link_type=incoming-internal&link_min_count=1'); ?>"> 
                                                    <span class="ds-stat-name">
                                                        <?php _e('Pages with internal links', 'linkilo'); ?>
                                                    </span>
                                                    <h3 class="ds-stat-number" style="color: #625989;">
                                                        <?php echo $count_page_w_internal_link; //echo Linkilo_Build_Console::getPageCountInternalLinks("inc_t"); ?> 
                                                    </h3> 
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6">
                                            <div class="ds-stat" style="background-color: #a79e7b45;padding: 15px;border-radius: 10px;">
                                                <a href="<?php echo admin_url('admin.php?page=linkilo&type=links&filter_type=1&link_type=outgoing-external&link_min_count=0&link_max_count=0'); ?>"> 
                                                    <span class="ds-stat-name">
                                                        <?php _e('Pages without external links', 'linkilo'); ?>
                                                    </span>
                                                    <h3 class="ds-stat-number" style="color: #7b786b;">
                                                        <?php echo $count_page_wo_external_link; //echo Linkilo_Build_Console::getPageCountInternalLinks("exc_f"); ?> 
                                                    </h3> 
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6">
                                            <div class="ds-stat" style="background-color: #e55ee452;padding: 15px;border-radius: 10px;">
                                                <a href="<?php echo admin_url('admin.php?page=link_cannibalization'); ?>"> 
                                                    <span class="ds-stat-name">
                                                        <?php _e('link cannibalization', 'linkilo'); ?>
                                                    </span>
                                                    <h3 class="ds-stat-number" style="color: #775379;">
                                                        <?php echo $count_link_cannibalization; //echo Linkilo_Build_Console::getLinkCannibalizationCount(); ?> 
                                                    </h3> 
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row" style="display:flex !important;">
                        <div class="col-lg-7">
                            <div class="row" style="display:flex !important;">
                                <div class="col-lg-12">
                                    <h4 style="color: #3B82F6;margin-top: 25px;">
                                        <?php echo _e("Frequently Used", "linkilo");?>
                                        <a href="<?php echo admin_url('admin.php?page=linkilo&type=domains'); ?>"> 
                                            <span style="color: #000;"> 
                                                <?php echo _e("Domains", "linkilo");?> 
                                            </span> 
                                        </a> 
                                    </h4>
                                </div>
                                <div class="domain_container_dashboard">
                                    <?php
                                    $i=0;
                                    $prev = isset($domains[0]->cnt) ? $domains[0]->cnt : 0;
                                    $domain_counter = 0;
                                    $colmd_domain = 4;
                                    if (sizeof($domains) < 2) {
                                        // 1 record
                                        $colmd_domain = 12;
                                    }elseif (sizeof($domains) < 3) {
                                        // 2 records
                                        $colmd_domain = 6;
                                    }elseif (sizeof($domains) < 4) {
                                        $colmd_domain = 6;
                                    }elseif (sizeof($domains) > 4) {
                                        $colmd_domain = 4;
                                    }
                                    shuffle($domains);
                                    ?>
                                    <?php foreach ($domains as $domain) : ?>
                                        <?php if (!empty($domain->host) && !is_null($domain->host) && strlen(trim($domain->host)) > 2): ?>  
                                        <?php if ($prev != $domain->cnt) { $i++; $prev = $domain->cnt; } ?>
                                        <?php if ($domain_counter < 9):?>
                                            <div class="<?php echo "col-".$colmd_domain ?>">
                                                <div class="card dash_card_hover_box_shadow" title="<?php echo $domain->host; ?>">
                                                    <div class="card-body">
                                                        <div class="info-card">
                                                            <div style="display:flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                                                                <h4 class="info-title" style="overflow: hidden; white-space: nowrap; text-overflow: ellipsis; margin-right: 5px; margin-bottom: 0px;
                                                                "><?php echo $domain->host; ?></h4>
                                                                <h5 class="info-stats" style="color: #EF4444;font-size: 16px;margin: 0px;">
                                                                    <?php echo $domain->cnt; ?>
                                                                </h5>
                                                            </div>
                                                            <div class="progress" style="height: 3px;">
                                                                <div class="progress-bar bg-success" role="progressbar"
                                                                style="width: <?php echo (($domain->cnt/$top_domain)*100); ?>%" aria-valuenow="60" aria-valuemin="0"
                                                                aria-valuemax="100"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php $domain_counter++; ?>
                                        <?php endif; ?>
                                    <?php endif ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="row" style="display:flex !important">
                            <div class="col-lg-12">
                                <h4 style="color: #3B82F6;margin-top: 25px;"><?php echo _e("Frequently Used", "linkilo"); ?> 
                                <a href="<?php echo admin_url('admin.php?page=anchor_analysis'); ?>"> 
                                    <span style="color: #000;"> 
                                        <?php echo _e("Anchor Texts", "linkilo"); ?> 
                                    </span> 
                                </a> 
                            </h4>
                        </div>
                        <div class="keyword_container_dashboard">
                            <?php if (sizeof($anchor_keywords_data) > 0) :?>
                                <?php 
                                $total_cnt = sizeof($anchor_keywords_data);
                                $anchor_counter = 0;
                                $colmd_anchor = 4;
                                if (sizeof($anchor_keywords_data) < 2) {
                                    $colmd_anchor = 12;
                                }elseif (sizeof($anchor_keywords_data) < 3) {
                                    $colmd_anchor = 6;
                                }elseif (sizeof($anchor_keywords_data) < 4) {
                                    $colmd_anchor = 4;
                                }elseif (sizeof($anchor_keywords_data) > 4) {
                                    $colmd_anchor = 4;
                                }
                                shuffle($anchor_keywords_data);
                                ?>
                                <?php 
                                foreach ($anchor_keywords_data as $index => $value) : 
                                    if (!is_null($value['anchor']) && 
                                        !empty($value['anchor']) && 
                                        strlen(trim($value['anchor'])) > 2
                                    ):
                                        if ($anchor_counter < 9) {

                                            $bar_width = (($value['count']/$total_cnt)*100);
                                            ?>
                                            <div class="<?php echo "col-".$colmd_anchor; ?>">
                                                <div class="card dash_card_hover_box_shadow" title="<?php echo $value['anchor'];?>">
                                                    <div class="card-body">
                                                        <div class="info-card">
                                                            <div style="display:flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                                                                <h4 class="info-title" style="
                                                                overflow: hidden;
                                                                white-space: nowrap;
                                                                text-overflow: ellipsis;
                                                                margin-right: 5px;
                                                                margin-bottom: 0px;
                                                                "><?php echo $value['anchor'];?></h4>
                                                                <h5 class="info-stats" style="color: #EF4444;font-size: 16px;margin: 0px;">
                                                                    <?php echo $value['count'];?>
                                                                </h5>

                                                            </div>
                                                            <div class="progress" style="height: 3px;">
                                                                <div class="progress-bar bg-success" role="progressbar"
                                                                style="width: <?php echo $bar_width; ?>%" aria-valuenow="60" aria-valuemin="0"
                                                                aria-valuemax="100"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php $anchor_counter++; } endif; ?>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="row">
                                <h4 style="color: #3B82F6;margin-top: 25px;">
                                    <?php _e('Internal vs External', 'linkilo');  ?><span
                                    style="color: #000;">&nbsp;<?php _e('URL', 'linkilo'); ?></span> 
                                </h4>
                                <div class="canvas-container-dashboard">
                                    <canvas class="canvas-dashboard-design" id="linkilo_links_chart"><?php _e('Your browser does not support the canvas element.', 'linkilo'); ?></canvas>
                                    <div class="popular-products">
                                        <div class="popular-product-list">
                                            <ul class="list-unstyled">
                                                <li id="popular-product1">
                                                    <span><?php _e('External', 'linkilo'); ?></span>
                                                    <span class="product-color">
                                                        <?php echo $count_external; //Linkilo_Build_Console::getLinksCountDashboardExternal(); ?> 
                                                    </span>
                                                    <input type="hidden" name="total_links_count" value="<?php echo $count_external; //Linkilo_Build_Console::getLinksCountDashboardExternal(); ?>">
                                                </li>
                                                <li id="popular-product2">
                                                    <span><?php _e('Internal', 'linkilo'); ?></span>
                                                    <span class="product-color">
                                                        <?php echo $count_total_internal_links; //Linkilo_Build_Console::getInternalLinksCount();
                                                        ?>
                                                    </span>
                                                    <input type="hidden" name="internal_links_count" value="<?php echo $count_total_internal_links; //Linkilo_Build_Console::getInternalLinksCount();?>">
                                                </li>
                                                <li id="popular-product3">
                                                    <span><?php _e('External Links: NoFollow', 'linkilo'); ?></span>
                                                    <span class="product-color">
                                                        <?php echo $count_external_nofollow; //Linkilo_Build_Console::getLinksCountDashboardNofollow();
                                                        ?>
                                                    </span>
                                                    <input type="hidden" name="external_links_count_nofollow" value="<?php echo $count_external_nofollow; //Linkilo_Build_Console::getLinksCountDashboardNofollow(); ?>">
                                                </li>
                                                <li id="popular-product4">
                                                    <span>
                                                        <?php _e('Sponsored', 'linkilo'); ?>
                                                    </span>
                                                    <span class="product-color" style="background-color:red; color: #fff;">
                                                        <?php echo $count_sponsored; //Linkilo_Build_Console::getLinksCountDashboardUserContent("spn");
                                                        ?>
                                                    </span>
                                                    <input type="hidden" name="sponsored_links_count" value="<?php echo $count_sponsored; // Linkilo_Build_Console::getLinksCountDashboardUserContent("spn"); ?>">
                                                </li>
                                                <li id="popular-product5">
                                                    <span><?php _e('User Generated content links', 'linkilo'); ?></span>
                                                    <span class="product-color" style="background-color:blue; color: #fff;">
                                                        <?php echo $count_user_link; //Linkilo_Build_Console::getLinksCountDashboardUserContent("ugc");
                                                        ?>
                                                    </span>
                                                    <input type="hidden" name="user_created_links_count" value="<?php echo $count_user_link; //Linkilo_Build_Console::getLinksCountDashboardUserContent("ugc"); ?>">
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- Main Wrapper -->
        <?php } else { ?>
            <div class="run-first-scan-wrapper">
                <div class="run-first-scan-container">
                    <div>
                        <p style="font-weight: 600; font-size: 20px !important;">
                            <?php _e('Welcome to Linkilo!', 'linkilo');?>
                        </p>
                        <p style="font-weight: 600; font-size: 20px !important;">
                            <?php
                            _e('We’ll need to complete the first time setup, so we can get up and running.', 'linkilo');
                            ?>
                        </p>
                        <p style="font-weight: 600; font-size: 17px !important;">
                            <?php
                            _e('Please click on run scan.', 'linkilo');
                            ?>
                        </p>
                        <p style="font-weight: 600; font-size: 20px !important;">
                            <?php _e('Why? Because...', 'linkilo');?>
                        </p>
                        <p style="font-weight: 600; font-size: 17px !important;">
                            <?php
                            _e('Linkilo needs to crawl and scan to identify internal link opportunities, link metrics and other advanced functionality like checking for any error, and other features we’ve provided for you..', 'linkilo');
                            ?>
                        </p>
                        <p style="font-weight: 600; font-size: 20px !important;">
                            <?php _e('If you already ran a scan…', 'linkilo');?>
                        </p>
                        <p style="font-weight: 600; font-size: 20px !important;">
                            <?php _e('Please wait for the scan to be completed or if you exit out, please run a new scan. We only need to make sure the database is updated and no settings will be affected.', 'linkilo');?>
                        </p>
                        <form action='' method="post" id="linkilo_report_reset_data_form" style="float:none;margin-top:50px;">
                            <input type="hidden" name="reset_data_nonce" value="<?php echo wp_create_nonce($user->ID . 'linkilo_refresh_record_data'); ?>">
                            <?php if (!empty($_GET['type'])) : ?>
                                <a href="javascript:void(0)" class="button-primary csv_button" data-type="<?php echo $_GET['type']; ?>" id="linkilo_cvs_export_button"><?php _e('Export CSV', 'linkilo'); ?></a>
                            <?php endif; ?>
                            <button 
                            type="submit" 
                            class="btn btn-outline-success"
                            style="border: 2px solid #63CD68;color: #63CD68;font-size: 16px;font-weight: 600; padding: 10px 15px; border-radius: 6px;"
                            > <?php _e('Run Scan');?> 
                        </button>
                    </form>
                </div>
            </div>
        </div>
    <?php } ?>
</div><!-- /Page Inner -->
</div><!-- /Page Content -->
</div>
    <!-- /Page Container -->