<?php

function ollimembership_post_process($order=null,$line_items=null, $li=null) {

	loadModel('Term');
	$Term = new Term();

	$active = false;

	$member_type = 'error';
ob_start();
	switch ($li['Product']['id']) {
		case '16'; // Semi-Annual
			$active = true;

			$member_type = 'semi-annual';
			
			$this_registration_term = $Term->findActiveRegistrationTerm();

			// Changed start date to allow students to start registering for classes immediately
			//$start_date = $this_registration_term['Term']['term_start']; 
			$start_date = $this_registration_term['Term']['registration_start']; 
			
			$end_date = $this_registration_term['Term']['term_end'];

			break;
		case '17': // Annual
			$active = true;

			$member_type = 'annual';
			
			$this_registration_term = $Term->findActiveRegistrationTerm();
			$next_registration_term = $Term->findNextActiveRegistrationTerm();

			$start_date = $this_registration_term['Term']['term_start'];
			$end_date = $next_registration_term['Term']['term_end'];
			
			break;
	}

	if ($active) {
		loadModel('Member');
		$member = new Member();
		$m = $member->read('*', $order['Order']['member_id']);
		if (!empty($m)) {
			$m['Member']['olli_member']		= 1;
			$m['Member']['olli_member_active']	= 1;
			$m['Member']['olli_member_enddate']	= $end_date;
			$m['Member']['olli_member_startdate']	= $start_date;
			$m['Member']['olli_member_type']	= $member_type;
echo "M: \r\n";
print_r($m);
			if (empty($m['Member']['olli_member_since'])) $m['Member']['olli_member_since'] = date("Y-m-d H:i:s");
			$member->save($m['Member']);
		}
	}
$contents = ob_get_contents();
ob_end_clean();
mail('rjones@corporatewebimage.com', 'OLLI', $contents);

}

?>