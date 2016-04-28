<?php
/**
 * 01/27/2010	(Robert Jones) Modified class to take advantage of the fact that CWI_XML_Compile::compile() now throws errors
 */
FrameworkManager::loadLibrary('admin');

class AdminNavControl extends WebControl {
	function _userInRole($roles_string) {
		if (empty($roles_string)) return true;
		else {
			$roles = explode(',', $roles_string);
			foreach($roles as $role) {
				$role = trim($role);
				
				if (Roles::isUserInRole($role)) {
					return true;
				}
			}
		}
		// If we have gotten this far, the user does not have permission
		return false;
	}
	
	function prepareContent() {
		$paths = array_reverse(PathManager::getPaths());
				
		FrameworkManager::loadLibrary('xml.compile');
		$nav = array();
		foreach($paths as $path) {
			$admin_nav = $path . 'config/adminnav.xml';
			if (file_exists($admin_nav)) {
				$nav_contents = file_get_contents($admin_nav);
				try {
					$nav_xml = CWI_XML_Compile::compile($nav_contents);
					adminNav($nav, $nav_xml);
				} catch (CWI_XML_CompileException $e) {
					echo 'Compile Exception: ' . $e->getMessage();exit;
				} catch (Exception $e) {
					echo 'Some other error was found: ' . $e->getMessage();exit;
				}
				
			}
		}

		if (is_array($nav)) {
			$sections_stack = array();
			$navigation_html = '';
			$section_menu_html = '';
			foreach($nav as $section_name=>$section_detail) {

				if (substr($section_name, 0, 1) != '_' && $this->_userInRole($section_detail['_roles'])) {
					// Section Info
					#echo $section_name . '<br />';
					
					// Groups
					$groups_stack = array();
					if (is_array($section_detail)) {
					
						$groups_html = '';
						
						foreach($section_detail as $group_name=>$group_detail) {
							
							// Group HTML holder
							
							$buttons_html = '';
							
							if (substr($group_name, 0, 1) != '_' && $this->_userInRole($group_detail['_roles'])) {
								#echo '--' . $group_name . '<br />';
								
								// Buttons
								$buttons_stack = array();
								if (is_array($group_detail)) {
									foreach($group_detail as $button_name=>$button_detail) {
									
										if (substr($button_name, 0, 1) != '_' && $this->_userInRole($button_detail['_roles'])) {
										
											// Test button name length
											$button_name_length = strlen($button_name);
											$button_description = $button_detail['_description'];
											$button_description_length = strlen($button_description);

											$button_class = '';
											
											if ($button_name_length <= 5) {
												$button_class = 'small';
											} else if ($button_name_length <= 10) {
												
												if ($button_description_length > 40) {
													$button_class = 'large';
												} else {
													$button_class = 'medium';
												}
											} else if ($button_name_length <= 13) {
												$button_class = 'large';
											} else {
												$button_class = 'x-large';
											}
											
											$button_html = '<li class="button">';
											// Link
											if ($button_detail['_new_window']) {
												#$button_html = '<a href="#" onclick="window.open(\'' . $button_detail['_url'] . '\', \'\', \'' . $button_detail['_new_window'] . '\');return false;" class="' . $button_class . '">' . "\r\n\r\n";
												$button_html .= '<a href="#" onclick="window.open(\'' . $button_detail['_url'] . '\', \'\', \'' . $button_detail['_new_window'] . '\');return false;">' . "\r\n\r\n";
											} else {
												#$button_html = '<a href="' . $button_detail['_url'] . '" class="' . $button_class . '">' . "\r\n\r\n";
												$button_html .= '<a href="' . $button_detail['_url'] . '">' . "\r\n\r\n";
											}
											
											// Title
											$button_html .= '<span class="title">';
											if (!empty($button_detail['_image'])) $button_html .= '<img src="' . $button_detail['_image']. '" border="0" align="absmiddle" /> ';
											$button_html .= $button_detail['_title'] . '</span>' . "\r\n\r\n";
											
											// Description
											if (!empty($button_detail['_description'])) {
												if ($button_description_length > 12) {
													$description_words = explode(' ', $button_description);
													$description_split = ceil(count($description_words) / 2);
													$first_row = array_slice($description_words, 0, $description_split);
													$second_row = array_slice($description_words, $description_split);
													$button_description = implode(' ', $first_row) . '<br />' . implode(' ', $second_row);
												}
#												
												#$button_html .= '	<span class="description">' . $button_description . '</span>' . "\r\n\r\n";
											}
											
											// End Link
											$button_html .= '</a></li>' . "\r\n\r\n";
											
											
											// Add button html to stack
											array_push($buttons_stack, $button_html);
										}
									}
								}
								
								#$buttons_html = implode('<div class="separator"></div>', $buttons_stack);
								$buttons_html = '<ul class="buttons">' . implode($buttons_stack) . '</ul>';
								
								$groups_html = '
										<li class="group">
											<h2>' . strtoupper($group_detail['_title']) . '</h2>
											<div class="group-body">' . $buttons_html . '</div>
										</li>
									' . "\r\n\r\n";
								
								array_push($groups_stack, $groups_html);
							}

						}
						
						$section_key = str_replace(' ', '_', strtolower($section_detail['_title']));
						
						$section_menu_html .= '<li class="menu-item">' . "\r\n\r\n";
						
						$section_options_html = '';
						
						if (count($groups_stack)) {
							#$section_menu_html .= '<a href="#" onclick=";return false;">' . "\r\n\r\n";
							
							/*$section_options_html = '
							<div class="menu-items-container"><nobr>
									Menu<br />' . implode($groups_stack) . '
							</nobr></div>' . "\r\n\r\n";*/
							
							$section_options_html = '
							<div class="groups">
								<!--<div class="menu-item-arrow"><img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'menus/stacked/menu-item-arrow.png" width="17" height="9" border="0" /></div>-->
								<nobr>
									<ul class="group-stack">' . implode($groups_stack) . '</ul>
								</nobr>
							</div>' . "\r\n\r\n";
							
							#array_push($sections_stack, $section_options_html);
							
						} else {
							/*
							if (!empty($section_detail['_url'])) 
								$section_menu_html .= '<a href="' . $section_detail['_url'] . '">' . "\r\n\r\n";
							else 
								$section_menu_html .= '<a href="#" onclick="return false;">' . "\r\n\r\n";
							*/
						}
						
						#$section_menu_html .= $section_detail['_title'] . '</a>'.$section_options_html.'</li>' . "\r\n\r\n";
						$section_menu_html .= '<div class="section-header">';
						#$section_title = strtoupper($section_detail['_title']);
						$section_title = $section_detail['_title'];
						
						if (!empty($section_detail['_url'])) {
							$section_title = '<a href="' . $section_detail['_url'] . '">' . $section_title . '</a>';
						}
						
						$section_menu_html .= $section_title;
						$section_menu_html .= '</div>' . $section_options_html . '</li>' . "\r\n\r\n";
						
					}
				
				}
			}
			$section_menu_html = '<ul>' . $section_menu_html;
			$section_menu_html .= '<li class="menu-item"><div class="section-header"><a href="' . ConfigurationManager::get('DIR_WS_HOME') . 'login.html?logout=1">Log Out</a></div></li>';
			$section_menu_html .= '</ul>' . "\r\n\r\n";
			
			#$navigation_html = $section_menu_html . implode('', $sections_stack);
			$navigation_html = $section_menu_html . '
			<script type="text/javascript">
			$(document).ready(function() {
				jQuery(\'<img>\').attr(\'src\', \'/assets/admin/img/menus/stacked/bg_menu-over.gif\');
				jQuery(\'.menu-item\').each(function() {
					$(this).mouseover(function(){
						$(this).addClass(\'visible\');
						//$(this).parent().children(\'div.groups\').show(\'fast\');
					});
					$(this).mouseout(function(){
						$(this).removeClass(\'visible\');
						//$(this).parent().children(\'div.groups\').hide();
					});
				});
			});
			</script>
			';
			$this->setRenderedContent($navigation_html);
		}
	
	}
}

?>