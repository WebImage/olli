<?php

FrameworkManager::loadLogic('product');

$search_string	= null;
$price_low	= null;
$price_high	= null;
$language_id	= null;
$current_page	= null;
$recs_per_page	= null;
$show_hidden	= false;
$sort		= null;
$category_id	= Page::get('catid');

$products = ProductLogic::searchByStringSimple($search_string, $price_low, $price_high, $language_id, $current_page, $recs_per_page, $show_hidden, $sort, $category_id);

$dl_products = &Page::getControlById('dl_products');
$dl_products->setData($products);

if ($products->getCount() == 0) {
	$content_noproducts = &Page::getControlById('content_noproducts');
	$content_noproducts->visible(true);
}

?>