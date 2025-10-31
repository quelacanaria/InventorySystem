<?php

$table_columns_mapping = [
	'users' => [
		'user_pic', 'first_name', 'last_name', 'email', 'password', 'position', 'created_at', 'update_at','ARCHIVED'
	],
	'products' => [
		'NAME', 'QUANTITY', 'UNIT', 'IMAGES', 'MFG', 'EXP', 'DESCRIPTION', 'created_by', 'created_at', 'updated_at', 'ARCHIVED'
	],
	'activitylogs' => [
		'user_id', 'action_made', 'created_at'
	],
	'loginlogs' => [
		'user_id', 'login_logout', 'created_at'
	]
]; 
?> 