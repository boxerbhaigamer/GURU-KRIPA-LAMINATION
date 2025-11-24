<?php
require_once __DIR__ . '/config/config.php';

// Function to generate slug from model name
function generateModelSlug($brand, $modelName) {
    $text = strtolower($modelName);
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

// Parse the phone models data
$rawData = "Apple|iPhone
Apple|iPhone 3G
Apple|iPhone 3GS
Apple|iPhone 4
Apple|iPhone 4s
Apple|iPhone 5
Apple|iPhone 5s
Apple|iPhone 5c
Apple|iPhone 6
Apple|iPhone 6 Plus
Apple|iPhone 6s
Apple|iPhone 6s Plus
Apple|iPhone SE (1st generation)
Apple|iPhone 7
Apple|iPhone 7 Plus
Apple|iPhone 8
Apple|iPhone 8 Plus
Apple|iPhone X
Apple|iPhone XR
Apple|iPhone XS
Apple|iPhone XS Max
Apple|iPhone 11
Apple|iPhone 11 Pro
Apple|iPhone 11 Pro Max
Apple|iPhone SE (2nd generation)
Apple|iPhone 12 mini
Apple|iPhone 12
Apple|iPhone 12 Pro
Apple|iPhone 12 Pro Max
Apple|iPhone 13 mini
Apple|iPhone 13
Apple|iPhone 13 Pro
Apple|iPhone 13 Pro Max
Apple|iPhone SE (3rd generation)
Apple|iPhone 14
Apple|iPhone 14 Plus
Apple|iPhone 14 Pro
Apple|iPhone 14 Pro Max
Apple|iPhone 15
Apple|iPhone 15 Plus
Apple|iPhone 15 Pro
Apple|iPhone 15 Pro Max
Apple|iPhone 16
Apple|iPhone 16 Plus
Apple|iPhone 16 Pro
Apple|iPhone 16 Pro Max
Apple|iPhone 16e
Apple|iPhone 17
Apple|iPhone 17 Air
Apple|iPhone 17 Pro
Apple|iPhone 17 Pro Max
Samsung|Galaxy S
Samsung|Galaxy S II
Samsung|Galaxy S III
Samsung|Galaxy S4
Samsung|Galaxy S5
Samsung|Galaxy S6
Samsung|Galaxy S6 Edge
Samsung|Galaxy S6 Edge+
Samsung|Galaxy S7
Samsung|Galaxy S7 Edge
Samsung|Galaxy S8
Samsung|Galaxy S8+
Samsung|Galaxy S9
Samsung|Galaxy S9+
Samsung|Galaxy S10e
Samsung|Galaxy S10
Samsung|Galaxy S10+
Samsung|Galaxy S10 5G
Samsung|Galaxy S10 Lite
Samsung|Galaxy S20
Samsung|Galaxy S20+
Samsung|Galaxy S20 Ultra
Samsung|Galaxy S20 FE
Samsung|Galaxy S21
Samsung|Galaxy S21+
Samsung|Galaxy S21 Ultra
Samsung|Galaxy S21 FE
Samsung|Galaxy S22
Samsung|Galaxy S22+
Samsung|Galaxy S22 Ultra
Samsung|Galaxy S21 FE (2022)
Samsung|Galaxy S23
Samsung|Galaxy S23+
Samsung|Galaxy S23 Ultra
Samsung|Galaxy S23 FE
Samsung|Galaxy S24
Samsung|Galaxy S24+
Samsung|Galaxy S24 Ultra
Samsung|Galaxy S24 FE
Samsung|Galaxy S25
Samsung|Galaxy S25+
Samsung|Galaxy S25 Ultra
Samsung|Galaxy S25 FE
Samsung|Galaxy S25 Edge
Samsung|Galaxy Fold
Samsung|Galaxy Z Flip
Samsung|Galaxy Z Fold2
Samsung|Galaxy Z Fold3
Samsung|Galaxy Z Flip3
Samsung|Galaxy Z Fold4
Samsung|Galaxy Z Flip4
Samsung|Galaxy Z Fold5
Samsung|Galaxy Z Flip5
Samsung|Galaxy Z Fold6
Samsung|Galaxy Z Flip6
Samsung|Galaxy Z Fold7
Samsung|Galaxy Z Flip7
Samsung|Galaxy Z Flip7 FE
Samsung|Galaxy Alpha
Samsung|Galaxy A3 (2015)
Samsung|A5 (2015)
Samsung|A7 (2015)
Samsung|A8 (2015)
Samsung|Galaxy A3 (2016)
Samsung|A5 (2016)
Samsung|A7 (2016)
Samsung|A9 (2016)
Samsung|Galaxy A3 (2017)
Samsung|A5 (2017)
Samsung|A7 (2017)
Samsung|Galaxy A6
Samsung|A6+
Samsung|A7 (2018)
Samsung|A8 (2018)
Samsung|A8+
Samsung|A9 (2018)
Samsung|Galaxy A10
Samsung|A20
Samsung|A30
Samsung|A40
Samsung|A50
Samsung|A60
Samsung|A70
Samsung|A80
Samsung|A90 5G
Samsung|Galaxy A01
Samsung|A11
Samsung|A21
Samsung|A31
Samsung|A41
Samsung|A51
Samsung|A71
Samsung|Galaxy A02
Samsung|A12
Samsung|A22
Samsung|A32
Samsung|A42 5G
Samsung|A52
Samsung|A72
Samsung|Galaxy A03
Samsung|A13
Samsung|A23
Samsung|A33 5G
Samsung|A53 5G
Samsung|A73 5G
Samsung|Galaxy A04
Samsung|A14
Samsung|A24
Samsung|A34 5G
Samsung|A54 5G
Samsung|Galaxy A05
Samsung|A15
Samsung|A25 5G
Samsung|A35 5G
Samsung|A55 5G
Samsung|Galaxy A06
Samsung|A16
Samsung|A26 5G
Samsung|A36 5G
Samsung|A56 5G
Samsung|Galaxy A17
Samsung|A17 4G
Samsung|Galaxy Note
Samsung|Galaxy Note II
Samsung|Galaxy Note 3
Samsung|Galaxy Note 4
Samsung|Galaxy Note Edge
Samsung|Galaxy Note 5
Samsung|Galaxy Note 7
Samsung|Galaxy Note 8
Samsung|Galaxy Note 9
Samsung|Galaxy Note 10
Samsung|Galaxy Note 10+
Samsung|Galaxy Note 20
Samsung|Galaxy Note 20 Ultra
Samsung|Galaxy M10
Samsung|M20
Samsung|M30
Samsung|M40
Samsung|Galaxy M11
Samsung|M21
Samsung|M31
Samsung|M51
Samsung|Galaxy M12
Samsung|M22
Samsung|M32
Samsung|M42 5G
Samsung|M52 5G
Samsung|M62
Samsung|Galaxy M13
Samsung|M23
Samsung|M33
Samsung|M53
Samsung|Galaxy M04
Samsung|M14
Samsung|M34
Samsung|M54
Samsung|Galaxy M05
Samsung|M15
Samsung|M35
Samsung|M55
Samsung|Galaxy M06
Samsung|M16
Samsung|M36
Samsung|M56
Samsung|Galaxy M07
Samsung|M17
Samsung|Galaxy F41
Samsung|Galaxy F02s
Samsung|F12
Samsung|F22
Samsung|F42 5G
Samsung|F52 5G
Samsung|F62
Samsung|Galaxy F13
Samsung|F23
Samsung|Galaxy F04
Samsung|F14
Samsung|F34
Samsung|F54
Samsung|Galaxy F05
Samsung|F15
Samsung|F55
Samsung|Galaxy F06 5G
Samsung|F16
Samsung|F36
Samsung|F56
Samsung|Galaxy F07
Samsung|F17
Google|Pixel
Google|Pixel XL
Google|Pixel 2
Google|Pixel 2 XL
Google|Pixel 3
Google|Pixel 3 XL
Google|Pixel 3a
Google|Pixel 3a XL
Google|Pixel 4
Google|Pixel 4 XL
Google|Pixel 4a
Google|Pixel 4a (5G)
Google|Pixel 5
Google|Pixel 5a
Google|Pixel 6
Google|Pixel 6 Pro
Google|Pixel 6a
Google|Pixel 7
Google|Pixel 7 Pro
Google|Pixel 7a
Google|Pixel Fold
Google|Pixel 8
Google|Pixel 8 Pro
Google|Pixel 8a
Google|Pixel 9
Google|Pixel 9 Pro
Google|Pixel 9 Pro XL
Google|Pixel 9 Pro Fold
Google|Pixel 9a
Google|Pixel 10
Google|Pixel 10 Pro
Google|Pixel 10 Pro XL
Google|Pixel 10 Pro Fold
Xiaomi|Mi 1
Xiaomi|Mi 2
Xiaomi|Mi 3
Xiaomi|Mi 4
Xiaomi|Mi 4c
Xiaomi|Mi Note
Xiaomi|Mi Note Pro
Xiaomi|Mi 5
Xiaomi|Mi 5s
Xiaomi|Mi 5s Plus
Xiaomi|Mi Mix
Xiaomi|Mi 6
Xiaomi|Mi Mix 2
Xiaomi|Mi Note 3
Xiaomi|Mi Mix 2S
Xiaomi|Mi 8
Xiaomi|Mi 8 SE
Xiaomi|Mi 8 Pro
Xiaomi|Mi Mix 3
Xiaomi|Mi 9
Xiaomi|Mi 9 SE
Xiaomi|Mi 9T
Xiaomi|Mi 9T Pro
Xiaomi|Mi Note 10
Xiaomi|Mi Note 10 Pro
Xiaomi|Mi 10
Xiaomi|Mi 10 Pro
Xiaomi|Mi 10 Lite 5G
Xiaomi|Mi 10T
Xiaomi|Mi 10T Pro
Xiaomi|Mi 10 Ultra
Xiaomi|Mi 11
Xiaomi|Mi 11 Ultra
Xiaomi|Mi 11 Lite
Xiaomi|11T
Xiaomi|11T Pro
Xiaomi|Mix 4
Xiaomi|12
Xiaomi|12 Pro
Xiaomi|12X
Xiaomi|12S
Xiaomi|12S Pro
Xiaomi|12S Ultra
Xiaomi|12T
Xiaomi|12T Pro
Xiaomi|Mix Fold 2
Xiaomi|13
Xiaomi|13 Pro
Xiaomi|13 Lite
Xiaomi|13 Ultra
Xiaomi|13T
Xiaomi|13T Pro
Xiaomi|Mix Fold 3
Xiaomi|14
Xiaomi|14 Pro
Xiaomi|14 Ultra
Xiaomi|14 Civi
Xiaomi|Mix Flip
Xiaomi|14T
Xiaomi|14T Pro
Xiaomi|15
Xiaomi|15 Pro
Xiaomi|15 Ultra
Xiaomi|15S Pro
Xiaomi|15T
Xiaomi|15T Pro
Xiaomi|Mix Flip 2
Xiaomi|17
Xiaomi|17 Pro
Xiaomi|17 Pro Max
Xiaomi|Redmi 1
Xiaomi|Redmi 1S
Xiaomi|Redmi Note
Xiaomi|Redmi 2
Xiaomi|Redmi Note 2
Xiaomi|Redmi Note 3
Xiaomi|Redmi 3
Xiaomi|Redmi 3s
Xiaomi|Redmi 4
Xiaomi|Redmi Pro
Xiaomi|Redmi Note 4
Xiaomi|Redmi 4A
Xiaomi|Redmi 4X
Xiaomi|Redmi 5A
Xiaomi|Redmi 5
Xiaomi|Redmi Note 5A
Xiaomi|Redmi Y1
Xiaomi|Redmi 5 Plus
Xiaomi|Redmi Note 5
Xiaomi|Redmi 6
Xiaomi|Redmi 6A
Xiaomi|Redmi 6 Pro
Xiaomi|Redmi Note 6 Pro
Xiaomi|Redmi Go
Xiaomi|Redmi 7
Xiaomi|Redmi 7A
Xiaomi|Redmi Y3
Xiaomi|Redmi K20
Xiaomi|Redmi Note 7
Xiaomi|Redmi Note 7S
Xiaomi|Redmi Note 7 Pro
Xiaomi|Redmi 8
Xiaomi|Redmi 8A
Xiaomi|Redmi Note 8
Xiaomi|Redmi Note 8 Pro
Xiaomi|Redmi 8A Dual
Xiaomi|Redmi 9
Xiaomi|Redmi 9A
Xiaomi|Redmi 9C
Xiaomi|Redmi 9 Prime
Xiaomi|Redmi K30
Xiaomi|Redmi Note 9
Xiaomi|Redmi Note 9S
Xiaomi|Redmi Note 9 Pro
Xiaomi|Redmi Note 9 Pro Max
Xiaomi|Redmi 9T
Xiaomi|Redmi 9 Power
Xiaomi|Redmi K40
Xiaomi|Redmi Note 10
Xiaomi|Redmi Note 10S
Xiaomi|Redmi Note 10 Pro
Xiaomi|Redmi 10
Xiaomi|Redmi 10A
Xiaomi|Redmi 10C
Xiaomi|Redmi A1
Xiaomi|Redmi K50
Xiaomi|Redmi Note 11
Xiaomi|Redmi Note 11S
Xiaomi|Redmi Note 11 Pro
Xiaomi|Redmi 12
Xiaomi|Redmi 12C
Xiaomi|Redmi A2
Xiaomi|Redmi K60
Xiaomi|Redmi Note 12
Xiaomi|Redmi Note 12 Pro
Xiaomi|Redmi Note 12 Pro+
Xiaomi|Redmi 13C
Xiaomi|Redmi A3
Xiaomi|Redmi K70
Xiaomi|Redmi Note 13
Xiaomi|Redmi Note 13 Pro
Xiaomi|Redmi Note 13 Pro+
Xiaomi|Redmi 14C 5G
Xiaomi|Redmi 15
Xiaomi|Redmi 15C
Xiaomi|Redmi A5 4G
Xiaomi|Redmi K80 Ultra
Xiaomi|Redmi K90 Pro Max
Xiaomi|Redmi Note 14 Series
Xiaomi|Redmi Note 15 Series
Xiaomi|Pocophone F1
Xiaomi|Poco F2 Pro
Xiaomi|Poco X2
Xiaomi|Poco M2
Xiaomi|Poco M2 Pro
Xiaomi|Poco X3
Xiaomi|Poco X3 NFC
Xiaomi|Poco M3
Xiaomi|Poco F3
Xiaomi|Poco X3 Pro
Xiaomi|Poco M3 Pro 5G
Xiaomi|Poco M4 Pro
Xiaomi|Poco F4
Xiaomi|Poco F4 GT
Xiaomi|Poco X4 Pro 5G
Xiaomi|Poco M4 5G
Xiaomi|Poco M5
Xiaomi|Poco M5s
Xiaomi|Poco F5
Xiaomi|Poco F5 Pro
Xiaomi|Poco X5
Xiaomi|Poco X5 Pro
Xiaomi|Poco M6 Pro
Xiaomi|Poco F6
Xiaomi|Poco F6 Pro
Xiaomi|Poco X6
Xiaomi|Poco X6 Pro
Xiaomi|Poco F7
Xiaomi|Poco F7 Pro
Xiaomi|Poco F7 Ultra
Xiaomi|Poco X7
Xiaomi|Poco X7 Pro
Xiaomi|Poco M7
Xiaomi|Poco M7 Plus
Xiaomi|Poco C71
Xiaomi|Poco C85 4G
OnePlus|OnePlus One
OnePlus|OnePlus 2
OnePlus|OnePlus X
OnePlus|OnePlus 3
OnePlus|OnePlus 3T
OnePlus|OnePlus 5
OnePlus|OnePlus 5T
OnePlus|OnePlus 6
OnePlus|OnePlus 6T
OnePlus|OnePlus 7
OnePlus|OnePlus 7 Pro
OnePlus|OnePlus 7T
OnePlus|OnePlus 7T Pro
OnePlus|OnePlus 8
OnePlus|OnePlus 8 Pro
OnePlus|OnePlus 8T
OnePlus|OnePlus 9
OnePlus|OnePlus 9 Pro
OnePlus|OnePlus 9R
OnePlus|OnePlus 9RT
OnePlus|OnePlus 10 Pro
OnePlus|OnePlus 10R
OnePlus|OnePlus 10T
OnePlus|OnePlus Ace
OnePlus|OnePlus 11
OnePlus|OnePlus 11R
OnePlus|OnePlus Ace 2
OnePlus|OnePlus 12
OnePlus|OnePlus 12R
OnePlus|OnePlus Ace 3
OnePlus|OnePlus Open
OnePlus|OnePlus 13
OnePlus|OnePlus 13R
OnePlus|OnePlus Ace 5
OnePlus|Nord
OnePlus|Nord N10 5G
OnePlus|Nord N100
OnePlus|Nord CE 5G
OnePlus|Nord N200 5G
OnePlus|Nord 2 5G
OnePlus|Nord CE 2 5G
OnePlus|Nord CE 2 Lite 5G
OnePlus|Nord N20 5G
OnePlus|Nord N300 5G
OnePlus|Nord CE 3 Lite 5G
OnePlus|Nord 3
OnePlus|Nord CE 3
OnePlus|Nord N30 5G
OnePlus|Nord CE4
OnePlus|Nord CE4 Lite
OnePlus|Nord 4
OnePlus|Nord 5
OnePlus|Nord CE5
Motorola|Edge (2020)
Motorola|Edge+
Motorola|Edge (2021)
Motorola|Edge 20
Motorola|Edge 20 Pro
Motorola|Edge (2022)
Motorola|Edge 30
Motorola|Edge 30 Pro
Motorola|Edge 30 Fusion
Motorola|Edge 30 Neo
Motorola|Edge 30 Ultra
Motorola|Edge (2023)
Motorola|Edge+ (2023)
Motorola|Edge 40
Motorola|Edge 40 Pro
Motorola|Edge 50
Motorola|Edge 50 Pro
Motorola|Edge 50 Ultra
Motorola|Edge 50 Fusion
Motorola|Edge (2024)
Motorola|Edge 60
Motorola|Edge 60 Pro
Motorola|Edge 60 Fusion
Motorola|Edge 60 Stylus
Motorola|Razr (2019)
Motorola|Razr 5G (2020)
Motorola|Razr (2022)
Motorola|Razr+ (2023)
Motorola|Razr (2023)
Motorola|Razr 50
Motorola|Razr 50 Ultra
Motorola|Razr 60
Motorola|Razr 60 Ultra
Motorola|G Stylus
Motorola|G Power
Motorola|G Play
Motorola|G10
Motorola|G20
Motorola|G30
Motorola|G50
Motorola|G60
Motorola|G100
Motorola|G22
Motorola|G32
Motorola|G42
Motorola|G52
Motorola|G62
Motorola|G72
Motorola|G82
Motorola|G13
Motorola|G23
Motorola|G53
Motorola|G73
Motorola|G14
Motorola|G54
Motorola|G84
Motorola|G04
Motorola|G24
Motorola|G34
Motorola|G35
Motorola|G45
Motorola|G55
Motorola|G64
Motorola|G85
Motorola|G86
Motorola|G96
Nokia|C1
Nokia|C2
Nokia|C3
Nokia|C01 Plus
Nokia|C10
Nokia|C20
Nokia|C30
Nokia|C12
Nokia|C22
Nokia|C32
Nokia|C110
Nokia|C210
Nokia|C300
Nokia|G10
Nokia|G20
Nokia|G50
Nokia|G11
Nokia|G21
Nokia|G60
Nokia|G22
Nokia|G42
Nokia|G310
Nokia|X10
Nokia|X20
Nokia|X100
Nokia|X30
Nokia|XR20
Nokia|XR21
Nokia|Nokia 1
Nokia|2
Nokia|3
Nokia|4
Nokia|5
Nokia|6
Nokia|7
Nokia|8
Nokia|9 PureView
Nokia|3.1
Nokia|5.4
Nokia|8.1
Sony|Xperia XZ3 (2018)
Sony|Xperia 1 (2019)
Sony|Xperia 5 (2019)
Sony|Xperia 10 (2019)
Sony|Xperia 1 II (2020)
Sony|Xperia 5 II (2020)
Sony|Xperia 10 II (2020)
Sony|Xperia PRO (2021)
Sony|Xperia 1 III (2021)
Sony|Xperia 5 III (2021)
Sony|Xperia 10 III (2021)
Sony|Xperia PRO-I (2021)
Sony|Xperia 1 IV (2022)
Sony|Xperia 5 IV (2022)
Sony|Xperia 10 IV (2022)
Sony|Xperia 1 V (2023)
Sony|Xperia 5 V (2023)
Sony|Xperia 10 V (2023)
Sony|Xperia 1 VI (2024)
Sony|Xperia 10 VI (2024)
LG|G5
LG|G6
LG|G7 ThinQ
LG|G8 ThinQ
LG|G8X ThinQ
LG|V10
LG|V20
LG|V30
LG|V40 ThinQ
LG|V50 ThinQ
LG|V60 ThinQ
LG|LG Velvet
LG|LG Wing 5G
LG|Stylo 5
LG|Stylo 6";

$lines = explode("\n", trim($rawData));
$inserted = 0;
$errors = [];

echo "<!DOCTYPE html><html><head><title>Phone Models Import</title><style>
body{font-family:Arial,sans-serif;padding:20px;background:#f5f5f5}
.container{max-width:800px;margin:0 auto;background:white;padding:30px;border-radius:8px;box-shadow:0 2px 4px rgba(0,0,0,0.1)}
h1{color:#333;border-bottom:3px solid #1266f1;padding-bottom:10px}
.success{color:#28a745;font-weight:bold;font-size:24px;margin:20px 0}
.error{color:#dc3545;padding:10px;background:#ffe6e6;border-radius:4px;margin:10px 0}
.info{color:#666;margin:10px 0}
.btn{display:inline-block;padding:10px 20px;background:#1266f1;color:white;text-decoration:none;border-radius:4px;margin-top:20px}
.btn:hover{background:#0d52c4}
</style></head><body><div class='container'>";

echo "<h1>📱 Phone Models Import</h1>";
echo "<p class='info'>Starting import of " . count($lines) . " phone models...</p>";

foreach ($lines as $line) {
    $parts = explode('|', trim($line));
    if (count($parts) == 2) {
        $brand = trim($parts[0]);
        $modelName = trim($parts[1]);
        $slug = generateModelSlug($brand, $modelName);
        
        try {
            executeQuery(
                "INSERT INTO phone_models (brand, model_name, slug) VALUES (?, ?, ?)",
                [$brand, $modelName, $slug]
            );
            $inserted++;
        } catch (Exception $e) {
            $errors[] = "Error inserting $brand $modelName: " . $e->getMessage();
        }
    }
}

echo "<div class='success'>✓ Successfully inserted $inserted phone models!</div>";

if (!empty($errors)) {
    echo "<h3>Errors (" . count($errors) . "):</h3>";
    foreach ($errors as $error) {
        echo "<div class='error'>$error</div>";
    }
}

echo "<p class='info'>Import completed!</p>";
echo "<a href='products.php' class='btn'>View Products Page</a>";
echo "<a href='admin/products.php' class='btn'>Go to Admin</a>";
echo "</div></body></html>";
?>
