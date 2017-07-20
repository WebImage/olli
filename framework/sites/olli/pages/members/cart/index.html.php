<?php
$user = Membership::getUser();

// Add required CSS
Page::addStyleSheet(ConfigurationManager::get('DIR_WS_ASSETS_CSS') . 'store/checkout.css');

// Get User
/** @var SqlCartMembershipProvider $customer */
$customer = Membership::getProvider();

/* ############################## */;
// Libraries
FrameworkManager::loadLibrary('store');

// Logic
FrameworkManager::loadLogic('product');

// Struct
FrameworkManager::loadStruct('store');
FrameworkManager::loadStruct('sku');

/**
 * Add Item to Cart
 */
$sku_id = Page::get('option');
if ($sku = ProductLogic::getSkuById($sku_id)) {
	$qty = Page::get('qty', 1);
	if (!is_numeric($qty)) $qty = 1;
	$customer->addCartItem($sku, $qty);
}

/**
 * Forward user to next Step
 */

if (Page::isPostBack() && Page::get('checkout')) {
	$item_count	= Page::get('item_count', 0);
	if (is_numeric($item_count) && $item_count > 0) {
		
		// Track whether quantity has changed; if so we'll keep the user on this page
		$quantity_changed = false;
		for ($i=1; $i <= $item_count; $i++) {
			if ($item_id	= Page::get('item_' . $i)) {
				$item_id	= hexdec($item_id);
				$cur_qty	= Page::get('cur_qty_' . $i);
				$qty		= Page::get('qty_' . $i);
				if (Page::get('delete_' . $i . '_x')) {
				    $item = null;
                    /** @var ShoppingCartItem $item */
                    foreach($customer->getCart()->getCartItems() as $cart_item) {
                        if ($item_id == $cart_item->getId()) $item = $cart_item;
                    }
				    if ($item !== null && $item->canDelete()) {
                        $qty = 0;
                    } else {
                        $quantity_changed = true; // keep user on this page
                    }
                }
				if ($qty != $cur_qty) { // Quantity has been updated
					$customer->updateCartItemById($item_id, $qty);
					$quantity_changed = true;
				}
			}
		}
		
		// Only move forward if items have NOT been updated, otherwise we'll stay on this page.
		if ($quantity_changed) {
		    Page::redirect('/members/cart/');
        } else {
			$checkout_url = ConfigurationManager::get('DIR_WS_HOME') . 'checkout/';
			if (strtolower(ConfigurationManager::get('STORE_USE_SECURE_CHECKOUT')) != 'false') {
				$checkout_url = PathManager::getSecureUrl( $checkout_url );
			}
			
			Page::redirect( $checkout_url );
		}
	}
}


// Get Shopping Cart
$shopping_cart = $customer->getCart();

$lbl_sub_total = &Page::getControlById('lbl_sub_total');
$lbl_sub_total->setText( number_format( $shopping_cart->getSubTotal(), 2 ) );

$items		= $shopping_cart->getCartItems();
$cart_items	= new Collection();
$item_index	= 0;
$img_dir = ConfigurationManager::get('DIR_WS_ASSETS_IMG');
/** @var ShoppingCartItem $item */
foreach($items as $item) {

	$item_index ++;
	$product			= $item->getProduct();
	$sku				= $item->getSku();
	
	$cart_item			= new stdClass();
	$cart_item->item_index		= $item_index;
	$cart_item->id			= $item->getId();
	$cart_item->quantity		= $item->getQuantity();

	if ($item->canDelete()) {
        $cart_item->delete_button = '<input type="image" src="' . $img_dir . 'store/i_trash.gif" width="16" height="16" name="delete.' . $item_index . '" alt="Remove ' . htmlentities($item->getDisplayName()) . '" />';
    } else {
        $cart_item->delete_button = '<div style="display:inline-block;width:16px;height:16px;"></div>';
    }

	if ($item->canChangeQuantity()) {
		$cart_item->quantity_field	= '<input type="text" name="qty_' . $item_index . '" value="' . $cart_item->quantity . '" size="3" maxlength="4" />';
	} else {
		$cart_item->quantity_field	= $cart_item->quantity . '<input type="hidden" name="qty_' . $item_index . '" value="' . $cart_item->quantity . '" />';
	}
	$cart_item->product_name	= $product->getName();
	$cart_item->display_name	= str_replace("'", "\'", $item->getDisplayName());
	$cart_item->sku_id		    = $sku->getId();
	$cart_item->sku_name		= $sku->getName();
	$cart_item->sku_price		= number_format( $item->getUnitPrice(), 2);
	$cart_item->total_price		= number_format( $item->getTotalPrice(), 2);
	$cart_items->add($cart_item);
}

$content_cart_items_noresults = &Page::getControlById('content_cart_items_noresults');
$content_cart_items = &Page::getControlById('content_cart_items');

if ($cart_items->getCount() > 0) {
	// Make appropriate form visible
	$content_cart_items_noresults->visible(false);
	$content_cart_items->visible(true);
	
	// Get DataList Control and set contents
	$dl_cart_items = &Page::getControlById('dl_cart_items');
	$dl_cart_items->setData($cart_items);
	
	$txt_item_count = &Page::getControlById('item_count');
	$txt_item_count->setValue($cart_items->getCount());
} else {
	// Make appropriate form visible
	$content_cart_items_noresults->visible(true);
	$content_cart_items->visible(false);
}