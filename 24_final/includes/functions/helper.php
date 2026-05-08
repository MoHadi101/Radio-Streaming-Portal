<?php
function includeScripts(array $scripts)
{
    if (!empty($scripts) && is_array($scripts)) {
        foreach ($scripts as $script) {
            echo "<script src='" . JS_URL . "/$script'></script>";
        }
    }
}

function loadPage(){
    global $pdo;
    $site = $_GET['site'] ?? 'home';
    $filePath = PAGES_PATH ."/$site.php";
    $securePath = PAGES_PATH ."/secure/$site.php";

    if(file_exists($filePath)){
        require_once $filePath;
    }elseif(file_exists($securePath)){
    require_once $securePath;
    }else{
        require_once PAGES_PATH. "/404.php";
    }
}


