<?php
// Bedankmelding tonen als success=1 in de URL staat
if (isset($_GET['success']) && ($_GET['success'] ?? '') == '1') {
  $score = isset($_GET['score']) ? htmlspecialchars($_GET['score'] ?? '') : '';
  $lang = (isset($_GET['lang']) && ($_GET['lang'] ?? '') === 'en') ? 'en' : 'nl';
  $msg = $lang === 'nl'
    ? '<strong>Uw aanvraag is ontvangen</strong><br>Wij nemen zo snel mogelijk contact met u op.'
    : '<strong>Your request has been received</strong><br>We will contact you as soon as possible.';
  echo '<div style="width:100%; border-radius:10px; padding:30px; background:#dff0d8; color:#3c763d; text-align:center; margin-top:20px;">'
    .$msg.
    ($score !== '' ? '<br><span style="font-size:13px;color:#222;">reCAPTCHA score: '.$score.'</span>' : '')
    .'</div>';
}

// Debug info tonen als aanwezig
if (isset($_GET['debug'])) {
    echo '<div style="position:fixed;top:10px;right:10px;background:#000;color:#fff;padding:20px;z-index:9999;font-family:monospace;max-width:800px;overflow:auto;">
    <pre>'.htmlspecialchars(rawurldecode($_GET['debug'] ?? '')).'</pre>
    </div>';
}

if(empty($_GET['lang'])) {
  $_GET['lang'] = 'nl';
}
if(empty($_POST['type'])) {
  $type = "RT";
}
else{
  $type = $_POST['type'] ?? '';
}
$title['error']['nl'] = 'Helaas, er is iets mis gegaan';
$title['error']['en'] = 'Something went wrong';

$title['RT']['en'] = 'Thank you for your demo request';
$title['RT']['nl'] = 'Bedankt voor de RT demo aanvraag';
$title['LPE']['en'] = 'Thank you for your demo request';
$title['LPE']['nl'] = 'Bedankt voor de LPE demo aanvraag';

$message['RT']['nl'] = 'In onderstaande korte demo video leggen wij uit hoe de Distance Learning ICAO RT training gegeven wordt.<br>De manier van lesgeven en inbreng van dagelijkse praktijkervaring maken het verschil.';
$message['RT']['en'] = 'In the short video below we explain how the Distance Learning ICAO RT training is given.<br>The way of teaching and the input of daily operational experience makes the difference.';
$message['LPE']['nl'] = 'In onderstaande korte demo video leggen wij uit hoe het Distance Learning ICAO LPE afgelegd kan worden.<br>Ervaar het gemak van de online test die op elk gewenst tijdstip kan worden afgelegd. De test is oa EASA erkend.';
$message['LPE']['en'] = 'In the short video below we explain how you can take the online ICAO LPE. Experience the ease of the online exam which can be taken any time.<br>The exam is also EASA approved.';

// --- recaptcha score boven het filmpje tonen ---
$recaptchaScoreMsg = '';
if (isset($_GET['score']) && ($_GET['score'] ?? '') !== '') {
  $score = htmlspecialchars($_GET['score'] ?? '');
  $recaptchaScoreMsg = '<div style="width:100%;border-radius:10px;padding:18px 30px;background:#e8e8e8;color:#222;text-align:center;margin-bottom:18px;">reCAPTCHA score: '.$score.'</div>';
}

echo '
  <div class="row content-row">
  <div class="col-1">&nbsp;</div>
  <div class="col-10 content">
  <h3>'.$title[$type][$_GET['lang']].'</h3>
  <p>'.$message[$type][$_GET['lang']].'</p>
  '.$recaptchaScoreMsg.'
  <video controls="controls">
    <source src="'.$base_url.'/website/videos/'.$type.'_'.strtoupper($_GET['lang']).'_x264.mp4" type="video/mp4" />
  </video>
  </div>
  <div class="col-1">&nbsp;</div>
  </div>';

?>
