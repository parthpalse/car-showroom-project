<?php 
include 'db.php'; 

// --- BOOKING LOGIC (Faculty Style: Procedural PHP) ---
$message = "";
if(isset($_POST['book_general'])) {
    // Security: Prevent SQL Injection
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $car_pref = mysqli_real_escape_string($con, $_POST['other_car']);

    $sql_insert = "INSERT INTO bookings (name, email, phone, car_preference) VALUES ('$name', '$email', '$phone', '$car_pref')";
    
    if (mysqli_query($con, $sql_insert)) {
        $message = "<div class='alert alert-success text-center shadow-sm rounded-0 mb-0 border-0' style='background: #00e676; color: #000;'>
                        <strong>✅ Request Received!</strong> Thank you $name. We will contact you shortly.
                    </div>";
    } else {
        $message = "<div class='alert alert-danger text-center rounded-0 mb-0'>Error: " . mysqli_error($con) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>CarInfoSys - Premium Dark</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* --- DARK THEME VARIABLES --- */
        :root { 
            --bg-dark: #121212; 
            --bg-card: #1e1e1e; 
            --text-main: #e0e0e0; 
            --text-muted: #a0a0a0;
            --accent-color: #00e5ff; /* Cyan accent for cool factor */
            --primary-blue: #2979ff;
        }
        
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: var(--bg-dark); 
            color: var(--text-main);
        }

        /* Top Bar */
        .top-bar { background-color: #000; color: #aaa; font-size: 0.9rem; padding: 8px 0; border-bottom: 1px solid #333; }

        /* Navbar */
        .navbar { background-color: #1a1a1a !important; box-shadow: 0 4px 15px rgba(0,0,0,0.5); padding: 15px 0; }
        .navbar-brand { font-weight: 800; font-size: 1.5rem; color: var(--accent-color) !important; text-transform: uppercase; letter-spacing: 1px; }
        .nav-link { font-weight: 600; color: #e0e0e0 !important; margin: 0 10px; transition: color 0.3s; }
        .nav-link:hover { color: var(--accent-color) !important; }

        /* Hero Carousel */
        .carousel-item { height: 500px; background-color: #000; }
        .carousel-item img { object-fit: cover; opacity: 0.6; height: 100%; width: 100%; filter: brightness(70%); }
        .carousel-caption h1 { font-size: 3.5rem; font-weight: 800; text-transform: uppercase; letter-spacing: 2px; text-shadow: 0 0 20px rgba(0,229,255,0.5); }
        
        /* Buttons */
        .btn-dealership { 
            background: transparent; 
            color: var(--accent-color); 
            border: 2px solid var(--accent-color); 
            padding: 12px 35px; 
            font-weight: bold; 
            text-transform: uppercase;
            transition: all 0.3s;
        }
        .btn-dealership:hover { background-color: var(--accent-color); color: #000; box-shadow: 0 0 15px var(--accent-color); }

        /* Featured Section */
        .section-title { font-weight: 800; color: #fff; margin-bottom: 40px; position: relative; letter-spacing: 1px; }
        .section-title::after { content: ''; display: block; width: 80px; height: 3px; background: var(--accent-color); margin: 15px auto 0; box-shadow: 0 0 10px var(--accent-color); }

        /* Vehicle Card (Dark) */
        .card { background-color: var(--bg-card); border: 1px solid #333; transition: all 0.3s; }
        .card:hover { transform: translateY(-7px); border-color: var(--accent-color); box-shadow: 0 10px 30px rgba(0, 229, 255, 0.1); }
        .card-img-top { height: 200px; object-fit: cover; opacity: 0.9; }
        .card-body h5 { color: #fff; }
        .price-tag { color: var(--accent-color); font-weight: 800; font-size: 1.4rem; text-shadow: 0 0 10px rgba(0,229,255,0.3); }
        .btn-outline-custom { border: 1px solid #555; color: #aaa; width: 100%; transition: 0.3s; }
        .btn-outline-custom:hover { background: #fff; color: #000; border-color: #fff; }

        /* Booking Form Section */
        #booking { background-color: #0f0f0f; border-top: 1px solid #333; }
        .booking-box { background-color: var(--bg-card); border: 1px solid #333; border-radius: 10px; padding: 40px; box-shadow: 0 10px 40px rgba(0,0,0,0.5); }
        .form-control { background-color: #2c2c2c; border: 1px solid #444; color: #fff; }
        .form-control:focus { background-color: #333; color: #fff; border-color: var(--accent-color); box-shadow: none; }
        .form-control::placeholder { color: #666; }

        /* Footer */
        footer { background: #050505; color: #777; padding: 60px 0; border-top: 1px solid #222; }
        footer h5 { color: #fff; font-weight: 700; margin-bottom: 25px; letter-spacing: 1px; }
        footer a { color: #888; text-decoration: none; transition: 0.3s; }
        footer a:hover { color: var(--accent-color); padding-left: 5px; }
    </style>
</head>
<body>

    <div class="top-bar d-none d-md-block">
        <div class="container d-flex justify-content-between">
            <span><i class="fas fa-map-marker-alt" style="color: var(--accent-color);"></i> Mumbai, Maharashtra</span>
            <span><i class="fas fa-phone-alt" style="color: var(--accent-color);"></i> +91 98765 43210</span>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg sticky-top navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-car"></i> CarInfoSys</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#">New Arrivals</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Inventory</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Offers</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-dealership px-3 ms-2" href="#booking" style="color:var(--accent-color)!important;">Contact Us</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <?php if($message != "") echo $message; ?>

    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://tse2.mm.bing.net/th/id/OIP.z6VuTpsfXGdbrOQZXa01HAHaE7?pid=Api&P=0&h=180" class="d-block w-100" alt="Fortuner">
                <div class="carousel-caption d-none d-md-block">
                    <h1>Dominance Redefined</h1>
                    <p class="lead text-light">The all-new Toyota Fortuner. Power meets Luxury.</p>
                    <a href="#inventory" class="btn btn-dealership btn-lg mt-3">View Inventory</a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://tse4.mm.bing.net/th/id/OIP.rGvB3PMmRQSxYg7bBftj8AHaEK?pid=Api&P=0&h=180" class="d-block w-100" alt="Thar">
                <div class="carousel-caption d-none d-md-block">
                    <h1>Born Legend</h1>
                    <p class="lead text-light">Mahindra Thar. Explore the Impossible.</p>
                    <a href="#inventory" class="btn btn-dealership btn-lg mt-3">Book Test Drive</a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://tse2.mm.bing.net/th/id/OIP.kFbVYCq-H9LPFECmePOdxgHaEK?pid=Api&P=0&h=180" class="d-block w-100" alt="City">
                <div class="carousel-caption d-none d-md-block">
                    <h1>Supreme Comfort</h1>
                    <p class="lead text-light">Honda City 5th Gen. A Class Apart.</p>
                    <a href="#inventory" class="btn btn-dealership btn-lg mt-3">Explore Now</a>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <div id="inventory" class="container mt-5 pt-5 mb-5">
        <h2 class="text-center section-title">FEATURED INVENTORY</h2>
        <div class="row">
            <?php
            $sql = "SELECT * FROM cars";
            $result = mysqli_query($con, $sql);

            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    
                    // --- SMART IMAGE FINDER (Matches Database Name to File Name) ---
                    $base_name = "car"; 
                    if(stripos($row['car_name'], 'Swift') !== false) { $base_name = "swift"; } 
                    elseif(stripos($row['car_name'], 'City') !== false) { $base_name = "city"; }
                    elseif(stripos($row['car_name'], 'Thar') !== false) { $base_name = "thar"; }
                    elseif(stripos($row['car_name'], 'Nexon') !== false) { $base_name = "nexon"; }
                    elseif(stripos($row['car_name'], 'Fortuner') !== false) { $base_name = "fortuner"; }
                    elseif(stripos($row['car_name'], 'Rolls') !== false) { $base_name = "rolls"; } // Rolls Royce Logic

                    // File Extension Checker
                    if(file_exists($base_name . ".jpg")) { $car_image = $base_name . ".jpg"; }
                    elseif(file_exists($base_name . ".jfif")) { $car_image = $base_name . ".jfif"; }
                    elseif(file_exists($base_name . ".jpg.jfif")) { $car_image = $base_name . ".jpg.jfif"; } 
                    elseif(file_exists($base_name . ".png")) { $car_image = $base_name . ".png"; }
                    else { $car_image = "https://via.placeholder.com/600x400?text=Image+Missing"; }

                    echo '
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div style="overflow:hidden;">
                                <img src="' . $car_image . '" class="card-img-top" alt="Car">
                            </div>
                            <div class="card-body text-center">
                                <h5 class="card-title fw-bold">' . $row["car_name"] . '</h5>
                                <p class="text-muted small mb-3">' . $row["brand"] . ' • ' . $row["fuel_type"] . '</p>
                                <h4 class="price-tag mb-3">₹' . number_format($row["price"]) . '</h4>
                                <a href="car-details.php?id=' . $row["id"] . '" class="btn btn-outline-custom">DETAILS</a>
                            </div>
                        </div>
                    </div>';
                }
            } else {
                echo "<div class='col-12 text-center text-light'><p>No inventory found.</p></div>";
            }
            ?>
        </div>
    </div>

    <div class="container mb-5">
        <h2 class="text-center section-title">WHY CHOOSE US</h2>
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="p-4 rounded border border-secondary" style="background: var(--bg-card);">
                    <i class="fas fa-tags fa-3x mb-3" style="color: var(--accent-color);"></i>
                    <h4 class="text-white">Best Price Guarantee</h4>
                    <p class="text-muted">We offer the most competitive prices in the market. Found a better deal? We'll match it.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 rounded border border-secondary" style="background: var(--bg-card);">
                    <i class="fas fa-shield-alt fa-3x mb-3" style="color: var(--accent-color);"></i>
                    <h4 class="text-white">Trusted & Verified</h4>
                    <p class="text-muted">Every vehicle undergoes a 200-point quality check. 100% certified and accident-free.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 rounded border border-secondary" style="background: var(--bg-card);">
                    <i class="fas fa-headset fa-3x mb-3" style="color: var(--accent-color);"></i>
                    <h4 class="text-white">24/7 Support</h4>
                    <p class="text-muted">Our expert team is here to assist you anytime. From test drives to financing, we help.</p>
                </div>
            </div>
        </div>
    </div>

    <div id="booking" class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="booking-box">
                        <h2 class="text-center section-title mb-4" style="margin-bottom:20px;">REQUEST A QUOTE</h2>
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold text-light">Name</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="col--6 mb-3">
                                    <label class="fw-bold text-light">Phone</label>
                                    <input type="number" name="phone" class="form-control" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold text-light">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-4">
                                <label class="fw-bold text-light">Vehicle of Interest</label>
                                <input type="text" name="other_car" class="form-control" placeholder="e.g. Fortuner, Swift..." required>
                            </div>
                            <button type="submit" name="book_general" class="btn btn-dealership w-100" style="background: var(--accent-color); color: black;">SUBMIT REQUEST</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5 style="color: var(--accent-color);">CarInfoSys</h5>
                    <p>The premium destination for luxury and performance vehicles. Experience the difference of quality service.</p>
                </div>
                <div class="col-md-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">New Arrivals</a></li>
                        <li><a href="#">Pre-Owned</a></li>
                        <li><a href="#">Financing Options</a></li>
                        <li><a href="#">Book Service</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Connect With Us</h5>
                    <p><i class="fas fa-map-marker-alt"></i> 123 Car Street, Mumbai<br>
                    <i class="fas fa-phone"></i> +91 98765 43210<br>
                    <i class="fas fa-envelope"></i> sales@carinfosys.com</p>
                </div>
            </div>
            <hr class="mt-4 border-secondary">
            <p class="text-center mb-0 text-muted">&copy; 2025 Car Information System. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>