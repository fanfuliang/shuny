<?php

if (!class_exists('WP_List_Table')) {
    require_once ( ABSPATH . 'wp-admin/includes/class-wp-list-table.php');
}

/**
 * Class Linkilo_Build_Table_AnchorAnalysis
 */
class Linkilo_Build_Table_AnchorAnalysis extends WP_List_Table
{
    function get_columns()
    {
        return [
            'anchor_text' => 'Anchor',
            'internal_count' => 'Internal',
            'external_count' => 'External',
        ];
    }

    function get_sortable_columns()
    {
        $cols = $this->get_columns();

        $sortable_columns = [];

        foreach ($cols as $col_k => $col_name) {
            $sortable_columns[$col_k] = [$col_k, false];
        }

        return $sortable_columns;
    }

    function prepare_items()
    {
        $options = get_user_meta(get_current_user_id(), 'anar_rep_options', true);
        
        $per_page = !empty($options['per_page']) ? $options['per_page'] : 20;
        $page = isset($_REQUEST['paged']) ? (int)$_REQUEST['paged'] : 1;
        $search = !empty($_GET['s']) ? $_GET['s'] : null;

        $orderby = (isset($_REQUEST['orderby']) && !empty($_REQUEST['orderby'])) ? sanitize_text_field($_REQUEST['orderby']) : 'main.anchor';
        $order = (!empty($_REQUEST['order'])) ? sanitize_text_field($_REQUEST['order']) : 'ASC';

        $columns = $this->get_columns();
        $hidden = [];
        $sortable = $this->get_sortable_columns();
        $this->_column_headers = [$columns, $hidden, $sortable];
        // Get all Data for anchor section

        $anchor_data = Linkilo_Build_Console::getLinksAnalysisData(null, "anchor", null, $per_page, $page, $search, $orderby, $order);

        $this->items = $anchor_data['anchor_list'];

        $this->set_pagination_args(array(
            'total_items' => $anchor_data['total'],
            'per_page' => $per_page,
            'total_pages' => ceil($anchor_data['total'] / $per_page)
        ));
    }

    function column_default($item, $column_name)
    {
        switch($column_name) {
            case 'anchor_text':
            if (!is_null($item['anchor']) && 
                !empty($item['anchor']) &&
                strlen(trim($item['anchor'])) > 2
            ) {
                return _e($item['anchor'], 'linkilo'); 
            }
            case 'internal_count':
                if (!is_null($item['anchor']) && 
                    !empty($item['anchor']) &&
                    strlen(trim($item['anchor'])) > 2
                ){
                    // get internal count of anchor from the data array
                    $internal_count = $item['internal_count'];

                    // get anchor details with post id
                    $internal_data = Linkilo_Build_Console::getLinksAnalysisData(null, "in_count", $item['anchor']);

                    if (sizeof($internal_data) > 0) {
                        $list = '<ul class="report_links">';
                            foreach ($internal_data as $key => $value){
                                $post_title = get_the_title($value['post_id']);
                                $url_edit = esc_url(get_edit_post_link($value['post_id']));
                                $url_view = esc_url(get_permalink($value['post_id']));

                                $list .= '<li>
                                            <div style="margin: 3px 0;"><b>Post Title: </b>'.$post_title.'</div>
                                            <div style="margin: 3px 0;"><b>Anchor Text:</b>'.$value['anchor'].'</div>
                                            <a href="'.$url_edit.'" target="_blank">[edit]</a> 
                                            <a href="'.$url_view.'" target="_blank">[view]</a><br><br>
                                          </li>';
                            }
                        $list .= '</ul>';
                        $warpper_div = '<div class="linkilo-collapsible-wrapper">
          			                <div class="linkilo-collapsible linkilo-collapsible-static linkilo-links-count" title="Internal Count">'.$internal_count.' </div>
          				            <div class="linkilo-content">'.$list.'</div>
          				        </div>';
                    }else{
                        $warpper_div = '<div title="Internal Count" style="margin:0px; text-align: center; padding: 5px">'. $internal_count .'</div>';
                    }

                    return $warpper_div;
                }
            case 'external_count':
                if (!is_null($item['anchor']) && 
                    !empty($item['anchor']) &&
                    strlen(trim($item['anchor'])) > 2
                ){
                    // get external count of anchor from the data array
                    $external_count = $item['external_count']; 

                    // get anchor details with post id
                    $external_data = Linkilo_Build_Console::getLinksAnalysisData(null, "ex_count", $item['anchor']); 
                    if (sizeof($external_data) > 0) {
                        $list = '<ul class="report_links">';
                        foreach ($external_data as $key => $value) {
                            $post_title = get_the_title($value['post_id']);
                            $url_edit = esc_url(get_edit_post_link($value['post_id']));
                            $url_view = esc_url(get_permalink($value['post_id']));
                            $list .= '  <li>
                                        <div style="margin: 3px 0;"><b>Post Title:</b>'.$post_title.'</div>
                                        <div style="margin: 3px 0;"><b>Anchor Text:</b>'.$value['anchor'].'</div>
                                        <a href="'.$url_edit.'" target="_blank">[edit]</a> 
                                        <a href="'.$url_view.'" target="_blank">[view]</a><br><br>
                                        </li>';
                        }
                        $list .= '</ul>';  
                        $warpper_div = '<div class="linkilo-collapsible-wrapper">
                                <div class="linkilo-collapsible linkilo-collapsible-static linkilo-links-count" title="External Count">'.$external_count.'</div>
                                <div class="linkilo-content">'.$list.'</div>
                            </div>';
                    }else{
                        $warpper_div = '<div title="External Count" style="margin:0px; text-align: center; padding: 5px">'.$external_count.'</div>';
                    }
                    return $warpper_div;
                }
            default:
                break;
        }
    }
}
