<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    
    <title>Admin Panel</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/bootstrap.css">

</head>

<body>

    <br /><br /><br />

    <!-- Sidebar -->



    <header class="header">
    <br /><br /><br /><br /><br /><br /><br /><br />

        <nav class="navbar">
            <a href="Dashboard.php" class="hovr">Dashboard</a>
            <a href="Dashboard.php" class="hovr">User Management</a>
            <a href="productmanagment.php" class="hovr">Product Management</a>
            <a href="stock.php" class="hovr">Stock Management</a>
            <a href="report.php" class="hovr">Reports</a>
            <a href="#logout" class="hovr">Logout</a>

        </nav>
    </header>

    <br /><br /><br /><br /> <br /><br /><br /><br />

    <!-- Navbar -->

    <nav class="navbar navbar-expand-md navbar-light bg-light fixed-top">
        <a class="navbar-brand" href="#">Report</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive">
            <span class="navbar-toggler-icon"></span>
        </button>
        
    </nav>





    <!--report start-->
    <div class="content">
        <div class="container-fluid">
            <div class="row mt-5">
                <div class="col-md-12">
                    <h1>Reports</h1>
                    <p>Generate and view reports from this panel.</p>
                    <!-- Reports section, can include various charts and tables -->
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Monthly Sales Report</h5>
                            <p class="card-text">Overview of monthly sales.</p>
                            <!-- Add chart or report details here -->
                        </div>
                    </div>
                    <!-- Add more report sections as needed -->
                </div>
            </div>
        </div>
    </div>




    <!--report ends-->

    <?php
    include "footer.php";



    ?>
    


    <!--custom js file link-->
    <script src="js/script.js"></script>
    <script src="js/bootstrap.js"></script>
    <script src="js/bootstrap.bundle.js"></script>




</body>

</html>