<!DOCTYPE html>

<html>

<head>
  <title>Seminar | Mathematics</title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta charset="UTF-8">
  <meta name="description" content="Elections Mathematics Association 2016">
  <meta name="keywords" content="Elections, elections 2016, Elections Math, math iit bombay">
  <meta name="author" content="Abhishek Guha">

  <!-- Facebook Open Graph -->
  <meta property="og:title" content="Elections 2016"/>
  <meta property="og:image" content="http://www.math.iitb.ac.in/~assoc/mo/images/logo1.gif"/>
  <meta property="og:site_name" content="Math Assoc Elections 2016"/>
  <meta property="og:description" content="Mathematics Association Elections 2016, Department of Mathematics IIT Bombay"/>


  <!-- CSS -->
    <link href="//netdna.bootstrapcdn.com/twitter-bootstrap/2.1.0/css/bootstrap-combined.min.css" rel="stylesheet" />
    <link href="//arshaw.com/js/fullcalendar-1.5.3/fullcalendar/fullcalendar.css" rel="stylesheet" />
    <link href="http://arshaw.com/js/fullcalendar-1.5.3/fullcalendar/fullcalendar.print.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="css/style.css">
    
    <!-- SCRIPTS -->
    <script class="cssdesk" src="//ajax.googleapis.com/ajax/libs/jquery/1.8.0/jquery.min.js" type="text/javascript"></script>
    <script class="cssdesk" src="//ajax.googleapis.com/ajax/libs/jqueryui/1.8.23/jquery-ui.min.js" type="text/javascript"></script>
    <script class="cssdesk" src="//netdna.bootstrapcdn.com/twitter-bootstrap/2.1.0/js/bootstrap.min.js" type="text/javascript"></script>
    <script class="cssdesk" src="//arshaw.com/js/fullcalendar-1.5.3/fullcalendar/fullcalendar.min.js" type="text/javascript"></script>
    <script type="text/javascript" src="js/script.js"></script>
	

  <!-- Mobile support -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Material Design fonts -->
  <link rel="stylesheet" href="http://fonts.googleapis.com/css?family=Roboto:300,400,500,700" type="text/css">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

  <!-- Bootstrap -->
  <link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Material Design -->
  <link href="css/bootstrap-material-design.css" rel="stylesheet">
  <link href="css/ripples.min.css" rel="stylesheet">

  <!-- Dropdown.js -->
  <link href="//cdn.rawgit.com/FezVrasta/dropdown.js/master/jquery.dropdown.css" rel="stylesheet">

  <!-- Page style -->
  <link href="index.css" rel="stylesheet">

  <!-- jQuery -->
  <script src="//code.jquery.com/jquery-1.10.2.min.js"></script>

</head>

<body>

<!-- ****** NAVBAR ****** -->

<div class="navbar navbar-default">
  <div class="container-fluid">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-responsive-collapse">
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      <a class="navbar-brand" href="javascript:void(0)">Seminar Homepage</a>
    </div>
    <div class="navbar-collapse collapse navbar-responsive-collapse">
      <ul class="nav navbar-nav">
        <li class="active"><a href="index3.php">Home</a></li>
        <li><a href="results.php">Results</a></li>
        <li><a href="../">Assoc</a></li>
      </ul>
      <ul class="nav navbar-nav navbar-right">
        <li><a href="http://www.math.iitb.ac.in">Department of Mathematics</a></li>
        <li><a href="http://www.iitb.ac.in">IIT Bombay </a></li>
      </ul>
    </div>
  </div>
</div>

<!-- ******** BODY ******* -->

<div class="container">


<ul class="nav nav-tabs" style="margin-bottom: 15px;">
  <li class="active"><a href="#home" data-toggle="tab">Home</a></li>
  <li><a href="#calendar" data-toggle="tab">Seminar Calendar</a></li>
  <li class="#"><a>Today Seminar</a></li>
  <li class="dropdown">
    <a class="dropdown-toggle" data-toggle="dropdown" href="bootstrap-elements.html" data-target="#">
      Login <span class="caret"></span>
    </a>
    <ul class="dropdown-menu">
      <li><a href="#dropdown1" data-toggle="tab">Faculty</a></li>
      <li class="divider"></li>
      <li><a href="#dropdown2" data-toggle="tab">Student</a></li>
    </ul>
  </li>
</ul>
<div id="myTabContent" class="tab-content">
  <div class="tab-pane fade active in" id="home">
    <p>Raw denim you probably haven't heard of them jean shorts Austin. Nesciunt tofu stumptown aliqua, retro synth master cleanse. Mustache cliche tempor, williamsburg carles vegan helvetica. Reprehenderit butcher retro keffiyeh dreamcatcher synth. Cosby sweater eu banh mi, qui irure terry richardson ex squid. Aliquip placeat salvia cillum iphone. Seitan aliquip quis cardigan american apparel, butcher voluptate nisi qui.</p>
  </div>
  <div class="tab-pane fade" id="calendar">
        <div class="row">
          <div class="container">
            <div class="col-md-6 col-md-offset-3">
              <div id="calendar"></div>
            </div>
          </div>
        </div>
  </div>
  <div class="tab-pane fade" id="dropdown1">

  <div class="row">
    <form class="form-horizontal">
  <fieldset>
    <legend>  Faculty Login</legend>
    <div class="form-group">
      <label for="ldap" class="col-md-2 control-label">LDAP</label>

      <div class="col-md-10">
        <input type="text" class="form-control" id="ldap" placeholder="Enter LDAP ID">
      </div>
    </div>
    <div class="form-group">
      <label for="password" class="col-md-2 control-label">Password</label>

      <div class="col-md-10">
        <input type="password" class="form-control" id="password" placeholder="Password">
      </div>
    </div>

    <div class="form-group">
                <div class="col-md-10 col-md-offset-2">
                  <button type="button" class="btn btn-default">Cancel</button>
                  <button type="submit" class="btn btn-primary">Submit</button>
                </div>
              </div>
    
  </fieldset>
</form>

</div>



  </div>
  <div class="tab-pane fade" id="dropdown2">

  <div class="row">
        <form class="form-horizontal">
  <fieldset>
    <legend>  Student Login</legend>
    <div class="form-group">
      <label for="ldap" class="col-md-2 control-label">LDAP</label>

      <div class="col-md-10">
        <input type="text" class="form-control" id="ldap" placeholder="Enter LDAP ID">
      </div>
    </div>
    <div class="form-group">
      <label for="password" class="col-md-2 control-label">Password</label>

      <div class="col-md-10">
        <input type="password" class="form-control" id="password" placeholder="Password">
      </div>
    </div>

    <div class="form-group">
                <div class="col-md-10 col-md-offset-2">
                  <button type="button" class="btn btn-default">Cancel</button>
                  <button type="submit" class="btn btn-primary">Submit</button>
                </div>
              </div>
    
  </fieldset>
</form>

</div>


  </div>
</div>




<div class="row">

      

</div>

</div>

</body>
</html>