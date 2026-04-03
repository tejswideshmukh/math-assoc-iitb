<!-- HTML -->
<!DOCTYPE html>
<html>

<style type="text/css">
	
	body {
	margin-top: 40px;
	text-align: center;
	font-size: 14px;
	font-family: "Lucida Grande",Helvetica,Arial,Verdana,sans-serif;
	}

	#calendar {
		width: 100%;
		margin: 0 auto;
	}

</style>
	<head>
		<title>Calendar</title>

		<!-- Material Design fonts -->
	    <link rel="stylesheet" href="http://fonts.googleapis.com/css?family=Roboto:300,400,500,700" type="text/css">
	    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
		
		<!-- CSS -->
		<link href="//netdna.bootstrapcdn.com/twitter-bootstrap/2.1.0/css/bootstrap-combined.min.css" rel="stylesheet" />
		<link href="//arshaw.com/js/fullcalendar-1.5.3/fullcalendar/fullcalendar.css" rel="stylesheet" />
		<link href="http://arshaw.com/js/fullcalendar-1.5.3/fullcalendar/fullcalendar.print.css" rel="stylesheet" />
		
		<!-- SCRIPTS -->
		<script class="cssdesk" src="//ajax.googleapis.com/ajax/libs/jquery/1.8.0/jquery.min.js" type="text/javascript"></script>
		<script class="cssdesk" src="//ajax.googleapis.com/ajax/libs/jqueryui/1.8.23/jquery-ui.min.js" type="text/javascript"></script>
		<script class="cssdesk" src="//netdna.bootstrapcdn.com/twitter-bootstrap/2.1.0/js/bootstrap.min.js" type="text/javascript"></script>
		<script class="cssdesk" src="//arshaw.com/js/fullcalendar-1.5.3/fullcalendar/fullcalendar.min.js" type="text/javascript"></script>

		<!-- Bootstrap Material Design -->
	    <link href="css/bootstrap-material-design.css" rel="stylesheet">
	    <link href="css/ripples.min.css" rel="stylesheet">

	</head>
	
	<body>
		<div class="container">
			<h1>Date</h1>
			
			<div id='calendar'></div>
		</div>
	</body>



	<script type="text/javascript">

		$(function() {
	$('#calendar').fullCalendar({
		header: {
			left: 'prev,next today',
			center: 'title',
			right: 'month,agendaWeek,agendaDay'
		},
		defaultDate: '2016-01-12',
		editable: false,
		eventLimit: true, // allow "more" link when too many events
		events: [
			{
				title: 'All Day Event',
				start: '2016-01-01'
			},
			{
				title: 'Long Event',
				start: '2016-01-07',
				end: '2016-01-10'
			},
			{
				id: 999,
				title: 'Repeating Event',
				start: '2016-01-09T16:00:00'
			},
			{
				id: 999,
				title: 'Repeating Event',
				start: '2016-01-16T16:00:00'
			},
			{
				title: 'Conference',
				start: '2016-01-11',
				end: '2016-01-13'
			},
			{
				title: 'Meeting',
				start: '2016-01-12T10:30:00',
				end: '2016-01-12T12:30:00'
			},
			{
				title: 'Lunch',
				start: '2016-01-12T12:00:00'
			},
			{
				title: 'Meeting',
				start: '2016-01-12T14:30:00'
			},
			{
				title: 'Happy Hour',
				start: '2016-01-12T17:30:00'
			},
			{
				title: 'Dinner',
				start: '2016-01-12T20:00:00'
			},
			{
				title: 'Birthday Party',
				start: '2016-01-13T07:00:00'
			},
			{
				title: 'Click for Google',
				url: 'http://google.com/',
				start: '2016-01-28'
			}
		]
	});
});


	</script>
</html>