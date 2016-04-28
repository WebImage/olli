<?php

$dao = new DataAccessObject();
$query = $dao->select
"
	SELECT c.term_id
	FROM olli_old_members_courses c
	WHERE c.course_id = '" . $row->course_id . "'"
?>