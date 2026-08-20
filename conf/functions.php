<?php

function setLang(){
	//if the lang variable is nl or en change it.
	if(isset($_GET['lang']) && (($_GET['lang'] ?? '') == 'nl' OR ($_GET['lang'] ?? '') == 'en')){
		$language = $_GET['lang'] ?? '';
	}
	//If the variable is empty or not like nl or en, set to default
	else {
		$language = 'nl';
	}

	//in case the user navigates to the home page with a lang selected
	//the lang value will be in the $_GET[page] variable
	if(isset($_GET['page']) && (($_GET['page'] ?? '') == 'nl' OR ($_GET['page'] ?? '') == 'en')){
		$language = $_GET['page'] ?? '';
	}

	return $language;
}

function getPage(){
	if(!isset($_GET['page']) || ($_GET['page'] ?? '') == 'nl' OR ($_GET['page'] ?? '') == 'en' or empty($_GET['page'])){
		$page['thisPage'] = ''; 
		$page['urlPart'] = '';
	}
	else {
		$page['thisPage'] = $_GET['page'] ?? '';
		$page['urlPart'] = '/'.($_GET['page'] ?? '');
	}

	return $page;


}

function getPageItemsFromDb ($page_id){

require('website/conf/db_pdo_connect.php');
$page_items = $db -> prepare('SELECT name_tag,title,content,button_text FROM page_items where page_id =?');
 
 //	Run query
$page_items -> execute(array($page_id));

$page_item = $page_items-> fetchAll(\PDO::FETCH_GROUP|\PDO::FETCH_UNIQUE);

return $page_item;
}
?>