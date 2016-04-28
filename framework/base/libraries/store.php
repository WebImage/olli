<?php

include('store/store.constants.php');
include('store/store.meta.php');
include('store/store.category.php');
include('store/store.product.php');
include('store/store.sku.php');
include('store/store.discount.php');
include('store/store.payment.php');
include('store/store.shipping.php');
include('store/store.cart.php');
include('store/store.tax.php');
include('store/store.order.php');

class VariationOptionStruct {
	var $name, $friendly_name, $options = array();
}

class ProductCollection extends Collection {}

?>