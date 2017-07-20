<?php

// Welcome to AthenaCMS
#header('Location: /backsoon.html');
require_once(__DIR__ . '/../framework/base/config/config.php');

if (Roles::isUserInRole('AdmBase')) {
    $override_today = Page::get('overridetoday');
    if ($override_today) {
        SessionManager::set('overridetoday', date('Y-m-d H:i:s', strtotime($override_today)));
    }
}

require_once(__DIR__ . '/../framework/base/config/render.php');