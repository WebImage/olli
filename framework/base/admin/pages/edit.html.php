<?php

Page::addScript(ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_JS'). 'global.js');
Page::addCrumb('Edit Page');

$is_new_page = true;

FrameworkManager::loadDAO('page');
FrameworkManager::loadLogic('page');
FrameworkManager::loadLogic('pageparameter');

$page = Page::getStruct('page');

if (Page::isPostBack()) {
	$check_parent = true;
	
	if (!empty($page->id)) {
		$original_page = PageLogic::getPageById($page->id);
		
		if ($original_page->parent_id == 0) {
			$check_parent = false;
			$page->is_section = 1;
		}
	}
	
	if (empty($page->parent_id) && $check_parent) {
		ErrorManager::addError('Please specify a section that this page belongs to.');
	} else if ($page->parent_id == 0) {
		$page->page_url = '/' . $page->page_key;
	} else {
		$parent_page = PageLogic::getPageById($page->parent_id);
		$path_parts = explode('/', $parent_page->page_url);
		array_pop($path_parts);
		$base = implode('/', $path_parts) . '/';
		$page->page_url = $base. $page->page_key;
	}
	
	if (empty($page->template_id)) ErrorManager::addError('Template is required for the page to display correctly.');
	
	if (empty($page->is_section)) $page->is_section = 0;
	
	if (!ErrorManager::anyDisplayErrors() && $page = PageLogic::save($page)) {

		Page::setStruct('page', $page);
		$forward_pages = true;
		
		$is_new_page = false;
		
		if (!ErrorManager::anyDisplayErrors() && !$is_new_page) {
			// Save Existing Params
			$parameters = Page::get('parameters', array());
			foreach($parameters as $parameter_id) {
				$save_param			= new PageParameterStruct();
				$save_param->id			= $parameter_id;
				$save_param->parameter		= Page::get('parameter_name_' . $parameter_id);
				$save_param->value		= Page::get('parameter_value_' . $parameter_id);
				$save_param->page_id		= $page->id;
				PageParameterLogic::save($save_param);
			}
			
			// Save New Param
			$new_param = Page::get('newparam');
			$new_param_value = Page::get('newparamvalue');
			
			if (!empty($new_param)) {
				$parameter_struct			= new PageParameterStruct();
				$parameter_struct->parameter		= $new_param;
				$parameter_struct->page_id		= $page->id;
				$parameter_struct->value		= $new_param_value;
				PageParameterLogic::save($parameter_struct);
				
				NotificationManager::addMessage('New page parameter successfully saved.');
				$forward_pages = false;
			}
		}
		if ($forward_pages) Page::redirect('index.html');
	}
/*	$debug_messages = DebugManager::getMessages();
echo '<pre>DEBUG';
while ($message = $debug_messages->getNext()) {
	echo $message . '<hr />';
}
echo '<hr>';
echo mysql_error();
exit;*/
} else {
	$action = Page::get('action');
	switch ($action) {
		case 'deleteparam':
			$param_id = Page::get('paramid');
			PageParameterLogic::delete($param_id);
			break;
	}
	
	if ($page_id = Page::get('pageid')) {
		$page = PageLogic::getPageById($page_id);
		$is_new_page = false;
	} else if ($parent_id = Page::get('parentid')) {
		$page->parent_id = $parent_id;
	}
	
	if ($page->page_url == '/index.html') {
		$show_parent_info = &Page::getControlById('show_parent_info');
		$show_parent_info->visible(false);
	}
	
	Page::setStruct('page', $page);
}

if (!$is_new_page) {

	// Parameters
	$option_parameters = PageParameterLogic::getPageParametersByPageId($page->id);
	
	$dl_page_params = &Page::getControlById('dl_page_params');
	$dl_page_params->setData($option_parameters);
	
}

$parent_page_hierarchy= PageLogic::getFlatSectionHierarchy();
$parent_pages = new ResultSet();
while ($parent_page = $parent_page_hierarchy->getNext()) {
	if ($parent_page->id != $page->id) {
		$max_title_length = 30;
		if (strlen($parent_page->title) > $max_title_length) $parent_page->title = substr($parent_page->title, 0, $max_title_length-3) . '...';
		if ($parent_page->page_url == '/index.html') {
			$parent_page->title = 'Home Page / Root';
		}
		
		$title = '';
		for ($i=1; $i < $parent_page->level; $i++) {
			$title .= '&nbsp;&nbsp;&nbsp;&nbsp;';
		}
		
		#$title_link .= '<a href="edit.html?pageid=' . $parent_page->id . '">' . $parent_page->title . '</a>';
		$title .= $parent_page->title;
		
		$parent_page->title = $title;
		$parent_pages->add($parent_page);
	}
}

$cbo_parent_id = &Page::getControlById('parent_id');
$cbo_parent_id->setData($parent_pages);
?>