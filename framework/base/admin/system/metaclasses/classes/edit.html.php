<?php

FrameworkManager::loadStruct('store');
FrameworkManager::loadLibrary('store');
FrameworkManager::loadLogic('product');

FrameworkManager::loadLogic('meta');

$meta_class = Page::getStruct('metaclass');

$meta_fields = MetaLogic::getAllNonSystemMetaFields();
$selected_fields = array();

if (Page::isPostBack()) {
	
	if (empty($meta_class->name))	 	ErrorManager::addError('Name is required.');
	if (empty($meta_class->friendly_name))	ErrorManager::addError('Friendly_name is required.');
	if (empty($meta_class->name))		ErrorManager::addError('Name is required.');
	if (empty($meta_class->parent_id))	ErrorManager::addError('Type is required.');
	if (empty($meta_class->primary_key))	ErrorManager::addError('Primary key is required.');
	if (empty($meta_class->table_name))	ErrorManager::addError('Table name is required.');
    
	if (!ErrorManager::anyDisplayErrors()) {
		$meta_class = MetaLogic::saveMetaClass($meta_class);
		
		MetaLogic::resetMetaClassFields($meta_class->id);
		$fields = Page::get('fields', array());
		foreach($fields as $field) {
			$enable = Page::get('field'.$field.'_enable');
			if ($enable) {
				$sort_order = Page::get('field'.$field.'_sortorder');
				$selected_fields[$field] = $sort_order;
				$save_field = new MetaClassMetaFieldStruct();
				$save_field->meta_class_id = $meta_class->id;
				$save_field->meta_field_id = $field;
				$save_field->sortorder = $sort_order;
				MetaLogic::saveMetaClassMetaField($save_field);
			}
		}
	}
		
	if (!ErrorManager::anyDisplayErrors()) {
		NotificationManager::addMessage('Meta class saved.');
	}
	
} else {
	if ($meta_field_id = Page::get('metaclassid')) {
		$meta_class = MetaLogic::getMetaClassById($meta_field_id);
	}

	$associated_fields = MetaLogic::getMetaFieldsByMetaClassId($meta_class->id);
	while ($field = $associated_fields->getNext()) {
		$selected_fields[$field->meta_field_id] = $field->sortorder;
	}

}

Page::setStruct('metaclass', $meta_class);

?>