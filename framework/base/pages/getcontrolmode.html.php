<?php
FrameworkManager::loadLogic('pagecontrol');

if ($page_control = Page::get('pagecontrol')) { // Start from the basis that this PageControl already exists
	$control = PageControlLogic::buildControlByPageControlId($page_control);
} else if ($control_id = Page::get('controltype')) { // Brand new PageControl
	$test = new PageControlStruct();
	$test->control_id = $control_id;
	$test->page_id = Page::get('pageid');
	$test->placeholder = Page::get('placeholder');
	$control = PageControlLogic::buildNewControl($test);
} else { // Hopefully this never happens
	echo 'INVALID MODE';
}
Page::set('editmode', 'Admin');
if ($set_edit_mode = Page::get('editmode')) {
	if (Roles::isUserInRole('Admin')) {
		$control->setEditMode($set_edit_mode);
		if ($set_window_mode = Page::get('windowmode')) {
			$control->setWindowMode($set_window_mode);
		}
		echo $control->render();
	} else {
		echo 'PERMISSION DENIED';
	}
}

?>