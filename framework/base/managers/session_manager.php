<?php
/**
 * 02/02/2010	(Robert Jones) Added $default_value parameter to SessionManager::get($name, $default_value)
 */
class SessionManager {
	var $vars;
	
	public static function &getInstance() {
		static $instances;
		if (!isset($instances[0])) {
			$instances[0] = new SessionManager();
		}
		return $instances[0];
	}
	
	public static function init() {
		session_start();
		$session_manager = &SessionManager::getInstance();
		foreach($_SESSION as $key=>$val) {
			$session_manager->vars[$key] = $val;
		}
	}
	
	public static function set($name, $value, $serialize=false) {
		// Prepare for $serialize later
		$_SESSION[SessionManager::_appizeSessionVar($name)] = $value;
		$session_manager = &SessionManager::getInstance();
		$session_manager->vars[SessionManager::_appizeSessionVar($name)] = $value;
	}
	
	public static function get($name, $default=false) {
		$session_manager = &SessionManager::getInstance();
				
		if (isset($session_manager->vars[SessionManager::_appizeSessionVar($name)])) {
			return $session_manager->vars[SessionManager::_appizeSessionVar($name)];
		} else {
			return $default;
		}
	}
	
	public static function del($name) {
		unset($_SESSION[SessionManager::_appizeSessionVar($name)]);
		$session_manager = &SessionManager::getInstance();
		unset($session_manager->vars[SessionManager::_appizeSessionVar($name)]);
	}
	
	public static function destroy() {
		session_start(); // Ensures that a session is in existence so that session_destroy does not throw an error
		$_SESSION = array();
		$session_manager = &SessionManager::getInstance();
		$session_manager->vars = array();
		session_destroy();
	}
	
	public static function getId() {
		return session_id();
	}
	
	public static function _appizeSessionVar($name) {
		return 'st' . ConfigurationManager::get('SITE_ID') . $name;
	}
}

?>
