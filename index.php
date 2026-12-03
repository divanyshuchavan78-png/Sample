<?php
// index.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Lost & Found System</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#f4f7fb;
            color:#333;
        }

        header{
            background:#003366;
            color:white;
            padding:18px 8%;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        header h2{
            letter-spacing:1px;
        }

        nav a{
            color:white;
            text-decoration:none;
            margin-left:20px;
            font-weight:bold;
            transition:.3s;
        }

        nav a:hover{
            color:#ffd700;
        }

        .hero{
            height:88vh;
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:0 8%;
            background:linear-gradient(to right,#004080,#0066cc);
            color:white;
        }

        .hero-text{
            width:50%;
        }

        .hero-text h1{
            font-size:50px;
            margin-bottom:20px;
        }

        .hero-text p{
            font-size:20px;
            line-height:1.8;
            margin-bottom:30px;
        }

        .btn{
            display:inline-block;
            padding:15px 30px;
            background:#ffd700;
            color:black;
            text-decoration:none;
            border-radius:5px;
            font-weight:bold;
            margin-right:15px;
            transition:.3s;
        }

        .btn:hover{
            background:white;
        }

        .hero img{
            width:450px;
        }

        .features{
            padding:70px 8%;
            text-align:center;
        }

        .features h2{
            color:#003366;
            margin-bottom:40px;
            font-size:35px;
        }

        .cards{
            display:flex;
            justify-content:space-between;
            gap:25px;
            flex-wrap:wrap;
        }

        .card{
            flex:1;
            min-width:250px;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 15px rgba(0,0,0,.1);
            transition:.3s;
        }

        .card:hover{
            transform:translateY(-8px);
        }

        .card h3{
            color:#0059b3;
            margin-bottom:15px;
        }

        .card p{
            line-height:1.6;
        }

        .about{
            background:#eaf3ff;
            padding:70px 8%;
            text-align:center;
        }

        .about h2{
            color:#003366;
            margin-bottom:20px;
        }

        .about p{
            width:75%;
            margin:auto;
            line-height:1.8;
            font-size:18px;
        }

        footer{
            background:#003366;
            color:white;
            text-align:center;
            padding:18px;
            margin-top:50px;
        }

        @media(max-width:900px){

            .hero{
                flex-direction:column;
                text-align:center;
                height:auto;
                padding:60px 8%;
            }

            .hero-text{
                width:100%;
            }

            .hero img{
                width:300px;
                margin-top:40px;
            }

            .cards{
                flex-direction:column;
            }

            .about p{
                width:100%;
            }

            header{
                flex-direction:column;
            }

            nav{
                margin-top:15px;
            }
        }

    </style>

</head>

<body>

<header>

    <h2>Campus Lost & Found</h2>

    <nav>

        <a href="index.php">Home</a>

        <a href="report.php">Report Item</a>

        <a href="browse.php">Browse Items</a>

        <a href="search.php">Search</a>

        <a href="contact.php">Contact</a>

    </nav>

</header>


<section class="hero">

<div class="hero-text">

<h1>Lost Something?<br>We'll Help You Find It.</h1>

<p>

The College Campus Lost & Found System helps students and staff
report lost items, submit found items, and reconnect owners
with their belongings quickly and securely.

</p>

<a href="report.php" class="btn">Report Item</a>

<a href="browse.php" class="btn">Browse Items</a>

</div>

<div>

<img src="https://cdn-icons-png.flaticon.com/512/1048/1048953.png" alt="Lost and Found">

</div>

</section>


<section class="features">

<h2>Our Services</h2>

<div class="cards">

<div class="card">

<h3>📢 Report Lost Item</h3>

<p>

Submit details of your lost belongings with item name,
description, location, and date.

</p>

</div>

<div class="card">

<h3>🎒 Report Found Item</h3>

<p>

Found something on campus?
Help others by submitting the item information.

</p>

</div>

<div class="card">

<h3>🔍 Search Items</h3>

<p>

Browse and search through all reported lost and found
items to find possible matches.

</p>

</div>

</div>

</section>


<section class="about">

<h2>About the System</h2>

<p>

This system is designed to simplify the process of reporting,
tracking, and recovering lost belongings within the college campus.
Students and faculty can easily submit reports and browse available
items without complicated procedures.

</p>

</section>


<footer>

<p>

© <?php echo date("Y"); ?> Campus Lost & Found System | Developed Using PHP

</p>

</footer>

</body>
</html>