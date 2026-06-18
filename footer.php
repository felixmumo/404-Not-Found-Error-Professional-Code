<footer>

    <style>
        footer{
            background:#0f172a;
            color:white;
            margin-top:auto;
        }

        .footer-container{
            max-width:1300px;
            margin:auto;
            padding:60px 20px 30px;
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:40px;
        }

        .footer-logo{
            font-size:28px;
            font-weight:700;
            margin-bottom:15px;
            color:#60a5fa;
        }

        .footer-column h3{
            margin-bottom:20px;
            color:#60a5fa;
        }

        .footer-column ul li{
            margin-bottom:10px;
        }

        .footer-column ul li a{
            color:#d1d5db;
            transition:.3s;
        }

        .footer-column ul li a:hover{
            color:white;
        }

        .social-links{
            margin-top:15px;
        }

        .social-links a{
            color:white;
            margin-right:15px;
            font-size:20px;
        }

        .newsletter{
            display:flex;
            margin-top:15px;
        }

        .newsletter input{
            flex:1;
            padding:12px;
            border:none;
            outline:none;
        }

        .newsletter button{
            padding:12px 20px;
            border:none;
            background:#0d6efd;
            color:white;
            cursor:pointer;
        }

        .copyright{
            text-align:center;
            padding:20px;
            border-top:1px solid rgba(255,255,255,0.1);
        }
    </style>

    <div class="footer-container">

        <div class="footer-column">
            <div class="footer-logo">MYWEBSITE</div>

            <p>
                We provide reliable digital solutions,
                web development, software development,
                cloud solutions and ICT consultancy.
            </p>

            <div class="social-links">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-x-twitter"></i></a>
                <a href="#"><i class="fab fa-linkedin"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
            </div>
        </div>

        <div class="footer-column">
            <h3>Quick Links</h3>

            <ul>
                <li><a href="/">Home</a></li>
                <li><a href="/about.php">About Us</a></li>
                <li><a href="/services.php">Services</a></li>
                <li><a href="/portfolio.php">Portfolio</a></li>
                <li><a href="/contact.php">Contact</a></li>
            </ul>
        </div>

        <div class="footer-column">
            <h3>Contact Information</h3>

            <p><i class="fa-solid fa-location-dot"></i> Nairobi, Kenya</p>
            <p><i class="fa-solid fa-phone"></i> +254 700 000 000</p>
            <p><i class="fa-solid fa-envelope"></i> info@example.com</p>
        </div>

        <div class="footer-column">
            <h3>Newsletter</h3>

            <p>
                Subscribe to receive updates,
                offers and technology news.
            </p>

            <form class="newsletter">
                <input type="email" placeholder="Your Email">
                <button type="submit">Join</button>
            </form>
        </div>

    </div>

    <div class="copyright">
        &copy; <?php echo date('Y'); ?>
        MyWebsite. All Rights Reserved.
    </div>

</footer>

</body>
</html>