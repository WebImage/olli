<?php

FrameworkManager::loadDAO('calendar');
class CalendarLogic {
	public static function getAllCalendars() {
		$calendar_dao = new CalendarDAO();
		return $calendar_dao->loadAll();
	}
	public static function getCalendarById($id) {
		$calendar_dao = new CalendarDAO();
		return $calendar_dao->loadById($id);
	}
}

?>