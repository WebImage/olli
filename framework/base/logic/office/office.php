<?php
FrameworkManager::loadDAO('office');
class OfficeLogic {
	function getOfficeById($office_id) {
		$office_dao = new OfficeDAO();
		return $office_dao->getOfficeById($office_id);
	}
        function getAllWarehouses() {
                $office_dao = new OfficeDAO();
                return $office_dao->getAllWarehouses();
        }
	
	function save($office_struct) {
                $office_dao = new OfficeDAO();
                return $office_dao->save($office_struct);
	}
}

?>