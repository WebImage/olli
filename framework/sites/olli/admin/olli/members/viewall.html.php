<?php
FrameworkManager::loadLibrary('db.daosearch');

$terms = TermLogic::getTerms(false);

$term_list = new Collection();
$any = new stdClass();
$any->id = '';
$any->name = '-- Any --';
$term_list->add($any);

/** @var TermStruct $term */
foreach($terms as $term) {
	$obj = new stdClass();
	$obj->id = $term->id;
	$obj->name = $term->academic_year . ' ' . $term->name;
	$term_list->add($obj);
}

$ctl_course_terms = Page::getControlById('coursetermid');
$ctl_course_terms->setData($term_list);

$ctl_member_terms = Page::getControlById('membertermid');
$ctl_member_terms->setData($term_list);

$search = new DAOSearch('skus');
$search->addJoin(new DAOJoin('meta_classes', DAOSearch::JOIN_INNER, ['meta_classes.id' => 'skus.meta_class_id']));
$search->addJoin(new DAOJoin('products', DAOSearch::JOIN_INNER, ['products.id' => 'skus.product_id']));
$search->addSearchField(new DAOSEarchField('meta_classes', 'name', 'MemberSku'));

$dao = new DataAccessObject();
$membership_types = $dao->search($search);
$membership_types->insert($any);

$ctl_memberships = Page::getControlById('membertype');
$ctl_memberships->setData($membership_types);