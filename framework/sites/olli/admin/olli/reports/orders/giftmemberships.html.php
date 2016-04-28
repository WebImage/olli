<?php

$dao = new DataAccessObject();

$query = $dao->selectQuery("
	SELECT 
		o.id AS order_id, o.created,
		s.sku_id,
		o.email, o.customer_id,
		status.friendly_name AS order_status,
		skus.name AS sku_name,
		(SELECT value FROM ollicms_order_sku_parameters osp WHERE osp.order_sku_id = s.id AND osp.parameter = 'delivery_method') AS delivery_method
	FROM ollicms_order_sku_parameters p
		INNER JOIN ollicms_order_skus s ON s.id = p.order_sku_id
		INNER JOIN ollicms_orders o ON o.id = s.order_id
		INNER JOIN ollicms_skus skus ON skus.id = s.sku_id
		LEFT JOIN ollicms_order_status status ON status.id = o.order_status_id
	WHERE p.parameter = 'is_gift' AND status.`key` = 'new'
	ORDER BY o.created DESC");

$dg_gifts = Page::getControlById('dg_gifts');
$dg_gifts->setData($query);

?>