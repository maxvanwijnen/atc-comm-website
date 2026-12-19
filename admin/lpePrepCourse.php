<?php
require_once __DIR__ . '/auth.php';
requireAdminAuth();

$thisPage = 'http://192.168.178.56/website/admin/login.php?page=prepCourseLPE';
$action = $_GET['action'] ?? '';
$actionMessage = '';

if(empty($actionMessage) && !empty($_GET['status'])) {
    if($_GET['status'] == 'created') {
        $actionMessage = '<div class="actionMessage goodMessage prep-course-flash-message" data-auto-dismiss="true">Voorbereidingscursus opgeslagen</div>';
    }
    else if($_GET['status'] == 'updated') {
        $actionMessage = '<div class="actionMessage goodMessage prep-course-flash-message" data-auto-dismiss="true">Cursusgegevens opgeslagen</div>';
    }
    else if($_GET['status'] == 'participant-removed') {
        $actionMessage = '<div class="actionMessage goodMessage prep-course-flash-message" data-auto-dismiss="true">Deelnemer losgekoppeld van de cursus</div>';
    }
}

if($action == 'save'){
    
    $selectedDate = $_POST['selectedDate'];
    $selectedTime = $_POST['selectedTime'];

    $amsterdamse_tijd = $selectedDate . ' ' . $selectedTime;

    // Stel de tijdzone in op Amsterdam
    $tijdzone = new DateTimeZone('Europe/Amsterdam');

    // Maak een DateTime-object met de juiste tijdzone
    $datetime = new DateTime($amsterdamse_tijd, $tijdzone);

    // Haal de Unix-timestamp op
    $timestamp = $datetime->getTimestamp();

    //echo "Unix-timestamp: " . $timestamp;
    //echo  '********';

    //$sql = "INSERT INTO lpe_prep_courses SET date = ?";
    $sql = "INSERT INTO course_data SET start_date = ?, course_type  = ?, time = ?";
				
	$stmt = $db->prepare($sql);
	$stmt->execute(array($timestamp, 'LPEPREP',$selectedTime));
	$courseId = $db->lastInsertId();

    header('Location: '.$thisPage.'&course='.$courseId.'&status=created');
    exit;
}
if($action == 'update'){

    $selectedDate = $_POST['selectedDate'];
    $selectedTime = $_POST['selectedTime'];
    $id = $_POST['courseId'];

    
    if(!empty($_POST['save']))
    {
        $amsterdamse_tijd = $selectedDate . ' ' . $selectedTime;

        // Stel de tijdzone in op Amsterdam
        $tijdzone = new DateTimeZone('Europe/Amsterdam');

        // Maak een DateTime-object met de juiste tijdzone
        $datetime = new DateTime($amsterdamse_tijd, $tijdzone);

        // Haal de Unix-timestamp op
        $timestamp = $datetime->getTimestamp();

        //$sql = "INSERT INTO lpe_prep_courses SET date = ?";
        $sql = "UPDATE course_data SET start_date = ?, course_type  = ?, time = ? WHERE id = ?";
                    
        $stmt = $db->prepare($sql);
        $stmt->execute(array($timestamp, 'LPEPREP',$selectedTime,$id));
    }
    header('Location: '.$thisPage.'&course='.$id.'&status=updated');
    exit;
}
if($action == 'removeparticipant'){
    $id = $_GET['id'];
    $courseId = $_GET['courseId'];

    $sql = "DELETE FROM lpe_customer_course_data WHERE lpe_customer_id = ? AND course_data_id = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute(array($id, $courseId));

    header('Location: '.$thisPage.'&course='.$courseId.'&status=participant-removed');
    exit;
}
if($action == 'removeCourse')
{
    $id = $_POST['courseId'] ?? '';

    $participantCountQuery = $db->prepare('SELECT COUNT(*) FROM lpe_customer_course_data WHERE course_data_id = ?');
    $participantCountQuery->execute(array($id));
    $participantCount = (int)$participantCountQuery->fetchColumn();

    try {
        $db->beginTransaction();

        $unlinkQuery = $db->prepare('DELETE FROM lpe_customer_course_data WHERE course_data_id = ?');
        $unlinkQuery->execute(array($id));

        $sql = "DELETE FROM course_data WHERE id = ? AND course_type = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute(array($id, 'LPEPREP'));
        $affected_rows = $stmt->rowCount();

        if($affected_rows == 1){
            $db->commit();
            if($participantCount > 0){
                $actionMessage = '<div class="actionMessage goodMessage prep-course-flash-message" data-auto-dismiss="true">Voorbereidingscursus verwijderd. '.$participantCount.' deelnemer(s) zijn losgekoppeld van deze cursus en blijven in de database staan.</div>';
            }
            else {
                $actionMessage = '<div class="actionMessage goodMessage prep-course-flash-message" data-auto-dismiss="true">Voorbereidingscursus verwijderd</div>';
            }
            unset($_GET['course']);
        }
        else {
            $db->rollBack();
            $actionMessage = '<div class="actionMessage errorMessage">De voorbereidingscursus kon niet worden verwijderd.</div>';
            $_GET['course'] = $id;
        }
    }
    catch(Exception $e) {
        if($db->inTransaction()) {
            $db->rollBack();
        }
        $actionMessage = '<div class="actionMessage errorMessage">De voorbereidingscursus kon niet worden verwijderd.</div>';
        $_GET['course'] = $id;
    }

}

function dutchTime($unixTimestamp,$dateFormat = 'Y-m-d') {
    // Set the default timezone to Amsterdam
    date_default_timezone_set('Europe/Amsterdam');

    // Create a DateTime object with the given timestamp and set the timezone to Amsterdam
    $dateTime = new DateTime("@$unixTimestamp");
    $dateTime->setTimezone(new DateTimeZone('Europe/Amsterdam'));

    // Get the Amsterdam time and date in separate variables
    $time = $dateTime->format('H:i'); // Format: Hours:Minutes:Seconds
    $date = $dateTime->format($dateFormat); // Format: Year-Month-Day

    // Return the converted time and date as an array
    return array(
        'time' => $time,
        'date' => $date
    );
}


$rightSide = null;

if(($_GET['course'] ?? '') == 'new') {
    $rightSide = 'new';
    echo 'create something new';
}
else if(!empty($_GET['course'])){

    $rightSide = 'edit';
    $courseId = $_GET['course'];

   

    //GET course data
    //$courseQuery = $db -> prepare('SELECT id,date FROM lpe_prep_courses WHERE id=?');
    $courseQuery = $db -> prepare('SELECT id,start_date,time FROM course_data WHERE id=? AND course_type=?');
    $courseQuery-> execute(array($courseId,'LPEPREP'));
    $selectedCourse = $courseQuery-> fetch(PDO::FETCH_ASSOC);
    
    //GET participants
    $lpeQuery = $db -> prepare('SELECT lpe_customer_id FROM lpe_customer_course_data WHERE course_data_id=?');
    //	Run query
    $lpeQuery-> execute(array($selectedCourse['id']));
    $participants = $lpeQuery-> fetchAll(PDO::FETCH_ASSOC);

    $participantInfo = array();
    foreach($participants as $entry => $participant){
        //GET participant data
        $partQuery = $db -> prepare('SELECT * FROM lpe_customers WHERE id=?');
        //	Run query
        $partQuery-> execute(array($participant['lpe_customer_id']));
        $part = $partQuery-> fetchAll(PDO::FETCH_ASSOC);
        //In case of an empty array (deleted customer) just return the customer_id
        if(sizeof($part) == 0){
            $part['id'] = $participant['lpe_customer_id'];
        }
        $participantInfo[] = $part;
    }

    //echo '******';
    //print_r($participantInfo);
    //echo '******';

    //DB table has to be created
    //GET from DB
}




?>

<div class="content prep-course-wrapper">
    <h1>LPE Prep Course</h1>

    <div class="row>"><a class="blueButton" href="<?= $base_url ?>/website/admin/login.php">Terug</a></div>
    <?=$actionMessage?>

    <?php
    /**GET LPE FROM DB**/


    $lpeQuery = $db -> prepare('SELECT id,start_date,time FROM course_data WHERE course_type=? order by id DESC');
    //	Run query
    $lpeQuery-> execute(array('LPEPREP'));
    $courses = $lpeQuery-> fetchAll(PDO::FETCH_ASSOC);



    
    $prepCourses = null;
    foreach ($courses as $key => $course) {
        $prepCourses .= '<tr>
                            
                            <td>
                                <a href="'.$thisPage.'&course='.$course['id'].'">'.$course['id'].'</a>
                            </td>
                            <td>
                                <a href="'.$thisPage.'&course='.$course['id'].'">LPE Voorbereidingscursus</a>
                            </td>
                            <td>
                                <a href="'.$thisPage.'&course='.$course['id'].'">'.dutchTime($course['start_date'])['date'].'</a>
                            </td>
                            <td>
                                <a href="'.$thisPage.'&course='.$course['id'].'">'.dutchTime($course['start_date'])['time'].'</a>
                            </td>
                            <td>
                                <a class="change-button" href="'.$thisPage.'&course='.$course['id'].'">wijzigen</a>
                            </td>
                        </tr>';
    }

    ?>
    <div class="main-content">
        <div class="content-left">
            <table class="lpe-prep-courses">
                <h2>Cursussen</h2>
                <div class="options-bar"><a href="<?=$thisPage?>&course=new" class="add-button">Toevoegen</a></div>
                <tr>
                    <th>Id</th>
                    <th>Cursus</th>
                    <th>Datum</th>
                    <th>Tijd</th>
                    
                </tr>
                <?=$prepCourses?>
            </table>
        </div>
        <div class="content-right">
            <?php
                if($rightSide == 'edit') {
                    
                    $participants_html = null;

                    //print_r($participantInfo);

                    foreach($participantInfo as $entry => $participant){
                        $link = 'http://192.168.178.56/website/admin/login.php?page=subscriptionsLPE&customer='.$participant[0]['id'];
                        if(!empty($participant[0]['firstName'])){
                            $participants_html .= '<li style="padding:8px;border:1px solid #dcdcdc;border-radius:5px;list-style:none;margin-bottom:5px;">'.$participant[0]['firstName'].' '.$participant[0]['lastName'].' <a href="'.$link.'" style="text-decoration:underline;">Bekijken</a></li>';
                        }
                        else {
                            $participants_html .= '<li style="padding:8px;border:1px solid #dcdcdc;border-radius:5px;list-style:none;margin-bottom:5px;">Deze klantgegevens zijn verwijderd <a href="'.$thisPage.'&action=removeparticipant&id='.$participant['id'].'&courseId='.$selectedCourse['id'].'" style="text-decoration:underline;">Cursusplek vrijgeven</a></li>';
                        }

                    }

                    if(empty($participants_html)){
                        $participants_html = '<p>Er zijn geen deelnemers voor deze cursus</p>';
                    }

                    $datePickerValue = dutchTime($selectedCourse['start_date'])['date'];
                    $datePickerMin = ($selectedCourse['start_date'] < time()) ? dutchTime($selectedCourse['start_date'])['date'] : dutchTime(time())['date'];
                    $nextYear = time()+35569260;
                    $datePickerMax = dutchTime($nextYear)['date'];
                    $participantCount = count($participantInfo);
                    $deleteCourseNotice = '';
                    $deleteCourseModalMessage = '<p>Weet je zeker dat je deze voorbereidingscursus wilt verwijderen?</p>';

                    if($participantCount > 0){
                        $deleteCourseNotice = '<div class="prep-course-delete-notice">Let op: bij verwijderen worden '.$participantCount.' deelnemer(s) losgekoppeld van deze cursus. De deelnemers zelf blijven in de database staan.</div>';
                        $deleteCourseModalMessage .= '<p class="prep-course-delete-modal-warning">De '.$participantCount.' deelnemer(s) worden losgekoppeld van deze cursus en blijven in de database staan.</p>';
                    }

                    $deleteCourseModal = '<div id="deleteCourseModal" class="prep-course-modal" aria-hidden="true"><div class="prep-course-modal__backdrop" onclick="closeDeleteModal()"></div><div class="prep-course-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="deleteCourseModalTitle"><h3 id="deleteCourseModalTitle">Cursus verwijderen</h3>'.$deleteCourseModalMessage.'<div class="prep-course-modal__actions"><button type="button" class="prep-course-modal__button prep-course-modal__button--secondary" onclick="closeDeleteModal()">Annuleren</button><button type="button" class="prep-course-modal__button prep-course-modal__button--danger" onclick="submitDeleteCourse()">Cursus verwijderen</button></div></div></div>';

                    echo '<div class="course-info">
                            <h2>LPE voorbereidingscursus</h2>
                            <form action="'.$thisPage.'&action=update" method="POST" id="courseForm">
                            <input type="hidden" name="courseId" value="'.$selectedCourse['id'].'">
                            <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin:15px 0 25px 0;">
                                <input type="submit" name="save" value="Cursus opslaan">
                                <input type="button" name="deleteCourse" value="Cursus verwijderen" class="delete" onclick="openDeleteModal()" >
                                '.$deleteCourseNotice.'
                            </div>
                            <div style="padding-bottom:20px;border-bottom:1px solid #dcdcdc;margin-bottom:20px;">
                                <h3 style="margin-bottom:15px;">Cursusgegevens</h3>
                                <div>
                                    <strong>
                                        Datum:
                                    </strong>
                                        '.dutchTime($selectedCourse['start_date'])['date'].'
                                        <input type="date" id="start" name="selectedDate" value="'.$datePickerValue.'" min="'.$datePickerMin.'" max="'.$datePickerMax.'" />
                                </div>
                                <div>
                                    <strong>
                                        Tijd:
                                    </strong>
                                        '.dutchTime($selectedCourse['start_date'])['time'].'
                                        <select id="timeSelect" name="selectedTime">';
                                    for ($i=8; $i < 24; $i++) { 
                                        for ($j = 0; $j <= 1; $j++) {
                                            $minutes = ($j === 0) ? '00' : '30';
                                            $time = sprintf('%02d:%s', $i, $minutes);
                                    
                                            if ($time == dutchTime($selectedCourse['start_date'])['time']) {
                                                $selected = 'SELECTED';
                                            } else {
                                                $selected = null;
                                            }
                                    
                                            echo '<option ' . $selected . ' value="' . $time . '">' . $time . '</option>';
                                        }
                                    }
                                    echo '
                                        </select>
                                </div>
                            </div>
                            <div style="margin-top:20px;">
                                <h3 style="margin-bottom:15px;">Deelnemers</h3>
                                <h2>Deelnemers ('.$participantCount.'/4)</h2>
                                '.$participants_html.'
                            </div>
                            </form>
                            '.$deleteCourseModal.'
                            
                        </div>';
                        echo '<script>
                            function openDeleteModal() {
                                var modal = document.getElementById("deleteCourseModal");
                                if (modal) {
                                    modal.classList.add("is-visible");
                                    document.body.classList.add("prep-course-modal-open");
                                }
                            }

                            function closeDeleteModal() {
                                var modal = document.getElementById("deleteCourseModal");
                                if (modal) {
                                    modal.classList.remove("is-visible");
                                    document.body.classList.remove("prep-course-modal-open");
                                }
                            }

                            function submitDeleteCourse() {
                                document.getElementById("courseForm").action = "'.$thisPage.'&action=removeCourse";
                                document.getElementById("courseForm").submit();
                            }

                            document.addEventListener("keydown", function(event) {
                                if (event.key === "Escape") {
                                    closeDeleteModal();
                                }
                            });
                        </script>';
                        
                }
                else if($rightSide == 'new') {
                    echo '<div class="course-info">
                    <h2>LPE voorbereidingscursus aanmaken</h2>
                    <form action="'.$thisPage.'&action=save" method="POST">
                        <div>
                        
                            <label for="start">Start date:</label>

                            <input type="date" id="start" name="selectedDate" value="'.date('Y-m-d').'" min="'.date('Y-01-01').'" max="'.date('Y-12-31', strtotime('+3 year')).'" />
                        </div>
                        <div>
                                <label for="timeSelect">Kies een tijd:</label>
                                    <select id="timeSelect" name="selectedTime">
                                        <option value="08:00">08:00</option>
                                        <option value="08:30">08:30</option>
                                        <option value="09:00">09:00</option>
                                        <option value="09:30">09:30</option>
                                        <option value="10:00">10:00</option>
                                        <option value="10:30">10:30</option>
                                        <option value="11:00">11:00</option>
                                        <option value="11:30">11:30</option>
                                        <option value="12:00">12:00</option>
                                        <option value="12:30">12:30</option>
                                        <option value="13:00">13:00</option>
                                        <option value="13:30">13:30</option>
                                        <option value="14:00">14:00</option>
                                        <option value="14:30">14:30</option>
                                        <option value="15:00">15:00</option>
                                        <option value="15:30">15:30</option>
                                        <option value="16:00">16:00</option>
                                        <option value="16:30">16:30</option>
                                        <option value="17:00">17:00</option>
                                        <option value="17:30">17:30</option>
                                        <option value="18:00">18:00</option>
                                        <option value="18:30">18:30</option>
                                        <option value="19:00">19:00</option>
                                        <option value="19:30">19:30</option>
                                        <option value="20:00">20:00</option>
                                        <option value="20:30">20:30</option>
                                        <option value="21:00">21:00</option>
                                        <option value="21:30">21:30</option>
                                        <option value="22:00">22:00</option>
                                        <option value="22:30">22:30</option>
                                        <option value="23:00">23:00</option>
                                        <option value="23:30">23:30</option>
                                    </select>
                                    
                        </div>
                        <div>
                            <button type="submit" value="Opslaan" class="save-button">Cursus aanmaken</button>
                        </div>
                    </form>
                </div>';
                }
                else {
                    echo '<div class="empty-message">geen cursus geselecteerd</div>';
                }
            ?>
        </div>
    </div>
    <script>
        (function() {
            var flashMessages = document.querySelectorAll("[data-auto-dismiss='true']");
            if (!flashMessages.length) {
                return;
            }

            setTimeout(function() {
                flashMessages.forEach(function(message) {
                    message.classList.add("is-hiding");
                    setTimeout(function() {
                        if (message && message.parentNode) {
                            message.parentNode.removeChild(message);
                        }
                    }, 350);
                });
            }, 3000);
        })();
    </script>

</div>


