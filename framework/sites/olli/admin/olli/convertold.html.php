<?php

$dao = new DataAccessObject();

$query = $dao->selectQuery("
SELECT * FROM olli_old_members_courses");
	
while ($row = $query->getNext()) {
/*
| member_id        | int(11)    |      |     | 0       |                |
| course_id        | int(11)    |      |     | 0       |                |
| dropped          | tinyint(4) |      |     | 0       |                |
| id               | int(11)    |      | PRI | NULL    | auto_increment |
| note             | text       | YES  |     | NULL    |                |
| register_date    | date       | YES  |     | NULL    |                |
| term_id          | int(11)    | YES  |     | NULL    |                |
| new_sku_id       | int(11)    | YES  |     | NULL    |                |
| old_product_id   | int(11)    | YES  |     | NULL    |                |
| new_term_id      | int(11)    | YES  |     | NULL    |                |
| new_order_sku_id | int(11)    | YES  |     | NULL    |                |

| course_term_id | int(11)    | YES  |     | NULL    |                |
| dropped        | tinyint(4) |      |     | 0       |                |
| id             | int(11)    |      | PRI | NULL    | auto_increment |
| member_id      | int(11)    | YES  |     | NULL    |                |
| note           | text       | YES  |     | NULL    |                |
| order_sku_id   | int(11)    | YES  |     | NULL    |                |
| register_date  | date       | YES  |     | NULL    |                |
| term_id        | int(11)    | YES  |     | NULL    |                |
*/
	echo "INSERT INTO olli_courses_members (course_term_id, dropped, member_id, note, order_sku_id, register_date, term_id) 
	VALUES('".$row->new_sku_id."', '".$row->dropped."', '".$row->member_id."', '".$row->note."', '".$row->new_order_sku_id."', '".$row->register_date."', '".$row->new_term_id."')<br />";

}
exit;
/*
#################### MEMBERSHIPS #################################
// Semi-annual members
#$query = $dao->selectQuery("SELECT o.create_date, l.name, o.member_id, o.status , s.sku_id, s.id as order_sku_id FROM olli_old_lineitems l  LEFT JOIN olli_old_orders o ON o.id = l.order_id LEFT JOIN olli_orders o2 ON o2.id = o.id LEFT JOIN olli_order_skus s ON s.order_id = o2.id AND s.sku_id = 18 WHERE  l.item_id = 16 AND o.status = 'C'");

// Annual Members
$query = $dao->selectQuery("SELECT o.create_date, l.name, o.member_id, o.status , s.sku_id, s.id as order_sku_id FROM olli_old_lineitems l  LEFT JOIN olli_old_orders o ON o.id = l.order_id LEFT JOIN olli_orders o2 ON o2.id = o.id LEFT JOIN olli_order_skus s ON s.order_id = o2.id AND s.sku_id = 82 WHERE  l.item_id = 17 AND o.status = 'C'");
while ($row = $query->getNext()) {
	$query2 = $dao->selectQuery("
		SELECT id, name, academic_year, registration_end
		FROM olli_terms
		WHERE 
			registration_start <= '" . $row->create_date . "' AND
			registration_end >= '" . $row->create_date . "'");
	if ($row2 = $query2->getAt(0)) {		
		$term_id = $row2->id;
		echo "INSERT INTO olli_members_terms (created, membership_id, order_sku_id, term_id, updated, updated_by) VALUES('" . $row->create_date . "', '" . $row->member_id . "', '" . $row->order_sku_id . "', '" . $term_id . "', '" . date('Y-m-d H:i:s') . "', 1);<br>";
		
		if ($row->sku_id == 82) {
			$query3 = $dao->selectQuery("
				SELECT id, name, academic_year, registration_end
				FROM olli_terms
				WHERE 
					registration_start >= '" . $row2->registration_end . "'
				LIMIT 0, 1");
			
			$row3 = $query3->getAt(0);
			$term_id = $row3->id;
			echo "INSERT INTO olli_members_terms (created, membership_id, order_sku_id, term_id, updated, updated_by) VALUES('" . $row->create_date . "', '" . $row->member_id . "', '" . $row->order_sku_id . "', '" . $term_id . "', '" . date('Y-m-d H:i:s') . "', 1);<br>";
			echo '<br />';
		}
		
	} else die("END OF RUN");
}

*/
#################### COURSES REGISTRATION ##########################


$query = $dao->selectQuery("
	SELECT o.create_date, l.name, o.member_id, o.status , s.sku_id, s.id as order_sku_id 
	FROM olli_old_lineitems l  
	LEFT JOIN olli_old_orders o ON o.id = l.order_id 
	LEFT JOIN olli_orders o2 ON o2.id = o.id 
	LEFT JOIN olli_order_skus s ON s.order_id = o2.id
	WHERE  l.item_id NOT IN (16,17) AND o.status = 'C' AND o.member_id = 12");
while ($row = $query->getNext()) {
	$query2 = $dao->selectQuery("
		SELECT id, name, academic_year, registration_end
		FROM olli_terms
		WHERE 
			registration_start <= '" . $row->create_date . "' AND
			registration_end >= '" . $row->create_date . "'");
	if ($row2 = $query2->getAt(0)) {	
		$term_id = $row2->id;
		echo "INSERT INTO olli_courses_members(created, membership_id, course_term_id, order_sku_id, term_id, updated, updated_by) VALUES('" . $row->create_date . "', '" . $row->member_id . "', '" . $row->sku_id . "', '" . $row->order_sku_id . "', '" . $term_id . "', '" . date('Y-m-d H:i:s') . "', 1);<br>";
	} else die("END OF FUN");
}

exit;

$dao = new DataAccessObject();

$query = $dao->selectQuery("
	SELECT id, item_id, name, order_id, price, quantity, order_id, total_price, type, new_sku_id FROM olli_old_lineitems
	");
$dump = '';
echo '<table border="1">';
while ($row= $query->getNext()) {
	/*$query2 = $dao->selectQuery("
		SELECT 
			olli_skus.* ,
			olli_products.name AS product_name
		FROM olli_skus 
			LEFT JOIN olli_products ON olli_products.id = olli_skus.product_id
		WHERE product_id = '" . $row->item_id . "'");
		
	if ($query2->getCount() == 0) {
		echo 'NO ON ' . $row->item_id . '; // Order: ' . $row->order_id . '<br>';
	} else if ($query2->getCount() == 1) {
		$row2 = $query2->getAt(0);
		#$row2->product_name = preg_replace('/ ?\((CLOSED|FULL)\) ?/', '', $row2->product_name);
		#if ($row->name != $row2->product_name) {
			#echo '<tr><td>' . $row->name . '</td>';
			#echo '<td>' . $row2->product_name . '</td></tr>';
		#}
		echo "UPDATE olli_old_lineitems SET new_sku_id = '". $row2->id."' WHERE item_id = '".$row->item_id."';<br />"; // Order: " . $row->order_id . "<br>";
	} else {
		#echo '<tr><td colspan="2">NO ON ' . $row->item_id . '; // Order: ' . $row->order_id . '</td></tr>';
		echo 'MULTIPLE ON ' . $row->item_id . '; // Order: ' . $row->order_id . '<br />';

	}*/
	echo "INSERT INTO olli_order_skus(order_id, price, quantity, sku_id, total_price) VALUES('" . $row->order_id . "', '" . $row->price . "', '" . $row->quantity . "', '" . $row->new_sku_id . "', '" . $row->total_price . "');";
	echo '<br />';

}
/*
|         7 | 2007-08-15 21:48:37 |  32 | D      |   0.50 |
|      NULL | 2007-08-17 10:23:20 |  34 | D      |  80.00 |
|      NULL | 2007-08-19 18:14:47 |  37 | D      |  40.00 |
|        11 | 2007-08-27 10:48:28 |  46 | C      |   0.00 |
|      NULL | 2008-03-11 21:20:06 | 425 | P      |  70.00 |
|      NULL | 2008-09-23 14:10:49 | 572 | P      | 200.00 |
|       249 | 2008-12-24 10:27:59 | 637 | C      |   0.00 |
|       227 | 2008-12-26 23:09:52 | 638 | C      |   0.00 |
|       227 | 2008-12-26 23:10:40 | 639 | C      |   0.00 |
|         7 | 2009-01-05 11:58:41 | 691 | C      |   0.00 |

+---------+--------------------------------------------------------------------------+
| item_id | name                                                                     |
+---------+--------------------------------------------------------------------------+
|       4 | Explore The Legion Of Honor &amp; The San Francisco Museum of Modern Art |
|       6 | Discover Surfing                                                         |
|      10 | The Secrets Of The Monterey Missions                                     |
|      11 | Discover Historic Cannery Row (CLOSED)                                   |
|      12 | Secrets Of The Hotel Del Monte                                           |
|      15 | History Of The Monterey Bay: 10.000 B.C. To Steinbeck                    |
|      33 | Join the CSUMB Gospel Choir (FULL)                                       |
|      39 | Afghanistan as the Crossroads of Cultures                                |
|      45 | Kayaking and Snorkeling the Monterey Bay                                 |
|      52 | Wires & Wine                                                             |
|      55 | CSUMB Gospel Choir Spring '09                                            |
|      57 | California Mountain Lions                                                |
|      61 | The Science of Aging                                                     |
|      64 | Canine Wellness Through Animal Signing                                   |
+---------+--------------------------------------------------------------------------+


SELECT item_id, name, order_id FROM olli_old_lineitems WHERE new_sku_id IS NULL GROUP BY item_id, order_id ORDER BY item_id, order_id;
SELECT id, name FROM olli_products WHERE name LIKE '%explore the legion%';
SELECT * FROM olli_skus WHERE product_id = 4;

EXPLORE

SELECT id, created FROM olli_orders WHERE id IN (34, 110, 125, 129, 139, 163);


*/
echo '</table>';
die("END");

/*
courses			capacity, category_id, course_num, day, enable, facilitator, fee, id, location, members_free, product_id, 
products		description, enable, id, name, price, product_type_id

lineitems		create_date, id, item_id, key1, name, order_id, price, quantity, total_price
orders_member_id	member_id, create_date, id, status, total

members			USE TABLE
members_courses		member_id, course_id, dropped, id, note, register_date, term_id

*product_types		1 = Course, 2 = Membership
speaker_series		date, description, eanble, id, location, name, speaker, time
----------------------------------------------
academic_years		id, name 
terms			academic_year_id, enable, id, name, registration_start, registration_end, term_start, term_end

truncate olli_products;
truncate olli_products_courses;
truncate olli_products_members;
truncate olli_skus;
truncate olli_skus_courses;
truncate olli_skus_members;
truncate olli_courses_members;


SELECT id, item_id, name, order_id, price, quantity, total_price, type, new_sku_id FROM olli_old_lineitems WHERE item_id NOT IN (16,17) AND new_sku_id IS NULL ORDER BY name ;


UPDATE olli_old_lineitems SET new_sku_id = 16 WHERE item_id = 16;
UPDATE olli_old_lineitems SET new_sku_id = 82 WHERE item_id = 17;
*/

FrameworkManager::loadLogic('product');
FrameworkManager::loadLogic('sku');
FrameworkManager::loadStruct('sku');
$old = new DataAccessObject();
$query = $old->selectQuery("
	SELECT 
		products.description, products.enable, products.id, products.name, products.price, products.product_type_id,
		courses.capacity, courses.category_id, courses.course_num, courses.day, courses.facilitator, courses.fee, courses.id AS course_id, courses.location, courses.members_free, courses.product_id
	FROM olli_old_products AS products
	LEFT JOIN olli_old_courses courses ON courses.product_id = products.id
	ORDER BY products.id");
	while ($row = $query->getNext()) {
echo '<hr>'.$row->name . '<br />';
		$product_struct = new ProductStruct();
		$product_struct->description = $row->description; 
		$product_struct->id = $row->id;
		
		$product_struct->name = $row->name;
		$product_dao = new ProductDAO();
		$product_dao->setForceInsert(true);
		
		if ($row->product_type_id == 1) {
			$product_struct->meta_class_id = 101;
		} else {
			$product_struct->meta_class_id = 100;
		}
	
		if ($row->id != 17) {
			if ($row->id == 16) {
				$product_struct->code = 'MEMBERSHIP';
			}
			$product_struct = $product_dao->save($product_struct);
		}
		
		if ($row->product_type_id == 1) {
			$old->commandQuery("INSERT INTO olli_products_courses (object_id) VALUES('" . $row->id . "')");
		} else {
			if ($row->id != 17) $old->commandQuery("INSERT INTO olli_products_members (object_id) VALUES('" . $row->id . "')");
		}
		
	
	#echo '<pre>';
	##print_r($product_struct);
	#print_r($sku_struct);
	#echo '</pre>';
	
		if ($row->product_type_id == 2) {
			if ($row->id != 17)
			$sku_struct = new SkuStruct();
		
			#$sku_struct->id = $row->id;
			$sku_struct->price = $row->price;
			$sku_struct->product_id = $row->id;
			
			if ($row->product_type_id == 1) {
				$sku_struct->meta_class_id = 102;
			} else {
				$sku_struct->meta_class_id = 103;
			}
			
			$sku_dao = new SkuDAO();
			$sku_dao->setForceInsert(true);
			$sku_struct = $sku_dao->save($sku_struct);
			$old->commandQuery("
				INSERT INTO olli_skus_members(object_id) 
				VALUES ('" . $sku_struct->id . "')
			");
		} else {
			$course_terms = $old->selectQuery("		
				SELECT course_id, term_id 
				FROM olli_old_members_courses 
				WHERE 
					course_id = '" . $row->course_id . "'
				GROUP BY course_id, term_id");
			while ($course_term = $course_terms->getNext()) {
				
				if (!empty($course_term->term_id)) {
					echo '<pre>';
					print_r($course_term);
					echo '</pre>';
					$sku_struct = new SkuStruct();
		
					#$sku_struct->id = $row->id;
					$sku_struct->price = $row->price;
					$sku_struct->stock_qty = $row->capacity;
					$sku_struct->code = $row->course_num;
					$sku_struct->product_id = $row->id;
					
					if ($row->product_type_id == 1) {
						$sku_struct->meta_class_id = 102;
					} else {
						$sku_struct->meta_class_id = 103;
					}
					
					$sku_dao = new SkuDAO();
					#$sku_dao->setForceInsert(true);
					$sku_struct = $sku_dao->save($sku_struct);
					echo '<pre>';
					print_r($sku_struct);
					echo '</pre>';
					$old->commandQuery("
						UPDATE olli_old_members_courses
						SET new_sku_id = '" . $sku_struct->id . "' WHERE course_id = '" . $row->course_id . "' AND term_id = '" . $course_term->term_id . "'");
					
					echo "
						INSERT INTO olli_skus_courses (object_id, day_info, facilitator, fee, location, term_id) 
						VALUES ('" . $sku_struct->id . "', '" .$row->day . "', '" . $row->facilitator . "', '" .$row->fee . "', '" . $row->location . "', '" . $course_term->term_id . "')
					<br>";
					$old->commandQuery("
						INSERT INTO olli_skus_courses (object_id, day_info, facilitator, fee, location, term_id) 
						VALUES ('" . $sku_struct->id . "', '" .$row->day . "', '" . $row->facilitator . "', '" .$row->fee . "', '" . $row->location . "', '" . $course_term->term_id . "')
					");
				}
				$enrolled_students = $old->selectQuery("		
					SELECT member_id, course_id, dropped, note, register_date, term_id
					FROM olli_old_members_courses 
					WHERE 
						course_id = '" . $row->course_id . "' AND term_id = '" . $course_term->term_id . "'");
				while ($enrolled_student = $enrolled_students->getNext()) {
					$old->commandQuery("
						INSERT INTO olli_courses_members (course_term_id, dropped, member_id, note, register_date, term_id)
						VALUES('" . $sku_struct->id . "', '" . $enrolled_student->dropped . "', '" . $enrolled_student->member_id . "', '" . $enrolled_student->note . "', '" . $enrolled_student->register_date . "', '" . $enrolled_student->term_id . "')");
				}
				
				$message = mysql_error();
				if (!empty($message)) die('Message: ' . $message);
			}
			
			
			/*
	$query_member_courses = $old->selectQuery("
		SELECT c.term_id
		FROM olli_old_members_courses c
		WHERE c.course_id = '" . $row->course_id . "'");
	if ($query_member_courses->getCount() == 0) {
		die("NO REGISTRATION");
	} else if ($query_member_courses->getCount() == 1) {
		echo 'UPDATE olli_skus_courses
	} else {
		die("MORE THAN ONE ON id = " . $row->id . ' - ' . $row->course_id . '<br />');
	}
	
			*/
		}
	#	day_info = courses.day
	#	courses.facilitator
	#	courses.fee, courses.id, courses.location, courses.members_free, courses.product_id
	}

####### Additional Membership SKU #########

$sku_struct = new SkuStruct();
		
#$sku_struct->id = $row->id;
$sku_struct->price = 149;
$sku_struct->product_id = 16;
$sku_struct->meta_class_id = 103;
$sku_dao = new SkuDAO();
$sku_dao->setForceInsert(true);
$sku_struct = $sku_dao->save($sku_struct);


######### Old Orders ################
$query = $old->selectQuery("
	SELECT member_id, create_date, id, status, total
	FROM olli_old_orders");
while ($row = $query->getNext()) {
	if ($row->status == 'D') {
		$order_status = 5;
	} else if ($row->status == 'P') {
		$order_status = 1;
	} else if ($row->status == 'C') {
		$order_status = 10;
	} else {
		die("Row Status: " . $row->status);
	}
	$old->commandQuery("INSERT INTO olli_orders (created, customer_id, id, order_status_id, total, updated) VALUES('" . $row->create_date . "', '" . $row->member_id . "', '" . $row->id. "', '" . $order_status . "', '" . $row->total. "', '" . $row->create_date . "')");
}

#$query = $old->selectQuery("
#	SELECT create_date, id, item_id, order_id, price, quantity, total_price FROM olli_old_lineitems
#	");
#while ($row = $query->getNext()) {
#	$old->commandQuery("INSERT INTO olli_order_skus
#}

$messages = DebugDBManager::getMessages();
while ($message = $messages->getNext()) {
echo '<hr>' . $message . '<br />';
}
?>