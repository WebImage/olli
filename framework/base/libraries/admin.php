<?php

function _adminNavCheckValue($value) {

	if (preg_match_all('#%(.+?)%#', $value, $matches)) {
		
		for ($i=0; $i < count($matches[0]); $i++) {
			if ($configuration_value = ConfigurationManager::get($matches[1][$i])) {
				$value = str_replace($matches[0][$i], $configuration_value, $value);
			}
		}
	}
	
	return $value;
}

function adminNav(&$nav, $site_map) {
	if ($sections = $site_map->getPath('/siteMap/siteMapNode')) {
		foreach($sections as $section) {
		
			$section_title	= $section->getParam('title');
			$section_url	= $section->getParam('url');
			$section_roles	= $section->getParam('roles');
			
			if (!isset($nav[$section_title])) {
				$nav[$section_title] = array();
				$nav[$section_title]['_url'] = '';
				$nav[$section_title]['_title'] = '';
				$nav[$section_title]['_roles'] = '';
			}
			
			if ($section_url) $nav[$section_title]['_url']		= _adminNavCheckValue($section_url);
			if ($section_title) $nav[$section_title]['_title']	= _adminNavCheckValue($section_title);
			if ($section_roles) $nav[$section_title]['_roles']	= _adminNavCheckValue($section_roles);
			
			if ($groups = $section->getPath('siteMapNode')) {
			
				foreach($groups as $group) {
				
					$group_title = $group->getParam('title');
					$group_url = $group->getParam('url');
					$group_roles = $group->getParam('roles');
					
					if (!isset($nav[$section_title][$group_title])) {
						$nav[$section_title][$group_title] = array();
						$nav[$section_title][$group_title]['_url'] = '';
						$nav[$section_title][$group_title]['_title'] = '';
						$nav[$section_title][$group_title]['_roles'] = '';
					}
					
					if ($group_title)	$nav[$section_title][$group_title]['_title']	= _adminNavCheckValue($group_title);
					if ($group_url)		$nav[$section_title][$group_title]['_url']	= _adminNavCheckValue($group_url);
					if ($group_roles)	$nav[$section_title][$group_title]['_roles']	= _adminNavCheckValue($group_roles);
					
					if ($buttons = $group->getPath('siteMapNode')) {
					
						foreach($buttons as $button) {
						
							$button_title		= $button->getParam('title');
							$button_url		= $button->getParam('url');
							$button_description	= $button->getParam('description');
							$button_image		= $button->getParam('icon');
							$button_roles		= $button->getParam('roles');
							$new_window		= $button->getparam('newWindow');
							
							if (!isset($nav[$section_title][$group_title][$button_title])) {
								$nav[$section_title][$group_title][$button_title] = array();
								$nav[$section_title][$group_title][$button_title]['_title']		= '';
								$nav[$section_title][$group_title][$button_title]['_url']		= '';
								$nav[$section_title][$group_title][$button_title]['_description']	= '';
								$nav[$section_title][$group_title][$button_title]['_image']		= '';
								$nav[$section_title][$group_title][$button_title]['_roles']		= '';
								$nav[$section_title][$group_title][$button_title]['_new_window']		= false;
							}
							
							if ($button_title)		$nav[$section_title][$group_title][$button_title]['_title']		= _adminNavCheckValue($button_title);
							if ($button_url)		$nav[$section_title][$group_title][$button_title]['_url']		= _adminNavCheckValue($button_url);
							if ($button_description)	$nav[$section_title][$group_title][$button_title]['_description']	= _adminNavCheckValue($button_description);
							if ($button_image)		$nav[$section_title][$group_title][$button_title]['_image']		= _adminNavCheckValue($button_image);
							if ($button_roles)		$nav[$section_title][$group_title][$button_title]['_roles']		= _adminNavCheckValue($button_roles);
							
							if ($new_window) {
								if ($new_window != 'false') {
									$nav[$section_title][$group_title][$button_title]['_new_window'] = $new_window;
								}
							}
						}
					}
				}
			}
		}
	}
}

?>