<?php
FrameworkManager::loadControl('editable');
class EditableCalendarControl extends EditableControl {
	var $m_calendarId;
	var $m_displayTitle;
	var $m_displayLayout;
	var $m_numOfMonths;
	var $m_startMonth;
	
	function EditableCalendarControl($init_array=array()) {
		EditableControl::EditableControl($init_array);
	}

	function getScreenLink($edit_mode, $page_control_id) {
		return 'edit.html?editmode='.$edit_mode . '&pagecontrolid=' . $page_control_id;
	}
	function getNewItemScreenLink($edit_mode) {
		return 'edit.html?editmode=' . $edit_mode . '&controltype='.Page::get('controltype').'&pageid='.Page::get('pageid').'&placeholder='.Page::get('placeholder');
	}
	
	function screenAdmin() {
		if ($calendar_id = $this->getCalendarId()) {
			Page::redirect($this->getScreenLink('AdminCalendarItems', Page::get('pagecontrolid')));
		}
		/*
		1 of 3 Scenarios:
		Calendar Id NOT set -> Decide whether to add an existing or create a new calendar
		Calendar Id IS 
		*/
	}
	function screenAdminEdit() {}
	
	function getCalendarId() { return (!empty($this->m_calendarId)) ? $this->m_calendarId:false; }
	function setCalendarId($calendar_id) { $this->m_calendarId = $calendar_id; }
}

?>