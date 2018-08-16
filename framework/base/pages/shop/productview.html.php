<?php

if (!$product_key = Page::get('prodkey')) die("PRODUCT KEY MISSING");

preg_match('#.+-p([0-9]+)-c([0-9]+)\.html#', $product_key, $keys);
$product_id = isset($keys[1]) ? $keys[1] : 0;
$category_id = isset($keys[2]) ? $keys[2] : 0;

FrameworkManager::loadLogic('meta');
FrameworkManager::loadLogic('product');
FrameworkManager::loadLogic('template');

// Resources for compiling template control
FrameworkManager::loadLibrary('xml.compile');

$product = ProductLogic::getProductBaseById($product_id);

$mf_page_title = $product->getMetaField('page_title');
$page_title = $mf_page_title->getValue();
if (!empty($page_title)) {
	Page::setTitle($page_title);
}

FrameworkManager::loadLogic('assetmanager');

$skus = $product->getSkus();

$multiple_prices = false;
$last_price = null;

$variation_html = '<p>Options: <select name="option">';

while ($sku = $skus->getNext()) {
	$variation_html .= '<option value="' . $sku->getId() . '">' . $sku->getName() . ' ($' . $sku->getPrice() . ')</option>';
	if ($sku->getPrice() != $last_price) {
		if (!is_null($last_price)) {
			$multiple_prices = true;
		}
		$last_price = $sku->getPrice();
	}
}
$lbl_price = &Page::getControlById('lbl_price');
if ($multiple_prices) {
	$lbl_price->setText('Starting At');
} else {
	$lbl_price->setText('Our Price');
}

$variation_html .= '</select></p>';
/*
 *
 * Following will be part of future code to allow products to have different templates
 *
 *
 */
 

/*
$variations = $product->getVariations();

$option_string = 'color,size';
$show_options = explode(',',$option_string);

$available_options = $variations->get('options');

foreach($show_options as $show_option) {
	if ($available = $available_options->get($show_option)) {
		echo '<p>'.$available->friendly_name . '<br />';
		echo '<select><option>-- Select --</option>';
		foreach($available->options as $option) {
			echo '<option>'.$option.'</option>';
		}
		echo '</select>';
	}
}

#echo '<pre>';
#print_r($product);
#echo '</pre>';


class ProductView {
	var $_product_base;
	var $_categories;
	var $_skus;
	var $_cross_selling;
	var $_accessories;
	var $_pictures;
	var $_downloads;
	
	function __construct($product_base) {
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
?>