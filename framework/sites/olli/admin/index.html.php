<?php

$today = SessionManager::get('overridetoday', date('m/d/Y'));
$display_today = date('m/d/Y', strtotime($today));