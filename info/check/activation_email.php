<?php
//Getting values of variable from the previous page
$name=$_POST['name'];
$father=$_POST['father'];
$level=$_POST['level'];
$email=$_POST['email'];
$contact_no=$_POST['contact'];

//Generating Random Number
$rand = rand(10000000, 90000000);

//Sending an email to user with Activation link
$to = $email;
$message = "
<html>
<head>
</head>
<body>
  <p>Hello ".$name.",</p>
  <p>You have registered on online Mathematics Olympiad 2014 registration portal with following details:</p> 
  <table style='text-align:center; border:1px solid #cccccc; border-collapse:collapse;'>
    <tr>
      <th style=' border:1px solid #cccccc; background:#cccccc;'>Candidate's Name</th>
      <th style=' border:1px solid #cccccc; background:#cccccc;'>Father / Gardian's Name</th>
      <th style=' border:1px solid #cccccc; background:#cccccc;'>Level of Examination</th>
      <th style=' border:1px solid #cccccc; background:#cccccc;'>Email Address</th>
      <th style=' border:1px solid #cccccc; background:#cccccc;'>Contact Number</th>
      <th style=' border:1px solid #cccccc; background:#cccccc;'>Ticket Number</th>
    </tr>
    <tr>
      <td style=' border:1px solid #cccccc;'>".$name."</td><td style=' border:1px solid #cccccc;'>".$father."</td><td style=' border:1px solid #cccccc;'>Level ".$level."</td><td style=' border:1px solid #cccccc;'>".$email."</td><td style=' border:1px solid #cccccc;'>".$contact_no."</td><td style=' border:1px solid #cccccc;'>".$rand."</td>
    </tr>
  </table>
<p>To proceed with your registration process <a> href='http://olympiad.5gbfree.com/online_reg.php?token=".$rand."&email=".$email."'>Click Here</a>.</p>
  <p>If you found any mistake in the above data, please fill the pre-registration form once again.</p> 
</body>
</html>
";

// To send HTML mail, the Content-type header must be set
$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
$headers .= 'From: assoc@math.iitb.ac.in' . "\r\n";
$subject="IITB Mathematics Olympiad 2014 | Verification Email";
$from = "assoc@math.iitb.ac.in";
mail($to,$subject,$message,$headers);
?>
<html>
<head>
<title>Creating activation link</title>
<meta http-equiv="refresh" content="5;url=<?php echo "http://olympiad.5gbfree.com/loading.php?activid=".$rand."&name=".$name."&father=".$father."&level=".$level."&email=".$email."&contact=".$contact_no; ?>">
</head>
<body>
<center><img src="load.gif" style="margin-top:200px;" />


</body>
</html>