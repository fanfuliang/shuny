<?php $link_external = get_option('linkilo_link_external_sites', false); ?>
<?php if (sizeof($phrase_groups) > 0): ?>
    <?php foreach($phrase_groups as $phrase_group_type => $phrases) : ?>
        <?php if(empty($link_external) && 'external_site' === $phrase_group_type):continue;endif;?>
        <?php if (!empty($phrases)) : ?>
            <?php foreach ($phrases as $key_phrase => $phrase) : ?>
                <tr data-linkilo-sentence-id="<?php echo esc_attr($key_phrase); ?>">
                    <td class="sentences">
                        <?php $suggest_init = 0; ?>
                        <?php foreach ($phrase->suggestions as $suggestion) : ?>
                            <?php 
                            $suggestion_div_display = "style=\"display:block\"";
                            if ($suggest_init > 0) {
                                $suggestion_div_display = "style=\"display:none\"";
                            } 
                            ?>
                            <div class="sentence top-level-sentence" data-id="<?php echo esc_attr($suggestion->post->id); ?>" data-type="<?php echo esc_attr($suggestion->post->type); ?>" <?php echo $suggestion_div_display; ?>>
                                <div class="linkilo_edit_sentence_form">
                                    <textarea class="linkilo_content"><?php echo $suggestion->sentence_src_with_anchor; ?></textarea>
                                    <span class="button-primary"><?php _e('Save','linkilo'); ?></span>
                                    <span class="button-secondary"><?php _e('Cancel','linkilo'); ?></span>
                                </div>
                                <input type="checkbox" name="link_keywords[]" class="chk-keywords" linkilo-link-new="">
                                <span class="linkilo_sentence_with_anchor" title="<?php _e('Double clicking a word will select it.', 'linkilo'); ?>"><?php echo $suggestion->sentence_with_anchor; ?></span>
                                <span class="linkilo_edit_sentence link-form-button">| <a href="javascript:void(0)" class="cst-btn-clr"><?php _e('Edit','linkilo'); ?> <span class="dashicons dashicons-edit"></span> </a></span>
                                <?php echo !empty(Linkilo_Build_UrlRecommendation::$undeletable)?' ('.esc_attr($suggestion->anchor_score).')':''; ?>
                                <input type="hidden" name="sentence" value="<?php echo base64_encode($phrase->sentence_src); ?>">
                                <input type="hidden" name="custom_sentence" value="">

                                <?php if (Linkilo_Build_AdminSettings::fullHTMLSuggestions()) : ?>
                                    <div class="raw_html"> 
                                        <?php echo htmlspecialchars($suggestion->sentence_src_with_anchor); ?> 
                                    </div>
                                <?php endif; ?>
                            </div>
                            <?php $suggest_init++; ?>
                        <?php endforeach; ?>

                    </td>
                    <td>
                        <?php if (count($phrase->suggestions) > 1) : ?>
                            <?php 
                            $index = key($phrase->suggestions);
                            $a_post = $phrase->suggestions[$index]->post;
                            ?>
                            <div class="linkilo-collapsible-wrapper">
                                <div class="linkilo-collapsible linkilo-collapsible-static linkilo-links-count">
                                    <div style="opacity:<?php echo $phrase->suggestions[$index]->opacity; ?>" data-id="<?php echo esc_attr($a_post->id); ?>" data-type="<?php echo esc_attr($a_post->type); ?>" data-post-origin="<?php echo (!isset($a_post->site_url)) ? 'internal': 'external'; ?>" data-site-url="<?php echo (isset($a_post->site_url)) ? esc_url($a_post->site_url): ''; ?>">
                                        <?php echo esc_attr($a_post->getTitle()); ?>
                                        <?php echo !empty(Linkilo_Build_UrlRecommendation::$undeletable)?' ('.esc_attr($phrase->suggestions[$index]->post_score).')':'';?>
                                        <br>
                                        <a class="post-slug cst-href-clr" target="_blank" href="<?php echo $a_post->getLinks()->view; ?>"> 
                                            <?php echo urldecode($a_post->getSlug()); ?> 
                                        </a>
                                        <span class="add_custom_link_button link-form-button"> | <a href="javascript:void(0)" class="cst-btn-clr" ><?php _e('Add Your Own','linkilo'); ?></a></span>
                                    </div>
                                </div>
                                <div class="linkilo-content" style="display: none;">
                                    <ul>
                                        <?php foreach ($phrase->suggestions as $key_suggestion => $suggestion) : ?>
                                            <li class="dated-outgoing-suggestion" data-linkilo-post-published-date="<?php echo strtotime(get_the_date('F j, Y', $suggestion->post->id)); ?>">
                                                <div>
                                                    <input type="radio" <?php echo !$key_suggestion?'checked':''; ?> data-id="<?php echo esc_attr($suggestion->post->id); ?>" data-type="<?php echo esc_attr($suggestion->post->type); ?>" data-suggestion="<?php echo esc_attr($key_suggestion); ?>" data-post-origin="<?php echo (!isset($suggestion->post->site_url)) ? 'internal': 'external'; ?>" data-site-url="<?php echo (isset($suggestion->post->site_url)) ? esc_url($suggestion->post->site_url): ''; ?>">
                                                    <span class="data">
                                                        <span style="opacity:<?php echo $suggestion->opacity; ?>"><?php echo esc_attr($suggestion->post->getTitle()); ?></span>
                                                        <?php echo !empty(Linkilo_Build_UrlRecommendation::$undeletable)?' ('.esc_attr($suggestion->post_score).')':''; ?>
                                                        <br>
                                                        <a class="post-slug cst-href-clr" target="_blank" href="<?php echo $suggestion->post->getLinks()->view; ?>"> 
                                                            <?php echo urldecode($suggestion->post->getSlug()); ?> 
                                                        </a>
                                                    </span>
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        <?php else : ?>
                            <?php
                            if(!isset($phrase->suggestions[0]->post) || empty($phrase->suggestions[0]->post)){
                                continue;
                            }
                            $a_post = $phrase->suggestions[0]->post
                            ?>
                            <div style="opacity:<?php echo $phrase->suggestions[0]->opacity; ?>;padding: 20px 45px 20px 20px;background-color: #f2f2f2;" class="suggestion dated-outgoing-suggestion" data-id="<?php echo esc_attr($a_post->id); ?>" data-type="<?php echo esc_attr($a_post->type); ?>" data-linkilo-post-published-date="<?php echo strtotime(get_the_date('F j, Y', $phrase->suggestions[0]->post->id)); ?>" data-post-origin="<?php echo (!isset($a_post->site_url)) ? 'internal': 'external'; ?>" data-site-url="<?php echo (isset($a_post->site_url)) ? esc_url($a_post->site_url): ''; ?>">
                                <?php echo esc_attr($a_post->getTitle()); ?>
                                <?php echo !empty(Linkilo_Build_UrlRecommendation::$undeletable)?' ('.esc_attr($phrase->suggestions[0]->post_score).')':''; ?>
                                <br>
                                <a class="post-slug cst-href-clr" target="_blank" href="<?php echo $a_post->getLinks()->view; ?>">
                                    <?php echo urldecode($a_post->getSlug()); ?>
                                </a>
                                <span class="add_custom_link_button link-form-button"> | <a href="javascript:void(0)" class="cst-btn-clr"><?php _e('Add Your Own','linkilo'); ?></a></span>
                            </div>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else : ?>
            <tr>
                <td><?php _e('No suggestions found', 'linkilo'); ?></td>
            </tr>
        <?php endif; ?>
    <?php endforeach; ?>
<?php else: ?>
    <tr>
        <td colspan="2"><?php _e('No suggestions found', 'linkilo'); ?></td>
    </tr>
<?php endif; ?>