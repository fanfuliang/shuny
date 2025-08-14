<?php
error_reporting(0);
require(dirname(__FILE__) . '/wp-config.php');
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $entryId = $_POST['entryId'];
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
    if (!is_null($entryId) && isset($entryId) && !empty($entryId)) {
        if($entryId == 'notValue'){
            $querystr = "SELECT t1.entry_id,t1.fields,t1.ip_address,t1.date_modified,t2.visit_id,t2.site_id FROM wp_wpforms_entries t1 LEFT JOIN wp_wpforms_adweb t2 on t1.entry_id = t2.entry_id";
        }else{
            $querystr = "SELECT t1.entry_id,t1.fields,t1.ip_address,t1.date_modified,t2.visit_id,t2.site_id FROM wp_wpforms_entries t1 LEFT JOIN wp_wpforms_adweb t2 on t1.entry_id = t2.entry_id WHERE t1.entry_id > {$entryId}";
        }
    } else {
        $querystr = "SELECT t1.entry_id,t1.fields,t1.ip_address,t1.date_modified,t2.visit_id,t2.site_id FROM wp_wpforms_entries t1 LEFT JOIN wp_wpforms_adweb t2 on t1.entry_id = t2.entry_id WHERE t1.admp_status = 0";
    }
    $results = $conn->query($querystr);
    if ($results->num_rows > 0) {
        $url = substr(home_url(), strripos(home_url(), "//") + 2);
        $data = [];
        foreach ($results as $k => $v) {
            $fields = json_decode($v['fields']);
            $dataS = [];
            foreach ((array)$fields as $key => $value) {
                if ($value->name == 'Email') {
                    $data[$k]['fromEmail'] = $value->value;
                }
                $temp['name'] = $value->name;
                $temp['value'] = $value->value;
                $temp['id'] = $value->id;
                $temp['type'] = $value->type;
                $dataS[$key] = $temp;
            }
            $data[$k]['forms'] = $dataS;
            $data[$k]['pluginName'] = 'wpforms';
            $data[$k]['fromIp'] = $v['ip_address'];
            $data[$k]['siteHost'] = $url;
            $data[$k]['recordCtime'] = $v['date_modified'];
            $data[$k]['recordId'] = $v['entry_id'];
            $data[$k]['visitId'] = $v['visit_id'];
            $data[$k]['siteId'] = $v['site_id'];
        }
        $data2 = array_values($data);
        $data1 = json_encode($data2);
        $data = array('params' => $data1, "siteCode" => "");
        echo json_encode($data);
        exit();
    } else {
        echo "null";
        exit();
    }
}
