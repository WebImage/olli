<?php

FrameworkManager::loadDAO('control');
class ControlLogic {
	public static function getControlById($control_id) {
		$control_dao = new ControlDAO();
		return $control_dao->load($control_id);
	}
	public static function getAllControls() {
		$control_dao = new ControlDAO();
		return $control_dao->getAllControls();
	}
	public static function save($control_struct) {
		$control_dao = new ControlDAO();
		return $control_dao->save($control_struct);
	}
	
	public static function getCompiledControl($control_file) {
		// Load required libraries
		FrameworkManager::loadLibrary('xml.compile');
		
		// Get real path to file
		$control_file = PathManager::translate($control_file);
		
		// Read control file contents
		$control_contents = '';
		if ($fp = fopen(PathManager::translate($control_file), 'r')) {
			while ($read = fread($fp, 1024)) {
				$control_contents .= $read;
			}
			fclose($fp);
		}
		
		// Compile Control
		$control_object = CompileControl::compile($control_contents);
		return $control_object;
	}
	// Loads, compiles, and returns the text of a control file (ending in .html).  Automatically checks if a .html.php file exists for processing
	public static function getCompiledControlContents($control_file) {
		$control_object = ControlLogic::getCompiledControl($control_file);
		
		$output = '';
		ob_start();
		eval($control_object->init_code);
		
		if ($control_file_code_src = PathManager::translate($control_file . '.php')) {
			include($control_file_code_src);
		}
		
		eval($control_object->attach_init_code);
		eval($control_object->render_code);
		$output = ob_get_contents();
		ob_end_clean();
		return $output;
	}

}

?>