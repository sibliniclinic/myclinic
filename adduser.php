<style>

textarea {
  width: 100%;
  vertical-align:middle
  padding: 4px 10px;
  margin: 8px 0;
  box-sizing: border-box;
  border: 1px solid lightblue;
  border-radius: 4px;
}
.boxing {
	 margin: auto;
     text-align: center;
	 width : 90%;
	 border: 2px solid #333;
	 box-shadow: 8px 8px 5px #444;
	 padding: 40px 60px;
	 background: linear-gradien;
 }
 
button {
  background-color: #4CAF50; /* Green */
  border: none;
  color: white;
  width:85%;
  padding: 9px 32px;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
}
label {
  font : .8em "typewriter", sans-serif;
  color:#00a2d1;
    font-size: 16px;
	}
	
	
input ,select, textarea {
  width: 90%;
  padding: 4px 10px;
  margin: 8px 0;
  box-sizing: border-box;
  border: 1px solid lightblue;
  border-radius: 4px;
  font-size: 16px;
}
input:focus , textarea:focus {
  background-color: lightblue;
} 
</style>
<?php
require "usercheck.php";
include_once 'connect.php';
if(isset($_POST['registerbtn']))
{
$uname = $con -> real_escape_string($_POST['uname']);
$email = $con -> real_escape_string($_POST['email']);
$pass = $con -> real_escape_string($_POST['psw']);
$upass = md5($_POST['psw']);
$status = $con -> real_escape_string($_POST['usrstatus']);
$fname = $con -> real_escape_string($_POST['fname']);
$fmname = $con -> real_escape_string($_POST['fmname']);
$arabname = $con -> real_escape_string($_POST['arabname']);
$mobile = $con -> real_escape_string($_POST['mobile']);
$lopid = $con -> real_escape_string($_POST['lopid']);
$nssfid = $con -> real_escape_string($_POST['nssfid']);
$clinictel = $con -> real_escape_string($_POST['clinictel']);
$clinicfax = $con -> real_escape_string($_POST['clinicfax']);
$specialty = $con -> real_escape_string($_POST['specialty']);
$subspecialty = $con -> real_escape_string($_POST['subspecialty']);
$arabspecialty = $con -> real_escape_string($_POST['arabspecialty']);
$arabsubspecialty = $con -> real_escape_string($_POST['arabsubspecialty']);
$address = $con -> real_escape_string($_POST['address']);
$stamp = $con -> real_escape_string($_POST['stamp']);
$usrsql="INSERT INTO `users`(`username`,  `email`, `password`, `passwordcode`,`securitylvl`, `firstname`, `familyname`,  `nameArb`, `personalmobile`, `lopnum`, `nssfnum`, `clinicphone`, `clinicfax`, `clinicaddress`, `subspecialty`, `specialtyArb`, `subspecialtyArb`,`specialty`, `stamp`) VALUES (
 '$uname',
 '$email',
 '$pass',
 '$upass',
 '$status',
 '$fname',
 '$fmname',
 '$arabname',
 '$mobile',
 '$lopid',
 '$nssfid',
 '$clinictel',
 '$clinicfax',
 '$specialty',
 '$subspecialty',
 '$arabspecialty',
 '$arabsubspecialty',
 '$address',
 '$stamp')";
 
	 if($con -> query($usrsql))
	 {
  ?>
        <script>alert('successfully registered ');
		window.parent.location.reload();
		</script>
        <?php
 }
 else
 {
  ?>
        <script>alert('error while registering you...');</script>
        <?php
 }
 
	}
?>

<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link rel="stylesheet" href="head.css" type="text/css" />
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
</head>
<div id="header">
<div id="left">
    <label>Register</label>
    </div>
</div>
<br><br>
<body>
<div class="boxing">
<form  method="post" class="register" >
   
	<table  align="center" width="90%" border="0">
	<tr>
    <td><label for="email"><b>Email</b></label><br>
    <input type="text" placeholder="Enter Email" name="email" id="email" value = "" required></td>
	
	 <td><label for="username"><b>Username</b></label><br>
    <input type="text" placeholder="Enter username" name="uname" id="uname"  value = "" required ></td>

    <td><label for="psw"><b>Password</b></label><br>
    <input type="password" placeholder="Enter Password" name="psw" id="psw" onkeyup ="validate()" value = "" required></td>

    <td><label for="psw-repeat"><b>Repeat Password</b></label><br>
    <input type="password" placeholder="Repeat Password" name="psw-repeat" id="psw-repeat" onkeyup ="validate()" value = "" required></td>
	
	<td><label for="usrstatus"><b>status</b></label><br>
	<select name="usrstatus" id="usrstatus" required>
  <option value="volvo">physician</option>
  <option value="saab">secretary</option>
  <option value="mercedes">admin</option>
  <option value="audi">owner</option>
</select></td>
	</table>
	<p id="validate-status"></p>
	<br>
	<fieldset>
	<table align="center" width="90%" border="0">
	<td><label for="firstname"><b>First Name :</b></label><br>
    <input type="text" placeholder="Enter First Name" name="fname" value = "" required ></td>

    <td><label for="familyname"><b>Family Name :</b></label><br>
    <input type="text" placeholder="Enter Family Name" name="fmname" value = "" required ></td>
	
	<td><label for="arabicname"><b>Name in Arabic :</b></label><br>
    <input type="text" placeholder="Enter Name in Arabic" name="arabname" value = "" required></td>
   
    <td><label for="mobilenb"><b>Mobile Nb :</b></label><br>
    <input type="text" placeholder="Enter Mobile Nb" name="mobile" value = "" required></td>
	<tr> 
	<td><label for="lop"><b>LOP ID :</b></label><br>
    <input type="text" placeholder="Enter LOP ID" name="lopid" value = "" required></td>

    <td><label for="nssf"><b>NSSF ID :</b></label><br>
    <input type="text" placeholder="Enter NSSF ID" name="nssfid" value = "" required></td>
	
	<td><label for="clinictel"><b>Clinic Phone :</b></label><br>
    <input type="text" placeholder="Enter clinic phone" name="clinictel" value = "" required></td>
   
    <td><label for="clinicfax"><b>Clinic Fax :</b></label><br>
    <input type="text" placeholder="Enter clinic Fax" name="clinicfax" value = "" required></td>
<tr>
	<td><label for="specialty"><b>Specialty :</b></label><br>
    <textarea rows="4" placeholder="Enter specialty" name="specialty"  required></textarea></td>

    <td><label for="subspecialty"><b>Subspecialty :</b></label><br>
    <textarea rows="4" align="center" placeholder="Enter Subspecialty" name="subspecialty"  required></textarea></td>
	
	<td><label for="arabspecialty"><b>Specialty in Arabic :</b></label><br>
    <textarea rows="4" placeholder="Enter specialty in Arabic" name="arabspecialty"  required></textarea></td>

    <td><label for="arabsubspecialty"><b>Subspecialty in Arabic :</b></label><br>
    <textarea rows="4" placeholder="Enter Subspecialty in Arabic" name="arabsubspecialty" required></textarea></td>

<tr>
	<td><label for="address"><b>Enter clinic address :</b></label><br>
    <textarea rows="4" placeholder="Enter clinic address" name="address" required></textarea></td>
	
    <td><label for="Stamp"><b>Enter your Stamp :</b></label><br>
    <textarea rows="4" placeholder="Enter Your Stamp" name="stamp" required></textarea></td>
	<td></td>
	<td><button type="submit" id="registerbtn" name="registerbtn" class="registerbtn">Register</button></td>
	
	</table>
  </fieldset>
  <div class="container signin">
  <p>By creating an account you agree to our <a href="#">Terms & Privacy</a>.</p>
  </div>
</form>
</div>
<script>
function validate() {
    var password1 = $("#psw").val();
    var password2 = $("#psw-repeat").val();
    if(password1 == password2) {
         $('#validate-status').css({'background' : 'green'});
         $('#validate-status').text('Passwords Match');
         // Below commented out code works too...
         //$('#submit-button').prop('disabled', false);
    }
    else {
         $('#validate-status').css({'background' : 'red'});
         $('#validate-status').text('Passwords do NOT match - Please fix');
         // Below commented out code works too...
         //$('#submit-button').prop('disabled', true);
    }
}

</script>
</body>




