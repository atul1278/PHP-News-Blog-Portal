<!DOCTYPE HTML>
<html>
<head>
<title>Register User</title>
<?php include 'links.php'; ?>
</head>
<body>
<?php include 'header.php'; ?>

<div class="container">
	<div class="main-1">
		<div class="register">
		  	  <form action="regData.php" method="POST"> 
				 <div class="register-top-grid">
					<h3>PERSONAL INFORMATION</h3>

					 <div class="wow fadeInLeft" data-wow-delay="0.4s">
						<span>First Name<label>*</label></span>
						<input type="text" name="first_name" required> 
					 </div>

					 <div class="wow fadeInRight" data-wow-delay="0.4s">
						<span>Last Name<label>*</label></span>
						<input type="text" name="last_name" required> 
					 </div>

					 <div class="wow fadeInRight" data-wow-delay="0.4s">
						 <span>Email Address<label>*</label></span>
						 <input type="email" name="email" required> 
					 </div>

					 <div class="clearfix"> </div>
					 <a class="news-letter" href="#">
						 <label class="checkbox"><input type="checkbox" checked><i> </i>Sign Up for Newsletter</label>
					 </a>

				 </div>

			     <div class="register-bottom-grid">
				    <h3>LOGIN INFORMATION</h3>

					 <div class="wow fadeInLeft" data-wow-delay="0.4s">
						<span>Password<label>*</label></span>
						<input type="password" name="password" required>
					 </div>

					 <div class="wow fadeInRight" data-wow-delay="0.4s">
						<span>Confirm Password<label>*</label></span>
						<input type="password" name="cpassword" required>
					 </div>

				 </div>

				 <div class="register-but">
                    <input type="submit" value="submit">
					<div class="clearfix"> </div>
				 </div>

			   </form>
		</div>
	</div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
