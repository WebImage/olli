<?php

FrameworkManager::loadLogic('pvttable');

$app_struct = Page::getStruct('app');

if (Page::isPostBack()) {
	PvtTableLogic::saveApp($app_struct);
	Page::redirect('index.html');
} else {
	if ($app_id = Page::get('aid')) {
		$app_struct = PvtTableLogic::getAppById($app_id);
	}

}

Page::setStruct('app', $app_struct);

?>