<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
class CoursesController extends AppController {
	var $name = 'Courses';
	var $uses = array('Course', 'CourseCategory');
	
	/**
	 * Show list of categories
	 */
	function index() {
		//$categories = $this->CourseCategory->findAll('CourseCategory.enable=1', null, 'CourseCategory.name');
		//$this->set('categories', $categories);
		$courses = $this->Course->findAllActiveClasses();

		$this->set('courses', $courses);
	}
	
	/**
	 * Show list of courses by category
	 */
	function byCategory($category_id=null) {
		if (!is_numeric($category_id)) $this->redirect(DIR_WS_HOME . 'courses/');
		
		$category = $this->CourseCategory->read('CourseCategory.name', $category_id);
		if (empty($category)) $this->redirect(DIR_WS_HOME . 'courses/');
		
		$courses = $this->Course->findAllActiveClasses($category_id);
		$this->set('category', $category);
		$this->set('courses', $courses);
	}
	
	/**
	 * Show course details
	 */
	function detail($course_id=null) {
		loadModel('MembersCourses');
		$enrolled = false;

		if (!is_numeric($course_id)) $this->redirect(DIR_WS_HOME . 'courses/');
		
		$course = $this->Course->findCourse($course_id);
		
		if (empty($course)) $this->redirect(DIR_WS_HOME . 'courses/');
		
		/**
		 * If user is logged in, confirm that they are not already registered in the requested class
		 */
		if ($this->user->isLoggedIn()) {
			$this->MembersCourses = new MembersCourses();
			$registered = $this->MembersCourses->find("MembersCourses.member_id = '" . $this->user->getUserId() . "' AND MembersCourses.course_id = '" . $course_id . "'");
			if (!empty($registered)) $enrolled = true;
		}
		
		$this->set('course', $course);
		$this->set('enrolled', $enrolled);
	}
	
	function add_course($course_id) {
		$this->autoRender = false;
		
		if (!is_numeric($course_id)) $this->redirect(DIR_WS_HOME . 'courses/');

		$course = $this->Course->findCourse($course_id);

		if (empty($course)) $this->redirect(DIR_WS_HOME . 'courses/');
		
		$this->set('course', $course);
		
		// Set variable that determines whether tuition should be waived, as it would be for OLLI members that have their class allotment still available
		$waive_tuition = false;
		
		/**
		 * Determine if tuition is waived.  This is determined through the following:
		 *
		 * 1. Verify user is an OLLI member
		 * 2. Verify that the user has available free course allotments left, including those items already in the user's cart
		 */
		
		if ($this->user->isActiveOlliMember()) {
			if ($this->user->getNumFreeClassesLeft(true) > 0 || $course['Course']['members_free'] == 1) {
				$waive_tuition = true;
			}
		}
	
		
		$course_tuition = $course['Product']['price'];// Tuition
		$course_fee = $course['Course']['fee']; // Curse fee
		
		$total_fee = $course_fee;
		
		// If the tuition has not been waived, add it here.
		if (!$waive_tuition) {
			$total_fee += $course_tuition;
		}

		$this->user->cart->addCourse($course['Product']['id'], $course['Product']['name'], $total_fee);
		$this->redirect(DIR_WS_HOME . 'members/cart?message=' . urlencode('Course added successfully.') . '&returnurl=' . urlencode(DIR_WS_HOME . 'courses/byCategory/' . $course['CourseCategory']['id']) . '&linkname='.urlencode('Browse more ' . $course['CourseCategory']['name'] . ' courses'));
	}
	
	/**
	 * Course proposal form
	 */
	function proposeCourse() {
		// Setup error container
		$errors = array();
		
		if (isset($this->data)) {

			$course_description	= cwi_get_param($this->data['Course'], 'description');
			$person_contact		= cwi_get_param($this->data['Personal'], 'contact');
			$person_email		= cwi_get_param($this->data['Personal'], 'email');
			$person_phone		= cwi_get_param($this->data['Personal'], 'phone');
			
			$course_description	= cwi_get_param($this->data['Course'], 'description');
			$course_structure	= cwi_get_param($this->data['Course'], 'structure');
			$course_experience	= cwi_get_param($this->data['Course'], 'experience');
			$course_equipment	= cwi_get_param($this->data['Course'], 'equipment');
			$course_maxstudents	= cwi_get_param($this->data['Course'], 'maxstudents');
			$course_dates		= cwi_get_param($this->data['Course'], 'dates');
			
			if (empty($person_contact)) $errors[] = 'Please enter your name.';
			if (empty($person_email) && empty($person_phone)) $errors[] = 'Please enter an email address or phone number that we can use to follow up with you.';
			
			if (empty($course_description)) $errors[] = 'Please enter a brief (2-3) description.';
			if (empty($course_structure)) $errors[] = 'Please describe the structure for this course.';
			if (empty($course_experience)) $errors[] = 'Please enter your experience in the proposed topic area.';
			
			if (count($errors) == 0) {
				$message  = "Course proposal submitted on " . date("F d, Y") . " at " . date("H:i:s") . "\r\n\r\n";
				$message .= "============================================================\r\n";
				$message .= "CONTACT INFORMATION:\r\n";
				$message .= "============================================================\r\n";
				$message .= "\r\n";
				$message .= "Name: " . $person_contact . "\r\n";
				$message .= "Email: " . $person_email . "\r\n";
				$message .= "Phone: " . $person_phone . "\r\n";
				$message .= "\r\n";
				$message .= "============================================================\r\n";
				$message .= "PROPOSED COURSE:\r\n";
				$message .= "============================================================\r\n";
				$message .= "\r\n";
				$message .= "QUESTION:\r\n";
				$message .= "Please briefly describe (2-3 sentence) what you would like to offer as an educational session:\r\n" ;
				$message .= "\r\n";
				$message .= "ANSWER:\r\n";
				$message .= $course_description . "\r\n";
				$message .= "\r\n";
				$message .= "------------------------------------------------------------\r\n";
				$message .= "QUESTION:\r\n";
				$message .= "What is the structure of your educational session? ( e.g., # sessions, lecture, lecture &amp; discussion, hands-on instruction, field trip, bus trip, travel program):\r\n";
				$message .= "ANSWER:\r\n";
				$message .= $course_structure . "\r\n";
				$message .= "\r\n";
				$message .= "------------------------------------------------------------\r\n";
				$message .= "\r\n";
				$message .= "QUESTION:\r\n";
				$message .= "Please tell us about your experience in the proposed topic area.\r\n";
				$message .= "\r\n";
				$message .= "ANSWER:\r\n";
				$message .= $course_experience . "\r\n";
				$message .= "\r\n";
				$message .= "------------------------------------------------------------\r\n";
				$message .= "\r\n";
				$message .= "QUESTION:\r\n";
				$message .= "Are specific supplies, materials, facility rentals, and/or equipment needed? (Books, audio-visual equipment, conference room, classroom, art supplies, other)\r\n";
				$message .= "\r\n";
				$message .= "ANSWER:\r\n";
				$message .= $course_equipment . "\r\n";
				$message .= "\r\n";
				$message .= "------------------------------------------------------------\r\n";
				$message .= "\r\n";
				$message .= "QUESTION:\r\n";
				$message .= "What is the maximum number of students that you would suggest for this offering?\r\n";
				$message .= "\r\n";
				$message .= "ANSWER:\r\n";
				$message .= $course_maxstudents . "\r\n";
				$message .= "\r\n";
				$message .= "------------------------------------------------------------\r\n";
				$message .= "\r\n";
				$message .= "QUESTION:\r\n";
				$message .= "Please let us know what date(s) and time(s) you would prefer to deliver this class and let us know when you cannot deliver the class.\r\n";
				$message .= "ANSWER:\r\n";
				$message .= $course_dates . "\r\n";
				$message .= "\r\n";
				$message .= "------------------------------------------------------------\r\n";

				mail(EMAIL_PROPOSECOURSE, 'Course Proposal Submission', $message, 'From:'.EMAIL_FROM);
				$this->redirect(DIR_WS_HOME . 'courses/courseProposalThankyou');
			}
		}
		
		// Pass error container to templates
		$this->set('errors', $errors);
	}
	function courseProposalThankyou() {
	}
	
	function admin_index() {
		#$courses = $this->Course->findAll(null, null, 'CourseCategory.name, Product.name');
		if (isset($_GET['showinactive'])) {
			$courses = $this->Course->findAllAdminCourses();
		} else {
			$courses = $this->Course->findAllActiveClasses();
		}
		$this->set('courses', $courses);
	}
	function admin_view($id) {
		loadModel('MembersCourses');
		$this->MembersCourses = new MembersCourses();
		
		$this->set('course', $this->Course->read('*', $id));
		$this->set('registered', $this->MembersCourses->findAll("MembersCourses.course_id = '".$id."' AND MembersCourses.dropped=0"));
	}
	function admin_edit($id=null) {
		if (isset($this->data)) {
			loadModel('Product');
			$this->Product = new Product();
			$product = $this->Product->read('*', $this->data['Product']['id']);
			$product['Product']['name'] = $this->data['Product']['name'];
			$product['Product']['description'] = $this->data['Product']['description'];
			$product['Product']['price'] = $this->data['Product']['price'];
			$product['Product']['product_type_id'] = 1; // Course
			$this->Product->save($product['Product']);
			
			$this->data['Course']['product_id'] = $this->Product->id;

			$this->Course->save($this->data['Course']);
			$this->flash('Course successfully saved.', DIR_WS_HOME .'admin/courses/');
		} else {
			$this->data = $this->Course->read('*', $id);
			if (is_null($id)) {
				$this->data['Course']['enable'] = 1;
			}
		}
		
		$categories = $this->CourseCategory->findAll('CourseCategory.enable=1', '*', 'CourseCategory.name');
		$cats = array();
		foreach($categories as $category) {
			$cats[$category['CourseCategory']['id']] = $category['CourseCategory']['name'];
		}
		$this->set('categories', $cats);
	}
	function admin_editdates($id) {
	}
}

?>