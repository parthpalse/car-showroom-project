<?php 
include 'db.php'; 

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM cars WHERE id=$id";
    
    // Faculty Style Query
    $result = mysqli_query($con, $sql);
    $car = mysqli_fetch_assoc($result);

    // --- SMART IMAGE FINDER ---
    $base_name = "car"; 
    if(stripos($car['car_name'], 'Swift') !== false) { $base_name = "swift"; } 
    elseif(stripos($car['car_name'], 'City') !== false) { $base_name = "city"; }
    elseif(stripos($car['car_name'], 'Thar') !== false) { $base_name = "thar"; }
    elseif(stripos($car['car_name'], 'Nexon') !== false) { $base_name = "nexon"; }
    elseif(stripos($car['car_name'], 'Fortuner') !== false) { $base_name = "fortuner"; }

    if(file_exists($base_name . ".jpg")) { $car_image = $base_name . ".jpg"; }
    elseif(file_exists($base_name . ".jfif")) { $car_image = $base_name . ".jfif"; }
    elseif(file_exists($base_name . ".jpg.jfif")) { $car_image = $base_name . ".jpg.jfif"; } 
    elseif(file_exists($base_name . ".png")) { $car_image = $base_name . ".png"; }
    else { $car_image = "https://via.placeholder.com/600x400?text=Image+Missing"; }
    // --------------------------

} else {
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $car['car_name']; ?> - Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .zoom-container { overflow: hidden; border-radius: 10px; }
        .zoom-img { transition: transform 0.8s ease; width: 100%; }
        .zoom-container:hover .zoom-img { transform: scale(1.1); }
    </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php"><span style="color:#ffc107;">🚗</span> CarInfoSys</a>
            <a href="index.php" class="btn btn-outline-light btn-sm">Back</a>
        </div>
    </nav>

    <div class="container mt-5 mb-5">
        <div class="card shadow-lg border-0 overflow-hidden">
            <div class="row g-0">
                <div class="col-md-6 bg-white p-4 d-flex align-items-center justify-content-center">
                    <div class="zoom-container">
                        <img src="<?php echo $car_image; ?>" class="img-fluid zoom-img" alt="Car Image">
                    </div>
                </div>
                
                <div class="col-md-6 bg-white">
                    <div class="card-body p-5">
                        <span class="badge bg-warning text-dark mb-2"><?php echo $car['brand']; ?></span>
                        <h1 class="fw-bold mb-2"><?php echo $car['car_name']; ?></h1>
                        <h2 class="text-primary fw-bold mb-4">₹<?php echo number_format($car['price']); ?></h2>
                        
                        <table class="table table-borderless table-striped">
                            <tbody>
                                <tr><th>Engine</th><td><?php echo $car['engine']; ?></td></tr>
                                <tr><th>Fuel Type</th><td><?php echo $car['fuel_type']; ?></td></tr>
                                <tr><th>Transmission</th><td><?php echo $car['transmission']; ?></td></tr>
                                <tr><th>Mileage</th><td><?php echo $car['mileage']; ?></td></tr>
                            </tbody>
                        </table>
                        <button class="btn btn-success btn-lg w-100 mt-3" onclick="alert('Dealer Contacted!')">📞 Contact Dealer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>