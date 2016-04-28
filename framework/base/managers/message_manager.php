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
	function init() { return true; }
	
	function _initMessageType($message_type) {
		$_this = &Singleton::getInstance('MessageManager');
		if (!isset($_this->m_messageStack[$message_type])) $_this->m_messageStack[$message_type] = new Collection();
		return $_this;
	}
	
	function addMessage($message_type, $message) {
		MessageManager::_initMessageType($message_type);
		$_this = &Singleton::getInstance('MessageManager');
		$_this->m_messageStack[$message_type]->add($message);
	}
	function getMessageCountByType($message_type) {
		MessageManager::_initMessageType($message_type);
		$_this = &Singleton::getInstance('MessageManager');
		
		return $_this->m_messageStack[$message_type]->getCount();
	}
	function getMessagesByType($message_type) {
		MessageManager::_initMessageType($message_type);
		$_this = &Singleton::getInstance('MessageManager');
		return $_this->m_messageStack[$message_type];
	}
	function anyMessagesByType($message_type) {
		return (MessageManager::getMessageCountByType($message_type) > 0);
	}
}
// Singleton error manager - uses MessageManager
class ErrorManager {
	function addAlert($alert_message) {
		MessageManager::addMessage(MESSAGE_TYPE_ALERT, $alert_message);
	}
	
	function addError($error_message, $alert_message=null) {
		if (is_array($error_message)) {
			foreach($error_message as $error) {
				MessageManager::addMessage(MESSAGE_TYPE_ERROR, $error);
			}
		} else {
			MessageManager::addMessage(MESSAGE_TYPE_ERROR, $error_message);
		}
		if (!is_null($alert_message)) ErrorManager::addAlert($alert_message);
	}
	function getDisplayErrors() {
		return MessageManager::getMessagesByType(MESSAGE_TYPE_ERROR);
	}
	function anyDisplayErrors() { // User errors only
		return MessageManager::anyMessagesByType(MESSAGE_TYPE_ERROR);
	}
}
class DebugDBManager {
	var $m_totalTime = 0;
	function addMessage($message) {
		MessageManager::addMessage(MESSAGE_TYPE_DEBUG_DB, $message);
	}
	function getMessages() { return MessageManager::getMessagesByType(MESSAGE_TYPE_DEBUG_DB); }
	function addTime($time) {
		$_this = &Singleton::getInstance('DebugDBManager');
		$_this->m_totalTime += $time;
	}
	function getTotalTime() { 
		$_this = &Singleton::getInstance('DebugDBManager');
		return $_this->m_totalTime;
	}
}
class DebugManager {
	function addMessage($message) {
		MessageManager::addMessage(MESSAGE_TYPE_DEBUG, $message);
	}
	function getMessages() { return MessageManager::getMessagesByType(MESSAGE_TYPE_DEBUG); }
}
class NotificationManager {
	function addMessage($message) {
		MessageManager::addMessage(MESSAGE_TYPE_NOTIFICATION, $message);
	}
	function getMessages() { return MessageManager::getMessagesByType(MESSAGE_TYPE_NOTIFICATION); }
	function anyNotifications() { // User errors only
		return MessageManager::anyMessagesByType(MESSAGE_TYPE_NOTIFICATION);
	}
}
?>