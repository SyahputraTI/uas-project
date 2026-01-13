<!doctype html>
<html>
<head>
    <title>Kopi Putra</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            background-color: #f8f9fa;
        }
        .login-container {
            height: 100%;
            display: flex;
            justify-content: center; /* horizontal center */
            align-items: center;     /* vertical center */
        }
        .panel {
            width: 100%;
            max-width: 400px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            background-color: #fff;
            border-radius: 8px;
        }
        .home-link {
            display: block;
            text-align: center;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <body style="background-color: black;"> 
<div class="login-container">
    <div class="panel panel-default">
        <div class="panel-body"> 
            <h2 class="text-center text-muted" style="color: black;"><strong>LOGIN PENGGUNA</strong></h2>
            <form action="proses-login.php" method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <input type="submit" class="btn btn-info btn-block" value="Login">
                <input type="reset" class="btn btn-danger btn-block mt-2" value="Reset">
            </form>

            <!-- Link kembali ke Home -->
            <a href="index.php" class="home-link btn btn-secondary btn-block">
                <span class="glyphicon glyphicon-home"></span> Home
            </a>
        </div>      
    </div>
</div>

<script src="bootstrap/js/jquery.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
