<?php

class Order extends AppModel {
	var $name = 'Order';
	function findAllOrders() {
		return $this->findAll("Order.status != 'D'");
	}
}

?>