<?php

FrameworkManager::loadDAO('coursewaitlist');
FrameworkManager::loadStruct('coursewaitlist');

class CourseWaitlistLogic {
	const STATUS_PENDING = 0;
	const STATUS_REMOVED = -1;
	const STATUS_ADDED = 1;

	public static function register($course_term_id, $member_id, $name, $email, $phone)
	{
		$waitlist = null;

		if (null !== $member_id && ($user_waitlist = self::getCourseWaitlistUserByMemberId($course_term_id, $member_id))) {
			$waitlist = $user_waitlist;
		} else if ($email_waitlist = self::getCourseWaitlistUserByEmail($course_term_id, $member_id)) {
			$waitlist = $email_waitlist;
		} else {
			$waitlist = new CourseWaitlistStruct();
		}
		$waitlist->course_term_id = $course_term_id;
		$waitlist->email = $email;
		$waitlist->member_id = $member_id;
		$waitlist->name = $name;
		$waitlist->phone = $phone;
		$waitlist->status = null === $waitlist->status ? self::STATUS_PENDING : $waitlist->status;

		CourseWaitlistLogic::save($waitlist);
	}

	public static function getCourseWaitlistUserByMemberId($course_term_id, $member_id) {
		$dao = new CourseWaitlistDAO();
		return $dao->getCourseWaitlistUserByMemberId($course_term_id, $member_id);
	}

	public static function getCourseWaitlistUserByEmail($course_term_id, $email) {
		$dao =new CourseWaitlistDAO();
		return $dao->getCourseWaitlistUserByEmail($course_term_id, $email);
	}

	public static function save(CourseWaitlistStruct $waitlist, $force_insert=false) {
		$dao = new CourseWaitlistDAO();

		return $dao->save($waitlist);
	}

	public static function getCourseWaitlistByCourseTermId($course_term_id) {
		$dao = new CourseWaitlistDAO();

		return $dao->getCourseWaitlistByCourseTermId($course_term_id);
	}

	public static function getNumCourseWaitlistByCourseTermIds(array $course_term_ids) {
		$dao = new CourseWaitlistDAO();

		return $dao->getNumCourseWaitlistByCourseTermIds($course_term_ids);
	}

	public static function createCourseWaitlistLookupByCourseTermIds(array $course_term_ids) {
		$results = self::getNumCourseWaitlistByCourseTermIds($course_term_ids);

		$d = new Dictionary();
		while ($result = $results->getNext()) {
			$d->set($result->course_term_id, $result->total);
		}

		return $d;
	}
}