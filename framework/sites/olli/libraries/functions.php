<?php

function htmlOrTextFormat($txt) {
    $is_html = false;
    if (preg_match('/<.*>/', $txt)) $is_html = true;
    if ($is_html) return $txt;
    else return nl2br($txt);
}