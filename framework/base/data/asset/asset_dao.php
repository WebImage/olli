<?php
/**
 * DataAccessObject for Assets
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('asset');

class AssetDAO extends DataAccessObject {
	
	var $tableName;
	var $modelName = 'AssetStruct';
	var $primaryKey = 'id';
	var $searchJoins = array(
		'asset_categories'	=> array(
			'columns'	=> 'asset_categories.name AS category_name',
			'join_criteria' => 'asset_categories.id = assets.category_id',
			'join_type'	=> 'LEFT'
			),
		'asset_types'		=> array(
			'columns'	=> 'asset_types.name AS asset_type_name',
			'join_criteria'	=> 'asset_types.id = assets.asset_type_id',
			'join_type'	=> 'LEFT'
			)
		);

	var $updateFields = array('caption', 'created', 'created_by', 'asset_type_id', 'category_id', 'config', 'description', 'display_date', 'file_src', 'height', 'manageable', 'options', 'original_file_name', 'type_id', 'width', 'updated', 'updated_by');
	
	function __construct() {
		$this->tableName = DatabaseManager::getTable('assets');
	}
	
	function searchManageableAssets($category_id=null, $asset_type_id=null, $width_min=null, $width_max=null, $height_min=null, $height_max=null, $file_src=null, $current_page=null, $results_per_page=null) {
		$search = new DAOSearch('assets', $current_page, $results_per_page);
		
		$search_manageable = new DAOSearchField('assets', 'manageable', 1);
		$search->addSearchField($search_manageable);
		
		if (strlen($category_id) > 0) {
			if ($category_id == 0) { // Assume that any asset with a category of zero or null belongs to a root category
				$category_group = new DAOSearchOrGroup();
				$search_category = new DAOSearchField('assets', 'category_id', $category_id);
				$category_group->addSearchField($search_category);
				
				$search_category = new DAOSearchFieldNull('assets', 'category_id');
				$category_group->addSearchField($search_category);
				$search->addSearchField($category_group);
			} else {
				$search_category = new DAOSearchField('assets', 'category_id', $category_id);
				$search->addSearchField($search_category);
			}
		}
		
		if (!empty($asset_type_id)) {
			$search_asset_type = new DAOSearchField('assets', 'asset_type_id', $asset_type_id);
			$search->addSearchField($search_asset_type);
		}
		
		$search_width = new DAOSearchFieldRange('assets', 'width', $width_min, $width_max);
		$search->addSearchField($search_width);
		
		$search_height = new DAOSearchFieldRange('assets', 'height', $height_min, $height_max);
		$search->addSearchField($search_height);
		$search->addSort('assets', 'created', DAOSearch::SORT_DESC);

		$join = new DAOJoin('asset_categories', DAOJoin::JOIN_LEFT, ['asset_categories.id' => 'assets.category_id'], ['name' => 'category_name']);
		$search->addJoin($join);

		$join = new DAOJoin('asset_types', DAOJoin::JOIN_LEFT, ['asset_types.id' => 'assets.asset_type_id'], ['name' => 'asset_type_name']);
		$search->addJoin($join);

		return $this->search($search);
	}
	
}


class AssetSearchDAO extends AssetDAO {

}


?>
