<?php

FrameworkManager::loadDAO('speaker');
class SpeakerLogic {
	function getSpeakers() {
		$speaker_dao = new SpeakerDAO();
		return $speaker_dao->getSpeakers();
	}
	function getAllSpeakers() {
		$speaker_dao = new SpeakerDAO();
		return $speaker_dao->loadAll();
	}
	function getSpeakerById($id) {
		$speaker_dao = new SpeakerDAO();
		return $speaker_dao->load($id);
	}
	function save($speaker_struct) {
		$speaker_dao = new SpeakerDAO();
		return $speaker_dao->save($speaker_struct);
	}
}

?>