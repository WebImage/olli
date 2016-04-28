<?php

FrameworkManager::loadLogic('shippingmethod');

$dl_shipping_method = &Page::getControlById('dl_shipping_method');
$methods = ShippingMethodLogic::getAllShippingMethods();

$shipping_methods = new ResultSet();
while ($method = $methods->getNext()) {
	$shipping_method = $method;
	$shipping_method->base_price = '$' . number_format($method->base_price, 2);
	$shipping_methods->add($shipping_method);
}

$dl_shipping_method->setData($shipping_methods);

?>