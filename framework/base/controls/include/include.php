<?php

class IncludeControl extends WebControl {
	var $m_file;
	
	function IncludeControl($array_init=array()) {
		WebControl::WebControl($array_init);
	}
	
	function prepareContent() {
		if ($include_file = PathManager::translate($this->getFile())) {

			$compiled_control = Page::loadControl($include_file);
			
			ob_start();
			eval($compiled_control->init_code);
			eval($compiled_control->attach_init_code);
			eval($compiled_control->render_code);
			$contents = ob_get_contents();
			ob_end_clean();
			
			$this->setRenderedContent($contents);
		}
	}
	
	function getFile() {
		if (!empty($this->m_file)) {
			return $this->m_file;
		} else return false;
	}
	
	function setFile($file_path) { $this->m_file = $file_path; }
}

?>