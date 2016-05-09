<?php

class SpeakerSeriesController extends AppController {
	var $name = 'SpeakerSeries';
	var $uses = array('SpeakerSeries');
	function index() {
		$speaker_series = $this->SpeakerSeries->findAll('SpeakerSeries.enable=1', null, 'SpeakerSeries.date');
		$this->set('speaker_series', $speaker_series);
	}
	
	function details($id=null) {
		if (is_null($id)) $this->redirect(DIR_WS_HOME . 'speakerSeries/');
		
		$speaker = $this->SpeakerSeries->find("SpeakerSeries.id = '" . $id . "' AND SpeakerSeries.enable=1");
		if (empty($speaker)) $this->redirect(DIR_WS_HOME . 'speakerSeries/');
		$this->set('speaker', $speaker);
	}
	
	function admin_index() {
		$speaker_series = $this->SpeakerSeries->findAll('SpeakerSeries.enable=1', null, 'SpeakerSeries.date');
		$this->set('speakers', $speaker_series);
	}
	
	function admin_edit($id=null) {
		$errors = array();
		if (isset($this->data)) {
			if (empty($this->data['SpeakerSeries']['name'])) $errors[] = 'Please enter a name for this speaker series.';
			if (empty($this->data['SpeakerSeries']['speaker'])) $errors[] = 'Please enter the speaker\'s name.';
			if (empty($this->data['SpeakerSeries']['date'])) $errors[] = 'Please enter a date for this speaker event.';
			if (empty($this->data['SpeakerSeries']['location'])) $errors[] = 'Please enter a location.';
			
			if (count($errors) == 0) {
				$this->SpeakerSeries->save($this->data['SpeakerSeries']);
				$this->flash('Speaker series successfully saved.', DIR_WS_HOME . 'admin/speakerSeries/');
			}
		} else {
			$this->data = $this->SpeakerSeries->find("SpeakerSeries.id = '" . $id . "' AND SpeakerSeries.enable=1");
		}
		$this->set('errors', $errors);
	}
}

?>