<?php

FrameworkManager::loadControl('editable');
class EditableGalleryControl extends EditableControl {
	var $m_categoryId;
	var $m_imagesPerRow = 4;
	var $m_rowsPerPage = 4;
	var $m_maxImageWidth = 150;
	//var $m_align = "center";
	var $m_imageSpacing = 20;
	
	function EditableGalleryControl($init=array()) {
		EditableControl::EditableControl($init);
		Page::addScript(ConfigurationManager::get('DIR_WS_GASSETS_JS') . 'jquery/jquery.js');
		Page::addScript(ConfigurationManager::get('DIR_WS_GASSETS_JS') . 'jquery/thickbox.js');
		Page::addStyleSheet(ConfigurationManager::get('DIR_WS_GASSETS_CSS') . 'jquery/thickbox.css');
	}
	
	function screenAdmin() {
		$category_id = Page::get('editablegallery_categoryid');
		
		if (Page::isPostBack()) {
			// Set Configuration Value Stored in PageControl
			$this->setCategoryId($category_id);
			$this->setDisplayMessage('Content updated successfully (' . date("H:i:s") . ').');
			return;
		} else {
			if ($retrieve_category_id = $this->getCategoryId()) {
				$category_id = $retrieve_category_id;
			}
		}
		
		Page::set('editablegallery_categoryid', $category_id);
	}
	
	function getCategoryId() { return (!empty($this->m_categoryId)) ? $this->m_categoryId : false; }
	function getImagesPerRow() { return $this->m_imagesPerRow; }
	function getRowsPerPage() { return $this->m_rowsPerPage; }
	function getMaxImageWidth() { return $this->m_maxImageWidth; }
	function getImageSpacing() { return $this->m_imageSpacing; }
	
	function setCategoryId($category_id) { $this->m_categoryId = $category_id; }
	function setImagesPerRow($images_per_row) { $this->m_imagesPerRow = $images_per_row; }
	function setRowsPerPage($rows_per_page) { $this->m_rowsPerPage = $rows_per_page; }
	function setMaxImageWidth($max_image_width) { $this->m_maxImageWidth = $max_image_width; }
	function setImageSpacing($image_spacing) { $this->m_imageSpacing = $image_spacing; }

}

?>