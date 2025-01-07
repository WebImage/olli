<?php

FrameworkManager::loadStruct('product');
class CourseStruct extends ProductStruct {
	//var $code, $created, $created_by, $description, $enable, $id, $is_inherited, $manufacturer_id, $meta_class_id, $extendable_id, $name, $template_id, $updated, $updated_by, $table_name;
	// Optional:
	var $product_course_id, $object_id; // ProductCourse
}
class ProductCourseStruct {
	var $id, $object_id;
}
#FrameworkManager::loadStruct('sku');
class CourseSkuStruct {
	var $auto_waitlist, $created, $created_by, $day_info, $exclude_free, $disable_registration, $facilitator, $fee, $free_member_tuition, $free_member_fee, $id, $location, $object_id, $resources, $show_resources, $term_id, $updated, $updated_by, $using_waitlist;
	// Optional
	var $code, $name, $price, $product_id, $sku_id, $stock_qty; // Sku
	var $term_name; // Terms
	var $academic_year; // AcademicYear
	var $course_code, $course_created, $course_created_by, $course_description, $course_enable, $course_id, $course_name, $course_updated, $course_updated_by; // Course
}

class CourseDAO extends DataAccessObject {
	var $updateFields = array('code', 'created', 'created_by', 'description', 'enable', 'is_inherited', 'manufacturer_id', 'meta_class_id', 'extendable_id', 'name', 'template_id', 'updated', 'updated_by', 'table_name', 'price');
	var $modelName = 'CourseStruct';
	function __construct() {
		$this->tableName = DatabaseManager::getTable('courses');
	}

	function getCourses($id = null, $name = null, bool $include_archived = false) {
		FrameworkManager::loadLogic('meta');
		$meta_class = MetaLogic::getMetaClassByName('CourseProduct');
		$sql_select = "
			SELECT 
				courses.*,
				products_courses.id AS product_course_id
			FROM `" . $this->tableName . "` courses
				LEFT JOIN `" . DatabaseManager::getTable('products_courses') . "` products_courses ON products_courses.object_id = courses.id
			WHERE courses.enable = 1 AND courses.meta_class_id = '" . $meta_class->id . "'";
		if ($name !=null) {
			$sql_select .= " AND courses.name LIKE '%" . $name . "%' ";
		}
		if ($id !=null) {
			$sql_select .= " AND courses.id LIKE '%" . $id . "%' ";
		}
		if (!$include_archived) {
//			$sql_select .= " AND courses.id IN (SELECT s.product_id FROM skus_courses sc INNER JOIN skus s ON s.id = sc.object_id WHERE sc.archived = 0)";
			$sql_select .= " AND courses.id IN (SELECT s.product_id FROM skus_courses sc INNER JOIN terms t ON t.id = sc.term_id INNER JOIN skus s ON s.id = sc.object_id WHERE t.enable = 1)";
		}
		$sql_select .= "
			ORDER BY courses.name";

		return $this->selectQuery($sql_select, $this->modelName);
	}

	function getCourseById($course_id) {
		$sql_select = "
			SELECT 
				courses.*,
				products_courses.id AS product_course_id
			FROM `" . $this->tableName . "` courses
				LEFT JOIN `" . DatabaseManager::getTable('products_courses') . "` products_courses ON products_courses.object_id = courses.id
			WHERE courses.id = '" . $this->safeString($course_id) . "'";
		$query = $this->selectQuery($sql_select, $this->modelName);
		return $query->getAt(0);
	}
}
class ProductCourseDAO extends DataAccessObject {
	var $updateFields = array('object_id');
	var $modelName = 'ProductCourseStruct';
	function __construct() {
		$this->tableName = DatabaseManager::getTable('products_courses');
	}
}
class CourseSkuDAO extends DataAccessObject {
	var $updateFields  = array('auto_waitlist', 'created', 'created_by', 'day_info', 'disable_registration', 'exclude_free', 'facilitator', 'fee', 'free_member_tuition', 'free_member_fee', 'location', 'object_id', 'resources', 'show_resources', 'term_id', 'updated', 'updated_by', 'using_waitlist');
	var $modelName = 'CourseSkuStruct';
	function __construct() {
		$this->tableName = DatabaseManager::getTable('skus_courses');
	}

    /**
     * @param $object_id
     * @return bool|CourseSkuStruct
     */
	function getCourseSkuByObjectId($object_id) {
		$sql_select = "
			SELECT
				skus_courses.*,
				skus.code, skus.id AS sku_id, skus.name, skus.price, skus.product_id, skus.stock_qty,
				courses.name AS course_name,
				terms.name AS term_name, terms.academic_year
			FROM `" . $this->tableName . "` skus_courses
				LEFT JOIN `" . DatabaseManager::getTable('skus') . "` skus ON skus.id = skus_courses.object_id
				LEFT JOIN `" . DatabaseManager::getTable('courses') . "` courses ON courses.id = skus.product_id
				LEFT JOIN `" . DatabaseManager::getTable('terms') . "` terms ON terms.id = skus_courses.term_id
			WHERE skus_courses.object_id = '" . $object_id . "'";
		$query = $this->selectQuery($sql_select, $this->modelName);
		return $query->getAt(0);
	}

	// Alias for getCourseSkuByObjectId($object_id)
	function getCourseSkuBySkuId($sku_id) {
		return $this->getCourseSkuByObjectId($sku_id);
	}

	function getTermsByCourseId($course_id) {
		$sql_select = "
			SELECT
				skus_courses.*,
				skus.code, skus.id AS sku_id, skus.name, skus.price, skus.product_id, skus.stock_qty,
				terms.name AS term_name, terms.academic_year
			FROM `" . DatabaseManager::getTable('skus') . "` skus
				LEFT JOIN `" . $this->tableName . "` skus_courses ON skus_courses.object_id = skus.id
				LEFT JOIN `" . DatabaseManager::getTable('terms') . "` terms ON terms.id = skus_courses.term_id
			WHERE skus.product_id = '" . $course_id . "'";

		return $this->selectQuery($sql_select, $this->modelName);
	}

	function getTermById($id) {
		$sql_select = "
			SELECT
				skus_courses.*,
				skus.code, skus.id AS sku_id, skus.name, skus.price, skus.product_id, skus.stock_qty,
				terms.name AS term_name, terms.academic_year
			FROM `" . DatabaseManager::getTable('skus') . "` skus
				LEFT JOIN `" . $this->tableName . "` skus_courses ON skus_courses.object_id = skus.id
				LEFT JOIN `" . DatabaseManager::getTable('terms') . "` terms ON terms.id = skus_courses.term_id
			WHERE skus.id = '" . $id . "'";

		$query = $this->selectQuery($sql_select, $this->modelName);

		return $query->getAt(0);
	}
	function getTerms($course_id) {
		$sql_select = "
			SELECT
				skus_courses.*,
				skus.code, skus.id AS sku_id, skus.name, skus.price, skus.stock_qty,
				terms.name AS term_name, terms.academic_year
			FROM `" . DatabaseManager::getTable('skus') . "` skus
				LEFT JOIN `" . $this->tableName . "` skus_courses ON skus_courses.object_id = skus.id
				LEFT JOIN `" . DatabaseManager::getTable('terms') . "` terms ON terms.id = skus_courses.term_id
			WHERE skus.product_id = '" . $course_id . "'";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	function getCoursesByTermId($term_id, bool $only_with_resources = false) {
		$sql_select = "
			SELECT
				skus_courses.*,
				skus.code, skus.id AS sku_id, skus.name, skus.price, skus.product_id, skus.stock_qty,
				terms.name AS term_name, terms.academic_year,
				courses.code AS course_code, courses.created AS course_created, courses.created_by AS course_created_by, courses.description AS course_description, courses.enable AS course_enable, courses.id AS course_id, courses.name AS course_name, courses.updated AS course_updated, courses.updated_by AS course_updated_by
			FROM `" . DatabaseManager::getTable('skus') . "` skus
				INNER JOIN `" . $this->tableName . "` skus_courses ON skus_courses.object_id = skus.id
				INNER JOIN `" . DatabaseManager::getTable('terms') . "` terms ON terms.id = skus_courses.term_id
				INNER JOIN `" . DatabaseManager::getTable('courses') . "` courses ON courses.id = skus.product_id
			WHERE 
				skus.enable = 1 AND
				courses.enable = 1 AND 
				skus_courses.term_id = '" . $term_id . "'";
		if ($only_with_resources) {
			$sql_select .= " AND skus_courses.show_resources = 1";
		}
		$sql_select .= "
			ORDER BY courses.name";
		return $this->selectQuery($sql_select, $this->modelName);
	}
}
class CourseSkuLogic {
	public static function getCourseSkuByObjectId($object_id) {
		$course_sku_dao = new CourseSkuDAO();
		return $course_sku_dao->getCourseSkuByObjectId($object_id);
	}
    public static function save($course_sku_struct) {
		$course_sku_dao = new CourseSkuDAO();
		return $course_sku_dao->save($course_sku_struct);
	}
}
class CourseLogic {

	/**
	 * Get all enabled courses
	 */
	public static function getCourses(bool $include_archived = false) {
		$course_dao = new CourseDAO();
		return $course_dao->getCourses(null, null, $include_archived);
	}

	public static function searchCoursesByIdAndName($id, $name) {
		$course_dao = new CourseDAO();
		return $course_dao->getCourses($id, $name);
	}

	/**
	 * Get a course by a specific ID
	 */
	public static function getCourseById($course_id) {
		$course_dao = new CourseDAO();
		return $course_dao->getCourseById($course_id);
	}

	/**
	 * Get all enabled courses that are part of the active registration period.  If there is not na active registration period then return false;
	 * @return ResultSet
	 */
	public static function getActiveRegistrationCourses() {
		FrameworkManager::loadLogic('term');
		$active_term = TermLogic::getActiveRegistrationTerm();

		if (!$active_term) return new ResultSet();

		return CourseLogic::getCoursesByTermId($active_term->id);
	}

	public static function getActiveRegistrationCoursesWithResources() {
		FrameworkManager::loadLogic('term');
		$active_term = TermLogic::getActiveRegistrationTerm();
		if (!$active_term) return new ResultSet();

		return CourseLogic::getCoursesWithResourcesByTermId($active_term->id);
	}

	/**
	 * Get courses by specific term id
	 */
	public static function getCoursesByTermId($term_id) {
		$course_sku_dao = new CourseSkuDAO();
		return $course_sku_dao->getCoursesByTermId($term_id);
	}

	/**
	 * Get courses with resources by specific term id
	 */
	public static function getCoursesWithResourcesByTermId($term_id) {
		$course_sku_dao = new CourseSkuDAO();
		return $course_sku_dao->getCoursesByTermId($term_id, true);
	}

	/**
	 * Get the all of the available semesters for a course
	 */
	public static function getTermsByCourseId($course_id) {
		$course_sku_dao = new CourseSkuDAO();
		return $course_sku_dao->getTermsByCourseId($course_id);
	}

	/**
	 * Get a Term by it's ID
	 */
	public static function getTermById($id) {
		$course_sku_dao = new CourseSkuDAO();
		return $course_sku_dao->getTermById($id);
	}
	/**
	 * Save a Course/Product
	 */
	public static function save($course_struct) {
		// Save Main Product Information
		$course_dao = new CourseDAO();
		$course_struct = $course_dao->save($course_struct);

		// Save Course Specific Product Information
		$product_course_struct = new ProductCourseStruct();
		$product_course_struct->id = $course_struct->product_course_id;
		$product_course_struct->object_id = $course_struct->id;

		$product_course_dao = new ProductCourseDAO();
		$product_course_dao->save($product_course_struct);

		$course_struct->product_course_id = $product_course_struct->id;
		return $course_struct;
	}

	/**
	 * Check to see if a member is enrolled in a specific course.
	 *
	 * If a student has been previously dropped from the course this will return false, indicating that they are not actively registered.
	 *
	 * @param int $member_id The member of the member to be checked
	 * @param int $course_term_id The specific course/term that we are checking
	 * @return boolean Whether or not student is already actively enrolled
	 */
	public static function isMemberInCourse($member_id, $course_term_id) {
		FrameworkManager::loadDAO('coursemember');
		$course_member_dao = new CourseMemberDAO();
		if ($active_enrollments = $course_member_dao->getActiveMemberInCourse($member_id, $course_term_id)) {
			return ($active_enrollments->getCount() > 0);
		} else return false;

	}
	/**
	 * Add a member to a specific course/term
	 * @param $member_id int The membership_id of the member to be added
	 * @param $course_term_id int The course/term that the member is being added to.  Technically this is the sku id (not product id)
	 * $param $note string A note that can be attached to the entry.  Generally this is only used when a user is manually added to a course in the admin, and not the normal order process
	 * @registration_date string A date in the format YYYY-MM-DD, normally this should be left null.  When null, the current date is automatically filled in.  This would only be overridden if a manually entry were being made for this student.
	 * @return boolean Returns true if the student was added to the course, or false if the user was already in the class
	 */
	public static function addMemberToCourse($member_id, $course_term_id, $order_sku_id, $note=null, $registration_date=null) {
		FrameworkManager::loadDAO('coursemember');
		FrameworkManager::loadStruct('coursemember');
		if (empty($registration_date)) $registration_date = date('Y-m-d');

		/**
		 * First check whether member is already in the course, if not, add
		 */
		if (!CourseLogic::isMemberInCourse($member_id, $course_term_id)) {
			$course_sku_struct = CourseLogic::getCourseSkuBySkuId($course_term_id);

			$struct = new CourseMemberStruct();
			$struct->member_id		= $member_id;
			$struct->course_term_id		= $course_term_id;
			$struct->note			= $note;
			$struct->order_sku_id		= $order_sku_id;
			$struct->register_date		= $registration_date;
			$struct->term_id 		= $course_sku_struct->term_id;

			$member_course_dao = new CourseMemberDAO();
			return $member_course_dao->save($struct);
		} else return false;

	}

    /**
     * @param $sku_id
     * @return
     */
	public static function getCourseSkuBySkuId($sku_id) {
		$course_sku_dao = new CourseSkuDAO();
		return $course_sku_dao->getCourseSkuBySkuId($sku_id);
	}

	public static function renderCourseResourcesAsHtml(CourseSkuStruct $course_sku) {
		$resources = $course_sku->resources;
		$links = [];
		// Temporarily replace all links so that other HTML can be HTML encoded
		if (preg_match_all('#https?://[^ \r\n]+#', $resources, $matches)) {
			$num_matches = count($matches[0]);
			$len = strlen((string)$num_matches);

			foreach ($matches[0] as $ix => $match) {
				$linkKey = '{link:' . str_pad($ix, '0', STR_PAD_LEFT) . '}';
				$resources = str_replace($match, $linkKey, $resources);
				$links[$linkKey] = $match;
			}
		}
		$resources = htmlentities($resources);
		$resources = nl2br($resources);

		// Re add links now that the rest of the HTML has been encoded
		foreach($links as $linkKey => $linkUrl) {
			$link = '<a href="' . $linkUrl . '" rel="noreferrer nofollow">' . $linkUrl . '</a>';
			$resources = str_replace($linkKey, $link, $resources);
		}

		return $resources;
	}
}