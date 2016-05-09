<?php

class Lineitem extends AppModel {
	var $name = 'Lineitem';
	var $belongsTo = array(
		'Product'=>array(
			'name'=>'Product',
			'foreignKey'=>'item_id'
		),
		'Order'=>array(
			'name'=>'Order',
			'foreignKey'=>'order_id'
		)
	);
		
	function findAllByTransaction($order_id) {
		loadModel('Product');
		loadModel('ProductType');
		$this->Product = new Product();
		$this->ProductType = new ProductType();
		return $this->query("
			SELECT *
			FROM " . $this->tablePrefix . $this->table . " Lineitem
				LEFT JOIN " . $this->Product->tablePrefix . $this->Product->table . " Product ON Product.id = Lineitem.item_id
				LEFT JOIN " . $this->ProductType->tablePrefix . $this->ProductType->table . " ProductType ON ProductType.id = Product.product_type_id
			WHERE Lineitem.order_id = '" . $order_id . "'");
			
	}
	
	function findAllByMemberId($member_id) {
		// Get all orders that haven't been deleted.
		return $this->findAll("Order.member_id='" . $member_id . "' AND Order.status != 'D'", null, 'Order.create_date');
	}
}

?>