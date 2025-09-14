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


        </nav>
    </header>
    <br /><br /><br /><br /> <br /><br /><br /><br />
    <div class="sidebar d-none d-md-block">
        <h2 class="text-center text-light">
            <font color="brown">Admin Panel
        </h2>
        </font>
    </div>

    <!-- Navbar -->

    <nav class="navbar navbar-expand-md navbar-light bg-light fixed-top">
        <a class="navbar-brand" href="#">Product managment</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive">
            <span class="navbar-toggler-icon"></span>
        </button>

    </nav>




    <!--product managment start-->
    <div class="content">
        <div class="container-fluid">
            <div class="row mt-5">
                <div class="col-md-12">
                    <h1>Product Management</h1>
                    <p>Manage all products from this panel.</p>
                    <table class="table table-bordered">
                        <thead class="thead-dark">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Dynamic rows go here -->
                            <tr>
                                <td>1</td>
                                <td>Product 1</td>
                                <td>Category 1</td>
                                <td>$10.00</td>
                                <td>
                                    <button class="btn btn-sm btn-primary">Edit</button>
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </td>
                            </tr>
                            <!-- Repeat for more products -->


                            <!-- Dynamic rows go here -->
                            <tr>
                                <td>1</td>
                                <td>Product 1</td>
                                <td>Category 1</td>
                                <td>$10.00</td>
                                <td>
                                    <button class="btn btn-sm btn-primary">Edit</button>
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </td>
                            </tr>
                            <!-- Repeat for more products -->


                            <!-- Dynamic rows go here -->
                            <tr>
                                <td>1</td>
                                <td>Product 1</td>
                                <td>Category 1</td>
                                <td>$10.00</td>
                                <td>
                                    <button class="btn btn-sm btn-primary">Edit</button>
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </td>
                            </tr>
                            <!-- Repeat for more products -->

                            <!-- Dynamic rows go here -->
                            <tr>
                                <td>1</td>
                                <td>Product 1</td>
                                <td>Category 1</td>
                                <td>$10.00</td>
                                <td>
                                    <button class="btn btn-sm btn-primary">Edit</button>
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </td>
                            </tr>
                            <!-- Repeat for more products -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    </div>



    <!--product managment ends-->




    <?php
    include "footer.php";



    ?>
    


    <!--custom js file link-->
    <script src="js/script.js"></script>
    <script src="js/bootstrap.js"></script>
    <script src="js/bootstrap.bundle.js"></script>











    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="js/script.js"></script>
    <script src="js/bootstrap.js"></script>
    <script src="js/bootstrap.bundle.js"></script>

</body>

</html>