<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Custom Modal Style */
        .modal-content {
            border-radius: 10px;
            padding: 20px;
        }
        .nav-tabs .nav-link {
            width: 50%;
            text-align: center;
            font-weight: bold;
        }
        .form-control {
            border: none;
            border-bottom: 2px solid #007bff;
            border-radius: 0;
            box-shadow: none;
        }
        .form-control:focus {
            border-color: #0056b3;
            box-shadow: none;
        }
        .register-btn {
            background-color: #007bff;
            color: white;
            border: none;
            width: 100%;
        }
        .register-btn:hover {
            background-color: #0056b3;
        }

        /* Background Blur Effect */
        .modal-backdrop {
            backdrop-filter: blur(10px);
        }
    </style>
</head>
<body>

<!-- Background Content -->
<div id="main-content">
    <h1 class="text-center mt-5">Welcome to PG Accommodation System</h1>
    <p class="text-center">Find your best PGs with comfort and ease.</p>
</div>

<!-- Modal -->
<div class="modal fade" id="authModal" tabindex="-1" aria-labelledby="authModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title mx-auto" id="authModalLabel">SIGN UP OR LOGIN AS PG FINDER</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"  aria-label="Close" onclick="window.location.href='/home.php';"></button>
            </div>
            <div class="modal-body">
                <!-- Tabs -->
                <ul class="nav nav-tabs nav-fill" id="authTabs">
                    <li class="nav-item">
                        <a class="nav-link active" id="login-tab" data-bs-toggle="tab" href="#login">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="register-tab" data-bs-toggle="tab" href="#register">Register</a>
                    </li>
                </ul>
                
                <!-- Tab Content -->
                <div class="tab-content mt-3">
                    <!-- Login Form -->
                    <div class="tab-pane fade show active" id="login">
                        <form action="login_check.php" method="post">
                            <div class="mb-3">
                                <input type="email" class="form-control"  name="email" placeholder="Email">
                            </div>
                            <div class="mb-3">
                                <input type="password" class="form-control"  name="password" placeholder="Password ">
                            </div>
                            <button type="submit" class="btn register-btn">Login Now</button>
                        </form>
                    </div>

                    <!-- Register Form -->
                    <div class="tab-pane fade" id="register">
                        <form action="register.php" method="post" enctype="multipart/form-data">
                            <div class="mb-3">
                                <input type="text" class="form-control" name="name" placeholder="Name ">
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <input type="email" class="form-control" name="email" placeholder="Email ">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <input type="text" class="form-control" name="mobile" placeholder="Mobile No ">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <input type="password" class="form-control" name="password" placeholder="Password ">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <input type="password" class="form-control" placeholder="Repeat Password ">
                                </div>
                            </div>
                             <!-- File Upload for Verification -->
                            <div class="mb-3">
                                <label class="form-label"><b>Upload Aadhaar or Any Verification Document </b></label>
                                <input type="file" class="form-control" id="verificationDoc" name="doc">
                                <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input">
                                <label class="form-check-label">Please accept our <a href="#">Terms & Conditions</a></label>
                            </div>
                            <button type="submit" class="btn register-btn">Register Now</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Script to Open Modal on Page Load -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var myModal = new bootstrap.Modal(document.getElementById('authModal'));
        myModal.show();
    });
</script>

</body>
</html>
