<?php

class Product extends AppModel {
	var $name = 'Product';
	var $belongsTo = array('ProductType' => array(
		'name'=>'ProductType',
		'foreignKey'=>'product_type_id'
		));
}

?>