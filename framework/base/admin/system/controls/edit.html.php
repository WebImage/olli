<?php

FrameworkManager::loadLogic('control');
$control = Page::getStruct('control');
if (Page::isPostBack()) {
	if ($control = ControlLogic::save($control)) {
		if (empty($control->id)) $control->enable = 1;
		#NotificationManager::addMessage('Control saved.');
		Page::redirect('index.html');
	}
	
} else {
	if ($control_id = Page::get('id')) {
		$control = ControlLogic::getControlById($control_id);
	}
}

Page::setStruct('control', $control);

?>