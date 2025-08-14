<div class="tbl_post_edit_inbound">
    <table class="wp-list-table widefat fixed striped posts tbl_keywords_x js-table linkilo-outgoing-links best_keywords incoming" id="tbl_keywords">
        <?php   $options = get_user_meta(get_current_user_id(), 'report_options', true); 
        $show_date = (!empty($options['show_date']) && $options['show_date'] == 'on') ? true : false;
        $taxonomies = get_taxonomies(array('public' => true, 'show_ui' => true), 'names', 'or');
        $taxonomies = (!empty($taxonomies)) ? array_keys($taxonomies): array();
        ?>
        <thead>
            <tr>
                <th>
                    <b>
                        <?php _e(ucwords('our suggestions'), 'linkilo');?> 
                    </b>
                </th>
                <th> 
                    <b> 
                        <?php _e(ucwords('links where it will be created'), 'linkilo');?> 
                    </b> 
                </th>
                <?php 
                if($show_date){
                    echo '<th class="date-published-col"><b>' . __('Date Published', 'linkilo') . '</b></th>';
                } 
                ?>
            </tr>
        </thead>
        <tbody id="the-list" class="linkilo-incoming-suggestions-table">
            <?php if (!empty($groups)) : ?>
                <?php foreach ($groups as $post_id => $group) : $phrase = $group[0]; ?>
                    <tr class="linkilo-incoming-sentence" data-linkilo-sentence-id="<?php echo esc_attr($post_id); ?>" data-linkilo-post-published-date="<?php echo strtotime(get_the_date('F j, Y', $post_id)); ?>">
                        <td class="sentences" data-colname="<?php _e('Phrase', 'linkilo'); ?>" style="display: flex;align-items: center;">
                            <div>
                                <input type="checkbox" name="link_keywords[]" class="chk-keywords" linkilo-link-new="">
                            </div>
                            <?php if (count($group) > 1) : ?>
                                <div class="linkilo-collapsible-wrapper">
                                    <div class="linkilo-collapsible linkilo-collapsible-static linkilo-links-count">
                                        <div class="sentence top-level-sentence" data-id="<?php echo esc_attr($post_id); ?>" data-type="<?php echo esc_attr($phrase->suggestions[0]->post->type); ?>">
                                            <div class="linkilo_edit_sentence_form">
                                                <textarea class="linkilo_content"><?php echo $phrase->suggestions[0]->sentence_src_with_anchor; ?></textarea>
                                                <span class="button-primary">Save</span>
                                                <span class="button-secondary">Cancel</span>
                                            </div>
                                            <span class="linkilo_sentence_with_anchor" title="<?php _e('Double clicking a word will select it.', 'linkilo'); ?>"><?php echo $phrase->suggestions[0]->sentence_with_anchor; ?></span>
                                            <span class="linkilo_edit_sentence link-form-button">| <a href="javascript:void(0)">Edit <span class="dashicons dashicons-edit"></span></a></span>
                                            <?php echo !empty(Linkilo_Build_UrlRecommendation::$undeletable)?' ('.esc_attr($phrase->suggestions[0]->anchor_score).')':''; ?>
                                            <input type="hidden" name="sentence" value="<?php echo base64_encode($phrase->sentence_src); ?>">
                                            <input type="hidden" name="custom_sentence" value="">
                                        </div>
                                    </div>
                                    <div class="linkilo-content" style="display: none;">
                                        <ul>
                                            <?php foreach ($group as $key_phrase => $phrase) : ?>
                                                <li>
                                                    <div class="linkilo-incoming-sentence-data-container" data-container-id="<?php echo $key_phrase; ?>">
                                                        <input type="radio" <?php echo !$key_phrase?'checked':''; ?> data-id="<?php echo $key_phrase; ?>">
                                                        <div class="data">
                                                            <div class="linkilo_edit_sentence_form">
                                                                <textarea class="linkilo_content"><?php echo $phrase->suggestions[0]->sentence_src_with_anchor; ?></textarea>
                                                                <span class="button-primary">Save</span>
                                                                <span class="button-secondary">Cancel</span>
                                                            </div>
                                                            <span class="linkilo_sentence_with_anchor" title="<?php _e('Double clicking a word will select it.', 'linkilo'); ?>"><?php echo $phrase->suggestions[0]->sentence_with_anchor; ?></span>
                                                            <?php echo !empty(Linkilo_Build_UrlRecommendation::$undeletable)?' ('.esc_attr($phrase->suggestions[0]->anchor_score).')':''; ?>
                                                            <input type="hidden" name="sentence" value="<?php echo  base64_encode($phrase->sentence_src); ?>">
                                                            <input type="hidden" name="custom_sentence" value="">
                                                        </div>
                                                    </div>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </div>

                                <?php if (Linkilo_Build_AdminSettings::fullHTMLSuggestions()) : ?>
                                    <?php foreach ($group as $key_phrase => $phrase) : ?>
                                        <div class="raw_html" <?php echo $key_phrase > 0 ? 'style="display:none"' : ''; ?> data-id="<?php echo $key_phrase; ?>"><?php echo htmlspecialchars($phrase->suggestions[0]->sentence_src_with_anchor); ?></div>
                                    <?php endforeach; ?>
                                    <div class="raw_html custom-text" style="display:none" data-id="custom-text"></div>
                                <?php endif; ?>
                            <?php else : ?>
                                <div class="sentence top-level-sentence" data-id="<?php echo esc_attr($post_id); ?>" data-type="<?php echo esc_attr($phrase->suggestions[0]->post->type); ?>">
                                    <div class="linkilo_edit_sentence_form">
                                        <textarea class="linkilo_content"><?php echo $phrase->suggestions[0]->sentence_src_with_anchor; ?></textarea>
                                        <span class="button-primary">Save</span>
                                        <span class="button-secondary">Cancel</span>
                                    </div>
                                    <span class="linkilo_sentence_with_anchor" title="<?php _e('Double clicking a word will select it.', 'linkilo'); ?>"><?php echo $phrase->suggestions[0]->sentence_with_anchor; ?></span>
                                    <span class="linkilo_edit_sentence link-form-button">| <a href="javascript:void(0)">Edit <span class="dashicons dashicons-edit"></span></a></span>
                                    <?php echo !empty(Linkilo_Build_UrlRecommendation::$undeletable)?' ('.esc_attr($phrase->suggestions[0]->anchor_score).')':''; ?>
                                    <input type="hidden" name="sentence" value="<?php echo base64_encode($phrase->sentence_src); ?>">
                                    <input type="hidden" name="custom_sentence" value="">

                                    <?php if (Linkilo_Build_AdminSettings::fullHTMLSuggestions()) : ?>
                                        <div class="raw_html"><?php echo htmlspecialchars($phrase->suggestions[0]->sentence_src_with_anchor); ?></div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td data-colname="<?php _e('Post', 'linkilo'); ?>">
                            <div style="opacity:<?php echo $phrase->suggestions[0]->opacity; ?>" class="suggestion" data-id="<?php echo esc_attr($phrase->suggestions[0]->post->id); ?>" data-type="<?php echo esc_attr($phrase->suggestions[0]->post->type); ?>">
                                <?php
                                $categories = get_terms(array(
                                    'taxonomy' => $taxonomies,
                                    'hide_empty' => false,
                                    'object_ids' => $phrase->suggestions[0]->post->id,
                                ));

                                if(!is_wp_error($categories) && !empty($categories)){
                                    $mapped = array_map(function($obj){ if(isset($obj->name)){return $obj->name;} }, $categories);
                                    $categories = implode(', ', $mapped);
                                    $found = count($mapped);
                                }else{
                                    $categories = false;
                                }
                                ?>    
                                <?php echo '<b>' . __('Title: ', 'linkilo') . '</b>' . esc_attr($phrase->suggestions[0]->post->getTitle()) . '<br>'; ?>
                                <?php echo '<b>' . __('Type: ', 'linkilo') . '</b>' . $phrase->suggestions[0]->post->getType() . '<br>'; ?>
                                <?php echo (!empty($categories)) ? '<b>' . _n(__('Category: ', 'linkilo'), __('Categories: ', 'linkilo'), $found) . '</b>' . $categories : ''; ?>
                                <?php echo !empty(Linkilo_Build_UrlRecommendation::$undeletable)?' ('.esc_attr($phrase->suggestions[0]->post_score).')':''; ?>
                                <br>

                                <?php echo '<b style="vertical-align: top;">' . __('Item Link:', 'linkilo') . '</b>'?>
                                <a class="post-slug incoming-slug" target="_blank" href="<?php echo $phrase->suggestions[0]->post->getLinks()->view; ?>">
                                    <?php 
                                    $decode_url = $phrase->suggestions[0]->post->getLinks()->view; 
                                    echo urldecode($decode_url); 
                                    ?>
                                </a>

                                <span class="linkilo_add_feed_url_to_ignore link-form-button"><a style="margin-left: 5px 0px;" href="javascript:void(0)"><?php echo _e(ucwords('add your own'), 'linkilo'); ?></a></span>
                            </div>
                        </td>
                        <?php if($show_date){ ?>
                            <td data-colname="<?php _e('Date Published', 'linkilo'); ?>">
                                <?php echo ($phrase->suggestions[0]->post->type=='post'?get_the_date('', $phrase->suggestions[0]->post->id):'not set'); ?>
                            </td>
                        <?php } ?>
                    </tr>
                <?php endforeach; ?>
                <?php if (get_option('linkilo_2_show_inbound_metabox_in_post_edit') == 1 && get_option('linkilo_2_load_more_inbound_suggestions') == 1 ) : ?>
                    <tr>
                        <td colspan="3" style="text-align: center;">
                            <button class="button-primary cst-btn-clr incoming-load-more" style="text-transform: uppercase;" name="linkilo-incoming-load-more" data-loader="2" data-loop="20">
                                <?php _e("Load More", "linkilo"); ?>
                                <span class="dashicons dashicons-arrow-down-alt2" style="margin-top: 2px;font-size: 23px;"></span>
                            </button>
                        </td>
                    </tr>
                <?php endif; ?>
                <tr class="linkilo-no-posts-in-range" style="display:none">
                    <td>No suggestions found</td>
                </tr>
                <script>
                    /** Sticky Header **/
                    function createSticky() {
                        // Makes the thead sticky to the top of the screen when scrolled down far enough
                        if(jQuery('.wp-list-table').length){
                            var theadTop = jQuery('.wp-list-table').offset().top;
                            var adminBarHeight = parseInt(document.getElementById('wpadminbar').offsetHeight);
                            var scrollLine = (theadTop - adminBarHeight);
                            var sticky = false;

                            // duplicate the footer and insert in the table head
                            jQuery('.wp-list-table thead tr').clone().addClass('linkilo-sticky-header').css({'display': 'none', 'top': adminBarHeight + 'px', 'margin': '0 33px 0 0'}).prepend(jQuery('#incoming-suggestions-dest-post-title').clone()).appendTo('.wp-list-table thead');

                            // resizes the header elements
                            function sizeHeaderElements(){
                                // adjust for any change in the admin bar
                                adminBarHeight = parseInt(document.getElementById('wpadminbar').offsetHeight);
                                jQuery('.linkilo-sticky-header').css({'top': adminBarHeight + 'px'});

                                // adjust the size of the header columns
                                var elements = jQuery('.linkilo-sticky-header').find('th');
                                jQuery('.wp-list-table thead tr').not('.linkilo-sticky-header').find('th').each(function(index, element){
                                    var width = getComputedStyle(element).width;

                                    jQuery(elements[index]).css({'width': width});
                                });
                            }
                            sizeHeaderElements();

                            function resetScrollLinePositions(){
                                theadTop = jQuery('.wp-list-table').offset().top;
                                adminBarHeight = parseInt(document.getElementById('wpadminbar').offsetHeight);
                                scrollLine = (theadTop - adminBarHeight);
                            }

                            jQuery(window).on('scroll', function(e){
                                var scroll = parseInt(document.documentElement.scrollTop);

                                // if we've passed the scroll line and the head is not sticky
                                if(scroll > scrollLine && !sticky){
                                    // sticky the header
                                    jQuery('.linkilo-sticky-header').css({'display': 'table-row'});
                                    sticky = true;
                                }else if(scroll < scrollLine && sticky){
                                    // if we're above the scroll line and the header is sticky, unsticky it
                                    jQuery('.linkilo-sticky-header').css({'display': 'none'});
                                    sticky = false;
                                }
                            });

                            var wait;
                            jQuery(window).on('resize', function(){
                                clearTimeout(wait);
                                setTimeout(function(){ 
                                    sizeHeaderElements(); 
                                    resetScrollLinePositions();
                                }, 150);
                            });

                            setTimeout(function(){ 
                                resetScrollLinePositions();
                            }, 1500);
                        }
                    }
                    createSticky();
                    /** /Sticky Header **/
                </script>
            <?php else : ?>
                <tr class="no-suggestions-inbound">
                    <td  style="text-align: center;">No suggestions found</td>
                </tr>
                <tr>
                    <td colspan="3" style="text-align: center;">
                        <button class="button-primary cst-btn-clr incoming-load-more" style="text-transform: uppercase;" name="linkilo-incoming-load-more" data-loader="2" data-loop="20" data-empty="1" data-class="no-suggestions-inbound" data-btn="process-inound-suggestion">
                            <?php _e("Try loading some!", "linkilo"); ?>
                            <span class="dashicons dashicons-arrow-down-alt2" style="margin-top: 2px;font-size: 23px;"></span>
                        </button>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <script>
        var incoming_internal_link = '<?php echo $post->getLinks()->view;?>';
    </script>
</div>
<div style="display:none;" id="process-inound-suggestion">
    <button id="incoming_suggestions_button_2" class="sync_linking_keywords_list button-primary cst-btn-clr" data-id="<?php echo esc_attr($post->id); ?>" data-type="<?php echo esc_attr($post->type); ?>" data-page="incoming"> 
        <?php _e('Save Changes', 'linkilo'); ?> 
    </button>
</div>