<?php
/**
 * Change Log
 * 04/01/2009	[Robert Jones] Modified addConnection()
 *		Changed addConnection so that it resets $this->connection[$connection_name] in the event that a connection has already been established under that $connection_name
 * 		The change was required because the FrameworkManager first creates a database connection to retrieve information about a site to make sure it is valid.  It then loads
 *		the site configuration file, which generally overwrites one or more (default) connection settings.  If we do not reset the $connection_name within $this->connections,
 *		then the old connection is used, which creates a problem when the actual site is stored in a different database than the core "sites" table.
 * 02/01/2010	(Robert Jones) Added DatabaseManager::isTableDefined($table_name) to check if a table name has been defined by the configuration
 * 02/01/2010	(Robert Jones) Added DatabaseManager::getTablePrefix()
 * 05/11/2010	(Robert Jones) Removed setTablePrefix and changed getTablePrefix to pull the value from  ConfigurationManager::getConfig()
 * 05/14/2010	(Robert Jones) Added getTableKey() to lookup a table's key by its physical table name
 */
class DatabaseSetting {
	var $host, $username, $password, $database;
	function __construct($host, $username, $password, $database) {
		$this->host = $host;
		$this->username = $username;
		$this->password = $password;
		$this->database = $database;
	}
}
class ConnectionManager {
	var $databases = array();
	var $connections = array();
	var $connection_configs = array();
	var $defaultConnectionName = 'default';
	
	public static function &getInstance() {
		static $instance;
		if (!isset($instance[0])) {
			$instance[0] = new ConnectionManager();
		}
		return $instance[0];
	}
	public static function getConnection($connection_name=null) {
		$_this = &ConnectionManager::getInstance();
		if (null === $connection_name) $connection_name = $_this->defaultConnectionName;

		if (!isset($_this->connections[$connection_name]) && isset($_this->connection_configs[$connection_name])) {
			$_this->connections[$connection_name] = mysqli_connect(
				$_this->connection_configs[$connection_name]->host,
				$_this->connection_configs[$connection_name]->username,
				$_this->connection_configs[$connection_name]->password,
				$_this->connection_configs[$connection_name]->database
			);
		}

		return $_this->connections[$connection_name];
	}
	public static function addConnection($connection_name, $database_setting) {
		$_this = &ConnectionManager::getInstance();
		
		/**
		 * If a connection already exists under this $connection_name, then it needs to be killed/reset
		 */
		ConnectionManager::_killConnection($connection_name);
		
		$_this->connection_configs[$connection_name] = $database_setting;
		return true;
	}
	
	public static function _killConnection($connection_name) {
		$_this = &ConnectionManager::getInstance();
		if (isset($_this->connections[$connection_name])) {
			mysqli_close($_this->connections[$connection_name]);
			unset($_this->connections[$connection_name]);
		}
	}
}

class DatabaseManager {
	var $m_tables = array();
	var $m_tablePrefix;
	public static function &getInstance() {
		static $instance;
		if (!isset($instance[0])) {
			$instance[0] = new DatabaseManager();
		}
		return $instance[0];
	}
	/**
	 * Gets the global table prefix to be used on all tables.  Uses lazy loading so that information is only loaded once it is requested.
	 */
	function getTablePrefix() {
		$_this = &DatabaseManager::getInstance();
		
		$table_prefix = '';
		$xml_config = ConfigurationManager::getConfig();
		if ($xml_table_sections = $xml_config->getPath('database/tables')) {
			foreach($xml_table_sections as $xml_table_section) {
				if ($prefix = $xml_table_section->getParam('prefix')) {
					$table_prefix = $prefix;
				}
			}
		}
		return $table_prefix;
		return $_this->m_tablePrefix;
	}
	/*
	function setTablePrefix($prefix) {
		$_this = &DatabaseManager::getInstance();
		$_this->m_tablePrefix = $prefix;
	}
	*/

	function isTableDefined($table_key) {
		$_this = &DatabaseManager::getInstance();
		return isset($_this->m_tables[$table_key]);
	}
	
	public static function getTable($table_key) {
		$_this = &DatabaseManager::getInstance();
		$table_name = null;
		
			$xml_config = ConfigurationManager::getConfig();
			if ($xml_tables = $xml_config->getPath('database/tables/add[@name="' . $table_key . '"]')) {
				$use_global_prefix = true;
				foreach($xml_tables as $xml_table) {
					if ($xml_table->getParam('useTablePrefix')) {
						 $use_global_prefix = !($table->getParam('useGlobalPrefix')=='false');
					}
					if ($table_value = $xml_table->getParam('value')) {
						$table_name = $table_value;
						if ($use_global_prefix) {
							$table_name = $_this->getTablePrefix() . $table_name;
						}
					}
				}
			}
		if (is_null($table_name)) return $table_key;
		else return $table_name;
	}
	function getTableKey($table_name) {
		$_this = &DatabaseManager::getInstance();
		$xml_config = ConfigurationManager::getConfig();
		// Check the obviouos first
		if ($xml_table = $xml_config->getPathSingleLast('database/tables/add[@value="' . $table_name . '"]')) {
			return $xml_table->getParam('name');
		// Then check if a global prefix exists and remove that from the search
		} else {
			$prefix = $_this->getTablePrefix();
			if (!empty($prefix)) {
				if (substr($table_name, 0, strlen($prefix)) == $prefix) { // Make sure the requested table name has the same prefix as the global prefix
					$check_table_name = substr($table_name, strlen($prefix));
					
					if ($xml_table = $xml_config->getPathSingleLast('database/tables/add[@value="' . $check_table_name . '"]')) {
						return $xml_table->getParam('name');
					}
				}
			}
		}
		return false;
	}
	/*
	function addTable($table_key, $table_name, $use_global_prefix) {
		$_this = &DatabaseManager::getInstance();
		$_this->m_tables[$table_key] = array(
			'table_name' => $table_name,
			'use_global_prefix' => $use_global_prefix
		);
	}
	*/
}