<?php

$modules = array();

if (is_dir("./templates")) {
    $templates = array_slice(scandir("./templates"), 2);
    foreach ($templates as $t) {
        if ($t !== "." && $t !== ".." && is_dir("./templates/" . $t)) {
            $modules[] = array(
                "name" => $t,
                "path" => "templates/" . $t . "/index.html",
                "type" => "built-in"
            );
        }
    }
}

if (is_dir("./plugins")) {
    $plugins = array_slice(scandir("./plugins"), 2);
    foreach ($plugins as $p) {
        if ($p !== "." && $p !== ".." && is_dir("./plugins/" . $p)) {
            $modules[] = array(
                "name" => $p,
                "path" => "plugins/" . $p . "/index.html",
                "type" => "custom-plugin"
            );
        }
    }
}

echo json_encode($modules);
?>