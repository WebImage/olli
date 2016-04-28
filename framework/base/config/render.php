<?php 
if (isset($_GET['debug'])) {
	ini_set('display_errors', 1);
	error_reporting(E_ALL);
}
if (Page::autoRender()) echo Page::render(); ?>