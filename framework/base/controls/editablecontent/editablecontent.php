<?php
FrameworkManager::loadControl('editable');
class EditableContentControl extends EditableControl {
	/**
	 * Config Options
	 * 	contentId	INT content table id
	 */
	var $m_contentId;
 	var $m_content;
	var $m_renderNoContent = true;
	
	/**
	 * Configs set via config.xml
	 * Options: none, h1, h2, h3, h4, h5, h6
	 *    When "none" the header will not be displayed
	 */
	var $m_headerFormat = 'h1'; 
	
	function EditableContentControl($init=array()) {
		EditableControl::EditableControl($init);
	}

	
	function getContentId() { if (!empty($this->m_contentId)) return $this->m_contentId; else return false; }	
	function setContentId($content_id) { $this->m_contentId = $content_id; }
	
	function displayHeader() { return ($this->getHeaderFormat() != 'none'); }
	function getHeaderFormat() { return $this->m_headerFormat; }
	
	function screenDefault() {
		FrameworkManager::loadLogic('content');
		$content = Page::getStruct('content');

		if ($content_id = $this->getContentId()) {
			$content_title = &Page::getControlById('content_title');
			$content_description = &Page::getControlById('content_description');

			$content = ContentLogic::getContentById($this->getContentId());
			
			if ($this->displayHeader()) {
				$content_title->setText($content->title);
				$content_title->setWrapOutput('<'.$this->getHeaderFormat().'%s>%s</'.$this->getHeaderFormat().'>');
			}
			
			if (Page::isAdminRequest()) {
				if (preg_match_all('/(<a.*?href=")(.*?)(".*?>)/ims', $content->description, $links)) {
					$num_links = count($links[0]);
					for ($i=0; $i < $num_links; $i++) {
						$replace_link = true;
						
						$full_link = $links[0][$i];
						$link_prepend = $links[1][$i];
						$link_url = $links[2][$i];
						$link_append = $links[3][$i];

						/**
						 * Check the file extension of the file.  Only replace link with admin link if the link has an .html extension
						 * This check ignores links without file extensions because it assumes they are folder links (i.e. /folder/ instead of /folder/file.html), 
						 * in which case the link should be translate to the admin version
						 */
						$link_ext_pos = strrpos($link_url, '.');
						if ($link_ext_pos > 0) {
							$link_extension = substr($link_url, $link_ext_pos+1);
							if ($link_extension != 'html') {
								$replace_link = false;
							}
						}

						if ($replace_link && substr($link_url, 0, 1) == '/' && substr($link_url, 0, 7) != '/admin/') {
							$new_link = '/admin/content' . $link_url;
							$content->description = str_replace($full_link, $link_prepend.$new_link.$link_append, $content->description);
						}
					}
				}
			}
			$content_description->setText('<div class="content-body">' . $content->description . '</div>');

		}
		
	}

	function screenAdmin() {
		FrameworkManager::loadLogic('content');
		$content = Page::getStruct('content');

		if (Page::isPostBack()) {
			$content = ContentLogic::save($content);
			
			
			// Set Configuration Value Stored in PageControl
			$this->setContentId($content->id);
			//$this->setConfigValue('contentId', $content->id);
			
			// Re-set content structure
			Page::setStruct('content', $content);
			
			$this->setDisplayMessage('Content updated successfully (' . date("H:i:s") . ').');
			return;
		} else {
			if ($content_id = $this->getContentId()) {
				$content = ContentLogic::getContentById($this->getContentId());
				Page::setStruct('content', $content);
			}
		}
	}
}

?>