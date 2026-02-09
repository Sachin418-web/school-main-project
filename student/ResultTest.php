<!DOCTYPE html>
<!--[if IE 8]> <html lang="en" class="ie8"> <![endif]-->
<!--[if IE 9]> <html lang="en" class="ie9"> <![endif]-->
<!--[if !IE]><!--> <html lang="en"> <!--<![endif]-->
<!-- BEGIN HEAD -->
<head>
    <meta charset="UTF-8" />
    <title>BCORE Admin Dashboard Template | Dashboard </title>
     <meta content="width=device-width, initial-scale=1.0" name="viewport" />
	<meta content="" name="description" />
	<meta content="" name="author" />
     <!--[if IE]>
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
        <![endif]-->
    <!-- GLOBAL STYLES -->
    <link rel="stylesheet" href="assets/plugins/bootstrap/css/bootstrap.css" />
    <link rel="stylesheet" href="assets/css/main.css" />
    <link rel="stylesheet" href="assets/css/theme.css" />
    <link rel="stylesheet" href="assets/css/MoneAdmin.css" />
    <link rel="stylesheet" href="assets/plugins/Font-Awesome/css/font-awesome.css" />
    <!--END GLOBAL STYLES -->

    <!-- PAGE LEVEL STYLES -->
    <link href="assets/css/layout2.css" rel="stylesheet" />
       <link href="assets/plugins/flot/examples/examples.css" rel="stylesheet" />
       <link rel="stylesheet" href="assets/plugins/timeline/timeline.css" />
    <!-- END PAGE LEVEL  STYLES -->
     <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
    <![endif]-->
</head>

    <!-- END HEAD -->

    <!-- BEGIN BODY -->
<body class="padTop53 " >

    <!-- MAIN WRAPPER -->
    <div id="wrap" >
        

        <!-- HEADER SECTION -->
        <div id="top">

            <nav class="navbar navbar-inverse navbar-fixed-top " style="padding-top: 10px;">
                <a data-original-title="Show/Hide Menu" data-placement="bottom" data-tooltip="tooltip" class="accordion-toggle btn btn-primary btn-sm visible-xs" data-toggle="collapse" href="#menu" id="menu-toggle">
                    <i class="icon-align-justify"></i>
                </a>
                <!-- LOGO SECTION -->
                <header class="navbar-header">

                    <a href="home.php" class="navbar-brand">
                    <h4><b> J.D. School , Jaipur</h4>
                        
                        </a>
                </header>
                <!-- END LOGO SECTION -->
                <ul class="nav navbar-top-links navbar-right">

                    

                    <!--ADMIN SETTINGS SECTIONS -->

                    <li class="dropdown">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                            <i class="icon-user "></i>&nbsp; <i class="icon-chevron-down "></i>
                        </a>

                        <ul class="dropdown-menu dropdown-user">
                            <li><a href="#"><i class="icon-user"></i> User Profile </a>
                            </li>
                            <li><a href="ChangePass.php"><i class="icon-gear"></i> Change Password </a>
                            </li>
                            <li class="divider"></li>
                            <li><a href="logout.php"><i class="icon-signout"></i> Logout </a>
                            </li>
                        </ul>

                    </li>
                    <!--END ADMIN SETTINGS -->
                </ul>

            </nav>

        </div>
        <!-- END HEADER SECTION -->



        <!-- MENU SECTION -->
         <?php
         //start the session 
         session_start();
         if(!isset($_SESSION['UNAME']))
          {
                  header('location: login.html');
                 
          }

          include "sidemenu.php";
         ?>
        <!--END MENU SECTION -->



        <!--PAGE CONTENT -->
        <div id="content">
             
            <div class="inner" style="min-height: 700px;">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Welcome Student  </h1>
                    </div>
                </div>
                 

                 

                 <!--TABLE, PANEL, ACCORDION AND MODAL  -->
                          <div class="row">
                    
                    <div class="col-lg-12">
                        

                        <div class="panel panel-default">
                            <div class="panel-heading">
                              
                            </div>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                             <?php
                                             //connect to the database
                                             include "dbconnect.php";
                                             //get the values
                                             $tcode=$_GET['selt'];
                                             //get the value from session
                                             if(isset($_SESSION['UNAME']))
                                             {
                                                $name=$_SESSION['UNAME'];
                                                //define the sql statement
                                                $sql="SELECT * FROM studentmaster,marks WHERE studentmaster.enrollno=marks.enrollno";
                                                //execute the sql statement
                                                $result=$conn->query($sql);
                                                //list the record
                                                if($row=$result->fetch_assoc())
                                                {
                                                    echo "<table align=center>";
                                                    echo "<tr><th>Result of $tcode Test </th></tr>";
                                                    echo "<tr><th>Name:-".$row['name']."</th> <th>Class:-".$row['class']."</th></tr>";
                                                    echo "<tr><th>F-Name:-".$row['fname']."</th> <th>Section:-".$row['section']."</th></tr>";
                                                    echo "<tr><th>Subject</th><th>MaxMarks</th><th>Marks Obt</th>";
                                                    echo "<tr><th>English</th><th>10</th><th>".$row['english']."</th></tr>";
                                                    echo "<tr><Th>Hindi</th><th>10</th><th>".$row['hindi']."</th></tr>";
                                                    echo "<tr><Th>Math</th><th>10</th><th>".$row['math']."</th></tr>";
                                                    echo "<tr><Th>Science</th><th>10</th><th>".$row['science']."</th></tr>";
                                                    echo "<tr><Th>S.S.T</th><th>10</th><th>".$row['sst']."</th></tr>";
                                                    echo "<tr><Th>Physic</th><th>10</th><th>".$row['phy']."</th></tr>";
                                                    echo "<tr><Th>Chysmistry</th><th>10</th><th>".$row['chym']."</th></tr>";
                                                    echo "<tr><Th>Bio</th><th>10</th><th>".$row['bio']."</th></tr>";

                                                    $total=$row['english']+$row['hindi']+$row['math']+$row['science']+$row['sst']+$row['phy']+$row['chym']+$row['bio'];
                                                    $per=$total/100*100;
                                            
                                                    echo "<tr><th>Total Marks</th><th>100</th><th>$total</th>";
                                                    echo "<tr><th>Percentage:-$per%</th>";
                                                    echo "<tr><Th>Rank</th>";
                                                    if($per>60)
                                                    {
                                                       echo "<th>First Divison</th>";
                                                    }
                                                    else if($per<50)
                                                    {
                                                        echo "Second Divison";
                                                    }
                                                    else if($per<40)
                                                    {
                                                        echo "Third Divison";
                                                    }
                                                    else if($per<30)
                                                    {
                                                        echo "Fail</tr>";
                                                    }
                                                    echo "</table>";
                                                }
                                             }
                                             ?>
                                            </nav>  
                                        <!-- /. NAV SIDE  -->
                                                </div>
                                                </div>
                                            </div>
                        
                        
                    </div>

                

                                            
                </div>

                 <!--TABLE, PANEL, ACCORDION AND MODAL  -->

                
            </div>

        </div>
        <!--END PAGE CONTENT -->

         <!-- RIGHT STRIP  SECTION -->
        <div id="right">

            <div class="well well-small">
                <ul class="list-unstyled">
                    <li>Total Students : </li>
                    <li>Total Classes : </li>
                    <li>Total Subjects : </li>
                </ul>
            </div>
            <div class="well well-small">
                <button class="btn btn-block"> Help </button>
                <button class="btn btn-primary btn-block"> Tickets</button>
                <button class="btn btn-info btn-block"> New </button>
                <button class="btn btn-success btn-block"> Users </button>
                <button class="btn btn-danger btn-block"> Profit </button>
                <button class="btn btn-warning btn-block"> Sales </button>
                <button class="btn btn-inverse btn-block"> Stock </button>
            </div>
            <div class="well well-small">
                <span>Profit</span><span class="pull-right"><small>20%</small></span>

                <div class="progress mini">
                    <div class="progress-bar progress-bar-info" style="width: 20%"></div>
                </div>
                <span>Sales</span><span class="pull-right"><small>40%</small></span>

                <div class="progress mini">
                    <div class="progress-bar progress-bar-success" style="width: 40%"></div>
                </div>
                <span>Pending</span><span class="pull-right"><small>60%</small></span>

                <div class="progress mini">
                    <div class="progress-bar progress-bar-warning" style="width: 60%"></div>
                </div>
                <span>Summary</span><span class="pull-right"><small>80%</small></span>

                <div class="progress mini">
                    <div class="progress-bar progress-bar-danger" style="width: 80%"></div>
                </div>
            </div>
          
        </div>
         <!-- END RIGHT STRIP  SECTION -->
    </div>

    <!--END MAIN WRAPPER -->

    <!-- FOOTER -->
    <div id="footer">
        <p>&copy;  binarytheme &nbsp;2014 &nbsp;</p>
    </div>
    <!--END FOOTER -->


    <!-- GLOBAL SCRIPTS -->
    <script src="assets/plugins/jquery-2.0.3.min.js"></script>
     <script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/plugins/modernizr-2.6.2-respond-1.1.0.min.js"></script>
    <!-- END GLOBAL SCRIPTS -->

    <!-- PAGE LEVEL SCRIPTS -->
    <script src="assets/plugins/flot/jquery.flot.js"></script>
    <script src="assets/plugins/flot/jquery.flot.resize.js"></script>
    <script src="assets/plugins/flot/jquery.flot.time.js"></script>
     <script  src="assets/plugins/flot/jquery.flot.stack.js"></script>
    <script src="assets/js/for_index.js"></script>
   
    <!-- END PAGE LEVEL SCRIPTS -->


</body>

    <!-- END BODY -->
</html>
