<?

$plural_name	= Page::get('plural_name');
$singular_name	= Page::get('singular_name');
$update_fields	= Page::get('update_fields');
$primary_key	= Page::get('primary_key');
$simple_key	= Page::get('simple_key');

function getObjectName($underscored) {
	$words = explode('_', $underscored);
	$object_name = '';
	foreach($words as $word) {
		$object_name .= strtoupper(substr($word, 0, 1)) . substr($word, 1);
	}
	return $object_name;
}
function fields2Array($update_fields) {
	$fields = array();
	foreach(explode(',', $update_fields) as $field) {
		array_push($fields, trim($field));
	}
	return $fields;
}

if (Page::isPostBack()) {
	$generated_output = &Page::getControlById('generated_output');
	
	$output = '<pre>';
	// Configuration Table [Add]
	$output .= htmlentities('<add name="'.$plural_name . '" value="' . $plural_name . '" />') . "\r\n";
	
	$object_name = getObjectName($singular_name);
	$fields_array = fields2Array($update_fields);
	
	
	// Struct
	$struct_fields = array();
	foreach($fields_array as $f) array_push($struct_fields, $f);
	if (!empty($primary_key)) array_push($struct_fields, $primary_key);
	sort($struct_fields);
	$output .= "\r\n";
	$output .= strtolower($object_name) . '_structure.php' . "\r\n";
	$output .= '&lt;?php' . "\r\n";
	$output .= "\r\n";
	$output .= '/**' . "\r\n";
	$output .= ' * Data structure for ' . getObjectName($plural_name) . "\r\n";
	$output .= ' * ' . "\r\n";
	$output .= ' * @author Robert Jones II <support@corporatewebimage.com>' . "\r\n";
	$output .= ' * @copyright Copyright (c) 2007 Corporate Web Image, Inc.' . "\r\n";
	$output .= ' * @package DataAccessObject' . "\r\n";
	$output .= ' * @version 1.0 ('.date('m/d/Y')  .'), Athena_v1.0' . "\r\n";
	$output .= ' */' . "\r\n";
	$output .= "\r\n";
	$output .= 'class ' . $object_name . 'Struct {' . "\r\n";
	$output .= '	var $' . implode(', $', $struct_fields) . ';' . "\r\n";
	$output .= '}' . "\r\n";
	$output .= "\r\n";
	$output .= '?&gt;' . "\r\n";
	
	
	// DAO
	$output .= "\r\n";
	$output .= strtolower($object_name) . '_dao.php' . "\r\n";
	$output .= '&lt;?php' . "\r\n";
	$output .= "\r\n";
	$output .= '/**' . "\r\n";
	$output .= ' * DataAccessObject for ' . getObjectName($plural_name) . "\r\n";
	$output .= ' * ' . "\r\n";
	$output .= ' * @author Robert Jones II <support@corporatewebimage.com>' . "\r\n";
	$output .= ' * @copyright Copyright (c) 2007 Corporate Web Image, Inc.' . "\r\n";
	$output .= ' * @package DataAccessObject' . "\r\n";
	$output .= ' * @version 1.0 ('.date('m/d/Y').'), Athena_v1.0' . "\r\n";
	$output .= ' */' . "\r\n";
	$output .= "\r\n";
	$output .= '// Load required data structures' . "\r\n";
	$output .= 'FrameworkManager::loadStruct(\'' . strtolower($object_name) . '\');' . "\r\n";
	$output .= "\r\n";
	$output .= 'class ' . $object_name . 'DAO extends DataAccessObject {' . "\r\n";
	$output .= '	var $modelName = \'' . $object_name . 'Struct\';' . "\r\n";
	$output .= '	var $updateFields = array(\'' . implode("','", $fields_array) . '\');' . "\r\n";
	$primary_key = trim($primary_key);
	if (!empty($primary_key) && $primary_key != 'id') {
		$primary_keys = explode(',', $primary_key);
		if (count($primary_keys) == 1) {
			$output .= '	var $primaryKey = \'' . $primary_key . '\';' . "\r\n";
		} else if (count($primary_keys) > 1) {
			$output .= '	var $primaryKey = array(\'' . implode("', ", $primary_keys) . '\');' . "\r\n";
		}
	}
	$output .= '	function ' . $object_name . 'DAO() {' . "\r\n";
	$output .= '		$this->tableName = DatabaseManager::getTable(\'' . $plural_name . '\');' . "\r\n";
	$output .= '	}' . "\r\n";
	$output .= "}\r\n";
	$output .= "\r\n";
	$output .= '?&gt;' . "\r\n";
	
	
	// Logic
	$output .= "\r\n";
	$output .= strtolower($object_name) . '.php' . "\r\n";
	$output .= '&lt;?php' . "\r\n";
	$output .= "\r\n";
	$output .= 'FrameworkManager::loadDAO(\'' . strtolower($object_name) . '\');' . "\r\n";
	$output .= 'class ' . $object_name . 'Logic {' . "\r\n";
	$output .= '	function getAll' . getObjectName($plural_name) . '() {' . "\r\n";
	$output .= '		$' . $singular_name . '_dao = new ' . $object_name . 'DAO();' . "\r\n";
	$output .= '		return $' . $singular_name . '_dao->loadAll();' . "\r\n";
	$output .= '	}' . "\r\n";
	$output .= '	function get' . $object_name . 'By' . getObjectName($primary_key) . '($'.$primary_key.') {' . "\r\n";
	$output .= '		$' . $singular_name . '_dao = new ' . $object_name . 'DAO();' . "\r\n";
	$output .= '		return $' . $singular_name . '_dao->load($'.$primary_key.');' . "\r\n";
	$output .= '	}' . "\r\n";
	$output .= '	function save' . $object_name . '($'.$singular_name.'_struct) {' . "\r\n";
	$output .= '		$' . $singular_name . '_dao = new ' . $object_name . 'DAO();' . "\r\n";
	$output .= '		return $' . $singular_name . '_dao->save($' . $singular_name . '_struct);' . "\r\n";
	$output .= '	}' . "\r\n";
	$output .= '}' . "\r\n";
	$output .= "\r\n";
	$output .= '?&gt;' . "\r\n";
	
	$generated_output->setText($output);
}

?>