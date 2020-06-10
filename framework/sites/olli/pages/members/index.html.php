<?php

$user = Membership::getUser();

if (!$user) Page::redirect('/');

$credits = CourseCreditLogic::getAvailableCredits($user->getId());