<!DOCTYPE HTML>
<!--[if IE 8]> <html class="ie8 no-js"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!--> <html class="no-js"> <!--<![endif]-->

<!---begin head---->
<?php include('head.php'); ?>
<!---einf head----->

<body class="boxed">
<!-- begin container -->
<div id="wrap">

	<!-- begin header -->
    <?php include('header.php'); ?>
    <!-- end header -->
    
    <!-- begin page title -->
    <section id="page-title">
    	<div class="container clearfix">
            <h1>Contact</h1>
            <nav id="breadcrumbs">
                <ul>
                    <li><a href="index.php">Home</a> &rsaquo;</li>
                    <li>Contact</li>
                </ul>
            </nav>
        </div>
    </section>
    <!-- begin page title -->
    
    <!-- begin content -->
    <section id="content" class="container clearfix">
        <!-- begin google map --> 
        <iframe width="100%" height="450" frameborder="0" style="border:0" src="https://www.google.com/maps/embed/v1/place?q=PBL%20Tower%2C%20Gulshan-2%2C%20Dhaka&key=AIzaSyA5_8x88FVdZroYmTuMebdlonu1LxhcIZo"></iframe> 
        
        <!-- end google map -->
        
        <!-- begin main -->
        <section id="main" class="three-fourths">
        <!-- begin contact form -->
        <h2>Contact Us</h2>
        <p>We would be glad to have feedback from you. Drop us a line, whether it is a comment, a question, a work proposition or just a hello. You can use either the form below or the contact details on the right.</p>
        <div id="contact-notification-box-success" class="notification-box notification-box-success" style="display: none;">
            <p>Your message has been successfully sent. We will get back to you as soon as possible.</p>
            <a href="#" class="notification-close notification-close-success">x</a>
        </div>
        
        <div id="contact-notification-box-error" class="notification-box notification-box-error " style="display: none;">
            <p>Your message couldn't be sent because a server error occurred. Please try again.</p>
            <a href="#" class="notification-close notification-close-error">x</a>
        </div>
        <form id="contact-form" class="content-form" method="post" action="#">
            <p>
                <label for="name">Name:<span class="note">*</span></label>
                <input id="name" type="text" name="name" class="required">
            </p>
            <p>
                <label for="email">Email:<span class="note">*</span></label>
                <input id="email" type="email" name="email" class="required">
            </p>
            <p>
                <label for="url">Website:</label>
                <input id="url" type="url" name="url">
            </p>
            <p>
                <label for="subject">Subject:<span class="note">*</span></label>
                <input id="subject" type="text" name="subject" class="required">
            </p>
            <p>
                <label for="message">Message:<span class="note">*</span></label>
                <textarea id="message" cols="68" rows="8" name="message" class="required"></textarea>
            </p>
            <p>
                <input id="submit" class="button" type="submit" name="submit" value="Send Message">
            </p>
        </form>
        <p><span class="note">*</span> Required fields</p>
        <!-- end contact form -->
        </section>
        <!-- end main -->
        
        <!-- begin sidebar -->
        <aside id="sidebar" class="one-fourth column-last">
            <div class="widget contact-info">
                <h3>Contact Info</h3>
                <p>You can also reach us here:</p>
                <div>
                    <p class="address"><strong>Address:</strong>PBL Tower, 5th & 6th Floor, 17. (North) C/A, Gulshan-2, Dhaka-1212.</p>
                    <p class="phone"><strong>Phone:</strong>+88-02-9891187</p>
                    <p class="fax"><strong>Fax:</strong>.</p>
                    <p class="email"><strong>Email:</strong> <a href="islam.sirajul@gmail.com">islam.sirajul@gmail.com</a></p>
                    <p class="business-hours"><strong>Business Hours:</strong><br>
                    Saturday-Thusday: 9:00-5:00 PM<br>
                    Friday: Closed
                    </p>
                </div>
            </div>
        </aside>
        <!-- end sidebar -->
    </section>
    <!-- end content -->  
    
    <!-- begin footer -->
	<?php include('footer.php'); ?>
	<!-- end footer -->
      
</div>
<!-- end container -->
</body>
</html>