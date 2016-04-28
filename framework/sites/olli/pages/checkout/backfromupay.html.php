<?php
$customer = Membership::getProvider();
$customer->emptyCart();

Page::redirect(ConfigurationManager::get('DIR_WS_HOME') . 'checkout/ollithankyou.html');
?>