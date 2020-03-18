<?php

FrameworkManager::loadLibrary('html.form.fileupload');
/**
 * 01/20/2010	(Robert Jones) Added getCategoryByName($name) to retrieve any categories by name
 */
class AssetManagerLogic {
	
	// Assets
	public static function getAssetById($id) {
		FrameworkManager::loadDAO('asset');
		$asset_dao = new AssetDAO();
		return $asset_dao->load($id);
	}
	
	public static function getAllAssets() {
		FrameworkManager::loadDAO('asset');
		$asset_dao = new AssetDAO();
		return $asset_dao->loadAll();
	}
	
	public static function searchManageableAssets($category_id=null, $asset_type_id=null, $width_min=null, $width_max=null, $height_min=null, $height_max=null, $file_src=null, $current_page=null, $results_per_page=null) {
		FrameworkManager::loadDAO('asset');
		$asset_dao = new AssetDAO();
		return $asset_dao->searchManageableAssets($category_id, $asset_type_id, $width_min, $width_max, $height_min, $height_max, $file_src, $current_page, $results_per_page);
	}
	
	public static function save($asset_struct) {
		FrameworkManager::loadDAO('asset');
		$asset_dao = new AssetDAO();
		if (isset($asset_struct->manageable) && strlen($asset_struct->manageable) == 0) $asset_struct->manageable = 0;

		foreach(['asset_type_id', 'category_id', 'height', 'width'] as $intvar) {
			$asset_struct->$intvar = intval($asset_struct->$intvar);
		}

		return $asset_dao->save($asset_struct);
	}
	
	public static function isUploadFieldAvailable($field_name) {
		if (isset($_FILES[$field_name])) {
			if (is_array($_FILES[$field_name])) {
				if (isset($_FILES[$field_name]['name']) && !empty($_FILES[$field_name]['name'])) {
					return true;
				} else return false;
			} else return false;
		} else return false;
	}
	
	public static function handleUpload($field_name, $transfer_to_path, $asset_id=null, &$error_message=null) {
		$file_upload = new CWI_HTML_FORM_FileUpload($field_name, $transfer_to_path);
		if (!is_null($asset_id) && !empty($asset_id)) {
			$asset_struct = AssetManagerLogic::getAssetById($asset_id);
		} else {
			FrameworkManager::loadStruct('asset');
			$asset_struct = new AssetStruct();
		}
		
		$file_upload->handleUpload();
		if (!$file_upload->isFile()) {
			$error_message = $file_upload->getError();
			return false;
		}
						
		$asset = AssetManagerLogic::saveUpload($file_upload, $asset_struct);
		return $asset;
	}
	
	public static function saveUpload($upload, $asset_struct, $prepend='') {
		$new_image = (empty($asset_struct->id));


		if ($new_image) $asset_struct = AssetManagerLogic::save($asset_struct); // Added $asset_struct = on 02/17/2010 - not sure why it wasn't there before
		$rename_file = $prepend;
		
		$rename_file .= preg_replace('/[^a-z0-9\-]+/i', '-', $upload->getFileName());
		$rename_file .= '-i' . $asset_struct->id;
		
		$upload->renameFile($rename_file);
		$asset_struct->file_src = $upload->getWSPath();
		$asset_struct->original_file_name = $upload->getFullFileName();
		$asset_struct = AssetManagerLogic::save($asset_struct);
		FrameworkManager::loadLibrary('assets.assetfactory');
		$asset = CWI_ASSET_AssetFactory::createAssetFromStruct($asset_struct);
		$asset->populatePropertiesFromUpload($upload);
		
		if (!empty($asset_struct->id)) { // Make sure the image has been saved before trying to save attached parameters
			$properties = $asset->getProperties();
			while ($property = $properties->getNext()) {
				AssetManagerLogic::setAssetParameter($asset_struct->id, $property->getKey(), $property->getDefinition());
			}
		}
		
		return $asset;
	}
	
	public static function delete($asset_id) {
		FrameworkManager::loadDAO('asset');
		$asset_dao = new AssetDAO();
		if ($asset = $asset_dao->load($asset_id)) {
			$file_location = ConfigurationManager::get('DIR_FS_HOME') . substr($asset->file_src, 1);
			@unlink($file_location);
			
			AssetManagerLogic::deleteAssetParametersByAssetId($asset_id);
			
			return $asset_dao->delete($asset_id);
		} else {
			return false;
		}
	}
	
	// Categories
	public static function getAllCategories() {
		FrameworkManager::loadDAO('assetcategory');
		$category_dao = new AssetCategoryDAO();
		return $category_dao->loadAll();
	}
	
	public static function getCategories() {
		FrameworkManager::loadDAO('assetcategory');
		$category_dao = new AssetCategoryDAO();
		return $category_dao->getCategories();
	}
	
	public static function saveCategory($asset_category_struct) {
		FrameworkManager::loadDAO('assetcategory');
		$category_dao = new AssetCategoryDAO();
		/*
		Removed on 12/12/2008 because of problems created when SAFE_MODE was in effect
		if (empty($asset_category_struct->folder)) {
			$folder_name = strtolower(preg_replace('/[^a-z0-9]/i', '_', $asset_category_struct->name)); // System friendly folder name
			$folder_name = ConfigurationManager::get('DIR_FS_ASSETS_WMS') . $folder_name;
			
			if (mkdir($folder_name, 0777)) { // Attempt to create the folder
				$asset_category_struct->folder = $folder_name; // Only save the folder name if the folder creation was successfull.
			}
		}
		*/
		$test = $category_dao->save($asset_category_struct);
		return $category_dao->save($asset_category_struct);
	}
	
	public static function getCategoryById($category_id) {
		FrameworkManager::loadDAO('assetcategory');
		$category_dao = new AssetCategoryDAO();
		return $category_dao->load($category_id);
	}
	
	public static function deleteCategory($category_id) {
		FrameworkManager::loadDAO('assetcategory');
		$category_dao = new AssetCategoryDAO();
		return $category_dao->delete($category_id);
	}
	
	public static function getCategoryByName($name) {
		FrameworkManager::loadDAO('assetcategory');
		$category_dao = new AssetCategoryDAO();
		return $category_dao->getCategoryByName($name);
	}
	// Asset Types
	public static function getAllAssetTypes() {
		FrameworkManager::loadDAO('assettype');
		$type_dao = new AssetTypeDAO();
		return $type_dao->loadAll();
	}
	
	public static function getAssetTypeByName($name) {
		FrameworkManager::loadDAO('assettype');
		$type_dao = new AssetTypeDAO();
		return $type_dao->getAssetTypeByName($name);
	}
	
	public static function getAssetTypeFromFileName($file_name) {
		$decimal_point = strrpos($file_name, '.');
		$file_extension = substr($file_name, $decimal_point + 1, strlen($file_name) - $decimal_point + 1);

		$asset_types = AssetManagerLogic::getAllAssetTypes();
		while ($type = $asset_types->getNext()) {
			$extensions = explode(',', $type->extensions);
			foreach($extensions as $extension) {
				$extension = trim($extension);
				if ($file_extension == $extension) {
					return $type;
				}
			}
		}
		// If we have gotten this far then we have failed to locate the correct file extension
		return false;
	}
	
	// Asset Parameters
	public static function getAssetParametersByAssetId($asset_id) {
		FrameworkManager::loadDAO('assetparameter');
		$asset_parameter_dao = new AssetParameterDAO();
		return $asset_parameter_dao->getAssetParametersByAssetId($asset_id);
	}
	public static function getAssetParameter($asset_id, $parameter) {
		FrameworkManager::loadDAO('assetparameter');
		$asset_parameter_dao = new AssetParameterDAO();
		return $asset_parameter_dao->getAssetParameter($asset_id, $parameter);
	}
	public static function getAssetParameterValue($asset_id, $parameter) {
		FrameworkManager::loadDAO('assetparameter');
		if ($asset_parameter = AssetManagerLogic::getAssetParameter($asset_id, $parameter)) {
			return $asset_parameter->value;
		} else return false;
	}
	public static function setAssetParameter($asset_id, $parameter, $value) {
		FrameworkManager::loadDAO('assetparameter');
		$asset_parameter_dao = new AssetParameterDAO();
		return $asset_parameter_dao->setAssetParameter($asset_id, $parameter, $value);
	}
	public static function deleteAssetParametersByAssetId($asset_id) {
		FrameworkManager::loadDAO('assetparameter');
		$asset_parameter_dao = new AssetParameterDAO();
		return $asset_parameter_dao->deleteAssetParametersByAssetId($asset_id);
	}
}

?>
