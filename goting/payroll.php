<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>payroll Form</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0" style="text-align: center;"> payroll calculator </h4>
        </div>
        <div class="card-body">
            <form action="payslip.php" method="POST">
                <!-- Full Name -->
                <div class="mb-3">
                    <label for="fullname" class="form-label">employee name</label>
                    <input type="text" name="fullname" id="fullname" class="form-control" placeholder="Enter your full name" required>
                </div>

                <!-- total days work -->
                <div class="mb-3">
                    <label for="days of work" class="form-label">total days of work</label>
                    <input type="number" name="total days of work" id="total days of work" class="form-control" required>
                </div>

                <!-- daily work -->
                <div class="mb-3">
                    <label for="daily rate" class="form-label">total days of work</label>
                    <input type="number" name="daily rate" id="daily rate" class="form-control" required> 
                </div>

                <!-- cash advance -->
                <div class="mb-3">
                    <label for="cash advance" class="form-label">cash advance</label>
                    <input type="number" name="cash advance" id="cash advance" class="form-control" required>
                </div>

                <!-- submit button -->
                <div class="text-end">
                    <button type="submit" class="btn btn-success">register</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
