<?php
require_once __DIR__ . '/auth.php';
requireAdminAuth();

if(empty($_GET['lang'])){
	$_GET['lang'] = 'nl';
}


if(isset($_POST['save'])){
	$sql = "UPDATE page_items SET page_id = ?,
				name_tag = ?,
				title = ?,
				content = ?,
				button_text = ?
				WHERE id = ?";


	$stmt = $db->prepare($sql);
	$stmt->execute(array($_POST['page_id'] ?? '',$_POST['name_tag'] ?? '',$_POST['title'] ?? '',$_POST['content'] ?? '',$_POST['button_text'] ?? '',$_POST['id'] ?? ''));
	$affected_rows = $stmt->rowCount();

	if($affected_rows == 1){
		echo '<span class="actionMessage goodMessage">Pagina opgeslagen</span>';
	}
}

/**GET LPE FROM DB**/
$lpeQuery = $db -> prepare('SELECT id,name FROM pages WHERE url =? AND lang =?');
//	Run query
$lpeQuery-> execute(array('lpe',$_GET['lang']));
$lpe = $lpeQuery-> fetch(PDO::FETCH_ASSOC);

/**GET LPE-ITEMS FROM DB **/
$lpeItemsQuery = $db -> prepare('SELECT id,title FROM page_items WHERE page_id =?');
//	Run query
$lpeItemsQuery-> execute(array($lpe['id']));
$lpeItems = $lpeItemsQuery-> fetchAll(PDO::FETCH_ASSOC);

foreach ($lpeItems as $key => $item) {
	$menuItems .= '<li><a href="'.$base_url.'/website/admin/login.php?page=pageEditorLPE&lang='.$_GET['lang'].'&item='.$item['id'].'">'.$item['title'].'</a></li>';
}
echo '<div class="row>"><a class="blueButton" href="'.$base_url.'/website/admin/login.php">Terug</a>';
echo '<a href="'.$base_url.'/website/admin/login.php?page=pageEditorLPE&lang=nl" class="blueButton">NL</a><a href="'.$base_url.'/website/admin/login.php?page=pageEditorLPE&lang=en" class="blueButton">EN</a></div>';
echo '<ul class="verticalMenu">
	<li><strong>'.$lpe['name'].'</strong></li>
	'.$menuItems.'
</ul>';


if(isset($_GET['item'])){

	/**GET LPE-ITEMS FROM DB**/
	$pageItemQuery = $db -> prepare('SELECT id,page_id,name_tag,title,content,lang,button_text FROM page_items WHERE id =?');
	//	Run query
	$pageItemQuery-> execute(array($_GET['item']));
	$pageItems = $pageItemQuery-> fetch(PDO::FETCH_ASSOC);



	echo '<div class="editorArea">';
	//print_r($pageItems);
	echo '<form class="editorForm" method="POST" action="'.$base_url.'/website/admin/login.php?page=pageEditorLPE&lang='.$_GET['lang'].'&item='.$_GET['item'].'">
	<ul>
		<li>
			<label>Page Id</label>
			<input type="text" name="page_id" value="'.$pageItems['page_id'].'">
			<input type="hidden" name="id" value="'.$pageItems['id'].'">
		</li><li>
			<label>Name Tag</label>
			<input type="text" name="name_tag" value="'.$pageItems['name_tag'].'">
		</li><li>
				<label>Titel</label>
				<input type="text" name="title" value="'.$pageItems['title'].'">
		</li><li>
				<label>Button text</label>
				<input type="text" name="button_text" value="'.$pageItems['button_text'].'">
		</li><li>
				<label>Content</label>
			<textarea id="editor1" name="content">'.$pageItems['content'].'</textarea>
		</li>
		<li>
<input type="submit" value="Opslaan" name="save">
		</li>
	</ul>
			</form>';
	echo '</div>
<script>
 CKEDITOR.replace( \'editor1\' );
 </script>
	';
}

?>
