<?php

/**
 * CHANGELOG
 * 10/22/2009	(Robert Jones) Replaced the entire XmlCompile class to be more efficient (still need to add check for valid closing tag [moved to xml/compiler.php]
 * 12/01/2009	(Robert Jones) Renamed XmlCompile to CWI_XML_Compile [moved to xml/compiler.php]
 * 01/27/2009	(Robert Jones) Added throw/catch to CWI_XML_Compile to allow it to more gracefully handle various XML compile situations [moved to xml/compiler.php]
 * 02/23/2010	(Robert Jones) Fixed bug where CWI_XML_Compile would fail when a comment contained XML code [moved to xml/compiler.php]
 * 05/08/2010	(Robert Jones) Added option for templateId to CompileControl::compile() for inclusion in the <@Page .../> tag in controls.  This is primarily used for theming/templates so that an ID can be specified related to a theme, rather than a specific file
 * 05/11/2010	(Robert Jones) Moved most XML based classes to their own files within the libraries/xml/ directory
 */

FrameworkManager::loadLibrary('controls');
#FrameworkManager::loadLibrary('xml.xml');
FrameworkManager::loadControl('literal');
#FrameworkManager::loadLibrary('xml.compile');
#FrameworkManager::loadLibrary('xml.xslt');

class CompileControl {
	var $count = 1;
	public static function &getGenericControlId() {
		static $count;
		if (!isset($count[0])) {
			$count = array();
			$count[0] = 0;
		}
		$count[0]++;
		return $count[0];
	}

	public static function _loopCompile($text, $options=array(), $start, $object, $prepend_ids='') {
		$new_object = CompileControl::compile($text, $options, $start, $object, $prepend_ids);
		return $new_object;
	}
	
	// Shortcut for calling compile() with prepended IDs
	public static function compilePrepend($text, $prepend_ids) {
		return CompileControl::compile($text, array(), 0, null, $prepend_ids);
	}
	
	/**
	 * OPTIONS:
	 * 	build_for_page = true|false     Used for getInitCode
	 */
	public static function compile($text, $options=array(), $start=0, $object=null, $prepend_ids='') {
		if (!isset($options['build_for_page'])) $options['build_for_page'] = true;
		$text_length = strlen($text);
		if (is_null($object)) {
			$object = new WebControl();
			$object->init_code = '';
			$object->attach_init_code = '';
			$object->render_code = '';
			$object->tagStack = array();
		}
	
		$text_buffer = '';
		$code_buffer = '';
		for($i=$start; $i < $text_length; $i++) {
			$is_text = true;
			$object->pos = $i;
			
			if ($text[$i] == '<') {
				
				$is_close_tag = ($text[$i+1] == '/');
				
				$outer_tag_start = $i;
				$outer_tag_length = strpos($text, '>', $i) - $outer_tag_start + 1;
				$outer_tag = substr($text, $outer_tag_start, $outer_tag_length);
				
				$xml_tag = CWI_XML_Tag::parseTag($outer_tag);
				
				if (strlen($xml_tag->getNamespace()) == 0) {
					if (substr($outer_tag, 0, 6) == '<@Page') {
						$i += $outer_tag_length - 1;
						$object->master_page_file = $xml_tag->getParam('masterPageFile');
						$object->template_id = $xml_tag->getParam('templateId');
						
						if ($page_title = $xml_tag->getParam('title')) Page::setTitle($page_title);
						if ($meta_tag_description = $xml_tag->getParam('metaTagDescription')) Page::setMetaTag('description', $meta_tag_description);
						continue;
					}
					
				} else { //
					// Process any text in the buffer and add it to the structure
					if (!empty($text_buffer) && !isset($object->hold_for_tag)) {
						$get_id = &CompileControl::getGenericControlId();
						$text_control_name = 'tc1_' . $get_id; // tc = text control
						$text_control_name = uniqid($text_control_name);
						$this_object = new LiteralControl();
						$this_object->objectType = 'LiteralControl';
						$this_object->setParams(array('text'=>$text_buffer, 'id'=>$text_control_name));
						$this_object->setId($text_control_name);
						if (strlen($object->getId()) > 0) {
							$this_object->parentControl = $object->getId();
						}
						$this_object->getInitCode($options['build_for_page']);

						$object_init_code = '';
						if (isset($object->init_code)) $object_init_code .= $object->init_code;
						if (isset($this_object->init_code)) $object_init_code .= $this_object->init_code;
						$object->init_code = $object_init_code;
						$attach_init_code = '';
						if (isset($object->attach_init_code)) $attach_init_code .= $object->attach_init_code;
						if (isset($this_object->attach_init_code)) $attach_init_code .= $this_object->attach_init_code;
						$object->attach_init_code = $attach_init_code;
						$text_buffer = '';
						
						unset($this_object->init_code);
						unset($this_object->attach_init_code);
						
						$object->addControl($this_object);
					}
					
					// Begin Processing Current Tag
	
					$is_text = false;
					
					$i += $outer_tag_length;
					
					if ( ($xml_tag->getType() == 'Open' || $xml_tag->getType() == 'OpenClose') ) {

						$class_name = $xml_tag->getName() . 'Control';

						if (!class_exists($class_name)) FrameworkManager::loadControl(strtolower($xml_tag->getName()));
						if (!class_exists($class_name)) $class_name = 'WebControl'; 
						
						// Setup this child and get all of its grandchildren
						$this_object = new $class_name();
						$this_object->objectType = $class_name;
						$this_object->setParams($xml_tag->getParams());
						$this_object->tagStack = array();
						
						if (strlen($this_object->getParam('id')) == 0) {
							$get_id = &CompileControl::getGenericControlId();
							// gc = generic_control
							$generic_control_name = 'gc_' . $get_id;
							$generic_control_name = uniqid($generic_control_name);
							$this_object->setParam('id', $generic_control_name);
						} else {
							// Prepend ID if necessary
							$this_object->setParam('id', $prepend_ids . $this_object->getParam('id'));
						}
						
						$this_object->setId($this_object->getParam('id'));

						// Set parent id id
						if (isset($object->m_params['id'])) {
							$this_object->parentControl = $object->m_params['id'];
						}

						if ($xml_tag->getType() == 'Open' && $this_object->m_processInternal) {

							$close_tag = $xml_tag;
							$close_tag->setType('Close');
							
							$children = CompileControl::_loopCompile($text, $options, $i, $this_object, $prepend_ids);
							if (!isset($object->m_innerCode)) $object->m_innerCode = '';
							
							$object->m_innerCode = $code_buffer . $outer_tag . $object->m_innerCode . $children->m_innerCode . $close_tag->render();
							$code_buffer = '';
							
							$children->getInitCode($options['build_for_page']);

							if (!isset($object->hold_for_tag)) {
								
								$object_init_code = '';
								if (isset($object->init_code)) $object_init_code .= $object->init_code;
								if (isset($children->init_code)) $object_init_code .= $children->init_code;
								$object->init_code = $object_init_code;
								
								$attach_init_code = '';
								if (isset($object->attach_init_code)) $attach_init_code .= $object->attach_init_code;
								if (isset($children->attach_init_code)) $attach_init_code .= $children->attach_init_code;
								$object->attach_init_code = $attach_init_code;
								
								// Remove init code from children, as only the root should maintain this information
								unset($children->init_code);
								unset($children->attach_init_code);
								
								$object->addControl($children);
							}
							if (isset($children->pos)) {
								$i=$children->pos-1;
							}
								
						} else if ($xml_tag->getType() == 'OpenClose' || !$this_object->m_processInternal) {

							if (!$this_object->m_processInternal) { // This is technically an open tag with a close tag, but all content is retreived up front

								/**
								 * Get Close Tag
								 */
								if ($xml_tag->getType() == 'Open') {
									$close_tag		= $xml_tag;
									$close_tag->setType('Close');
									$close_tag_rendered	= $close_tag->render();
									$close_tag_length	= strlen($close_tag_rendered);
									$close_tag_pos		= strpos($text, $close_tag_rendered, $i);
	
									$literal_content = substr($text, $i, $close_tag_pos-$i);
									$this_object->m_innerCode = $literal_content;
									$new_start = $close_tag_pos + $close_tag_length;
	
									$i = $new_start;
								}
							}
							
							$this_object->getInitCode($options['build_for_page']);
							$i -= 1;
							$object_init_code = '';
							if (isset($object->init_code)) $object_init_code .= $object->init_code;
							if (isset($this_object->init_code)) $object_init_code .= $this_object->init_code;
							$object->init_code = $object_init_code;
							
							$attach_init_code = '';
							if (isset($object->attach_init_code)) $attach_init_code .= $object->attach_init_code;
							if (isset($this_object->attach_init_code)) $attach_init_code .= $this_object->attach_init_code;
							$object->attach_init_code = $attach_init_code;
							
							unset($this_object->init_code);
							unset($this_object->attach_init_code);
							
							$object->addControl($this_object);
						}
					} else { // Close Tag
						if (!isset($object->m_innerCode)) $object->m_innerCode = '';
						$object->m_innerCode .= $code_buffer;
						$code_buffer = '';

						if (isset($object->hold_for_tag) && $object->hold_for_tag == $xml_tag->getName()) { // If processing text as literal, end literal processing
							unset($object->hold_for_tag);
							$text_buffer = '';
						} else if (isset($object->hold_for_tag)) { // If processing text as literal, comparing tags do not match.  Continue processing as literal
							$text_buffer = '';
						} else { // Not processing as literal
						}
						$object->pos = $i;
						return $object;
					}
					
				}
			}
			
			if ($is_text) {
				$text_buffer .= $text[$i];
				$code_buffer .= $text[$i];
			}
		}

		if (!empty($text_buffer)) {
			$get_id = &CompileControl::getGenericControlId();
			$text_control_name = 'tc2_' . $get_id; // tc = text control 
			$text_control_name = uniqid($text_control_name);
			$this_object = new LiteralControl();
			$this_object->objectType = 'LiteralControl';
			$this_object->setParams(array('text'=>$text_buffer, 'id'=>$text_control_name));
			$this_object->setId($text_control_name);
			if (isset($object->m_params['id'])) {
				$this_object->parentControl = $object->m_params['id'];
			}
			$this_object->getInitCode($options['build_for_page']);
			
			$object_init_code = '';
			if (isset($object->init_code)) $object_init_code .= $object->init_code;
			if (isset($this_object->init_code)) $object_init_code .= $this_object->init_code;
			$object->init_code = $object_init_code;
			
			$attach_init_code = '';
			if (isset($this_object->attach_init_code)) $attach_init_code .= $this_object->attach_init_code;
			if (isset($object->attach_init_code)) $attach_init_code .= $object->attach_init_code;
			$object->attach_init_code = $attach_init_code;
			$text_buffer = '';
			
			unset($this_object->init_code);
			unset($this_object->attach_init_code);
			
			$object->addControl($this_object);
		}

		$object->render_code = '';

		foreach($object->getControls() as $child) {
			if ($options['build_for_page']) {
				if ($child->renderOnRoot()) {
					$object->render_code .= 'if ($render_control = &Page::getControlById(\'' . $child->getId() . '\')) echo $render_control->render();'."\r\n";
				} else { // This will ensure that even if this object's rendered output is not outputted, i.e. when <cms:Content> is at the root that it's output can still be cached
					// Do nothing
				}
			} else {
				// Do nothing
			}
		}
		
		return $object;
	}
}