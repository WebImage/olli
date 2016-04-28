<?php
FrameworkManager::loadManager('asset');
FrameworkManager::loadLogic('assetmanager');

class CWI_ASSET_AssetFactory {
	
	private function createAssetFromFilePath($file_path) {
		$dot_pos = strrpos($file_path, '.');
		
		if ($dot_pos > 0) {
			$extension = substr($file_path, $dot_pos+1);
			if ($asset_file_type = AssetManager::getAssetFileTypeByExtension($extension)) {
				return $asset_file_type;
			} else return false;
		} else return false;
	}
	function createAssetFromStruct($asset_struct) {
		if (is_object($asset_struct) && is_a($asset_struct, 'AssetStruct')) {
			if ($asset_file_type = CWI_ASSET_AssetFactory::createAssetFromFilePath($asset_struct->original_file_name)) {
				$class_name = $asset_file_type->getClassName();

				// Load class if it is not defined
				if (!class_exists($class_name)) include_once( PathManager::translate($asset_file_type->getClassFile()) );
				// If it is still not defined, return false
				if (!class_exists($class_name)) return false;
				
				$asset = new $class_name;
				$asset->setId($asset_struct->id);
				
				$rs_properties = AssetManagerLogic::getAssetParametersByAssetId($asset_struct->id);
				
				while ($property_struct = $rs_properties->getNext()) {
					$asset->setProperty($property_struct->parameter, $property_struct->value);
				}
				$asset->setWebFilePath($asset_struct->file_src);
				$asset->setSystemFilePath(str_replace(ConfigurationManager::get('DIR_WS_ASSETS_WMS'), ConfigurationManager::get('DIR_FS_ASSETS_WMS'), $asset_struct->file_src));
				return $asset;
				
			} else return false;
		} else return false;
	}
	function createAssetFromId($asset_id) {
		$asset_struct = AssetManagerLogic::getAssetById($asset_id); // Being lazy about type checking since it is done in createAssetFromStruct($asset_struct)
		return CWI_ASSET_AssetFactory::createAssetFromStruct($asset_struct);
	}
}

?>