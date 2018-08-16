<?php

FrameworkManager::loadLogic('product');

$product_id = Page::get('prodid');
$product = ProductLogic::getProductBaseById($product_id);
/*
class ProductView {
	var $_product_base;
	var $_categories;
	var $_skus;
	var $_cross_selling;
	var $_accessories;
	var $_pictures;
	var $_downloads;
	
	function __construct($product) {
	}
}
<cms:ProductView>
	$product_view->getCategories();
	$product_view->getSkus();
	$product_view->getCrossSelling();
	$product_view->getAccessories();
	$product_view->getPictures();
	$product_view->getDownloads();
	
	<Product::Description>
	Name: <Product::Skus format="{Name}"/>
	<table cellspacing="0">
		<tr>
			<td>List Price: </td>
			<td><Product::Price::MSRP/></td>
			<td>Discount: </td>
			<td><Product::Price::Discount/></td>
		</tr>
	</table>
</cms:ProductView>

*/

$form_html = MetaHelper::getFormHtml($product);

if (Page::isPostBack()) {
	if (!ErrorManager::anyDisplayErrors()) {
		MetaHelper::saveMetaObject($product);
	}
}

?>