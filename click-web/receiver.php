<?php
include_once __DIR__ . "/webhooks.php";

$PATHS = array("./templates/", "./plugins/");
$FILE_NAME = "/result.txt";

if (isset($_POST['send_me_result'])) {
    foreach ($PATHS as $base_path) {
        if (!is_dir($base_path)) continue;
        $modules = array_slice(scandir($base_path), 2);
        foreach ($modules as $i) {
            $target_file = $base_path . $i . $FILE_NAME;
            if (file_exists($target_file)) {
                $data = file_get_contents($target_file);
                if ($data != "") {
                    echo $data;
                    dispatch_telemetry_webhook($i, $data);
                    file_put_contents($target_file, ""); // clear result.txt
                }
            }
        }
    }
}
?>