<?php

/**
 * 06/10/2009	(Robert Jones) Added configuration support for pages->location for authorization
 * 01/27/2010	(Robert Jones) Modified class to take advantage of the fact that CWI_XML_Compile::compile() now throws errors
 */
class ConfigurationManager {
	var $settings;
	var $_requestHandlers = array();
	var $_pathMappings = array(); // Used for mapping incoming URLs
	var $_pageSecureConnections = array();
	var $_locationRoles = array();
	private $configRoot;
	
	public static function getConfig() {
		$_this = &Singleton::getInstance('ConfigurationManager');
		return $_this->configRoot;
	}
	
	/**
	 * Parse out configuration variables, i.e. %DIR_WS_HOME%
	 * @access static
	 * @return string
	 */
	public static function getValueFromString($string) {
		if (is_string($string)) {
			if (preg_match_all('/%(.+?)%/', $string, $matches)) {
	
				if (isset($matches[1])) {
					
					foreach($matches[1] as $match) {
						
						$get_value = $match;
	
						if ($value = ConfigurationManager::get($get_value)) {
	
							$string = str_replace('%'.$get_value.'%', $value, $string);
	
						}
						
					}
				}
			}
		}
		return $string;
	}
	
	public static function get($name) {
		$_this = &Singleton::getInstance('ConfigurationManager');
		if (isset($_this->settings[$name])) {
			$var_value = $_this->settings[$name];

			if (preg_match_all('/%(.+?)%/', $var_value, $matches)) {

				if (isset($matches[1])) {
					
					foreach($matches[1] as $match) {
						
						$get_value = $match;

						if ($value = ConfigurationManager::get($get_value)) {
	
							$var_value = str_replace('%'.$get_value.'%', $value, $var_value);
	
						}
						
					}
				}
			}

			return $var_value;
		} else {
			return false;
		}
	}
	
	public static function set($name, $value) {
		$_this = &Singleton::getInstance('ConfigurationManager');
		$_this->settings[$name] = $value;
	}
	
	/**
	 * Add a configuration object to the site
	 */
	public static function addConfigSettings($xml_config_obj) {
		$_this = &Singleton::getInstance('ConfigurationManager');
		if (is_object($xml_config_obj) && is_a($xml_config_obj, 'CWI_XML_Traversal')) {

			/** 
			 * Add new file onto existing config stack
			 */
			
			if (is_null($_this->configRoot)) {
				$_this->configRoot = new CWI_XML_Traversal('config');
			}
			
			$xml_config_obj_children = $xml_config_obj->getChildren();
			foreach($xml_config_obj_children as $xml_config_obj_child) {
				$_this->configRoot->addChild($xml_config_obj_child);
			}
			#$_this->configRoot->addChild($xml_config_obj);
			
			// Settings
			if ($config_settings = $xml_config_obj->getPathSingle('settings')) {
			
				if ($set_vars = $config_settings->getPath('var')) {
				
					foreach($set_vars as $set_var) {
						$var_name	= $set_var->getParam('name');
						$var_value	= $set_var->getParam('value');
						
						$_this->set($var_name, $var_value);
					}
				
				}
			
			}

			if ($page_settings = $xml_config_obj->getPathSingle('pages')) {
				
				/*
				<location path="REGEX_PATH">
					<authentication>
						<allow roles="CommaSeparatedRoles" />
					</authentication>
				</location>
				*/
				if ($locations = $page_settings->getPath('location')) {
					
					foreach($locations as $location) {

						$location_path = $location->getParam('path');
						
						if ($authorization = $location->getPathSingle('authorization')) {

							if ($allow_roles = $authorization->getPath('allow')) {
								
								$roles = array();
								
								foreach($allow_roles as $allow_role) {
								
									if ($allowed_roles = $allow_role->getParam('roles')) {
										
										$param_roles = explode(',', $allowed_roles);
										foreach($param_roles as $param_role) {
											array_push($roles, trim($param_role));
										}
									
									}
									
								}
								
								$_this->addLocationRoles($location_path, $roles);
							
							}
							
						}
						
					}
				}
				
				if ($page_mappings = $page_settings->getPath('pathMappings/add')) {
					
					foreach($page_mappings as $mapping) {
						
						$_this->addPathMapping( $mapping->getParam('path'), $mapping->getParam('translate'), $mapping->getParam('requestHandler') );
						
					}
					
				}
				
				if ($request_handlers = $page_settings->getPath('requestHandlers/add')) {

					for ($i=count($request_handlers)-1; $i >= 0; $i--) {
					
						if ($path = PathManager::translate($request_handlers[$i]->getParam('classFile'))) {
							$_this->addRequestHandler($request_handlers[$i]->getParam('name'), $request_handlers[$i]->getParam('className'), $path);
						}
						
					}
					
				}
				
				if ($page_secure_connections = $page_settings->getPath('requireSecureConnection/add')) {
				
				
					foreach($page_secure_connections as $path) {
					
						$_this->addPageSecureConnection($path->getParam('path'));
					
					}
				}
				
			}

			// Retrieve Database Settings
			if ($config_database = $xml_config_obj->getPathSingle('database')) {

				if ($connections = $config_database->getPath('databaseConnections/add')) {

					// Add each database connection
					foreach($connections as $connection) {
						$key_name	= $connection->getParam('name');
						$server		= $connection->getParam('server');
						$username	= $connection->getParam('username');
						$password	= $connection->getParam('password');
						$database	= $connection->getParam('database');
						
						ConnectionManager::addConnection($key_name, new DatabaseSetting($server, $username, $password, $database));
					}
				
				}
			
			}

			// Membership	
			if ($config_membership = $xml_config_obj->getPathSingle('membership')) {

				if ($default_provider = $config_membership->getParam('defaultProvider')) {
					Membership::setDefaultProvider($default_provider);
				}
				
				if ($membership_providers = $config_membership->getPath('providers/add')) {
	
					// Add Membership Providers to Application
					foreach($membership_providers as $provider) {
						if ($class_file_param = $provider->getParam('classFile')) {
							if ($class_file_path = PathManager::translate($class_file_param)) {
								$provider->setParam('classFile', $class_file_path);
				
								$provider_config = new ProviderConfiguration();
								$provider_config->set('initialized', false);
								foreach($provider->getParams() as $param_key=>$param_value) {
									$provider_config->set($param_key, $param_value);
								}
								Membership::addProvider($provider_config);
							}
						}
					}
				}
			}


			// Role Manager
			if ($config_roles = $xml_config_obj->getPathSingle('roleManager')) {

				if ($default_provider = $config_roles->getParam('defaultProvider')) {
						Roles::setDefaultProvider($default_provider);
				}
					
				if ($role_providers = $config_roles->getPath('providers/add')) {
					
					// Add Role Providers to Application
					foreach($role_providers as $provider) {
						$provider->setParam('classFile', PathManager::translate($provider->getParam('classFile')));
		
						$provider_config = new Dictionary();
						foreach($provider->getParams() as $param_key=>$param_value) {
							$provider_config->set($param_key, $param_value);
						}
						include_once($provider->getParam('classFile'));
		
						Roles::addProvider($provider_config);
					}
				}
			}

			// Profiles
			if ($config_profiles = $xml_config_obj->getPathSingle('profile')) {
				if ($default_provider = $config_profiles->getParam('defaultProvider')) {
					Profiles::setDefaultProvider($default_provider);
				}

				if ($profile_providers = $config_profiles->getPath('providers/add')) {

					// Add Profile Profiles to Application
					foreach($profile_providers as $provider) {

						$provider->setParam('classFile', PathManager::translate($provider->getParam('classFile')));
						
						$provider_config = new Dictionary();
						foreach($provider->getParams() as $param_key=>$param_value) {
							$provider_config->set($param_key, $param_value);
						}
						if ($class_file = $provider->getParam('classFile')) {
							#if (@include_once($class_file)) {

								Profiles::addProvider($provider_config);
							#}
						}
					}
				}
			}
			
			return $xml_config_obj;
		} else {
			return false;
		}

	}
	/**
	 * Adds a configuration file to the site 
	 * @param string $config_xml_filepath The full file to the configuration file - usually ending in config.xml
	 * @param string $xml_file_tag A xml_file_tag is an abbreviated way to identify a config file (<config><configFile file="/path/to/global_config.xml" tag="global" /></config>.  Additionally, the tag is also used for caching 
	 */
	public static function addConfigFile($config_xml_filepath, $xml_file_tag='NA') {		
		$_this = &Singleton::getInstance('ConfigurationManager');

		$configuration_file = $config_xml_filepath;
		if (file_exists($configuration_file)) {
			ob_start();
			readfile($configuration_file);
			$xml_config = ob_get_contents();
			ob_end_clean();

			if (strlen($xml_config) == 0) return false;
			
			$valid_xml_object = true;
			
			FrameworkManager::loadLibrary('xml.compile');
			
			try {
				$xml_config_obj = CWI_XML_Compile::compile($xml_config);
			} catch (CWI_XML_CompileException $e) {
				$valid_xml_object = false;
			}
			
			if ($valid_xml_object && is_object($xml_config_obj) && is_a($xml_config_obj, 'CWI_XML_Traversal')) {
				/**
				 * Rename this files root tag from <config> to <configFile> so that as a <configFile> it can be added as a child to the global <config>, so
				 * <config />
				 * ... becomes ...
				 * <config>
				 *	<configFile file="$config_xml_filepath" tag="$tag" />
				 *	<configFile file="$config_xml_filepath" tag="$tag" />
				 *	...
				 * </config>
				 */
#				$xml_config_obj->setTagName('configFile');
#				$xml_config_obj->setParam('file', $config_xml_filepath);
#				$xml_config_obj->setParam('tag', $xml_file_tag);
#				echo '<hr><pre>';
#				echo $xml_config_obj->debug();
#				echo '</pre>';
				#return ConfigurationManager::addConfigSettings($xml_config_obj, $config_xml_filepath, $xml_file_tag);
				return ConfigurationManager::addConfigSettings($xml_config_obj);
			}
			
		} else { // File not found
			return false;
		}
	}
	
	
	/** 
	 *
	 *
	 * ALL FUNCTIONS BELOW HERE NEED SOME OTHER SCHEMA TO GET THE DATA IN - THIS IS SLOPPY FOR NOW
	 *
	 *
	 */
	public static function addPathMapping($path_regex, $translation, $handler) {
		$_this = &Singleton::getInstance('ConfigurationManager');
		$_this->_pathMappings[] = array(
			'path_regex' => $path_regex,
			'translation' => $translation,
			'handler' => $handler
		);
	}
	
	public static function getPathMappings() {
		$_this = &Singleton::getInstance('ConfigurationManager');
		return $_this->_pathMappings;
	}
	
	public static function addRequestHandler($name, $class, $file) {
		$_this = &Singleton::getInstance('ConfigurationManager');
		array_unshift($_this->_requestHandlers, array(
			'name'	=> $name,
			'class'	=> $class,
			'file'	=> $file
		));
	}
	
	public static function addPageSecureConnection($path_regex) {
		$_this = &Singleton::getInstance('ConfigurationManager');
		$_this->_pathSecureConnections[] = array(
			'path_regex' => $path_regex
		);
	}
	
	public static function getRequestHandlers() {
		$_this = &Singleton::getInstance('ConfigurationManager');
		return $_this->_requestHandlers;
	}
	
	public static function getRequestHandlerByName($name) {
		$_this = &Singleton::getInstance('ConfigurationManager');
		$request_handlers = $_this->_requestHandlers;
		foreach($request_handlers as $request_handler) {
			if ($request_handler['name'] == $name) return $request_handler;
		}
		return false;
	}
	
	public static function getPageSecureConnections() {
		$_this = &Singleton::getInstance('ConfigurationManager');
		return $_this->_pageSecureConnections;
	}
	
	public static function addLocationRoles($path_regex, $roles_array) {
		$_this = &Singleton::getInstance('ConfigurationManager');
		$_this->_locationRoles[] = array(
			'path_regex' => $path_regex,
			'roles' => $roles_array
		);
	}
	
	public static function getLocationRoles() {
		$_this = &Singleton::getInstance('ConfigurationManager');
		return $_this->_locationRoles;
	}

}

?>
