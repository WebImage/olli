<?php

class DatabaseRequestHandler extends RequestHandler {
	private $getPage;
	function canHandleRequest() {
		#$_this = &Page::getInstance();
		FrameworkManager::loadLogic('page');
		FrameworkManager::loadLogic('pagecontrol');

		$this->getPage = PageLogic::getPageByUrl($this->getPageRequest()->getInternalPath());
		
		return (!empty($this->getPage));
	}
	function render() {
		if (!empty($this->getPage)) {
#FrameworkManager::debug('DatabaseRequestHandler::render()');
			if (!empty($this->getPage->title)) Page::setTitle($this->getPage->title);
			if (!empty($this->getPage->meta_key)) Page::addMetaTag('keywords', $this->getPage->meta_key);
			if (!empty($this->getPage->meta_desc)) Page::addMetaTag('description', $this->getPage->meta_desc);
			
			if (empty($this->getPage->template_contents)) { // Load template file
				$template = Page::loadControl($this->getPage->template_src);
			} else { // Load template from text
				$template = Page::loadControlByText($this->getPage->template_contents);
			}
			
			eval( Page::getInitCode() );
						
			eval( Page::getAttachInitCode() );
						
			$counter = array();
			$script = '';

			$db_controls = PageControlLogic::getControlsByPageId($this->getPage->id);
			
			while ($get_controls = $db_controls->getNext()) {
				
				$control = PageControlLogic::buildControlByPageControlId($get_controls);

				if ($parent_control = &Page::getControlById($get_controls->placeholder)) {
					// Create hierarchal controls
					$parent_control->addControl($control);
					
					if (Page::isAdminRequest() && Roles::isUserInRole('AdmBase')) {
						if (isset($counter[$get_controls->placeholder])) $counter[$get_controls->placeholder] ++;
						else {
							$counter[$get_controls->placeholder] = 0;
							$script .= 'var ' . $get_controls->placeholder . ' = new ControlContainer(\'' . $get_controls->placeholder . '\');'."\r\n";
						}
						
						// Add Javascript for Admin
						$script .= 'var ' . $control->getOuterId() . ' = new Control(\'' . $control->getOuterId() . '\');'."\r\n";
						$script .= $control->getOuterId() . '.setPageControlId("' . $control->getFormPageControlId() . '");'."\r\n";
						$script .= $control->getOuterId() . '.setEditMode("' . $control->getEditMode() . '");'."\r\n";
						$script .= $get_controls->placeholder . '.addControl(' . $control->getOuterId() . ');'."\r\n";
					}
				}
			}
	
			Page::addScriptText($script);
		}

		$time = FrameworkManager::getTime();
		
		ob_start();
		eval( Page::getRenderCode() );
		$output = ob_get_contents();
		ob_clean();
		$output = eval(" ?>" . $output . "<?php ");
		$output = ob_get_contents();
		ob_end_clean();
		return $output;
		
		DebugManager::addMessage('after render  = '. (FrameworkManager::getTime()-$time));
		$time = FrameworkManager::getTime();
		return $output;

		return 'Database';
	}
	function getPageId() {
		if (is_object($this->getPage)) return $this->getPage->id; 
		else return false;
	}
}

?>