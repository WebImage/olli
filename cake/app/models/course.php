<?php

class Course extends AppModel {
	var $name = 'Course';
	var $belongsTo = array(
		'CourseCategory' => array(
			'name'=>'CourseCategory',
			'foreignKey'=>'category_id'
			),
		'Product' => array(
			'name'=>'Product',
			'foreignKey'=>'product_id'
		));
	
	function findAllAdminCourses() {
		loadModel('CourseCategory');
		loadModel('Product');
		$this->CourseCategory = new CourseCategory();
		$this->Product = new Product();
		return $this->query("
			SELECT 
				Course.capacity, Course.category_id, Course.course_num, Course.day, Course.enable, Course.facilitator, Course.fee, Course.id, Course.location, Course.product_id, Course.session, 
				CourseCategory.enable, CourseCategory.id, CourseCategory.name AS category_name, 
				Product.create_date, Product.description, Product.enable, Product.featured, Product.id, Product.image, Product.last_modified, Product.manufacturer_id, Product.model, Product.msrp, Product.name, Product.ordered, Product.oversize, Product.price, Product.product_type_id, Product.quantity, Product.shipping_handling, Product.shipping_method, Product.shipping_price_addtl, Product.shipping_price_first, Product.sku, Product.tax_class_id, Product.thumbnail, Product.url, Product.viewed, Product.warehouse_id, Product.weight 
			FROM " . $this->tablePrefix . $this->table . " AS Course 
				LEFT JOIN " . $this->CourseCategory->tablePrefix . $this->CourseCategory->table . " AS CourseCategory ON (Course.category_id = CourseCategory.id) 
				LEFT JOIN " . $this->Product->tablePrefix . $this->Product->table . " AS Product ON (Course.product_id = Product.id) 
			ORDER BY category_name");
	}
	function findAllActiveClasses($category_id=null) {
		if (!is_null($category_id)) {
			return $this->findAll("Course.category_id='".$category_id."' AND Course.enable=1");
		} else {
			return $this->findAll("Course.enable = 1");
		}
	}
	function findCourse($course_id=null) {
		if (is_null($course_id)) return false;
		return $this->find("Course.id = '" . $course_id . "' AND Course.enable = '1'");
	}
}

?>