<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer</title>
    <!-- Font Awesome CDN link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <!-- Google Fonts for Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --yellow-orange: #ff9800;
            --dark-text: #333;
            --light-bg: #fffaf0;
            --box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--light-bg);
            color: var(--dark-text);
        }

        .footer {
            /* Kept the background color white and added an image with a semi-transparent white overlay */
            background-color: #ffffff;
            background-image: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.9)), url('https://images.unsplash.com/photo-1547464166-70e676a02b1f?q=80&w=1740&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            color: var(--dark-text); 
            padding: 50px 20px;
            text-align: center;
        }

        .footer .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            max-width: 1200px;
            margin: 0 auto 50px;
        }

        .footer .box {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 30px;
            transition: all 0.3s ease;
            box-shadow: var(--box-shadow);
        }

        .footer .box:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .footer .box img {
            height: 60px;
            width: auto;
            margin-bottom: 20px;
        }

        .footer .box h3 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--dark-text);
        }

        .footer .box a,
        .footer .box p {
            display: block;
            font-size: 1.5rem;
            line-height: 1.8;
            color: #666;
            transition: color 0.3s ease;
        }

        .footer .box a {
            color: var(--yellow-orange);
            font-weight: 600;
        }

        .footer .box a:hover {
            color: #f09012ff;
            text-decoration: underline;
        }

        .footer .credit {
            background-color: #ffffff; /* Made the credit section background explicitly white */
            border-top: 1px solid rgba(0, 0, 0, 0.1);
            padding-top: 25px;
            font-size: 1.4rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            color: #0a0a0aff;
        }

        .footer .credit span {
            font-weight: 700;
            text-transform: uppercase;
            color: orange;
        }

        /* Media query to make the boxes stack on small screens */
        @media (max-width: 600px) {
            .footer .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<footer class="footer">

    <section class="grid">

        <div class="box">
            <img src="images/email-icon.png" alt="Email Icon">
            <h3>Our Email</h3>
            <a href="mailto:delicio@gmail.com">delicio@gmail.com</a>
            <a href="mailto:sakshikarna990@gmail.com">sakshikarna990@gmail.com</a>
        </div>

        <div class="box">
            <img src="images/clock-icon.png" alt="Clock Icon">
            <h3>Opening Hours</h3>
            <p>07:00am to 10:00pm</p>
            <p>20% off on weekdays</p>
        </div>

        <div class="box">
            <img src="images/map-icon.png" alt="Map Icon">
            <h3>Our Address</h3>
            <a href="#">Patandhoka, Lalitpur</a>
            <p>Near Bhatbhateni</p>
        </div>

        <div class="box">
            <img src="images/phone-icon.png" alt="Phone Icon">
            <h3>Our Number</h3>
            <a href="tel:9865395022">9865395022</a>
            <a href="tel:9845988351">9845988351</a>
        </div>

    </section>

    <div class="credit">&copy; copyright @ 2024 by <span>Delicio</span> | Delicious food at your Doorstep!</div>

</footer>

<div class="loader">
    <img src="images/loader.gif" alt="">
</div>

</body>
</html>
