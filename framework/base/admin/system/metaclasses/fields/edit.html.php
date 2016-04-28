<?php

FrameworkManager::loadLogic('meta');

$meta_field = Page::getStruct('metafield');


if (Page::isPostBack()) {
	
	if ($meta_field = MetaLogic::saveMetaField($meta_field)) {
		NotificationManager::addMessage('Meta field saved.');
		//Page::redirect('index.html');
	}
	
} else {
	if ($meta_field_id = Page::get('metafieldid')) {
		$meta_field = MetaLogic::getMetaFieldById($meta_field_id);
	}
}

Page::setStruct('metafield', $meta_field);

?>