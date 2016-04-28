<?php

$category_key = Page::get('catkey');
preg_match('#.+-c([0-9]+)\.html#', $category_key, $keys);

$category_id = isset($keys[1]) ? $keys[1]:0;

/**
 * Load Required Logic
 */
FrameworkManager::loadLogic('assetmanager');
FrameworkManager::loadLogic('meta');
FrameworkManager::loadLogic('category');
FrameworkManager::loadLogic('template');

/**
 * Get information for requested category
 */
$category = CategoryLogic::getCategoryBaseById($category_id);
$category_name = $category->getName();
if (!empty($category_name)) {
	$lbl_category_name = &Page::getControlById('lbl_category_name');
	$lbl_category_name->setText('<h1>'.$category_name.'</h1>');
}

$child_categories = CategoryLogic::getCategoriesByParentId($category_id);


$data_child_categories = new Collection();
while ($category_struct = $child_categories->getNext()) {

	/**
	 * Get extended category
	 */
	$category = new CategoryBase($category_struct);
	MetaHelper::extend($category_struct->meta_class_id, $category_struct->id, $category);
	
	/**
	 * Setup child categories
	 */
	$display_category = new stdClass();
	$display_category->name = $category_struct->name;
	$display_category->image = '';
	
	/**
	 * Category link
	 */
	$seo_link = urlencode(str_replace(' ', '-', $display_category->name));
	$display_category->link = '/shop/' . $seo_link . '-c' . $category_struct->id . '.html';
	
	/**
	 *  Get Asset ID for Catalog Image
	 */
	$mf_catalog_image = $category->getMetaField('catalog_image');
	$catalog_image_id = $mf_catalog_image->getValue();

	if ($catalog_image_struct = AssetManagerLogic::getAssetById($catalog_image_id)) {
	
		$image_src	= $catalog_image_struct->file_src;
		$image_width	= $catalog_image_struct->width;
		$image_height	= $catalog_image_struct->height;
		
		$max_width = 180;
		if ($image_width > $max_width) {
			$image_height = ceil($max_width / $image_width * $image_height);
			$image_width = $max_width;
		}
		
		$display_category->image = '<img src="' . $image_src . '" width="' . $image_width . '" height="' . $image_height . '" border="0" />';
		
	}
	

	$data_child_categories->add($display_category);
}
$dl_category_list = &Page::getControlById('dl_categories');
$dl_category_list->setData($data_child_categories);

/*class CategoryView {
	var $_categoryId;
	function CategoryView($id) {
		$this->_categoryId = $id;
	}
	
}

$category_view = new CategoryView($category_id);
*/
$current_page		= Page::get('p', 1);
$results_per_page	= 20;

$search_keywords	= '';
$search_price_low	= 0;
$search_price_high	= 0;
$language_id		= null;
$show_hidden		= false;
$sort			= null;

FrameworkManager::loadLogic('product');
$returned_products = ProductLogic::searchByStringSimple($search_keywords, $search_price_low, $search_price_high, $language_id, $current_page, $results_per_page, $show_hidden, $sort, $category_id);

$products = new Collection();

while ($product_struct = $returned_products->getNext()) {
	$product = new ProductBase($product_struct);
	MetaHelper::extend($product_struct->meta_class_id, $product_struct->id, $product);
	
	$mf_catalog_image = $product->getMetaField('catalog_image');
	$catalog_image_id = $mf_catalog_image->getValue();

	$display_product = new stdClass();
	$display_product->name = $product_struct->name;
	$display_product->price = $product_struct->price;
	$display_product->image = '';
	
	$product_name = preg_replace('#[^a-zA-Z0-9 ]+#', '', $display_product->name);
	
	$seo_link = urlencode(str_replace(' ', '-', $product_name));
	$display_product->link = '/products/' . $seo_link . '-p' . $product_struct->id . '-c' . $category_id . '.html';
	
	if ($catalog_image_struct = AssetManagerLogic::getAssetById($catalog_image_id)) {
	
		$image_src	= $catalog_image_struct->file_src;
		$image_width	= $catalog_image_struct->width;
		$image_height	= $catalog_image_struct->height;
		
		$max_width = 180;
		if ($image_width > $max_width) {
			$image_height = ceil($max_width / $image_width * $image_height);
			$image_width = $max_width;
		}
		
		$display_product->image = '<img src="' . $image_src . '" width="' . $image_width . '" height="' . $image_height . '" border="0" />';
		
	}
		
	$products->add($display_product);
}
$dl_product_list = &Page::getControlById('dl_products');
$dl_product_list->setData($products);

$categories = CategoryLogic::getCategories();
$catlist = new Collection();
while ($category_struct = $categories->getNext()) {
	$display_category = new stdClass();
	$display_category->name = $category_struct->name;
	
	$seo_link = urlencode(str_replace(' ', '-', $display_category->name));
	$display_category->link = '/shop/' . $seo_link . '-c' . $category_struct->id . '.html';
	$catlist->add($display_category);
}

$dl_category_list = &Page::getControlById('dl_category_list');
$dl_category_list->setData($catlist);

?>