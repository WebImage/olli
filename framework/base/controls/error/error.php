<?php

/**
 * 02/02/2010	(Robert Jones) Added HTML escaping to the outputted error messages
 */
class ErrorControl extends WebControl {
	var $m_class = 'error';
	var $m_headerTemplate = '<p class="errordesc">The following error(s) occurred:</p><ul>';
	var $m_footerTemplate = '</ul>';
	var $m_itemTemplate = '<li class="errormsg">%s</li>';
	
	function ErrorControl($init_array=array()) {
		WebControl::WebControl($init_array);
	}
	function prepareContent() {
		$output = '';
		if (ErrorManager::anyDisplayErrors()) {
			$errors = ErrorManager::getDisplayErrors();
			$output .= $this->getHeaderTemplate();
			while ($error = $errors->getNext()) {
				$error_string = $error;
				
				$error_links = preg_match_all('#(<a.*?>)(.*?)(</a>)#ims', $error, $matches);
				
				if (count($matches) > 0) { // Found links - only escape not link HTML
					$link_matches = array();
					
					// Take out link HTML so that they can be preserved and restored after all other characters have been escaped.
					for($i=0; $i < count($matches[0]); $i++) {
						$error_string = str_replace($matches[0][$i], '[[link'.$i.']]', $error_string);
						$properly_escaped_link = $matches[1][$i] . htmlentities($matches[2][$i]) . $matches[3][$i];
						$link_matches['link'.$i] = $properly_escaped_link;
					}
					// Escape the string without the links
					$error_string = htmlentities($error_string);
					
					// Add the links back in
					foreach($link_matches as $key=>$link) {
						$error_string = str_replace('[[' . $key . ']]', $link, $error_string);
					}
					
					$error = $error_string;
				} else { // No links - escape whole string
					$error_string = htmlentities($error);
				}
				$output .= sprintf($this->getItemTemplate(), $error_string);
			}
			$output .= $this->getFooterTemplate();
		}
		$this->setRenderedContent($output);
	}
	
	function getHeaderTemplate() { return $this->m_headerTemplate; }
	function getFooterTemplate() { return $this->m_footerTemplate; }
	function getItemTemplate() { return $this->m_itemTemplate; }
}

?>