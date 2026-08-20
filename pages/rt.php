<?php




/**GET course information**/
$course_query = $db -> prepare('SELECT page_item_id, duration, frequency, location, self_study_hours, content, costs FROM courses where lang =?');

//	Run query
$course_query -> execute(array($language));

/*Create a new array , key = name_tag of the course**/
while ($row = $course_query->fetch(PDO::FETCH_ASSOC)) {
    $course[$row['page_item_id']] = $row;
}

/**COURSE DATES**/
//$course_date_query = $db -> prepare('SELECT id, class_id, start_date, course_type, time, location, status FROM course_data where lang =? order by class_id ASC');

$course_date_query_VFR = $db -> prepare('SELECT id, start_date, course_type, time FROM course_data WHERE course_type = "VFR" AND start_date > '.time().' ORDER BY start_date ASC');

//	Run query
$course_date_query_VFR -> execute(array());

$course_dates_VFR = $course_date_query_VFR -> fetchAll(PDO::FETCH_ASSOC);



$course_date_query_IFR = $db -> prepare('SELECT id, start_date, course_type, time FROM course_data WHERE course_type = "IFR"  AND start_date > '.time().' ORDER BY start_date ASC');

//	Run query
$course_date_query_IFR -> execute(array());

$course_dates_IFR = $course_date_query_IFR -> fetchAll(PDO::FETCH_ASSOC);

$course_date_query_REFRESHER = $db -> prepare('SELECT id, start_date, course_type, time FROM course_data WHERE course_type = "REFRESHER"  AND start_date > '.time().' ORDER BY start_date ASC');

//	Run query
$course_date_query_REFRESHER -> execute(array());

$course_dates_REFRESHER = $course_date_query_REFRESHER -> fetchAll(PDO::FETCH_ASSOC);



//MailchimpLink

$MailchimpLinkQueryEN = $db -> prepare('SELECT name,value FROM settings WHERE name = "mailChimpLinkEN"');

//	Run query
$MailchimpLinkQueryEN -> execute(array());

$MailchimpLinkEN = $MailchimpLinkQueryEN -> fetchAll(PDO::FETCH_ASSOC);



$MailchimpLinkQueryNL = $db -> prepare('SELECT name,value FROM settings WHERE name = "mailChimpLinkNL"');

//	Run query
$MailchimpLinkQueryNL -> execute(array());

$MailchimpLinkNL = $MailchimpLinkQueryNL -> fetchAll(PDO::FETCH_ASSOC);



if ($language == 'en') {
    $mailChimpLink = '<a href="'.$MailchimpLinkEN[0]['value'].'">Click here for a full list of course dates</a>';
}
else
{
    $mailChimpLink = '<a href="'.$MailchimpLinkNL[0]['value'].'">Bekijk de volledige lijst met cursus data</a>';
}




//Set register button text depending on language
if($language == 'nl'){
    $buttonText = 'Meld u aan voor deze cursus';
}
else if($language == 'en'){
    $buttonText = 'Enrol yourself in this course';
}


$courseItems = array();
$courseItems['nl']['duration'] = 'Duur';
$courseItems['en']['duration'] = 'Duration';

$courseItems['nl']['frequency'] = 'Frequentie';
$courseItems['en']['frequency'] = 'Frequency';

$courseItems['nl']['location'] = 'Locatie';
$courseItems['en']['location'] = 'Location';

$courseItems['nl']['self-study-hours'] = 'Duur';
$courseItems['en']['self-study-hours'] = 'Duration';

$courseItems['nl']['content'] = 'Inhoud';
$courseItems['en']['content'] = 'Content';

$courseItems['nl']['costs'] = 'Kosten';
$courseItems['en']['costs'] = 'costs';

echo '
<div class="row">
	<div class="col-1">&nbsp;</div>
	<div class="col-10 content" id="rt-training">
	<h3>'.strtoupper($page_item['rt-training']['title']).'</h3>
	'.$page_item['rt-training']['content'].'
		</div>
	<div class="col-1">&nbsp;</div>
	</div>
<div class="row vfr-rt-details rt-details-1" id="vfr-rt-training">
	<div class="col-1">&nbsp;</div>
	<div class="col-10">
	<h3 id="vfr-rt">'.strtoupper($page_item['vfr-rt-training']['title']).'</h3>
	<div class="content">'.$page_item['vfr-rt-training']['content'].'<a href="https://checkout.atc-comm.com/rt-course-vfr" class="RTRegisterButton">'.$buttonText.'</a>
	</div>
	<ul class="items">
		<li class="item">
			<ul>
				<li class="info-icon"><img src="'.$base_url.'/website/icons/clock.png" alt=""></li><li class="info-title">'.$courseItems[$language]['duration'].'</li><li class="info_descr">'.$course['vfr-rt-training']['duration'].'</li>
			</ul>
		</li><li class="item">
			<ul>
				<li class="info-icon"><img src="'.$base_url.'/website/icons/calendar.png" alt=""></li><li class="info-title">'.$courseItems[$language]['frequency'].'</li><li class="info_descr">'.$course['vfr-rt-training']['frequency'].'</li>
			</ul>
		</li><li class="item">
			<ul>
				<li class="info-icon"><img src="'.$base_url.'/website/icons/location_pin.png" alt=""></li><li class="info-title">'.$courseItems[$language]['location'].'</li><li class="info_descr">'.$course['vfr-rt-training']['location'].'</li>
			</ul>
		</li><li class="item">
			<ul>
				<li class="info-icon"><img src="'.$base_url.'/website/icons/study.png" alt=""></li><li class="info-title">'.$courseItems[$language]['self-study-hours'].'</li><li class="info_descr">'.$course['vfr-rt-training']['self_study_hours'].'</li>
			</ul>
		</li><li class="item">
			<ul>
				<li class="info-icon"><img src="'.$base_url.'/website/icons/content.png" alt=""></li><li class="info-title">'.$courseItems[$language]['content'].'</li><li>'.$course['vfr-rt-training']['content'].'</li>
			</ul>
		</li><li class="item">
			<ul>
				<li class="info-icon"><img src="'.$base_url.'/website/icons/costs.png" alt=""></li><li class="info-title">'.$courseItems[$language]['costs'].'</li><li>'.$course['vfr-rt-training']['costs'].'</li>
			</ul>
		</li>
		</ul>

		</div>
	<div class="col-1">&nbsp;</div>
</div>
<div class="row ifr-rt-details rt-details-1" id="ifr-rt-training">
	<div class="col-1">&nbsp;</div>
	<div class="col-10">
	<h3 id="ifr-rt">IFR RT COURSE</h3>
	<div class="content">'.$page_item['ifr-rt-training']['content'].'<br><br>
		<a href="https://checkout.atc-comm.com/rt-course-ifr" class="RTRegisterButton">'.$buttonText.'</a>
	</div>
	<ul class="items">
		<li class="item">
			<ul>
				<li class="info-icon"><img src="'.$base_url.'/website/icons/clock.png" alt=""></li><li class="info-title">'.$courseItems[$language]['duration'].'</li><li class="info_descr">'.$course['ifr-rt-training']['duration'].'</li>
			</ul>
		</li><li class="item">
			<ul>
				<li class="info-icon"><img src="'.$base_url.'/website/icons/calendar.png" alt=""></li><li class="info-title">'.$courseItems[$language]['frequency'].'</li><li class="info_descr">'.$course['ifr-rt-training']['frequency'].'</li>
			</ul>
		</li><li class="item">
			<ul>
				<li class="info-icon"><img src="'.$base_url.'/website/icons/location_pin.png" alt=""></li><li class="info-title">'.$courseItems[$language]['location'].'</li><li class="info_descr">'.$course['ifr-rt-training']['location'].'</li>
			</ul>
		</li><li class="item">
			<ul>
				<li class="info-icon"><img src="'.$base_url.'/website/icons/study.png" alt=""></li><li class="info-title">'.$courseItems[$language]['self-study-hours'].'</li><li class="info_descr">'.$course['ifr-rt-training']['self_study_hours'].'</li>
			</ul>
		</li><li class="item">
			<ul>
				<li class="info-icon"><img src="'.$base_url.'/website/icons/content.png" alt=""></li><li class="info-title">'.$courseItems[$language]['content'].'</li><li>'.$course['ifr-rt-training']['content'].'</li>
			</ul>
		</li><li class="item">
			<ul>
				<li class="info-icon"><img src="'.$base_url.'/website/icons/costs.png" alt=""></li><li class="info-title">'.$courseItems[$language]['costs'].'</li><li>'.$course['ifr-rt-training']['costs'].'</li>
			</ul>
		</li>
		</ul>

		</div>
	<div class="col-1">&nbsp;</div>
</div>
<div class="row refresher-rt-details rt-details-1" id="rt-refresher-training">
	<div class="col-1">&nbsp;</div>
	<div class="col-10">
	<h3 id="rt-refresher">RT REFRESHER COURSE</h3>
	<div class="content">'.$page_item['rt-refresher-training']['content'].'<br><br>
		<a href="'.$base_url.'/website/enrolmentForms/rtRegister.php?type=refresher&lang='.$language.'" class="RTRegisterButton fancybox fancybox.iframe">'.$buttonText.'</a>
		</div>
		<ul class="items">
		<li class="item">
			<ul>
				<li class="info-icon"><img src="'.$base_url.'/website/icons/clock.png" alt=""></li><li class="info-title">'.$courseItems[$language]['duration'].'</li><li class="info_descr">'.$course['rt-refresher-training']['duration'].'</li>
			</ul>
		</li><li class="item">
			<ul>
				<li class="info-icon"><img src="'.$base_url.'/website/icons/calendar.png" alt=""></li><li class="info-title">'.$courseItems[$language]['frequency'].'</li><li class="info_descr">'.$course['rt-refresher-training']['frequency'].'</li>
			</ul>
		</li><li class="item">
			<ul>
				<li class="info-icon"><img src="'.$base_url.'/website/icons/location_pin.png" alt=""></li><li class="info-title">'.$courseItems[$language]['location'].'</li><li class="info_descr">'.$course['rt-refresher-training']['location'].'</li>
			</ul>
		</li><li class="item">
			<ul>
				<li class="info-icon"><img src="'.$base_url.'/website/icons/study.png" alt=""></li><li class="info-title">'.$courseItems[$language]['self-study-hours'].'</li><li class="info_descr">'.$course['rt-refresher-training']['self_study_hours'].'</li>
			</ul>
		</li><li class="item">
			<ul>
				<li class="info-icon"><img src="'.$base_url.'/website/icons/content.png" alt=""></li><li class="info-title">'.$courseItems[$language]['content'].'</li><li>'.$course['rt-refresher-training']['content'].'</li>
			</ul>
		</li><li class="item">
			<ul>
				<li class="info-icon"><img src="'.$base_url.'/website/icons/costs.png" alt=""></li><li class="info-title">'.$courseItems[$language]['costs'].'</li><li>'.$course['rt-refresher-training']['costs'].'</li>
			</ul>
		</li>
		</ul>

		</div>
	<div class="col-1">&nbsp;</div>
</div>

';?>
<div class="row rt-course-data">
    <div class="col-1">&nbsp;</div>
    <div class="col-10">
        <h3 id="rt-course-data">RT COURSE DATA</h3>

        <style type="text/css">

            .display_archive {font-family: arial,verdana; font-size: 12px;color:#31a6d5;font-weight:bold;}
            .campaign {line-height: 125%; margin: 5px 0px 10px 0px; background:#353535;padding:10px;}
            .campaign a {
                text-decoration:none;
                color:white;
            }
            .RT_Coursedate_Wrapper {
                display: flex;
                width:100%;
                flex-direction: row;
                flex-wrap: wrap;
                justify-content:space-around;
            }
            .RT_Coursedate_column {
                width: 300px;
            }
            .mailChimpLink {
                width: 70%;
                color:white;
                text-align: center;
                margin-bottom:40px;
            }

            .mailChimpLink a{
                width: 100%;
                color:white;
                text-decoration: none;
                text-align: right;
            }
            .course_time {
                color:#31a6d5;
                margin-top:4px;
                font-weight: bold;
            }
        </style>
        <!--<script language="javascript" src="//atc-comm.us7.list-manage.com/generate-js/?u=9f9ca57805703b7f1f161783f&fid=11609&show=10" type="text/javascript"></script>-->



    </div>

    <?php




    ?>
    <div class="col-1">&nbsp;</div>
    <?php




    switch($language) {
        case 'en':
            $format = 'n j, Y';
            break;
        case 'nl' :
            $format = 'j n, Y';
            break;
        default:
            $format = 'j n, Y';
    }
    function translateMonth($input,$lang) {

        $months['nl'][1] = 'januari';
        $months['nl'][2] = 'februari';
        $months['nl'][3] = 'maart';
        $months['nl'][4] = 'april';
        $months['nl'][5] = 'mei';
        $months['nl'][6] = 'juni';
        $months['nl'][7] = 'juli';
        $months['nl'][8] = 'augustus';
        $months['nl'][9] = 'september';
        $months['nl'][10] = 'oktober';
        $months['nl'][11] = 'november';
        $months['nl'][12] = 'december';
        $months['en'][1] = 'January';
        $months['en'][2] = 'February';
        $months['en'][3] = 'March';
        $months['en'][4] = 'April';
        $months['en'][5] = 'May';
        $months['en'][6] = 'June';
        $months['en'][7] = 'July';
        $months['en'][8] = 'August';
        $months['en'][9] = 'September';
        $months['en'][10] = 'Oktober';
        $months['en'][11] = 'November';
        $months['en'][12] = 'December';

        foreach ($months[$lang] as $monthNumber => $monthText) {

            if ($monthNumber == $input) {
                $output = $monthText;
            }
            //return $output;
        }

        //$output = str_replace('January', 'januari', $input);
        return $output;
        //return $input;

    }
    ?>

    <div class="RT_Coursedate_Wrapper">
        <div class="RT_Coursedate_column">
            <table><th>VFR RT starting dates</th>
                <?php
                foreach ($course_dates_VFR as $course_date) {
                    date_default_timezone_set('Europe/Amsterdam');
                    //$course_date['start_date'] = date($format, $course_date['start_date']);

                    $course_date_day = date("j", $course_date['start_date']);
                    $course_date_month = date("n", $course_date['start_date']);
                    $course_date_year = date("Y", $course_date['start_date']);

                    $course_date_month = translateMonth($course_date_month,$language);

                    if ($language == 'en') {
                        $coursedateHTML = $course_date_month.' '.$course_date_day.', '.$course_date_year;
                    }
                    else {
                        $coursedateHTML = $course_date_day.' '.$course_date_month.' '.$course_date_year;
                    }

                    echo '<tr>
			<td>'.$coursedateHTML.'<div class="course_time">'.$course_date['time'].'</div></td>
			</tr>';

                }

                ?>
            </table>
        </div>

        <div class="RT_Coursedate_column">
            <table>
                <th>IFR RT starting dates</th>
                <?php
                foreach ($course_dates_IFR as $course_date) {
                    date_default_timezone_set('Europe/Amsterdam');
                    //$course_date['start_date'] = date("F j, Y", $course_date['start_date']);

                    $course_date_day = date("j", $course_date['start_date']);
                    $course_date_month = date("n", $course_date['start_date']);
                    $course_date_year = date("Y", $course_date['start_date']);

                    $course_date_month = translateMonth($course_date_month,$language);

                    if ($language == 'en') {
                        $coursedateHTML = $course_date_month.' '.$course_date_day.', '.$course_date_year;
                    }
                    else {
                        $coursedateHTML = $course_date_day.' '.$course_date_month.' '.$course_date_year;
                    }

                    echo '<tr>
			<td>'.$coursedateHTML.'<div class="course_time">'.$course_date['time'].'</div></td>
			</tr>';

                }
                ?>
            </table>
        </div>
        <div class="RT_Coursedate_column">
            <table>
                <th>RT Refresher starting dates</th>
                <?php
                foreach ($course_dates_REFRESHER as $course_date) {
                    date_default_timezone_set('Europe/Amsterdam');
                    /*$course_date['start_date'] = date("F j, Y", $course_date['start_date']);*/

                    $course_date_day = date("j", $course_date['start_date']);
                    $course_date_month = date("n", $course_date['start_date']);
                    $course_date_year = date("Y", $course_date['start_date']);

                    $course_date_month = translateMonth($course_date_month,$language);

                    if ($language == 'en') {
                        $coursedateHTML = $course_date_month.' '.$course_date_day.', '.$course_date_year;
                    }
                    else {
                        $coursedateHTML = $course_date_day.' '.$course_date_month.' '.$course_date_year;
                    }

                    echo '<tr>
			<td>'.$coursedateHTML.'<div class="course_time">'.$course_date['time'].'</div></td>
			</tr>';

                }
                ?>
            </table>
        </div>



        <div class="mailChimpLink"><?php echo $mailChimpLink;?></div>
    </div>



