<?php

class FileRequestHandler extends RequestHandler {
	private $loadControlFile;
	private $loadControlCodeFile;
	private $systemPath;
	
	public function canHandleRequest() {
		$base_file_path = $this->getSystemPath() . $this->getPageRequest()->getInternalPath();
		$check_control = PathManager::translate($base_file_path);
		$check_control_code = PathManager::translate($base_file_path . '.php');
		
		if ($check_control || $check_control_code) {
			$this->loadControlFile = $check_control;
			$this->loadControlCodeFile = $check_control_code;
			return true;
		}
		return false;
	}
	function render() {

		if ($this->loadControlFile) {
			Page::loadControl($this->loadControlFile);
		}
		
		/**
		 * If there is a control code class then rendering will be passed off to that class
		 */
#FrameworkManager::debug(__class__ . '->render()');
		if ($this->loadControlCodeFile) { // Pass processing to 

			// Create page controls
			eval(Page::getInitCode());
			// Reset page init code so that we can check if additional init code has been added via the include loadControlCodeFile below
			Page::resetInitCode();
			
			// Include processing files, which allows created page controls to be modified via the control file
			include_once($this->loadControlCodeFile);
			
			// Create page controls that might have been added by the above include (usually when that file calls Page::loadControl())
			eval(Page::getInitCode());
			
			// Build hierarchy of controls

			eval(Page::getAttachInitCode());

// onPreProcessCode should go here

			ob_start();
			eval(Page::getRenderCode());
			$output = ob_get_contents();
			ob_clean();
			$eval = eval(" ?>".$output."<?php ");
			$output = ob_get_contents();
			ob_end_clean();

			return $output;
		/**
		 * Otherwise this function will handle rendering directly
		 */
		} else {

			eval( Page::getInitCode() );
			eval( Page::getAttachInitCode() );
			ob_start();
			eval( Page::getRenderCode() );
			$output = ob_get_contents();
			ob_clean();
			$eval = eval(" ?>".$output."<?php ");
			$output = ob_get_contents();
			ob_end_clean();
			return $output;
		}

	}
	
	public function getSystemPath() {
		$file_path = $this->systemPath;
		if (is_null($file_path)) $file_path = '~/pages';
		if (substr($file_path, -1) == '/') $file_path = substr($file_path, 0, -1);
		return $file_path;
	}
	public function setSystemPath($system_path) {
		$this->systemPath = $system_path;
	}

}

?>