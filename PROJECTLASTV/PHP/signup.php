<!DOCTYPE html>
<?php include ('signupdb.php');?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Library Hub - Signup</title>
    <link rel="stylesheet" href="styles.css"> <!-- ربط ملف CSS -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body style="background-color: white">
    <div id="sidebar-container">
        <div class="sidebar" id="sidebar">
            <div class="top">
                <div class="logo">
                    <i class="bx bxl-codepen"></i>
                    <span>Books</span>
                </div>
                <i class="bx bx-menu" id="btn"></i>        
            </div>
            
            <ul>
                <li>
                    <a href="project.html">
                        <i class="bx bx-home"></i>
                        <span class="nav-item">Home</span>
                    </a>
                    <span class="tooltip">Home</span>
                </li>
                <li>
                    <a href="myBooks.html">
                        <i class="bx bx-food-menu"></i>
                        <span class="nav-item">My Books</span>
                    </a>
                    <span class="tooltip">My Books</span>
                </li>
                <!-- <li>
                    <a href="categories.html">
                        <i class="bx bx-list-check"></i>
                        <span class="nav-item">Categories</span>
                    </a>
                    <span class="tooltip">Categories</span>
                </li> -->
                <li>
                    <a href="about.html">
                        <i class="bx bxs-grid-alt"></i>
                        <span class="nav-item">About</span>
                    </a>
                    <span class="tooltip">About</span>
                </li>
                <li>
                    <a href="profile.html">
                        <i class="bx bx-user"></i>
                        <span class="nav-item">Profile</span>
                    </a>
                    <span class="tooltip">Profile</span>
                </li>
                <li>
                    <a href="login.html">
                        <i class='bx bx-log-in'></i>
                        <span class="nav-item">Login</span>
                    </a>
                    <span class="tooltip">Login</span>
                </li>
                <li>
                    <a href="logout.html">
                        <i class="bx bx-log-out"></i>
                        <span class="nav-item">Logout</span>
                    </a>
                    <span class="tooltip">Logout</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="signup-container">
        <form action="signup.php" method="POST"> <!-- Link to the PHP script -->
    <h1><strong>Create Account</strong></h1>
    <label for="name"><strong>Name</strong></label>
    <input type="text" name="name" id="name" required>
    
    <label for="email"><strong>Email</strong></label>
    <input type="email" name="email" id="email" required>
    
    <label for="password"><strong>Password</strong></label>
    <input type="password" name="password" id="password" required>
    
    <input type="submit" value="Sign Up">
    <div class="login-link">
        <a href="login.html"><strong>Already have an account?</strong></a>
    </div>
</form>
    </div>
    
     <script>
        const btn = document.getElementById('btn');
        const sidebar = document.getElementById('sidebar');

        btn.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });
    </script>
</body>
</html>