<?php
require_once __DIR__ . '/auth.php';
requireAdminAuth();

echo '<script>
function confirmDeleteHeaderImage(id, page) {
    var confirmDelete = confirm("Weet je zeker dat je deze afbeelding wilt verwijderen?");

    if (confirmDelete) {
        // Als bevestigd, doorsturen naar de PHP-pagina met de id en pagina-informatie
        window.location.href = "'.$base_url.'/website/admin/login.php?page=" + page + "&action=delete&object=" + id;
    }
}

function confirmUpdateHeaderImage(id, page) {
    var confirmUpdate = confirm("Weet je zeker dat je deze afbeelding wilt bijwerken??");
    console.log("bla 1");
    if (confirmUpdate) {
      console.log("bla 2");
        // Als bevestigd, doorsturen naar de PHP-pagina met de id en pagina-informatie
        window.location.href = "'.$base_url.'/website/admin/login.php?page=playlist&action=update&object=" + id;
        // Hier kun je verdere logica toevoegen voor het bijwerken van de afbeelding
        alert("Afbeelding bijgewerkt voor id: " + id);
    }
}
</script>';

if (isset($_GET['object']) && $_GET['action'] == 'delete') {
    $deletestmt = $db->prepare("DELETE FROM header_images WHERE id = ?");
    $deletestmt->execute(array($_GET['object']));
}

if (isset($_GET['object']) && $_GET['action'] == 'update') {
  $deletestmt = $db->prepare("UPDATE header_images SET country=? WHERE id = ?");
  $deletestmt->execute(array($_POST['country'],$_GET['object']));
}
if (isset($_POST['headerImage'])) {
    $uploaddir = './../images/header/';
    $uploadfile = $uploaddir . basename($_FILES['fileToUpload']['name']);
    $image = basename($_FILES['fileToUpload']['name']);
    $location = $base_url.'/images/header/'.basename($_FILES['fileToUpload']['name']);

    if (move_uploaded_file($_FILES['fileToUpload']['tmp_name'], $uploadfile)){
        $stmt = $db->prepare("INSERT INTO header_images(name) VALUES(:filename)");
        $stmt->execute(array(':filename' => $image));
        echo '<p>De afbeelding is geüpload</p>';
    }
    else{
        echo 'Er is iets misgegaan';
    }
}

/**GET header images**/
$headerImageQuery = $db->prepare('SELECT id,name, country FROM header_images');
$headerImageQuery->execute(array());
$headerImages = $headerImageQuery->fetchAll(PDO::FETCH_ASSOC);

echo '<div class="row">
        <a class="blueButton" href="'.$base_url.'/website/admin/login.php">Terug</a>
    </div>';

echo '<div class="row">
        <div class="newPhotoUpload">
            <h3>Foto uploaden</h3>
            <form action="'.$base_url.'/website/admin/login.php?page=playlist" method="post" enctype="multipart/form-data">
                <input type="file" name="fileToUpload" id="fileToUpload">
                <input type="submit" value="Afbeelding uploaden" name="headerImage">
            </form>
        </div>
    </div>';
?>
<table class="faq">
  <tr>
  <th>Afbeelding naam</th>
  <th>Afbeelding</th>
  <th>Toon in land</th>
  <th>Bijwerken</th>
  <th>Verwijderen</th>
  </tr>
<?php foreach ($headerImages as $key => $image) {
  echo '<form action="'.$base_url.'/website/admin/login.php?page=playlist&action=update&object='.$image['id'].'" method="post" enctype="multipart/form-data">
        <tr> 
          <td>'.$image['name'].'</td>
          <td>
            <img src="'.$base_url.'/website/images/header/'.$image['name'].'" alt="'.$image['name'].'">
          </td>
          <td>
            <select name="country">
              <option value="NL"'.($image['country'] == 'NL' ? ' selected' : '').'>Nederland</option>
              <option value="US"'.($image['country'] == 'US' ? ' selected' : '').'>Amerika</option>
              <option value="ES"'.($image['country'] == 'ES' ? ' selected' : '').'>Spanje</option>
              <option value="CH"'.($image['country'] == 'CH' ? ' selected' : '').'>Zwiterland</option>
              <option value="FR"'.($image['country'] == 'FR' ? ' selected' : '').'>Frankrijk</option>
              <option value="PT"'.($image['country'] == 'PT' ? ' selected' : '').'>Portugal</option>
              <option value="AT"'.($image['country'] == 'AT' ? ' selected' : '').'>Oostenrijk</option>
              <option value="IT"'.($image['country'] == 'IT' ? ' selected' : '').'>Italie</option>
              <option value="CZ"'.($image['country'] == 'CZ' ? ' selected' : '').'>Tsjechie</option>
              <option value="DE"'.($image['country'] == 'DE' ? ' selected' : '').'>Duitsland</option>
              <option value="PL"'.($image['country'] == 'PL' ? ' selected' : '').'>Polen</option>
              <option value="TR"'.($image['country'] == 'TR' ? ' selected' : '').'>Turkije</option>
              <option value="EE"'.($image['country'] == 'EE' ? ' selected' : '').'>Estland</option>
              <option value="LV"'.($image['country'] == 'LV' ? ' selected' : '').'>Letland</option>
              <option value="LT"'.($image['country'] == 'LT' ? ' selected' : '').'>Litouwen</option>
            </select>
          </td>
          <td>
            <input type="submit" value="Opslaan" name="savePlaylistItem" class="update" onclick="return confirm(\'Weet je zeker dat je deze afbeelding wilt bijwerken?\')" />
          </td>
          <td>
            <input type="button" value="Verwijderen" name="deleteCustomer" class="delete" onClick="confirmDeleteHeaderImage('.$image['id'].',\'playlist\')">
          </td>
        </tr>
        </form>';
}
echo '</table>';
?>
