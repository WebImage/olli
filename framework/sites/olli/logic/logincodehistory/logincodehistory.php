<?php

class LoginCodeHistoryLogic {
	public static function save(LoginCodeHistoryStruct $history) {
		$dao = new LoginCodeHistoryDAO();

		return $dao->save($history);
	}
}