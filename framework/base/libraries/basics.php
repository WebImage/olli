<?php
/**
 * Revision History
 * 04/09/2009	(Robert Jones) changed getNext() to reset the index after it has reached the last entry
 * 02/01/2010	(Robert Jones) added ProviderDictionary class which will need to replace ProviderCollection
 * 05/11/2010	(Robert Jones) Modified Membership::addProvider() to lazily add providers without initializing
 */
/**
 * Allows an array to be accessed as if it were a collection/iteration of objects
 */
interface ICollection {
	/**
	 * Add an item to the collection stack
	 * @param mixed $list_item any type of simple or complex object that can be added to the stack
	 * @access public
	 * @return void
	 */
	public function add($list_item);
	/**
	 * Insert an item at the top of the stack
	 * @param mixed $list_item any type of simple or complex object that can be insert into the top of the stack
	 * @access public
	 * @return void
	 */
	public function insert($list_item);
	/**
	 * Resets the collection to empty
	 * @access public 
	 * @return void
	 */
	public function clear();
	/**
	 * Get the number of elements currently in the collection
	 * @access public
	 * @return int the number of items in the collection
	 */
	public function getCount();
	/**
	 * Get the internal index (0-based) of the currently selected item
	 * @access public
	 * @return int the current index (0-based)
	 */
	public function getCurrentIndex();
	/**
	 * Sets the current index (0-based) / internal counter
	 * @param int $index the index to be set
	 * @access public
	 * @return void
	 **/
	public function setCurrentIndex($index);
	/**
	 * Removes an element at the specified index
	 * @param int $index the index to remove an item at
	 * @access public
	 * @return void
	 */
	public function removeAt($index);
	/**
	 * Resets an index back to 0
	 * @access public
	 * @return void
	 */
	public function resetIndex();
	/**
	 * Get the object at the index specified
	 * @param int $index the index at which to get the associated object
	 * @access public
	 * @return mixed the object at the specified index
	 */
	public function getAt($index);	
	/**
	 * Sets the object at the specified index
	 * @param int $index the index at which the new item will be set (overwrites an object if it is exists)
	 * @param mixed $list_item_value the object to set at the specified index
	 * @access public
	 * @return void
	 */
	public function setAt($index, $list_item_value);
	/**
	 * Returns an array of all of the objects associated with this collection
	 * @accesss public
	 * @return array of mixed objects
	 */
	public function &getAll();
	/**
	 * Get the next object by increasing the internal index by 1
	 * @access public
	 * @return mixed|boolean returns mixed if an object exists at the next index, or false if the current index is the last object in the collection
	 */
	public function getNext();
	/**
	 * Tests whether an object exists at the next index 
	 * @access public
	 * @return boolean true if another object exists at the next index, or false if the current object is the last object, or false if there are not any objects in the collection
	 */
	public function hasNext();
	/**
	 * Merge another collection into this collection
	 * @param Collection another collection to be merged
	 * @access public
	 * @return mixed (same as if getAll() was called after the merge is complete
	 */
	public function merge($collection);
}
/**
 * 05/31/2009	(Robert Jones) Added setAt($index, $value) - not sure why this wasn't added originally
 * 02/05/2010	(Robert Jones) Added merge($collection)
 * 02/05/2010	(Robert Jones) Changed $lst, and $current_index properties to be private (instead of var)
 * 02/17/2010	(Robert Jones) Added DictionaryField and DictionaryFieldCollection classes so that Dictionary can take advantage of getAll() and return useful objects
 */
class Collection implements ICollection { // Implements ICollection
	private $lst = array();
	private $current_index = -1;
	
	public function add($list_item) { $this->lst[] = $list_item; }
	public function insert($list_item) { array_unshift($this->lst, $list_item); }
	public function clear() { $this->lst = array(); } // Removes all controls
	public function getCount() { return count($this->lst);} // Returns total controls
	public function getCurrentIndex() { return $this->current_index; }
	public function setCurrentIndex($index) { $this->current_index = $index; }
	public function removeAt($index) { // Remove control at (int) index
		if (isset($this->lst[$index])) array_splice($this->lst, $index, 1);
		if ($this->getCurrentIndex() >= $index) $this->setCurrentIndex($index-1);
	}
	public function resetIndex() { $this->current_index = -1; }
	public function getAt($index) {
		if (isset($this->lst[$index])) { 
			return $this->lst[$index];
		} else return false;
	}
	
	public function setAt($index, $list_item_value) {
		$this->lst[$index] = $list_item_value;
	}
	
	public function &getAll() { return $this->lst; }
	public function getNext() {
		$next_index = $this->getCurrentIndex() + 1;
		if ($this->hasNext()) {
			$this->setCurrentIndex($next_index);
			return $this->lst[$next_index];
		} else {
			$this->resetIndex(); // resets the index so that this object can be used again
			return false;
		}
	}
	public function hasNext() {
		$next_index = $this->current_index + 1;
		return (isset($this->lst[$next_index]));
	}
	/**
	 * Merge another collection into this collection
	 * @param Collection
	 */
	public function merge($collection) {
		if (!is_a($collection, 'Collection')) throw new Exception('Invalid type passed to Collection::merge($collection).');
		$this->lst = array_merge($this->lst, $collection->lst);
		return $this->getAll();
	}
	
}

#class IDictionary implements ICollection {}
//class Dictionary extends ICollection {
class DictionaryField {
	private $key, $definition;
	public function __construct($key, $definition) {
		$this->key = $key;
		$this->definition = $definition;
	}
	public function getKey() { return $this->key; }
	public function getDefinition() { return $this->definition; }
}
class DictionaryFieldCollection extends Collection {}
class Dictionary { // extends  IDictionary {
	private $lst = array();
	function Dictionary($init_array=null) { // Must be an associative array
		$this->mergeDictionary($init_array);
	}
	function set($key, $value) {
		$this->lst[$key] = $value;
	}
	function get($key) {
		if (isset($this->lst[$key])) return $this->lst[$key];
		else return false;
	}
	function getAll() {
		$dictionary_fields = new DictionaryFieldCollection();
		foreach($this->lst as $key=>$definition) {
			$dictionary_field = new DictionaryField($key, $definition);
			$dictionary_fields->add($dictionary_field);
		}
		return $dictionary_fields;
	}
	function mergeDictionary($dictionary_or_array) {
		if (is_a($dictionary_or_array, 'Dictionary')) {
			$array = $dictionary_or_array->lst;
		} else if (is_array($dictionary_or_array)) {
			$array = $dictionary_or_array;
		} else {
			return false;
		}
		
		foreach($array as $key=>$value) {
			$this->set($key, $value);
		}
	}
}

class Singleton {
	public static function &getInstance ($class) {
		static $instances = array();  // array of instance names
	
		if (!array_key_exists($class, $instances)) {
			$instances[$class] = new $class;
		}
		$instance =& $instances[$class];
		
		return $instance;
	
	}
}
/**
 * The options that the provider was initialized with
 */
class ProviderConfiguration extends Dictionary {}

class ProviderBase {
	private $name; // String
	private $config; // ProviderDictionary
	
	/**
	 * Not needed for implementation:
	 *
	 *	var $m_name; // Name this provider will be referenced by
	 *	var $m_classFile; // Physical location of class file
	 *	var $m_className; // Class name
	 *	var $m_applicationName; // The application this provider is associated with
	 *
	 *	function ProviderBase($name, $class_file, $class_name, $application_name) {
	 *		$this->m_name = $name;
	 *		$this->m_classFile = PathManager::translate($class_file);
	 *		$this->m_className = $class_name;
	 *		$this->m_applicationName = $application_name;
	 *	}
	 */
	function init($name, $config=null) {
		$this->name = $name;
		if (is_null($config) || (is_object($config) && is_a($config, 'ProviderDictionary'))) $config = new ProviderDictionary();
		$this->config = $config;
		return true;
	}
	function getName() { return $this->name; }
	public function getConfigValue($name) { return $this->config->get($name); }
	public function setConfigValue($name, $value) { $this->config->set($name, $value); }
}

class ProviderCollection extends Dictionary {}
class ProviderDictionary extends Dictionary {}
class LazyProviderDictionary extends ProviderDictionary {
	public function set($key, $lazy_provider)
	{
		$this->_set($key, $lazy_provider);
	}
	private function _set($key, LazyProvider $lazy_provider)
	{
		parent::set($key, $lazy_provider);
	}
}
/**
 * Used as a quick fix for implementing lazy initialization of providers
 */
class LazyProvider {
	private $config;
	private $initializedClass;
	public function __construct(ProviderConfiguration $config, $initialized_class=null) {
		$this->config = $config;
		$this->initializedClass = $initialized_class;
	}
	public function getInitializedClass() {
		if (is_null($this->initializedClass)) {
			$class_file = $this->config->get('classFile');
			$class_name = $this->config->get('className');
			include_once($class_file);
			$this->initializedClass = new $class_name;
			$this->initializedClass->init($this->config->get('name'), $this->config);
		}
		return $this->initializedClass;
	}
}
class ProviderManager {
	var $m_defaultProvider;
	var $m_provider;
	var $m_providers = array(); // Array of ProviderCollection

	
	public static function &getInstance() { return Singleton::getInstance('ProviderManager'); }
	
	public static function addProvider($name, $instantiated_class) {
		/*
		$_this = self::getInstance($this_class);


		$_this->m_providers[$name] = $instantiated_class;
		echo '<pre>' . $this_class . '<br />';
		print_r($_this);
		echo '</pre>';
		*/
	}
	public static function getProvider($provider_name=null) {}
	public static function getProviders() { return static::getInstance()->m_providers; }
	public static function isStarted() {
	}
}

class IMembership {
	var $m_loginUrl;
	var $m_requireSSL;
	var $m_slidingExpiration;
	function createUser($params) {} // Creates a new user.
	function createUserAndLogin($params) {}
	function deleteUser($user) {} // Deletes a user.
	function updateUser($user) {} // Updates a user with new information.
	function getUsers($email_or_username) {} // Returns a list of users.  OR Searches for users by username or e-mail address.
	function findUserByName($name) {} // Finds a user by name or e-mail.
	function findUserByEmail($email) {}
	function validateUser($username, $password) {} // Validates (authenticates) a user.
	function getUsersByOnline() {} // Gets the number of users online.
}

class Membership {
	// Common to all
	var $m_defaultProvider;
	var $m_providers = array();
	
	private $providers;
	
	// Membership specific
	var $m_loginUrl;
	var $m_requireSSL;
	var $m_slidingExpiration;
	
	private static $isInitialized = false;
	
	// Common methods
	public static function &getInstance() {
		$instance = Singleton::getInstance('Membership');
		$instance->init();
		return $instance;
	}
	
	private function init() {
		if (!Membership::$isInitialized) {
			Membership::$isInitialized = true;
			$_this = &Membership::getInstance();
			$_this->providers = new LazyProviderDictionary();
		}
	}
	
	public static function addProvider($config) {
		$_this = &Membership::getInstance();
		$name = $config->get('name');
		$_this->providers->set($name, new LazyProvider($config));
		return true;
		
		$class_name = $config->get('className');
		$provider = new $class_name;
		$provider->config = $config;
		$_this->m_providers[$name] = $provider;
		
		$provider->config = $config;
		$_this->m_providers[$name] = $provider;
	}
	
	public static function setDefaultProvider($provider) {
		$_this = &Membership::getInstance();
		$_this->m_defaultProvider = $provider;
	}
	public static function getDefaultProvider() {
		$_this = &Membership::getInstance();
		return $_this->m_defaultProvider;
	}
	public static function getProvider($provider_name=null) {
		$_this = &Membership::getInstance();
		if (is_null($provider_name)) $provider_name = Membership::getDefaultProvider(); 
		
		if ($provider_wrapper = $_this->providers->get($provider_name)) {
			if ($provider = $provider_wrapper->getInitializedClass()) {
				return $provider;
			}
		}
		return false;
	}
	
	public static function getProviders() {
		$_this = &Membership::getInstance();
		
		$providers = $_this->providers->getAll();
		$return = new ProviderDictionary();
		
		while ($provider = $providers->getNext()) {
			$return->set($provider->getKey(), $provider->getDefinition()->getInitializedClass());
		}
		
		return $return;
	}
	public static function isStarted() {
	}
	
	// Membership specific methods
	public static function createUser($membership_struct=null) { // Creates a new user.
		$provider = Membership::getProvider();
		return $provider->createUser($membership_struct);
	}
	public static function createUserAndLogin($membership_struct) {
		$provider = Membership::getProvider();
		return $provider->createUserAndLogin($membership_struct);
	}
	public static function deleteUser($membership_user_obj) { // Deletes a user.
		$provider = Membership::getProvider();
		return $provider->deleteUser($membership_user_obj);
	}
	public static function updateUser($membership_membership_user_obj) { // Updates a user with new information.
		$provider = Membership::getProvider();
		return $provider->updateUser($membership_membership_user_obj);
	}
	public static function getUser($user_id=null) { // Get user
		$provider = Membership::getProvider();
		return $provider->getUser($user_id);
	}
	public static function getUsers($email_or_username) { // Returns a list of users.  OR Searches for users by username or e-mail address.
		$provider = Membership::getProvider();
		return $provider->getUsers($email_or_username);
	}
	public static function findUserByName($name) { // Finds a user by name or e-mail.
		$provider = Membership::getProvider();
		return $provider->findUserByName($name);
	}
	public static function findUserByEmail($email) {
		$provider = Membership::getProvider();
		return $provider->findUserByEmail($email);
	}
	public static function validateUser($email_or_username, $password) { // Validates (authenticates) a user.
		$provider = Membership::getProvider();
		return $provider->validateUser($email_or_username, $password);
	}
	public static function getUsersByOnline() { // Gets the number of users online
		$provider = Membership::getProvider();
		return $provider->getUsersByOnline($email_or_username);
	}
	public static function logOut() { // Log user out
		$provider = Membership::getProvider();
		return $provider->logOut();
	}
	public static function getParameter($parameter, $user_id=null) {
		$provider = Membership::getProvider();
		return $provider->getParameter($parameter, $user_id);
	}
	public static function setParameter($parameter, $value) {
		$provider = Membership::getProvider();
		return $provider->setParameter($parameter, $value);
	}
}
class MembershipUser {
	private $changePassword = false;
	var $m_approved;
	var $m_approvedBy;
	var $m_comment;
	var $m_created;
	var $m_createdBy;
	var $m_email;
	var $m_enable;
	var $m_failedLoginAttempts;
	var $m_id;
	var $m_lastActivity;
	var $m_lastLogin;
	var $m_lastPasswordChanged;
	var $m_loginKey;
	var $m_password;
	var $m_passwordAnswer;
	var $m_passwordQuestion;
	var $m_siteId;
	var $m_username;
	var $m_visitorId;
	
	//var $m_providerName;
	
	function MembershipUser($approved, $approved_by, $comment, $created, $created_by, $email, $enable, $failed_login_attempts, $id, $last_activity, $last_login, $last_password_changed, $login_key, $password, $password_answer, $password_question, $site_id, $username, $visitor_id) {
		$this->m_approved		= $approved;
		$this->m_approvedBy		= $approved_by;
		$this->m_comment		= $comment;
		$this->m_created		= $created;
		$this->m_createdBy		= $created_by;
		$this->m_email			= $email;
		$this->m_enable			= $enable;
		$this->m_failedLoginAttempts	= $failed_login_attempts;
		$this->m_id			= $id;
		$this->m_lastActivity		= $last_activity;
		$this->m_lastLogin		= $last_login;
		$this->m_lastPasswordChanged	= $last_password_changed;
		$this->m_loginKey		= $login_key;
		$this->m_password		= $password;
		$this->m_passwordAnswer		= $password_answer;
		$this->m_passwordQuestion	= $password_question;
		$this->m_siteId			= $site_id;
		$this->m_username		= $username;
		$this->m_visitorId		= $visitor_id;
	}
	
	function getUsername() { return $this->m_username; }
	//function getProviderUserKey() { return $this->m_providerUserKey; }
	
	function getId() { return $this->m_id; }
	function getEmail() { return $this->m_email; }
	function getPasswordAnswer() { return $this->m_passwordAnswer; }
	function getPasswordQuestion() { return $this->m_passwordQuestion; }
	function getComment() { return $this->m_comment; }
	#function getLastLockoutDate() { return $this->m_lastLockoutDate; }
	function getLoginKey() { return $this->m_loginKey; }
	function getCreateDate() { return $this->m_created; }
	function getLastLogin() { return $this->m_lastLogin; }
	function getLastActivity() { return $this->m_lastActivity; }
	function getLastPasswordChanged() { return $this->m_lastPasswordChanged; }
	function getProviderName() { return $this->m_providerName; }
	function getApproved() { return $this->m_approved; }
	function getApprovedBy() { return $this->m_approvedBy; }
	function getFailedLoginAttempts() { return $this->m_failedLoginAttempts; }
	function getSiteId() { return $this->m_siteId; }
	function getVisitorId() { return $this->m_visitorId; }
	
	function setUsername($username) { $this->m_username = $username; }
	function setProviderUserKey($provider_user_key) { $this->m_providerUserKey = $provider_user_key; }
	function setEmail($email) { $this->m_email = $email; }
	function setPasswordAnswer($password_answer) { $this->m_passwordAnswer = $password_answer; }
	function setPasswordQuestion($password_question) { $this->m_passwordQuestion = $password_question; }
	function setComment($comment) { $this->m_comment = $comment; }
	function setLastLockoutDate($last_lockout_date) { $this->m_lastLockoutDate = $last_lockout_date; }
	function setCreateDate($create_date) { $this->m_createDate = $create_date; }
	function setLastLogin($last_login) { $this->m_lastLogin = $last_login; }
	function setLastActivity($last_activity) { $this->m_lastActivity = $last_activity; }
	function setLastPasswordChanged($last_password_changed) { $this->m_lastPasswordChanged = $last_password_changed; }
	function setProviderName($provider_name) { $this->m_providerName = $provider_name; }
	function setApproved($is_approved) { $this->m_isApproved = $is_approved; }
	function setApprovedBy($approved_by) { $this->m_approvedBy = $approved; }
	function setIsLockedOut($is_locked_out) { $this->m_isLockedOut = $is_locked_out; }
	function setFailedLoginAttempts($failed_login_attempts) { $this->m_failedLoginAttempts = $failed_login_attempts; }
	function setSiteId($site_id) { $this->m_siteId; }
	function setVisitorId($visitor_id) { $this->m_visitorId = $visitor_id; }
	
	function isEnabled($is_enabled=null) {
		if (is_null($is_enabled)) {
			return $this->m_enable;
		} else {
			$this->m_enable = $is_enabled;
		}
	}
	
	function isApproved($is_approved=null) {
		if (is_null($is_approved)) {
			return $this->m_isApproved;
		} else {
			$this->setApproved($is_approved);
		}
	}
	function isLockedOut($lock_out=null) {
		if (is_null($lock_out)) {
			return $this->m_isLockedOut;
		} else {
			$this->setIsLockedOut($lock_out);
		}
	}
	
	function getIsOnline() {}
	
	function getPassword() { return $this->m_password; }
	function changePassword($password) {
		$this->changePassword = true;
		$this->m_password = $password;
	}
	function isPasswordChanged() { return $this->changePassword; }
}
class MembershipProvider extends ProviderBase {
	function createUser() {} // Creates a new user.
	function createUserAndLogin() {}
	function deleteUser($user) {} // Deletes a user.
	function updateUser($user) {} // Updates a user with new information.
	function getUser($user_id=null) {} // Gets logged-in user if $user_id IS NULL, otherwise returns user defined by user_id
	function getUsers($email_or_username) {} // Returns a list of users.  OR Searches for users by username or e-mail address.
	function findUserByName($name) {} // Finds a user by name or e-mail.
	function findUserByEmail($email) {}
	function validateUser($username, $password) {} // Validates (authenticates) a user.
	function getUsersByOnline() {} // Gets the number of users online
	function getParameter($parameter, $user_id=null) { return false; } // Get User Parameter
	function setParameter($parameter, $value) { return false; } // Set User Parameter
}
class MembershipProviderCollection extends ProviderCollection {}
class MembershipProviderConfiguration extends Dictionary {}

class LoggingProvider extends ProviderBase {}
class LoggingProviderCollection extends ProviderCollection {}
class SqlLoggingProvider extends LoggingProvider {}
class Logging {}

class Roles {
	// Common to all
	var $m_defaultProvider;
	var $m_providers = array();
	//var $m_permissions = array();
	
	// Common methods
	public static function addPermissionSet($permission, $create, $read, $update, $delete) {
		$provider = Roles::getProvider();
		$provider->addPermissionSet($permission, $create, $read, $update, $delete);
		/*
		$_this = &Roles::getInstance();
		$_this->m_permissions[$permission] = new Permission($create, $read, $update, $delete);
		*/
	}
	public static function &getInstance() { return Singleton::getInstance('Roles'); }
	function init() {}
    public static function addProvider($config) {
		$_this = &Roles::getInstance();
		$name = $config->get('name');
		$class_name = $config->get('className');
		$provider = new $class_name;
		$provider->config = $config;
		$_this->m_providers[$name] = $provider;
		
		$provider->config = $config;
		$_this->m_providers[$name] = $provider;
	}
	
	public static function setDefaultProvider($provider) {
		$_this = &Roles::getInstance();
		$_this->m_defaultProvider = $provider;
	}
	public static function getDefaultProvider() {
		$_this = &Roles::getInstance();
		return $_this->m_defaultProvider;
	}
    public static function getProvider($provider_name=null) {
		$_this = &Roles::getInstance();
		if (is_null($provider_name)) $provider_name = Roles::getDefaultProvider(); 
		if (!isset($_this->m_providers[$provider_name])) return false;
		return $_this->m_providers[$provider_name];
	}

    public static function getProviders() {
		$_this = &Roles::getInstance();
		return $_this->m_providers;
	}
	function isStarted() {
	}
	
	// Role specific methods
	/*
	function createUser($membership_user_obj=null) { // Creates a new user.
		$provider = Roles::getProvider();
		return $provider->createUser();
	}*/
    public static function addUserToRole($user=null, $role=null, $is_primary=false) {
		$provider = Roles::getProvider();
		return $provider->addUserToRole($user, $role, $is_primary);
	}
    public static function createRole() {
		$provider = Roles::getProvider();
		return $provider->createRole();
	}
    public static function deleteRole() {
		$provider = Roles::getProvider();
		return $provider->deleteRole();
	}
    public static function findUsersInRole() {
		$provider = Roles::getProvider();
		return $provider->findUsersInRole();
	}
    public static function getAllRoles() {
		$provider = Roles::getProvider();
		return $provider->getAllRoles();
	}
    public static function getRolesForUser($membership_user=null) {
		$provider = Roles::getProvider();
		return $provider->getRolesForUser($membership_user);
	}
    public static function getUsersInRole() {
		$provider = Roles::getProvider();
		return $provider->getUsersInRole();
	}
    public static function isUserInRole($role_name, $user_id=null) {
		$provider = Roles::getProvider();
		return $provider->isUserInRole($role_name, $user_id);
	}
    public static function removeUserFromRole($role_name, $membership_user=null) {
		$provider = Roles::getProvider();
		return $provider->removeUserFromRole($role_name, $membership_user);
	}
    public static function roleExists() {
		$provider = Roles::getProvider();
		return $provider->roleExists();
	}

    public static function canCreate($permission) {
		$provider = Roles::getProvider();
		return $provider->canCreate($permission);
	}
    public static function canRead($permission) {
		$provider = Roles::getProvider();
		return $provider->canRead($permission);
	}
    public static function canUpdate($permission) {
		$provider = Roles::getProvider();
		return $provider->canUpdate($permission);
	}
    public static function canDelete($permission) {
		$provider = Roles::getProvider();
		return $provider->canDelete($permission);
	}
    public static function getStartPage($membership_user=null) {
		$provider = Roles::getProvider();
		return $provider->getStartPage($membership_user);
	}
}
class Permission {
	var $m_create, $m_read, $m_update, $m_delete; // Permissions
	
	function Permission($create, $read, $update, $delete) {
		$this->m_create = $create;
		$this->m_read = $read;
		$this->m_update = $update;
		$this->m_delete = $delete;
	}
	function canCreate() { return $this->m_create; }
	function canRead() { return $this->m_read; }
	function canUpdate() { return $this->m_update; }
	function canDelete() { return $this->m_delete; }
	
	function setCreate($allowed) { $this->m_create = $allowed; }
	function setRead($allowed) { $this->m_read = $allowed; }
	function setUpdate($allowed) { $this->m_update = $allowed; }
	function setDelete($allowed) { $this->m_delete = $allowed; }
}
class RoleProvider extends ProviderBase {
	var $m_availablePermissions = array();
	var $m_roles = array();
	
	//function applicationName() {}
	function addUserToRole($role, $user_obj=null, $is_primary=false){}
	function createRole() {}
	function deleteRole() {}
	function findUsersInRole() {}
	function getAllRoles() {}
	function getRolesForUser($membership_user=null) {}
	function getUsersInRole() {}
	function isUserInRole($role_name, $user_id=null) {} // $user_id is optional
	function removeUserFromRole($role_name, $membership_user=null) {}
	function roleExists() {}
	function getStartPage() {}
	// New
	function hasPermission($permission) { return false; }
	function canCreate($permission) { return false; }
	function canRead($permission) { return false; }
	function canUpdate($permission) { return false; }
	function canDelete($permission) { return false; }
}

class RequestHandler {
	private $pageRequest;
	function __construct($page_request=null) {
		$this->setPageRequest($page_request);
		return true;
	}
	public function canHandleRequest() {
		#echo 'canHandleRequest('.get_class($this).')<br />';
		return false;
	}
	public function render() {
		return 'RequestHandler<br />';
	}
	#public function getRequestedPath() { return $this->requestPath; }
	#public function setRequestedPath($request_path) { $this->requestPath = $request_path; }
	public function getPageRequest() { return $this->pageRequest; }
	public function setPageRequest($page_request) { $this->pageRequest = $page_request; }
	public function isAdminRequest() { return false; }
	public function getPageId() { return false; }
}

class Profiles {
	private $currentProfile;
	var $m_providers = array();
	// Common methods
	function &getInstance() { return Singleton::getInstance('Profiles'); }
	function init() {}
	function addProvider($config) {
		#$config->set('__classFileValid', true); // Assume true by default
		#$config->set('__classLoaded', false);
		#$config->set('__instantiatedObject', null);

		$_this = &Profiles::getInstance();
		$name = $config->get('name');
		$class_name = $config->get('className');
		#$provider = new $class_name;
		#$provider->config = $config;
		#$_this->m_providers[$name] = $provider;
		#$_this->m_providers[$name] = $provider;
		#$provider->config = $config;
		$_this->m_providers[$name] = $config;
	}
	
	function setDefaultProvider($provider) {
		$_this = &Profiles::getInstance();
		$_this->m_defaultProvider = $provider;
	}
	
	function getDefaultProvider() {
		$_this = &Profiles::getInstance();
		return $_this->m_defaultProvider;
	}
	function isProfilingActive() {
		if ($enable_profiles = strtolower(ConfigurationManager::get('ENABLE_PROFILES'))) {
			if ($enable_profiles == 'true') return true;
			else return false;
		} else return false;
	}
	
	function getProvider($provider_name=null) {
		$_this = &Profiles::getInstance();
		/**
		 * SCENARIO #1 - provider_name not passed
		 */
		if (is_null($provider_name)) {
			
			/**
			 * If a current profile is not already set, load it here.
			 */
			if (Profiles::isProfilingActive()) {
				if (!$current_profile = $_this->getCurrentProfile()) {
					
					$providers = $_this->getProviders();
					
					foreach($providers as $provider_name=>$provider_config) {
						if ($provider_config->get('className') && @include_once($provider_config->get('classFile'))) {
							$provider_class_name = $provider_config->get('className');
	
							if ($request_handler = Page::getRequestHandler()) {
								if ($current_profile = call_user_func(array($provider_class_name, 'createFromPageRequest'), $request_handler)) {
									$current_profile->setName($provider_config->get('name'));
									$current_profile->config = $provider_config;
									$_this->setCurrentProfile($current_profile);
									break;
								}
							}
						}
					}
					
				}
				// If the profile is still not found, get the default provider
				if (!$current_profile = $_this->getCurrentProfile()) {
					return $_this->getProvider($_this->getDefaultProvider());
				}
				
				return $current_profile;
			} else return false;
		} else {
			$providers = $_this->getProviders();
			foreach($providers as $provider) {
				if ($provider->get('name') == $provider_name) return $provider;
				die("Provider by name not yet supported.");
			}
		}

		if (!isset($_this->m_providers[$provider_name])) return false;
		return $_this->m_providers[$provider_name];
	}
	private function getCurrentProfile() {
		$_this = &Profiles::getInstance();
		if (!is_null($_this->currentProfile)) return $_this->currentProfile;
		else return false;
	}
	private function setCurrentProfile($profile) {
		$_this = &Profiles::getInstance();
		$_this->currentProfile = $profile;
	}

	
	function getProviders() {
		$_this = &Profiles::getInstance();
		return $_this->m_providers;
	}
	// Profiles specific methods
	function getCurrentProfileName() {
		if ($provider = Profiles::getProvider()) {
			return $provider->getName();
		} else {
			return 'Default';
		}
	}
}
class ProfileProvider extends ProviderBase {
	private $name;
	function getName() { return $this->name; }
	function setName($name) { $this->name = $name; }
	function createFromPageRequest($page_request) { return false; }
}

if (!function_exists('property_exists')) {
	function property_exists($class, $property) {
		$class_name = get_class($class);
		$vars = get_class_vars($class_name);
		return array_key_exists($property, $vars);
	}
}

function str_to_seo($url_to_use) {
	$url_to_use = trim(str_replace("the", "", $url_to_use));
	$url_to_use = strtolower( str_replace("_", "-", $url_to_use));
	//$url_to_use = preg_replace("/[^0-9a-z -]/", "", $url_to_use);
	$url_to_use = preg_replace("/[^0-9a-z ]/", "", $url_to_use);
	$url_to_use = str_replace('  ', ' ', $url_to_use); // Replace extra spaces
	$url_to_use = str_replace(" ", "-", $url_to_use);
	return $url_to_use;
}

/**
 * Interface for IXmlObjects, that is, objects that can be exported to Xml
 * (at the time of implementation this was only used by the listings plugin)
 */
interface IXmlObject {
	/**
	 * Export the current object to XML
	 * @param boolean $verbose Whether to return empty tags - defaults to false to save output space
	 * @return string The xml that represents the question
	 */
	public function toXmlTraversal($verbose=false); // String
}

function calculate_age($birthday_timestamp, $on_date=null) {
	if (is_null($on_date)) $on_date = mktime(0, 0, 0, date('m'), date('d'), date('Y')); // Make on_date today if not specified
	$age = date('Y', $on_date) - date('Y', $birthday_timestamp);
	$months = date('m', $on_date) - date('m', $birthday_timestamp);
	$days = date('d', $on_date) - date('d', $birthday_timestamp);
	
	/**
	 * Check if it is not yet the user's birthday for the given year and substract age by 1 if not
	 */
	if ($months < 0) $age--;
	else if ($months == 0 && $days < 0) $age--;
	
	return $age;
}
?>
