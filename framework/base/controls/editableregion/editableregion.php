<?php
/**
 * 01/22/2010	(Robert Jones) Changed the wrap to place the admin region code inside the wrap instead outside, e.g. <div id="ph_main"><div class="editableregion"></div></div> instead of <div class="editableregion"><div id="ph_main"></div></div> - primarily because CSS formatting is sometimes applied to the container based on the region DIVs id
 */
class EditableRegionControl extends DataWebControl {
	var $m_renderNoContent = true;
	#var $m_friendlyName;
	function EditableRegionControl($init=array()) {
		DataWebControl::DataWebControl($init);
	}
	function getFriendlyName() {
		$outer_name = $this->getOuterId();
		if (substr($outer_name, 0, 3) == 'ph_') $outer_name = substr($outer_name, 3, strlen($outer_name) - 3);
		
		$elements = explode('_', $outer_name);
		for ($i=0; $i<count($elements); $i++) {
			if ($elements[$i] != 'of') $elements[$i] = strtoupper(substr($elements[$i], 0, 1)) . substr($elements[$i], 1, strlen($elements[$i])-1);
		}
		$outer_name = implode(' ', $elements);
		return $outer_name;
		#if (!empty($this->m_friendlyName)) return $this->m_friendlyName;
		#else return $this->getOuterId();
	}
	function prepareContent() {
		if (Page::isAdminRequest() && Roles::isUserInRole('AdmBase')) {
			FrameworkManager::loadDAO('control');
			FrameworkManager::loadLogic('pagecontrol'); // Used for favorites
			
			$control_dao = new ControlDAO();
			$controls = $control_dao->getAllControls();
			$wrap_output = '<div class="editableregion">';
			
				// Region Bar Name
				$wrap_output .= '<div class="editableregionbar">'.$this->getFriendlyName().' Region</div>';
			
				// Add Control
				if ($controls->getCount() > 0) {
					$favorite_controls = PageControlLogic::getFavoritePageControls();
					$add_content_id = $this->getOuterId() . '_newcontent';
					$wrap_output .= '<div class="editableaddcontrol">';
						$wrap_output .= '<form method="get" action="' . Page::getPath() . '" style="margin:0;">';
							#$wrap_output .= '<input type="hidden" name="pageid" value="' . Page::getPageId() . '" />';
							#$wrap_output .= '<input type="hidden" name="placeholder" value="' . $this->getOuterId() . '" />';
							$wrap_output .= '<div class="editableregionnewcontent">';
								$wrap_output .= '<a href="#" onclick="$(\'#'.$add_content_id.'\').toggle();return false;" class="tab"><span><img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'icons/i_plus.gif" width="14" height="14" border="0" align="absmiddle" /> Add New Content</span></a>';
								
								$wrap_output .= '<script type="text/javascript">
								function create_new_control_'.$this->getOuterId().'() {
									var controlid = document.getElementById(\'newcontent_' . $this->getOuterId() . '\');
	
									if (controlid.value != \'\') {
										if (controlid.value.substr(0, 1) == \'x\') {
											var link_copy = \'' . ConfigurationManager::get('DIR_WS_ADMIN') . 'pagecontrols/copy.html?controlid=\' + controlid.value.substr(1) + \'&pageid=' . Page::getPageId() . '&placeholder=' . $this->getOuterId() .'\';
											window.location.href = link_copy;
										} else {
											var link_new = \'' . ConfigurationManager::get('DIR_WS_ADMIN') . 'pagecontrols/edit.html?controltype=\'+controlid.value+\'&pageid=' . Page::getPageId() . '&placeholder=' . $this->getOuterId() .'\';
											window.location.href = link_new;
										}
									}
									return;
									
									if (controlid.value != \'\') {
										//window.open(\'' . ConfigurationManager::get('DIR_WS_ADMIN') . 'admin/getcontrolmode.html?pageid=' . Page::getPageId() . '&placeholder=' . $this->getOuterId() . '&controltype=\'+controlid.value+\'&pagecontrol=&editmode=Admin&windowmode=Full\', \'editControl\', \'status=0,toolbar=0,menubar=0,resizable=1,width=800,height=480,location=0,titlebar=0,scrollbars=1\');
									}
								}
							
								</script>';
								
							$wrap_output .= '</div>';
	
							$wrap_output .= '<div class="editableaddcontrol-newcontent" id="' . $add_content_id . '">';
								// Drop Down
								$wrap_output .= '<strong>Select content type: </strong><select id="newcontent_' . $this->getOuterId() . '" name="controlid" onchange="create_new_control_' . $this->getOuterId() . '();">';
								$wrap_output .= '<option value="">-- Select --</option>';
								$wrap_output .= '<optgroup label="Content">';
								while ($type = $controls->getNext()) {
									$wrap_output .= '<option value="' . $type->id . '">' . $type->label . '</option>';
								}
								$wrap_output .= '</optgroup>';
								
								if ($favorite_controls->getCount() > 0) {
									$wrap_output .= '<optgroup label="Favorites">';
									while ($favorite_control = $favorite_controls->getNext()) {
										$wrap_output .= '<option value="x' . $favorite_control->id . '">' . $favorite_control->favorite_title . '</option>';
									}
									$wrap_output .= '</optgroup>';
	
								}
								
								$wrap_output .= '</select>';
								$wrap_output .= '<br />New content will be added to the bottom of this region.';
								#$wrap_output .= '<ul><li><a href="' . ConfigurationManager::get('DIR_WS_ADMIN') .'pagecontrols/duplicate.html?pageid=' . Page::getPageId() . '&placeholder=' . $this->getOuterId() . '">Copy content from another page.</a></li></ul>';
							$wrap_output .= '</div>';
						$wrap_output .= '</form>';
					$wrap_output .= '</div>';
				} else {
					$wrap_output .= '<div class="editableaddcontrol">';
					$wrap_output .= 'No Available Controls';
					$wrap_output .= '</div>';
				}
				//
				
				// Include Region Controls
				#$wrap_output .= '<div class="editableregionbody">'.$this->getWrapOutput().'</div>';
				$wrap_output .= '<div class="editableregionbody">%s</div>';
			
			//$wrap_output .= '<div class="editableregionbar">} End Content Region</div>';
			$wrap_output .= '</div>';
			
			// Alter the wrapper to place the admin elements inside the container
			$wrap_output = sprintf($this->getWrapOutput(), '%s', $wrap_output);
			
			$this->setWrapOutput($wrap_output);
		}
		
	}
}

?>