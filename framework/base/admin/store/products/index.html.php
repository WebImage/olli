<?php

//dataSource="ProductLogic::getAllProducts()
FrameworkManager::loadLogic('product');
FrameworkManager::loadLogic('category');

$search_string	= Page::get('q');
$price_low	= Page::get('price_low');
$price_high	= Page::get('price_high');
$language_id	= null;
$current_page	= Page::get('p', 1);
$recs_per_page	= Page::get('rpp', 10);
$show_hidden	= false;
$sort		= null;
$category_id	= Page::get('cbo_category');
$include_prod_wo_skus = true; // Include products that do not have SKUs
$products = ProductLogic::searchByStringSimple($search_string, $price_low, $price_high, $language_id, $current_page, $recs_per_page, $show_hidden, $sort, $category_id, $include_prod_wo_skus);

$dl_products = &Page::getControlById('dl_products');
$dl_products->setData($products);

$categories = CategoryLogic::getCategories();

$max_category_name_length = 20;
while ($category = $categories->getNext()) {
	if (strlen($category->name) > $max_category_name_length) $category->name = substr($category->name, 0, $max_category_name_length-3) . '...';
	$categories->setAt($categories->getCurrentIndex(), $category);
}
$cbo_category = &Page::getControlById('cbo_category');
$cbo_category->setData($categories);

$pager = &Page::getControlById('pager');
$pager->setLinkBase('index.html?q=' . urlencode($search_string) . '&cbo_category=' . $category_id . '&price_low=' . $price_low . '&price_high=' . $price_high);

?>