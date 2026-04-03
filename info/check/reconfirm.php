<?php
//Getting values of variable from the previous page
$name=$_POST['name'];
$level=$_POST['level'];
$email=$_POST['email'];
$reg_no=$_POST['reeeg_no'];
$dd_no=$_POST['dd_no'];
$bank_name=$_POST['bank_name'];

//Sending an email to user with Activation link
$to = $email;
$message = "
<html>
<head>
</head>
<body>
  <p>Hello ".$name.",</p>
  <p>You have registered on online Mathematics Olympiad 2014 registration portal successfully with following details: </p> 
  <table style='text-align:center; border:1px solid #cccccc; border-collapse:collapse;'>
    <tr>
	  <th style=' border:1px solid #cccccc; background:#cccccc;'>Registration Number</th>
      <th style=' border:1px solid #cccccc; background:#cccccc;'>Candidate's Name</th>
      <th style=' border:1px solid #cccccc; background:#cccccc;'>Level of Examination</th>
      <th style=' border:1px solid #cccccc; background:#cccccc;'>DD Number</th>
       <th style=' border:1px solid #cccccc; background:#cccccc;'>Name of Bank</th>
      
    </tr>
    <tr>
      <td style=' border:1px solid #cccccc;'>".$reg_no."</td>
      <td style=' border:1px solid #cccccc;'>".$name."</td>
      <td style=' border:1px solid #cccccc;'>Level ".$level."</td>
      <td style=' border:1px solid #cccccc;'>".$dd_no."</td>
       <td style=' border:1px solid #cccccc;'>".$bank_name."</td>
    </tr>
  </table>
<p>Your next step is to take a print out of registration form. <a href='http://olympiad.5gbfree.com/print_out.php?reg_no=".$reg_no."'>Click Here</a> to print your registration form.</a>.</p>
  <p>Paste photograph on the form and send it to us on:</p>
  <p><strong>Mathematics Olympiad 2014, <br />Department of Mathematics,<br />Indian Institute of Technology, Bombay<br />Powai, Mumbai(Maharashtra) - 400076</strong></p>
</html>
";

// To send HTML mail, the Content-type header must be set
$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
$headers .= 'From: assoc@math.iitb.ac.in' . "\r\n";
$subject="You have successfully registered with IITB Mathematics Olympiad 2014";
$from = "assoc@math.iitb.ac.in";
mail($to,$subject,$message,$headers);
?>
<html>
<head>
<title>Creating activation link</title>
<meta http-equiv="refresh" content="5;url=http://www.math.iitb.ac.in/~assoc/mo2014/">
</head>
<body>
<center><img src="load.gif" style="margin-top:200px;" />


</body>
</html>