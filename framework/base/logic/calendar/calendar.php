<?php

FrameworkManager::loadDAO('calendar');
class CalendarLogic {
	function getAllCalendars() {
		$calendar_dao = new CalendarDAO();
		return $calendar_dao->loadAll();
	}
	function getCalendarById($id) {
		$calendar_dao = new CalendarDAO();
		return $calendar_dao->loadById($id);
	}
}

?>