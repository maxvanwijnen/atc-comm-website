<?php
require_once __DIR__ . '/auth.php';
requireAdminAuth();

//index.php

?>
<!DOCTYPE html>
<html>
 <head>
  <title>Jquery Fullcalandar Integration with PHP and Mysql</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.4.0/fullcalendar.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-alpha.6/css/bootstrap.css" />
  <style>
   .eventModalOverlay {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    align-items: center;
    justify-content: center;
   }
   .eventModalOverlay.active {
    display: flex;
   }
   .eventModal {
    background: #fff;
    padding: 20px;
    border-radius: 5px;
    width: 680px;
    max-width: 90%;
    max-height: 85vh;
    overflow-y: auto;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
   }
   .eventModal h4 {
    margin: 0 0 16px 0;
   }
   .eventModal label {
    display: block;
    margin-top: 12px;
    margin-bottom: 4px;
    font-weight: bold;
   }
   .eventModal input,
   .eventModal select {
    width: 100%;
    padding: 6px;
    box-sizing: border-box;
   }
   .eventModalButtons {
    margin-top: 16px;
    text-align: right;
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
   }
   .eventModalButtons button {
    margin-left: 0;
    padding: 6px 12px;
    cursor: pointer;
   }
  .eventInfoSection {
   margin-bottom: 20px;
   padding-bottom: 16px;
   border-bottom: 1px solid #e5e7eb;
  }
  .eventInfoSection:last-child {
   margin-bottom: 0;
   padding-bottom: 0;
   border-bottom: 0;
  }
  .eventInfoSectionTitle {
   font-size: 16px;
   font-weight: bold;
   margin-bottom: 10px;
  }
  .eventInfoGrid {
   display: grid;
   grid-template-columns: repeat(2, minmax(0, 1fr));
   gap: 10px 16px;
  }
  .eventInfoRowFull {
   grid-column: 1 / -1;
  }
  .eventInfoLabel {
   display: block;
   font-size: 12px;
   font-weight: bold;
   color: #64748b;
   text-transform: uppercase;
   margin-bottom: 2px;
  }
  .eventInfoValue {
   color: #111827;
   word-break: break-word;
  }
  .eventInfoMessage {
   padding: 12px 14px;
   background: #eff6ff;
   color: #1e3a8a;
   border: 1px solid #bfdbfe;
   border-radius: 6px;
  }
  .eventActionMessage {
   display: none;
   margin-top: 14px;
   padding: 12px 14px;
   border-radius: 6px;
   white-space: pre-line;
  }
  .eventActionMessage.success {
   display: block;
   background: #ecfdf5;
   color: #166534;
   border: 1px solid #86efac;
  }
  .eventActionMessage.warning {
   display: block;
   background: #fffbeb;
   color: #92400e;
   border: 1px solid #fcd34d;
  }
  .eventActionMessage.error {
   display: block;
   background: #fef2f2;
   color: #991b1b;
   border: 1px solid #fca5a5;
  }
  .eventCandidateCard {
   margin-top: 12px;
   padding: 14px;
   border: 1px solid #dbeafe;
   border-radius: 6px;
   background: #f8fbff;
  }
  .eventCandidateCard:first-child {
   margin-top: 0;
  }
  .eventCandidateTitle {
   font-weight: bold;
   margin-bottom: 10px;
  }
  .buttonMuted {
   background: #e5e7eb;
   color: #6b7280;
   border: 1px solid #d1d5db;
   cursor: not-allowed;
  }
  .buttonDanger {
   background: #dc2626;
   color: #ffffff;
   border: 1px solid #dc2626;
  }
  .buttonPrimary {
   background: #2563eb;
   color: #ffffff;
   border: 1px solid #2563eb;
  }
  .buttonSecondary {
   background: #ffffff;
   color: #111827;
   border: 1px solid #d1d5db;
  }
  #eventDetailsSection {
   display: none;
  }
  @media (max-width: 640px) {
   .eventInfoGrid {
    grid-template-columns: 1fr;
   }
  }
   .calendarLegend {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin: 0 auto 16px auto;
    max-width: 1140px;
    padding: 12px 16px;
    background: #fff;
    border: 1px solid #d9e2ec;
    border-radius: 6px;
    align-items: center;
   }
   .calendarLegendTitle {
    font-weight: bold;
    margin-right: 8px;
   }
   .calendarLegendItem {
    display: inline-flex;
    align-items: center;
    gap: 8px;
   }
   .calendarLegendSwatch {
    width: 16px;
    height: 16px;
    border-radius: 4px;
    display: inline-block;
   }
  </style>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.18.1/moment.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.4.0/fullcalendar.min.js"></script>
  <script>
   
  $(document).ready(function() {
   function escapeHtml(value) {
    return $('<div>').text(value == null ? '' : value).html();
   }

   function formatValue(value) {
    return value ? escapeHtml(value) : '-';
   }

   function formatDateTime(value) {
    if (!value) {
     return '-';
    }

    return moment(value).format('DD-MM-YYYY HH:mm');
   }

   function renderInfoRow(label, value, fullWidth) {
    return '<div class="' + (fullWidth ? 'eventInfoRowFull' : '') + '">' +
     '<span class="eventInfoLabel">' + escapeHtml(label) + '</span>' +
     '<div class="eventInfoValue">' + formatValue(value) + '</div>' +
    '</div>';
   }

   function closeEventModal() {
    $('#eventModalOverlay').removeClass('active');
    $('#eventCreateSection').hide();
    $('#eventDetailsSection').hide();
    $('#eventDetailsContent').html('');
    $('#eventActionMessage').removeClass('success warning error').text('').hide();
    $('#eventMoneybirdButton').hide().prop('disabled', true).text('Moneybird sync').off('click');
    $('#eventDeleteButton').hide().off('click');
    $('#eventSaveButton').hide().off('click');
    $('#eventCloseButton').off('click');
   }

   function setEventActionMessage(message, type) {
    var messageElement = $('#eventActionMessage');
    messageElement.removeClass('success warning error').text('').hide();

    if (!message) {
     return;
    }

    messageElement.text(message).addClass(type || 'success').show();
   }

   function openCreateModal(start, end) {
    $('#eventModalTitle').text('Nieuwe availability');
    $('#eventCreateSection').show();
    $('#eventDetailsSection').hide();
    $('#eventMoneybirdButton').hide();
    $('#eventDeleteButton').hide();
    $('#eventSaveButton').show();
    $('#eventTitle').val('');
    $('#eventFlightRules').val('IFR/VFR');
    $('#eventModalOverlay').addClass('active');
    $('#eventTitle').focus();

    $('#eventSaveButton').off('click').on('click', function() {
     var title = $('#eventTitle').val().trim();
     var flight_rules = $('#eventFlightRules').val();
     if(title)
     {
      var startFormatted = $.fullCalendar.formatDate(start, "Y-MM-DD HH:mm:ss");
      var endFormatted = $.fullCalendar.formatDate(end, "Y-MM-DD HH:mm:ss");
      var type = "available";
      var customer_id = 0;
      $.ajax({
       url:"insert.php",
       type:"POST",
       data:{title:title, start:startFormatted, end:endFormatted, type:type, customer_id:customer_id, flight_rules:flight_rules},
       success:function()
       {
        closeEventModal();
        calendar.fullCalendar('refetchEvents');
        alert("Added Successfully");
       }
      })
     }
    });

    $('#eventCloseButton').off('click').on('click', function() {
     closeEventModal();
    });
   }

   function openEventDetails(event) {
    var detailsHtml = '';
    var candidates = Array.isArray(event.candidates) ? event.candidates : [];
    var hasSyncableCandidate = candidates.some(function(candidate) {
     return !!((candidate.address || '').trim() && (candidate.city || '').trim() && (candidate.country_lic_reg || '').trim());
    });

    $('#eventModalTitle').text('Event informatie');
    $('#eventCreateSection').hide();
    $('#eventDetailsSection').show();
    $('#eventMoneybirdButton').show();
    $('#eventSaveButton').hide();
    $('#eventModalOverlay').addClass('active');

    detailsHtml += '<div class="eventInfoSection">';
    detailsHtml += '<div class="eventInfoSectionTitle">Boeking gegevens</div>';
    detailsHtml += '<div class="eventInfoGrid">';
    detailsHtml += renderInfoRow('Type event', event.type, false);
    detailsHtml += renderInfoRow('Start', formatDateTime(event.start), false);
    detailsHtml += renderInfoRow('Einde', formatDateTime(event.end), false);
    detailsHtml += renderInfoRow('Titel', event.title, true);
    detailsHtml += renderInfoRow('Flight rules', event.flight_rules, false);

    if (event.type === 'available') {
     detailsHtml += renderInfoRow('Type reservering', event.flight_rules_lock, false);
    }

    detailsHtml += '</div>';

    if (event.type === 'available') {
     detailsHtml += '<div class="eventInfoMessage" style="margin-top:12px;">beschikbaar voor boeken</div>';
    }

    detailsHtml += '</div>';

    if (event.type === 'reservation') {
     var flightSchool = event.flight_school || null;

     detailsHtml += '<div class="eventInfoSection">';
     detailsHtml += '<div class="eventInfoSectionTitle">Vliegschool</div>';
     detailsHtml += '<div class="eventInfoGrid">';
     detailsHtml += renderInfoRow('Naam', flightSchool ? flightSchool.name : '', false);
     detailsHtml += renderInfoRow('Account type', flightSchool ? flightSchool.account_type : '', false);
     detailsHtml += renderInfoRow('Contactpersoon', flightSchool ? ((flightSchool.first_name || '') + ' ' + (flightSchool.last_name || '')).trim() : '', false);
     detailsHtml += renderInfoRow('E-mail', flightSchool ? flightSchool.email : '', false);
     detailsHtml += renderInfoRow('Telefoon', flightSchool ? flightSchool.phone : '', false);
     detailsHtml += renderInfoRow('Land', flightSchool ? flightSchool.country : '', false);
     detailsHtml += renderInfoRow('Stad', flightSchool ? flightSchool.city : '', false);
     detailsHtml += renderInfoRow('Postcode', flightSchool ? flightSchool.zip_code : '', false);
     detailsHtml += renderInfoRow('Adres', flightSchool ? flightSchool.address : '', true);
     detailsHtml += '</div>';
     detailsHtml += '</div>';

     detailsHtml += '<div class="eventInfoSection">';
     detailsHtml += '<div class="eventInfoSectionTitle">Kandidaten</div>';

     if (!candidates.length) {
      detailsHtml += '<div class="eventInfoValue">Geen kandidaatgegevens beschikbaar.</div>';
     } else {
      $.each(candidates, function(index, candidate) {
       detailsHtml += '<div class="eventCandidateCard">';
       detailsHtml += '<div class="eventCandidateTitle">Kandidaat ' + (index + 1) + '</div>';
       detailsHtml += '<div class="eventInfoGrid">';
       detailsHtml += renderInfoRow('Naam', candidate.full_name || ((candidate.first_name || '') + ' ' + (candidate.last_name || '')).trim(), false);
       detailsHtml += renderInfoRow('Geboortedatum', candidate.dob, false);
       detailsHtml += renderInfoRow('Stad', candidate.city, false);
       detailsHtml += renderInfoRow('Land licentieregistratie', candidate.country_lic_reg, false);
       detailsHtml += renderInfoRow('Adres', candidate.address, true);
       detailsHtml += '</div>';
       detailsHtml += '</div>';
      });
     }

     detailsHtml += '</div>';
    }

    $('#eventDetailsContent').html(detailsHtml);
    setEventActionMessage('', '');

    if (event.type === 'reservation' && candidates.length && hasSyncableCandidate) {
     $('#eventMoneybirdButton').show().prop('disabled', false).off('click').on('click', function() {
      var button = $(this);
      button.prop('disabled', true).text('Synchroniseren...');
      setEventActionMessage('', '');

      $.ajax({
       url:'calendarMoneybirdSync.php',
       type:'POST',
       dataType:'json',
       data:{event_id:event.id}
      }).done(function(response) {
       var messageLines = [];

       if (response.message) {
        messageLines.push(response.message);
       }

       if (Array.isArray(response.results) && response.results.length) {
        $.each(response.results, function(index, resultItem) {
         messageLines.push((resultItem.candidate_name || 'Kandidaat') + ': ' + resultItem.message);
        });
       }

       setEventActionMessage(
        messageLines.join('\n'),
        response.success ? 'success' : (response.partial_success ? 'warning' : 'error')
       );
      }).fail(function(xhr) {
       var responseMessage = 'Moneybird synchronisatie mislukt.';

       if (xhr.responseJSON && xhr.responseJSON.message) {
        responseMessage = xhr.responseJSON.message;
       }

       setEventActionMessage(responseMessage, 'error');
      }).always(function() {
       button.prop('disabled', false).text('Moneybird sync');
      });
     });
    } else {
     $('#eventMoneybirdButton').hide().prop('disabled', true).off('click');

     if (event.type === 'reservation' && candidates.length && !hasSyncableCandidate) {
      setEventActionMessage('Moneybird sync is alleen mogelijk als minimaal één kandidaat adres, stad en country of license registration heeft ingevuld.', 'warning');
     }
    }

    $('#eventCloseButton').off('click').on('click', function() {
     closeEventModal();
    });

    $('#eventDeleteButton').show().off('click').on('click', function() {
     $.ajax({
      url:"delete.php",
      type:"POST",
      data:{id:event.id},
      success:function()
      {
       closeEventModal();
       calendar.fullCalendar('refetchEvents');
       alert("Event Removed");
      }
     });
    });
   }

   $('#eventModalOverlay').on('click', function(e) {
    if (e.target === this) {
     closeEventModal();
    }
   });

   var calendar = $('#calendar').fullCalendar({
    editable:true,
    locale:'nl',
    header:{
     left:'prev,next today',
     center:'title',
     right:'month,agendaWeek,agendaDay'
    },
    axisFormat:'H:mm',
    week:'H:mm',
    day:'H:mm',
    timeFormat: 'H:mm',
    events: {
        url: 'load.php',
        type: 'GET',
        error: function() {
            console.log('ERROR bij laden events');
        }
        },
    selectable:true,
    selectHelper:true,
    select: function(start, end, allDay)
    {
     openCreateModal(start, end);
    },
    editable:true,
    eventResize:function(event)
    {
     var start = $.fullCalendar.formatDate(event.start, "Y-MM-DD HH:mm:ss");
     var end = $.fullCalendar.formatDate(event.end, "Y-MM-DD HH:mm:ss");
     var title = event.title;
     var id = event.id;
     $.ajax({
      url:"update.php",
      type:"POST",
      data:{title:title, start:start, end:end, id:id},
      success:function(){
       calendar.fullCalendar('refetchEvents');
       alert('Event Update');
      }
     })
    },

    eventDrop:function(event)
    {
     var start = $.fullCalendar.formatDate(event.start, "Y-MM-DD HH:mm:ss");
     var end = $.fullCalendar.formatDate(event.end, "Y-MM-DD HH:mm:ss");
     var title = event.title;
     var id = event.id;
     $.ajax({
      url:"update.php",
      type:"POST",
      data:{title:title, start:start, end:end, id:id},
      success:function()
      {
       calendar.fullCalendar('refetchEvents');
       alert("Event Updated");
      }
     });
    },

    eventClick:function(event)
    {
     openEventDetails(event);
    },

   });
  });
   
  </script>
 </head>
 <body>
  <br />
  <a class="blueButton" href="http://192.168.178.56/website/admin/login.php">Terug</a>
  <h2 align="center"></h2>
  <br />
  <div class="calendarLegend">
   <span class="calendarLegendTitle">Legenda flight rules</span>
   <span class="calendarLegendItem"><span class="calendarLegendSwatch" style="background:#2563eb;"></span>IFR/VFR</span>
   <span class="calendarLegendItem"><span class="calendarLegendSwatch" style="background:#f59e0b;"></span>IFR</span>
   <span class="calendarLegendItem"><span class="calendarLegendSwatch" style="background:#10b981;"></span>VFR</span>
  </div>
  <div class="container">
   <div id="calendar"></div>
  </div>

  <div id="eventModalOverlay" class="eventModalOverlay">
   <div class="eventModal">
    <h4 id="eventModalTitle">Event informatie</h4>
    <div id="eventCreateSection">
     <label for="eventTitle">Title</label>
     <input type="text" id="eventTitle" placeholder="Event title" />
     <label for="eventFlightRules">Flight Rules</label>
     <select id="eventFlightRules">
      <option value="IFR/VFR" selected>IFR/VFR</option>
      <option value="IFR">IFR</option>
      <option value="VFR">VFR</option>
     </select>
    </div>
    <div id="eventDetailsSection">
     <div id="eventDetailsContent"></div>
    </div>
    <div id="eventActionMessage" class="eventActionMessage"></div>
    <div class="eventModalButtons">
     <button type="button" id="eventCloseButton" class="buttonSecondary">Sluiten</button>
     <button type="button" id="eventMoneybirdButton" class="buttonMuted" disabled>Moneybird sync</button>
     <button type="button" id="eventDeleteButton" class="buttonDanger" style="display:none;">Verwijderen</button>
     <button type="button" id="eventSaveButton" class="buttonPrimary">Save</button>
    </div>
   </div>
  </div>
 </body>
</html>
