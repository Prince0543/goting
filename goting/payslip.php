<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Details</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Registration Successful</h4>
        </div>
        <div class="card-body">
            <?php 
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $employee_name = $_POST['employee_name'];
                $total_days = $_POST['total_days'];
                $daily_rate = $_POST['daily_rate'];
                $gross_pay = $_POST['gross_pay'];
                $tax = $_POST['tax'];
                $sss = $_POST['sss'];
                $pag_ibig = $_POST['pag_ibig'];
                $cash_advance = $_POST['cash_advance'];
                $totaldeduc = $_POST['totaldeduc'];
                $netpay = $_POST['netpay'];
            } else {
                # code
            }
            
            ?>
       
           
            <ul class="list-group">
                <li class="list-group-item"><strong>employee name:</strong> - </li>
                <li class="list-group-item"><strong>total days worked:</strong> - </li>
                <li class="list-group-item"><strong>daily rate:</strong> - </li>
                <hr>
                <li class="list-group-item"><strong>gross pay:</strong> - </li>
                <li class="list-group-item"><strong>tax(2%):</strong> - </li>
                <li class="list-group-item"><strong>sss (1.5%):</strong> - </li>
                <li class="list-group-item"><strong>pag_ibig:</strong> - </li>
                <li class="list-group-item"><strong>cash advance:</strong> - </li>
                <hr>
                <li class="list-group-item"><strong>total deduction:</strong> - </li>
                <li class="list-group-item"><strong>net pay:</strong> - </li>
            </ul>

            <div class="mt-4">
                <a href="index.php" class="btn btn-primary">Register Another Student</a>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
