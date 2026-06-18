<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Professional Website">
    <meta name="author" content="Your Company">
    <title>Page Not Found</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
        }

        body{
            background:#f5f7fa;
            color:#333;
            min-height:100vh;
            display:flex;
            flex-direction:column;
        }

        a{
            text-decoration:none;
        }

        ul{
            list-style:none;
        }

        /* Header */
        .top-bar{
            background:#0d6efd;
            color:#fff;
            padding:10px 8%;
            display:flex;
            justify-content:space-between;
            flex-wrap:wrap;
        }

        .top-bar a{
            color:white;
            margin-right:15px;
        }

        header{
            background:white;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
            position:sticky;
            top:0;
            z-index:999;
        }

        .navbar{
            max-width:1300px;
            margin:auto;
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:15px 20px;
        }

        .logo{
            font-size:30px;
            font-weight:700;
            color:#0d6efd;
        }

        .nav-links{
            display:flex;
            gap:25px;
        }

        .nav-links a{
            color:#333;
            font-weight:500;
            transition:.3s;
        }

        .nav-links a:hover{
            color:#0d6efd;
        }

        .cta-btn{
            background:#0d6efd;
            color:white;
            padding:10px 20px;
            border-radius:5px;
            transition:.3s;
        }

        .cta-btn:hover{
            background:#084298;
        }

        @media(max-width:768px){
            .navbar{
                flex-direction:column;
                gap:15px;
            }

            .nav-links{
                flex-wrap:wrap;
                justify-content:center;
            }
        }
    </style>
</head>
<body>

<div class="top-bar">
    <div>
        <i class="fa-solid fa-phone"></i> +254 700 000 000
        &nbsp;&nbsp;
        <i class="fa-solid fa-envelope"></i> info@example.com
    </div>

    <div>
        <a href="#"><i class="fab fa-facebook"></i></a>
        <a href="#"><i class="fab fa-x-twitter"></i></a>
        <a href="#"><i class="fab fa-linkedin"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
    </div>
</div>

<header>
    <nav class="navbar">

        <a href="/" class="logo">
            MYWEBSITE
        </a>

        <ul class="nav-links">
            <li><a href="/">Home</a></li>
            <li><a href="/about.php">About</a></li>
            <li><a href="/services.php">Services</a></li>
            <li><a href="/portfolio.php">Portfolio</a></li>
            <li><a href="/blog.php">Blog</a></li>
            <li><a href="/contact.php">Contact</a></li>
        </ul>

        <a href="/contact.php" class="cta-btn">
            Get Started
        </a>

    </nav>
</header>