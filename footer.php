<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer with Centered Social Icons</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f7f7f7;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .content {
            flex: 1;
        }

        /* Footer Styles */
        .custom-footer {
            background: linear-gradient(135deg, #2c2c2c, #1a1a1a);
            color: #e0e0e0;
            padding: 30px 0;
            text-align: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.4);
            width: 100%;
        }

        .custom-footer h5 {
            margin-bottom: 15px;
            font-weight: bold;
            color: #ffffff;
            letter-spacing: 1px;
            font-size: 1.2rem;
        }

        .social-icons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 15px;
        }

        .social-icons a {
            text-decoration: none;
            display: inline-block;
            font-size: 1.8rem;
            transition: transform 0.3s ease, color 0.3s ease;
        }

        /* Brand-like colors for icons */
        .social-icons a:nth-child(1) { color: #3b5998; }  /* Facebook */
        .social-icons a:nth-child(2) { color: #1da1f2; }  /* Twitter */
        .social-icons a:nth-child(3) { color: #ff0000; }  /* YouTube */
        .social-icons a:nth-child(4) { color: #e1306c; }  /* Instagram */
        .social-icons a:nth-child(5) { color: #0077b5; }  /* LinkedIn */

        .social-icons a:hover {
            transform: scale(1.2);
            filter: brightness(1.2);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .social-icons {
                gap: 15px;
            }
            
            .social-icons a {
                font-size: 1.6rem;
            }
        }
    </style>
</head>
<body>
    <div class="content">
        <h1 style="text-align: center; padding: 50px 0; color: #a93226;">Main Content Area</h1>
        <p style="text-align: center; max-width: 800px; margin: 0 auto 50px; padding: 0 20px;">
            This is the main content of the page. Scroll down to see the footer with perfectly centered social icons.
        </p>
    </div>

    <!-- footer -->
    <div class="custom-footer">
        <h5>Be sure to contact with us</h5>
        <div class="social-icons">
            <a href="https://facebook.com" target="_blank">
                <i class="fa fa-facebook-square"></i>
            </a>
            <a href="https://twitter.com" target="_blank">
                <i class="fa fa-twitter"></i>
            </a>
            <a href="https://youtube.com" target="_blank">
                <i class="fa fa-youtube-play"></i>
            </a>
            <a href="https://instagram.com" target="_blank">
                <i class="fa fa-instagram"></i>
            </a>
            <a href="https://linkedin.com" target="_blank">
                <i class="fa fa-linkedin"></i>
            </a>
        </div>
    </div>
</body>
</html>