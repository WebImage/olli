<?php
/**
 * 02/02/2010	(Robert Jones) Added HTML escaping to the outputted notification messages
 */
class NotificationControl extends WebControl {
	var $m_class = 'notification';
	var $m_headerTemplate = '<p class="notificationdesc">Notification(s):</p><ul>';
	var $m_footerTemplate = '</ul>';
	var $m_itemTemplate = '<li class="notificationmsg">%s</li>';
	
	function ErrorControl($init_array=array()) {
		WebControl::WebControl($init_array);
	}
	function prepareContent() {
		$output = '';
		if (NotificationManager::anyNotifications()) {
			$messages = NotificationManager::getMessages();
			$output .= $this->getHeaderTemplate();
			while ($message = $messages->getNext()) {
				$output .= sprintf($this->getItemTemplate(), htmlentities($message));
			}
			$output .= $this->getFooterTemplate();
		}
		$this->setRenderedContent($output);
	}
	
	function getHeaderTemplate() { return $this->m_headerTemplate; }
	function getFooterTemplate() { return $this->m_footerTemplate; }
	function getItemTemplate() { return $this->m_itemTemplate; }
}

?>