<?php

/**
 *	January 7, 2009		Modified PageControlLogic::buildControlByPageControlId() to automatically return mirrored page control
 */
FrameworkManager::loadDAO('pagecontrol');
FrameworkManager::loadControl('pagecontrol');

class PageControlLogic {

	public static function getAllPageControls() {
		$page_control = new PageControlDAO();
		return $page_control->loadAll();
	}
	
	public static function getNextSortOrder($page_id, $placeholder) {
		$page_control = new PageControlDAO();
		return $page_control->getNextSortOrder($page_id, $placeholder);
	}
	
	public static function getControlsByPageId($page_id) {
		$show_drafts = false;
		$page_controls = new PageControlDAO();
		if (Page::isAdminRequest()) $show_drafts = true;
		return $page_controls->getControlsByPageId($page_id, $show_drafts);
	}
	public static function getPageControlById($page_control_id) {
		$page_control = new PageControlDAO();
		return $page_control->getPageControlById($page_control_id);
	}
	
	public static function getFavoritePageControls() {
		$page_control_dao = new PageControlDAO();
		return $page_control_dao->getFavoritePageControls();
	}
	
	/**
	 * Returns an array of fields that should be mirrored for controls that mirror other controls
	 */
	public static function _getMirroredFields() { return array('config', 'control_id', 'class_name', 'control_src'); }
	
	public static function buildControlByPageControlId($page_control_struct) { // Can be database id "page_control->id" or object from PageControlLogic::getPageControlById();
		if (!is_object($page_control_struct)) { // Assume PageControl->id
			$page_control_struct = PageControlLogic::getPageControlById($page_control_struct);
		}
		
		/**
		 * Grabs mirrored control values and applies them to this control
		 */
		if (is_numeric($page_control_struct->mirror_id) && $page_control_struct->mirror_id > 0) {
			$mirror_replace = PageControlLogic::_getMirroredFields();
			
			$get_controls_vars = get_object_vars($page_control_struct);
			
			// Get control to mirror
			$new_controls = PageControlLogic::getPageControlById($page_control_struct->mirror_id);
			$new_controls_vars = get_object_vars($new_controls);

			foreach($mirror_replace as $val) {
				if (array_key_exists($val, $get_controls_vars) && array_key_exists($val, $new_controls_vars)) {
					$page_control_struct->$val = $new_controls->$val;
				}
			}
		}

		include_once(PathManager::translate($page_control_struct->control_src));
		$class_name = $page_control_struct->class_name;
		
		$control = new $class_name(Control::ParseConfigString($page_control_struct->config));

		if (is_a($control, 'EditableControl')) {
			$control->setFormPageControlId($page_control_struct->id);
			$control->setControlId($page_control_struct->control_id);
			$control->setPageId($page_control_struct->page_id);
			$control->setId($page_control_struct->placeholder.'_'.$page_control_struct->id);
			$control->setPlaceholder($page_control_struct->placeholder);
			return $control;
		} else {
			$page_control = new PageControlControl($page_control_struct);
			$page_control->m_childControl = $control;
			return $page_control;
		}
	}
	
	public static function buildNewControl($page_control_struct) {
		FrameworkManager::loadLogic('control');
		$control_struct = ControlLogic::getControlById($page_control_struct->control_id);
		$page_control_struct->class_name = $control_struct->class_name;
		$page_control_struct->control_src = $control_struct->file_src;
		return PageControlLogic::buildControlByPageControlId($page_control_struct);
	}
	
	public static function save($page_control_struct) {
		$page_control = new PageControlDAO();
		$primary_key = $page_control->primaryKey;
		
		/*
		// Check to see if this is an existing page control
		if (!empty($page_control_struct->$primary_key)) {
			// If this page control is meant to mirror another page control, update the other page control instead
			if (is_numeric($page_control_struct->mirror_id) && $page_control_struct->mirror_id > 0) {
				FrameworkManager::loadStruct('pagecontrol');
				
				$real_page_control = new PageControlStruct();
				$control_vars = get_object_vars($page_control_struct);
				
				// Recursively copy class vars
				foreach($control_vars as $var=>$val) {
					if (array_key_exists($var, $control_vars)) {
						$real_page_control->$var = $page_control_struct->$var;
					}
				}
				
				$real_page_control->id = $page_control_struct->mirror_id;
				$real_page_control->mirror_id = 0;

				$page_control->save($real_page_control);
				return $page_control_struct;
			}
		}
		*/
		return $page_control->save($page_control_struct);
	}
	
	public static function moveUp($page_control_id) {
		$page_control_dao = new PageControlDAO();
		$page_control = $page_control_dao->load($page_control_id);
		if ($page_control->sortorder > 1) { // Only move up if not the first position
			$move_from = $page_control->sortorder;
			$move_to = $page_control->sortorder - 1;
			
			$page_control->sortorder = $move_to;
			
			$swap_page_control = $page_control_dao->getPageControlBySortOrder($page_control->page_id, $page_control->placeholder, $move_to);
			$swap_page_control->sortorder = $move_from;
			
			$page_control_dao->save($page_control);
			$page_control_dao->save($swap_page_control);
			
		}
	}
	
	public static function moveDown($page_control_id) {
		$page_control_dao = new PageControlDAO();
		$page_control = $page_control_dao->load($page_control_id);
		$max_sortorder = PageControlLogic::getNextSortOrder($page_control->page_id, $page_control->placeholder) - 1;

		if ($page_control->sortorder < $max_sortorder) {
			$move_from = $page_control->sortorder;
			$move_to = $page_control->sortorder + 1;
			$page_control->sortorder = $move_to;
			
			$swap_page_control = $page_control_dao->getPageControlBySortOrder($page_control->page_id, $page_control->placeholder, $move_to);
			$swap_page_control->sortorder = $move_from;

			$page_control_dao->save($page_control);
			$page_control_dao->save($swap_page_control);
		}
	}
	
	public static function delete($page_control_id) { // Integer primary key
		$page_control = new PageControlDAO();
		$page_control->delete($page_control_id);
	}
}

?>