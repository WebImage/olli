<?php

define('MESSAGE_TYPE_NOTIFICATION', 'Notification'); // User notifications
define('MESSAGE_TYPE_ALERT', 'AdminAlert'); // Admin-only notifications
define('MESSAGE_TYPE_ERROR', 'UserError'); // User error messages
define('MESSAGE_TYPE_DEBUG', 'Debug'); // Debug message - for admin only
define('MESSAGE_TYPE_DEBUG_DB', 'DebugDatabase');
define('MESSAGE_TYPE_LOG', 'LogEvent'); // Not yet used, but consider using 
/*
*
 * Singleton class for handling errors, debug, and alerts
 *
 */

class MessageManager {
	var $m_messageStack = array();
	public static function init() { return true; }
	
	public static function _initMessageType($message_type) {
		$_this = &Singleton::getInstance('MessageManager');
		if (!isset($_this->m_messageStack[$message_type])) $_this->m_messageStack[$message_type] = new Collection();
		return $_this;
	}
	
	public static function addMessage($message_type, $message) {
		MessageManager::_initMessageType($message_type);
		$_this = &Singleton::getInstance('MessageManager');
		$_this->m_messageStack[$message_type]->add($message);
	}
	public static function getMessageCountByType($message_type) {
		MessageManager::_initMessageType($message_type);
		$_this = &Singleton::getInstance('MessageManager');
		
		return $_this->m_messageStack[$message_type]->getCount();
	}
	public static function getMessagesByType($message_type) {
		MessageManager::_initMessageType($message_type);
		$_this = &Singleton::getInstance('MessageManager');
		return $_this->m_messageStack[$message_type];
	}
	public static function anyMessagesByType($message_type) {
		return (MessageManager::getMessageCountByType($message_type) > 0);
	}
}
// Singleton error manager - uses MessageManager
class ErrorManager {
	public static function addAlert($alert_message) {
		MessageManager::addMessage(MESSAGE_TYPE_ALERT, $alert_message);
	}
	
	public static function addError($error_message, $alert_message=null) {
		if (is_array($error_message)) {
			foreach($error_message as $error) {
				MessageManager::addMessage(MESSAGE_TYPE_ERROR, $error);
			}
		} else {
			MessageManager::addMessage(MESSAGE_TYPE_ERROR, $error_message);
		}
		if (!is_null($alert_message)) ErrorManager::addAlert($alert_message);
	}
	public static function getDisplayErrors() {
		return MessageManager::getMessagesByType(MESSAGE_TYPE_ERROR);
	}
	public static function anyDisplayErrors() { // User errors only
		return MessageManager::anyMessagesByType(MESSAGE_TYPE_ERROR);
	}
}
class DebugDBManager {
	var $m_totalTime = 0;
	public static function addMessage($message) {
		MessageManager::addMessage(MESSAGE_TYPE_DEBUG_DB, $message);
	}
	public static function getMessages() { return MessageManager::getMessagesByType(MESSAGE_TYPE_DEBUG_DB); }
	public static function addTime($time) {
		$_this = &Singleton::getInstance('DebugDBManager');
		$_this->m_totalTime += $time;
	}
	public static function getTotalTime() { 
		$_this = &Singleton::getInstance('DebugDBManager');
		return $_this->m_totalTime;
	}
}
class DebugManager {
	public static function addMessage($message) {
		MessageManager::addMessage(MESSAGE_TYPE_DEBUG, $message);
	}
	public static function getMessages() { return MessageManager::getMessagesByType(MESSAGE_TYPE_DEBUG); }
}
class NotificationManager {
	public static function addMessage($message) {
		MessageManager::addMessage(MESSAGE_TYPE_NOTIFICATION, $message);
	}
	public static function getMessages() { return MessageManager::getMessagesByType(MESSAGE_TYPE_NOTIFICATION); }
	public static function anyNotifications() { // User errors only
		return MessageManager::anyMessagesByType(MESSAGE_TYPE_NOTIFICATION);
	}
}
?>
