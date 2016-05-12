<?php
/**
 * 01/27/2010	(Robert Jones) Added new second parameter "tag" to all instances of ConfigurationManager::addConfigFile()
 * 02/02/2010	(Robert Jones) Added isSiteInitialized() to determine whether the site/app is ready to run.  This was primarily added for the CWI_MANAGER_CacheManager so that it will not store certain initialization values permanently until the site is up
 * 04/26/2010	(Robert Jones) Added a return value for all load* methods so that the methods will return true of false, depending on whether or not the file was successfully loaded
 */
// Log levels mimic Unix structure
define('LOGLEVEL_EMERGENCY', 'emerg'); // Emergencies - system is unusable
define('LOGLEVEL_ALERT', 'alert'); // Action required
define('LOGLEVEL_CRITICAL', 'crit');
define('LOGLEVEL_ERROR', 'error');
define('LOGLEVEL_WARNING', 'warn');
define('LOGLEVEL_NOTICE', 'notice');
define('LOGLEVEL_INFO', 'info');
define('LOGLEVEL_DEBUG', 'debug');

class FrameworkManager {
	var $_siteId;
	/**
	 * Get Singleton
	 */
	public static function getInstance() { 
		static $instances;
		if (!isset($instances[0])) {
			$instances[0] = new FrameworkManager();
		}
		return $instances[0];
	}
	
	/**
	 * Initialize
	 */
	public static function init() {
#echo __class__ . '->init() begin usage: ' . number_format(memory_get_usage()) . '<br />';
		
		// Base for all files
		$dir_fs_framework = dirname(dirname(dirname(__FILE__))) . '/';
		
		// Framework Base
		$dir_fs_framework_base	= $dir_fs_framework . 'base/';

		// Domain name - framework app files
		$domain = '';
		if (isset($_SERVER['SERVER_NAME']) && !empty($_SERVER['SERVER_NAME'])) {
			$domain = $_SERVER['SERVER_NAME'];
		} else if (isset($_SERVER['HTTP_HOST']) && !empty($_SERVER['HTTP_HOST'])) {
			$domain = $_SERVER['HTTP_HOST'];
		} else die("We'll be right back!\n<!-- // Error: Domain Not Initialized // -->");
		#if (substr($domain, 0, 4) == 'www.') $domain = substr($domain, 4);
		
		// Domain
		#$domain_key = str_replace('.', '_', $domain);
		// if (substr($domain_key, 0, 4) == 'www_') $domain_key = substr($domain_key, 4);
		#define('DOMAIN_KEY', $domain_key);
		
		#$dir_fs_framework_app	= $dir_fs_framework . 'sites/' . $domain_key . '/';

		// Define framework directories
		define('DIR_FS_FRAMEWORK_BASE',	$dir_fs_framework_base);
		#define('DIR_FS_FRAMEWORK_APP',	$dir_fs_framework_app);

		#if (!file_exists(DIR_FS_FRAMEWORK_APP)) die("Thank you for visiting our site.  At this time we are currently loading the latest version of our website software.  Please check back shortly.");

		define('OBJECT_TYPE_CATEGORY',		1);
		define('OBJECT_TYPE_PRODUCT',		2);
		define('OBJECT_TYPE_SKU',		3);
		define('OBJECT_TYPE_LISTING',		4);

		// Site Home
		$dir_ws_home = '';
		if (isset($_SERVER["SCRIPT_NAME"]) && !empty($_SERVER["SCRIPT_NAME"])) $dir_ws_home = dirname($_SERVER["SCRIPT_NAME"]);
		else if (isset($_SERVER["PHP_SELF"]) && !empty($_SERVER["PHP_SELF"])) $dir_ws_home = dirname($_SERVER["PHP_SELF"]);
		if (empty($dir_ws_home)) $dir_ws_home = '/';
#echo __class__ . '->init() before library usage: ' . number_format(memory_get_usage()) . '<br />';
		// Load Path Manager
		include_once(DIR_FS_FRAMEWORK_BASE . 'managers/path_manager.php');
#echo __class__ . '->init() after path manager usage: ' . number_format(memory_get_usage()) . '<br />';
		#PathManager::add(DIR_FS_FRAMEWORK_APP);
		PathManager::add(DIR_FS_FRAMEWORK_BASE);

		/**
		 * Load required libraries
		 */
#echo __class__ . '->init() before basics usage: ' . number_format(memory_get_usage()) . '<br />';
		FrameworkManager::loadLibrary('basics');
#echo __class__ . '->init() after basics usage: ' . number_format(memory_get_usage()) . '<br />';

#echo 'Basics file size: ' . number_format(strlen(file_get_contents('/var/www/vhosts/athenacms.com/framework/base/libraries/basics.php'))) . '<br />';
#echo '<div style="margin-top:100px;">&nbsp;</div>';
#ini_set('display_errors', 1);
#error_reporting(E_ALL);
		FrameworkManager::loadLibrary('controls');
#echo __class__ . '->init() after controls usage: ' . number_format(memory_get_usage()) . '<br />';
		FrameworkManager::loadManager('connection');
#echo __class__ . '->init() after connection: ' . number_format(memory_get_usage()) . '<br />';		
		FrameworkManager::loadLibrary('compilers');
#echo __class__ . '->init() after compilers: ' . number_format(memory_get_usage()) . '<br />';		

		FrameworkManager::loadLibrary('database');
#echo __class__ . '->init() after database: ' . number_format(memory_get_usage()) . '<br />';		
		FrameworkManager::loadLibrary('pages');
#echo __class__ . '->init() after library usage: ' . number_format(memory_get_usage()) . '<br />';

		/**
		 * Load main configuration files
		 */
		FrameworkManager::loadManager('configuration');
		ConfigurationManager::set('DOMAIN', $domain);
		
		#ConfigurationManager::set('DIR_FS_FRAMEWORK_APP', DIR_FS_FRAMEWORK_APP);
		ConfigurationManager::set('DIR_FS_FRAMEWORK', $dir_fs_framework);
		ConfigurationManager::set('DIR_FS_FRAMEWORK_BASE', DIR_FS_FRAMEWORK_BASE);
		ConfigurationManager::set('DIR_FS_HOME', $_SERVER['DOCUMENT_ROOT'] . '/');
		
		$cache_path = ConfigurationManager::get('DIR_FS_FRAMEWORK') . 'sites/global/tmp/cache/';
		$cache_config_base = $cache_path . 'config_base.xml.cache';
		$cache_config_global = $cache_path . 'config_global.xml.cache';
		
		if (isset($_GET['nocache'])) $is_framework_caching_enabled = false; // Disable cache if "nocache" is in the query string
		else $is_framework_caching_enabled = is_writable($cache_path);
		
		$active_cached_configs = false;
		$max_cache_age = 24 * 60 * 60; // 24 hours
#echo __class__ . '->init() before is_framework_caching_enabled: ' . number_format(memory_get_usage()) . '<br />';
		if ($is_framework_caching_enabled) {
			try {
				$active_cached_configs = true;
				if ($active_cached_configs && file_exists($cache_config_base)) {
					$last_update = time() - filemtime($cache_config_base);
					if ($last_update > $max_cache_age) {
						$active_cached_configs = false;
					} else {
						$cache_config_base_contents = @file_get_contents($cache_config_base);
						$config_base = unserialize($cache_config_base_contents);
						unset($cache_config_base_contents); // Removes more memory faster
						if (is_object($config_base) && is_a($config_base, 'CWI_XML_Traversal')) { // Make sure object is valid
							// Valid
						} else {
							$active_cached_configs = false;
						}
					}
				} else $active_cached_configs = false;
				if ($active_cached_configs && file_exists($cache_config_global)) {
					$last_update = time() - filemtime($cache_config_global);
					if ($last_update > $max_cache_age) {
						$active_cached_configs = false;
					} else {
						$config_global = unserialize(@file_get_contents($cache_config_global));
						
						if (is_object($config_global) && is_a($config_global, 'CWI_XML_Traversal')) { // Make sure object is valid
							// Valid
						} else {
							$active_cached_configs = false;
						}
					}
				} else $active_cached_configs = false;
				
			} catch (Exception $e) {
				// Error
				$active_cached_configs = false;
			}
			
		}
#echo __class__ . '->init() before configs: ' . number_format(memory_get_usage()) . '<br />';
		if ($active_cached_configs) {
			$config_base = ConfigurationManager::addConfigSettings($config_base); // Global configuration for framework
			$config_global = ConfigurationManager::addConfigSettings($config_global); // Global configuration for installation
		} else {
			$config_base = ConfigurationManager::addConfigFile(ConfigurationManager::get('DIR_FS_FRAMEWORK_BASE') . 'config/config.xml', 'base'); // Global configuration for framework
			$config_global = ConfigurationManager::addConfigFile(ConfigurationManager::get('DIR_FS_FRAMEWORK') . 'sites/global/config/config.xml', 'global'); // Global configuration for installation
		}
#echo __class__ . '->init() after configs: ' . number_format(memory_get_usage()) . '<br />';
		/**
		 * Only cache if caching is enabled and we are not using a currently valid cached version of the config (!$active_cached_configs)
		 */
		if ($is_framework_caching_enabled) {
			@file_put_contents($cache_config_base, serialize($config_base));
			@file_put_contents($cache_config_global, serialize($config_global));
		}
		// Initialized Session Manager
		FrameworkManager::loadManager('session');
		SessionManager::init();
		
		// Initialize Message Manager
		FrameworkManager::loadManager('message');
		MessageManager::init();
#echo __class__ . '->init() before initializeSite usage: ' . number_format(memory_get_usage()) . '<br />';		
		FrameworkManager::_initializeSite();
#echo __class__ . '->init() end usage: ' . number_format(memory_get_usage()) . '<br />';
	}
	
	/**
	 * Builds the file base for loadManager, loadLibrary, loadData, loadStruct, loadLogic, etc.
	 *
	 * @param string current_base The prepended base, usually a system path, i.e. /var/home/.../file.php or ~/libraries/
	 * @param string key The text value that is insert into the middle of the path, i.e. ~/libraries/{$key}.  If the value includes a directory slash, e.g. "/" then this will be converted to a plugin
	 * @param string append The value to be appended to the end of the string
	 */
	public static function checkKeyForPaths($current_base, &$key) {
		// PLUGINS
		$plugin = '';
		$keys = explode('/', $key, 2);
		if (count($keys) > 1) {
			$current_base = '/plugins/' . $keys[0] . $current_base;
			$key = $keys[1];
		}
		// PATHS
		$paths = explode('.', $key);
		$key = $paths[count($paths)-1];
		array_pop($paths);
		if (count($paths) > 0) {
			$current_base .= implode('/', $paths) . '/';
		}
		
		return $current_base;
	}
	
	public static function checkForAdditionalPaths($current_base, &$key) {

	}
	
	/**
	 * Loads a plugin - not yet implemented
	 */
	public static function loadPlugin($plugin_name) {
		/**
		 * 1. Check whether plugin has already been loaded
		 * 2. If plugin has not already been loaded, load its config file
		 */
		$const_name = 'PLUGIN_' . $plugin_name;
		if (!defined($const_name)) {
			define($const_name, 'loaded');
			$file_name = '~/plugins/' . $plugin_name . '/config/config.xml';
			$valid_xml = true;
			try {
				$xml = CWI_XML_Compile::compile( file_get_contents( PathManager::translate($file_name) ) );
			} catch (CWI_XML_CompileException $e) {
				$valid_xml = false;
			}
			if ($valid_xml) {
				// Do something;
			}
		}
		
		return true;
	}
	public static function loadLibrary($library_name) { // Static function
		$file_base = FrameworkManager::checkKeyForPaths('/libraries/', $library_name);
		$file_name = '~' . $file_base . $library_name . '.php';
		if ($real_path = PathManager::translate($file_name)) {
			return include_once($real_path);
		} else {
			FrameworkManager::log(LOGLEVEL_WARNING, 'FrameworkManager::loadLibrary() failed to load: ' . $file_name);
			return false;
		}
	}
	public static function loadManager($manager_name) { // Static function
		$file_base = FrameworkManager::checkKeyForPaths('/managers/', $manager_name);
		$file_name = '~' . $file_base . $manager_name . '_manager.php';
		if ($real_path = PathManager::translate($file_name)) {
			return include_once($real_path);
		} else {
			FrameworkManager::log(LOGLEVEL_WARNING, 'FrameworkManager::loadManager() failed to load: ' . $file_name);
			return false;
		}
	}
	public static function loadLogic($logic_name) {
		$file_base = FrameworkManager::checkKeyForPaths('/logic/', $logic_name);
		$file_name = '~' . $file_base . $logic_name . '/' . $logic_name . '.php';
		if ($real_path = PathManager::translate($file_name)) {
			return include_once($real_path);
		} else {
			FrameworkManager::log(LOGLEVEL_WARNING, 'FrameworkManager::loadLogic() failed to load: ' . $file_name);
			return false;
		}
	}
	public static function loadStruct($model_name) {
		$file_base = FrameworkManager::checkKeyForPaths('/data/', $model_name);
		$file_name = '~' . $file_base . $model_name . '/' . $model_name . '_structure.php';
		if ($real_path = PathManager::translate($file_name)) {
			include_once($real_path);
		} else {
			FrameworkManager::log(LOGLEVEL_WARNING, 'FrameworkManager::loadStruct() failed to load: ' . $file_name);
			return false;
		}
	}
	public static function loadDAO($dao_name) {
		$file_base = FrameworkManager::checkKeyForPaths('/data/', $dao_name);
		$file_name = '~' . $file_base . $dao_name . '/' . $dao_name . '_dao.php';
		if ($real_path = PathManager::translate($file_name)) {
			return include_once($real_path);
		} else {
			FrameworkManager::log(LOGLEVEL_WARNING, 'FrameworkManager::loadDAO() failed to load: ' . $file_name);
			return false;
		}
	
	}
	public static function loadControl($control_name) {
		$file_base = FrameworkManager::checkKeyForPaths('/controls/', $control_name);
		$file_name = '~' . $file_base . $control_name . '/'. $control_name . '.php';
		if ($real_path = PathManager::translate($file_name)) {
			include_once($real_path);
		} else {
			FrameworkManager::log(LOGLEVEL_WARNING, 'FrameworkManager::loadControl() failed to load: ' . $file_name);
			return false;
		}
	}
	
	public static function getTime() {
		$time = microtime();
		$time = explode(" ", $time);
		$time = $time[1] + $time[0];
		return $time;
	}
	
	public static function isSiteInitialized() {
		if (ConfigurationManager::get('SITE_ID')) return true; else return false;
	}
	
	public static function _initializeSite() {
		FrameworkManager::loadLogic('site');
		
		$domain = ConfigurationManager::get('DOMAIN');
		if (substr($domain, 0, 4) == 'www.') $domain = substr($domain, 4);
		if (!$site = SiteLogic::getSiteByDomain($domain) ) die("We'll be right back!\n<!-- // Error: Unable to Initialize Site.  " . $domain . " was not found. // -->");
		
		// Site Values
		ConfigurationManager::set('SITE_ID', $site->id);
		ConfigurationManager::set('SITE_KEY', strtolower($site->key));
		ConfigurationManager::set('SITE_NAME', $site->name);
		ConfigurationManager::set('SITE_ENVIRONMENT', $site->environment); // Generally production, staging, or development
		
		if (in_array(ConfigurationManager::get('SITE_ENVIRONMENT'), array('staging','development'))) {
			ini_set('display_errors', 1);
			error_reporting(E_ALL);
		} else {
			ini_set('display_errors', 0);
		}
		
		ConfigurationManager::set('DIR_FS_FRAMEWORK_APP', ConfigurationManager::get('DIR_FS_FRAMEWORK') . 'sites/' . ConfigurationManager::get('SITE_KEY') . '/');
		//if (!ConfigurationManager::addConfigFile(ConfigurationManager::get('DIR_FS_FRAMEWORK_APP') . 'config/config.xml', 'app')) die("We'll be right back!\n<!-- // Error: Unable to Load Site Configuration // -->");
		if (ConfigurationManager::addConfigFile(ConfigurationManager::get('DIR_FS_FRAMEWORK_APP') . 'config/config.xml', 'app')) PathManager::addFirst(ConfigurationManager::get('DIR_FS_FRAMEWORK_APP'));
		
		return true;
	}
	/**
	 * Logs a message to a framework temp log
	 * @param string $log_level The log level of the message to be stored.
	 * @param string $message The message to be stored to the log.
	 * @return boolean Whether or not the message was stored.  Returns false if either the message is not within the system_log_level, or if the file cannot be written to
	 */
	public static function log($log_level, $message=null) {
		$system_log_level = ConfigurationManager::get('LOG_LEVEL', LOGLEVEL_EMERGENCY);
		$track_log_levels = array();
		
		switch ($system_log_level) {
			case LOGLEVEL_EMERGENCY:
				$track_log_levels = array(LOGLEVEL_EMERGENCY);
				break;
			case LOGLEVEL_ALERT:
				$track_log_levels = array(LOGLEVEL_EMERGENCY, LOGLEVEL_ALERT);
				break;
			case LOGLEVEL_CRITICAL:
				$track_log_levels = array(LOGLEVEL_EMERGENCY, LOGLEVEL_ALERT, LOGLEVEL_CRITICAL);
				break;
			case LOGLEVEL_ERROR:
				$track_log_levels = array(LOGLEVEL_EMERGENCY, LOGLEVEL_ALERT, LOGLEVEL_CRITICAL, LOGLEVEL_ERROR);
				break;
			case LOGLEVEL_WARNING:
				$track_log_levels = array(LOGLEVEL_EMERGENCY, LOGLEVEL_ALERT, LOGLEVEL_CRITICAL, LOGLEVEL_ERROR, LOGLEVEL_WARNING);
				break;
			case LOGLEVEL_NOTICE:
				$track_log_levels = array(LOGLEVEL_EMERGENCY, LOGLEVEL_ALERT, LOGLEVEL_CRITICAL, LOGLEVEL_ERROR, LOGLEVEL_WARNING, LOGLEVEL_NOTICE);
				break;
			case LOGLEVEL_INFO:
				$track_log_levels = array(LOGLEVEL_EMERGENCY, LOGLEVEL_ALERT, LOGLEVEL_CRITICAL, LOGLEVEL_ERROR, LOGLEVEL_WARNING, LOGLEVEL_NOTICE, LOGLEVEL_INFO);
				break;
			case LOGLEVEL_DEBUG:
				$track_log_levels = array(LOGLEVEL_EMERGENCY, LOGLEVEL_ALERT, LOGLEVEL_CRITICAL, LOGLEVEL_ERROR, LOGLEVEL_WARNING, LOGLEVEL_NOTICE, LOGLEVEL_INFO, LOGLEVEL_DEBUG);
				break;			
		}
		
		if (in_array($log_level, $track_log_levels)) {
			$log_file = ConfigurationManager::get('DIR_FS_TMP') . 'dump.log';
			if ($fp = @fopen($log_file, 'a+')) {
				$log_message = date('Y-m-d H:i:s') . ' [log_level=' . $log_level . '] ';
				if ($user = Membership::getUser()) {
					$log_message .= '[membership_id=' .$user->getId() . '] ';
				}
				$log_message .= $message;
				$log_message .= "\n";
				fwrite($fp, $log_message, strlen($log_message));
				fclose($fp);
				return true;
			}
			
		}
		return false;
	}
	/**
	 * A shorthand method for calling FrameworkManager::log(LOGLEVEL_DEBUG, $message)
	 * @param string $message
	 * @return boolean Whether or not the message can be saved.  See FrameworkMananager::log()
	 */
	public static function debug($message) {
		return FrameworkManager::log(LOGLEVEL_DEBUG, $message);
	}
}

?>
