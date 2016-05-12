<?php

class PathManager {
	var $paths = array();
	public static function &getInstance() {
		static $thisInstance;
		if (!isset($thisInstance[0]))
		{
			$thisInstance = array();
			$thisInstance[0] = &new PathManager();
		}
		return $thisInstance[0];
	}
	/*function add($shortcut, $path) {
		$_this = &PathManager::getInstance();
		$_this->paths[$shortcut] = $path;
	
	}*/
	public static function add($path) {
		$_this = &PathManager::getInstance();
		array_push($_this->paths, $path);
	}
	public static function addFirst($path) {
		$_this = &PathManager::getInstance();
		array_unshift($_this->paths, $path);
	}
	
	public static function translate($full_path) {
		$_this = &PathManager::getInstance();
		// Get any configuration values
		if (preg_match_all('/%(.+?)%/', $full_path, $matches)) {
			if (isset($matches[1])) {
				foreach($matches[1] as $match) {
					$get_value = $match;
					if ($value = ConfigurationManager::get($get_value)) {
						$full_path = str_replace('%'.$get_value.'%', $value, $full_path);
					}
				}
			}
		}
		
		if (substr($full_path, 0, 2) == '~/') {

			foreach($_this->paths as $path) {
				$length_to_replace = 2;
				$temp_path = $path . substr($full_path, $length_to_replace, strlen($full_path)-$length_to_replace);

				if (file_exists($temp_path)) return $temp_path;
			}
		} else if (file_exists($full_path)) {
			return $full_path;
		}
		return false;
	}
	
	/**
	 * Uses shortcut, e.g. ~/plugins/ to return all files within any paths, be they app, base, or custom paths
	 * @param string The directory
	 */
	public static function getAllDirFiles($dir) {
		$file_stack = array();
		
		$check_paths = array();
		if (substr($dir, 0, 2) == '~/') {
			$paths = PathManager::getPaths();
			foreach($paths as $path) {
				array_push($check_paths, $path . substr($dir, 2));		
			}
		} else {
			array_push($check_paths, $dir);
		}

		foreach($check_paths as $check_path) {
			if (file_exists($check_path)) {
				$dh = opendir($check_path);
			
				while ($file=readdir($dh)) {
					if (!in_array($file, array('.', '..'))) {
						if (filetype($check_path . $file) == 'dir') $file .= '/';
						array_push($file_stack, $check_path . $file);
					}
				}
				closedir($dh);
			}
		}
		sort($file_stack);
		return $file_stack;
	}
	
	public static function getAdminContentPath($path) {
		$base = substr(ConfigurationManager::get('DIR_WS_ADMIN_CONTENT'), 0, strlen(ConfigurationManager::get('DIR_WS_ADMIN_CONTENT'))-1);
		return $base . $path;
	}
	
	public static function getPaths() {
		$_this = &PathManager::getInstance();
		return $_this->paths;
	}
	
	public static function getPath() {
		$path_parts = parse_url($_SERVER['REQUEST_URI']);
		return $path_parts['path'];
	}
	public static function getQueryString() {
		$path_parts = parse_url($_SERVER['REQUEST_URI']);
		return (isset($path_parts['query']) ? $path_parts['query'] : '');
		#return $_SERVER['QUERY_STRING'];		
	}
	
	public static function getCurrentUrl() {
		$path = PathManager::getPath();
		$query = PathManager::getQueryString();
		if (!empty($query)) $path .= '?' . $query;
		return $path;
	}
	
	public static function getNonSecureUrl($path=null) {
		if (is_null($path)) {
			$path = PathManager::getCurrentUrl();
		}
		
		// If current page is secure, return the full non-secure URL - may remove the IF in the future if it becomes a problem for reusability
		if (Page::isSecure()) $path = 'http://' . ConfigurationManager::get('DOMAIN') . $path;
		
		return $path;
	}
	
	public static function getSecureUrl($path=null) {
		if (is_null($path)) {
			$path = PathManager::getCurrentUrl();
		}
		
		// If current page is not secure, return full secure URL - may remove the IF in the future if it becomes a problem for reusability
		if (!Page::isSecure()) $path = 'https://' . ConfigurationManager::get('DOMAIN') .$path;
		
		return $path;
	}
}


?>
