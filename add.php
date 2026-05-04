<?php
include 'connect-database.php';
date_default_timezone_set("Asia/Phnom_Penh");

$name = ""; 
$gender = "";
$email = "";
$phone = "";
$country = "";
$errorMessage = "";
$successMessage = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {

        $name = $_POST["ctr_name"] ?? "";
        $gender = $_POST["ctr_gender"] ?? "";
        $email = $_POST["ctr_email"] ?? "";
        $phone = $_POST["ctr_phone"] ?? "";
        $country = $_POST["ctr_country"] ?? "";


    $create_at = date('Y-m-d H:i:s');
    $update_at = $create_at;

    do {

        if(empty($name) || empty($gender) || empty($email) || empty($phone) || empty($country)) {
            $errorMessage = "All the fields are required";
            break;
        }

        $sql = "INSERT INTO tourists (tourist_name, gender, email, phone, 
                country, is_active, create_at, update_at)
                VALUES ('$name', '$gender', '$email', '$phone', 
                '$country',1,'$create_at', '$update_at')";

        $record = $conn->query($sql);

        if(!$record) {
            $errorMessage = "Invalid query: " . $conn->error;
            break;
        }

        $successMessage = "New Record Added Successfully";

        header("Location: index-tourists.php");
        exit;

    } while(false);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Tourist</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>

<main class="container my-5">
    <h2>Add New Tourist to Database</h2>

    <!-- Error Message -->
    <?php if(!empty($errorMessage)): ?>
        <div class="alert alert-warning alert-dismissible fade show">
            <strong><?= $errorMessage ?></strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form method="POST">

        <!-- Name -->
        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Name</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="ctr_name"
                       value="<?= htmlspecialchars($name) ?>">
            </div>
        </div>

        <!-- Gender -->
        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Gender</label>
            <div class="col-sm-6">
                <select class="form-control" name="ctr_gender">
                    <option value="">Select Gender</option>
                    <option value="Male" <?= ($gender == "Male") ? "selected" : "" ?>>Male</option>
                    <option value="Female" <?= ($gender == "Female") ? "selected" : "" ?>>Female</option>
                </select>
            </div>
        </div>

        <!-- Email -->
        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Email</label>
            <div class="col-sm-6">
                <input type="email" class="form-control" name="ctr_email"
                       value="<?= htmlspecialchars($email) ?>">
            </div>
        </div>

        <!-- Phone -->
        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Phone</label>
            <div class="col-sm-6">
                <input type="tel" class="form-control" name="ctr_phone"
                       value="<?= htmlspecialchars($phone) ?>">
            </div>
        </div>

        <!-- Country -->
        <!-- Country -->
<div class="row mb-3">
    <label class="col-sm-3 col-form-label">Country</label>
    <div class="col-sm-6 position-relative">

        <input type="text"
            class="form-control"
            name="ctr_country"
            id="countryInput"
            value="<?= htmlspecialchars($country) ?>">

        <img id="flagImage"
            style="position:absolute; right:20px; top:8px; height:25px; display:none;">
    </div>
</div>

        <!-- Buttons -->
        <div class="row mb-3">
            <div class="offset-sm-3 col-sm-3 d-grid">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
            <div class="col-sm-3 d-grid">
                <a class="btn btn-outline-primary" href="index-tourists.php">Cancel</a>
            </div>
        </div>

    </form>
</main>

<script>
    const countryInput = document.getElementById("countryInput");
    const flagImage = document.getElementById("flagImage");

    countryInput.addEventListener("input", function() {

        let country = this.value.toLowerCase().trim();

        const countryCodes = {
            // Asia
                "afghanistan": "af","usa" : "us", "armenia": "am", "azerbaijan": "az", "bahrain": "bh", "bangladesh": "bd",
                "bhutan": "bt", "brunei": "bn", "cambodia": "kh", "china": "cn", "cyprus": "cy", "east timor": "tl",
                "georgia": "ge", "india": "in", "indonesia": "id", "iran": "ir", "iraq": "iq", "israel": "il",
                "japan": "jp", "jordan": "jo", "kazakhstan": "kz", "kuwait": "kw", "kyrgyzstan": "kg", "laos": "la",
                "lebanon": "lb", "malaysia": "my", "maldives": "mv", "mongolia": "mn", "myanmar": "mm", "nepal": "np",
                "north korea": "kp", "south korea": "kr", "oman": "om", "pakistan": "pk", "palestine": "ps",
                "philippines": "ph", "qatar": "qa", "saudi arabia": "sa", "singapore": "sg", "sri lanka": "lk",
                "syria": "sy", "taiwan": "tw", "tajikistan": "tj", "thailand": "th", "turkmenistan": "tm",
                "united arab emirates": "ae", "uzbekistan": "uz", "vietnam": "vn", "yemen": "ye",

            // Africa
                "algeria": "dz", "angola": "ao", "benin": "bj", "botswana": "bw", "burkina faso": "bf", "burundi": "bi",
                "cameroon": "cm", "cape verde": "cv", "central african republic": "cf", "chad": "td", "comoros": "km",
                "democratic republic of the congo": "cd", "djibouti": "dj", "egypt": "eg", "equatorial guinea": "gq",
                "eritrea": "er", "eswatini": "sz", "ethiopia": "et", "gabon": "ga", "gambia": "gm", "ghana": "gh",
                "guinea": "gn", "guinea-bissau": "gw", "ivory coast": "ci", "kenya": "ke", "lesotho": "ls", "liberia": "lr",
                "libya": "ly", "madagascar": "mg", "malawi": "mw", "mali": "ml", "mauritania": "mr", "mauritius": "mu",
                "morocco": "ma", "mozambique": "mz", "namibia": "na", "niger": "ne", "nigeria": "ng", "republic of the congo": "cg",
                "rwanda": "rw", "sao tome and principe": "st", "senegal": "sn", "seychelles": "sc", "sierra leone": "sl",
                "somalia": "so", "south africa": "za", "south sudan": "ss", "sudan": "sd", "tanzania": "tz", "togo": "tg",
                "tunisia": "tn", "uganda": "ug", "zambia": "zm", "zimbabwe": "zw",

            // Europe
                "albania": "al", "andorra": "ad", "austria": "at", "belarus": "by", "belgium": "be", "bosnia and herzegovina": "ba",
                "bulgaria": "bg", "croatia": "hr", "czechia": "cz", "denmark": "dk", "estonia": "ee", "finland": "fi",
                "france": "fr", "germany": "de", "greece": "gr", "hungary": "hu", "iceland": "is", "ireland": "ie",
                "italy": "it", "kosovo": "xk", "latvia": "lv", "liechtenstein": "li", "lithuania": "lt", "luxembourg": "lu",
                "malta": "mt", "moldova": "md", "monaco": "mc", "montenegro": "me", "netherlands": "nl", "north macedonia": "mk",
                "norway": "no", "poland": "pl", "portugal": "pt", "romania": "ro", "russia": "ru", "san marino": "sm",
                "serbia": "rs", "slovakia": "sk", "slovenia": "si", "spain": "es", "sweden": "se", "switzerland": "ch",
                "turkey": "tr", "ukraine": "ua", "united kingdom": "gb", "vatican city": "va",

            // North America
                "antigua and barbuda": "ag", "bahamas": "bs", "barbados": "bb", "belize": "bz", "canada": "ca", "costa rica": "cr",
                "cuba": "cu", "dominica": "dm", "dominican republic": "do", "el salvador": "sv", "grenada": "gd",
                "guatemala": "gt", "haiti": "ht", "honduras": "hn", "jamaica": "jm", "mexico": "mx", "nicaragua": "ni",
                "panama": "pa", "saint kitts and nevis": "kn", "saint lucia": "lc", "saint vincent and the grenadines": "vc",
                "trinidad and tobago": "tt", "united states of america": "us",

            // South America
                "argentina": "ar", "bolivia": "bo", "brazil": "br", "chile": "cl", "colombia": "co", "ecuador": "ec",
                "guyana": "gy", "paraguay": "py", "peru": "pe", "suriname": "sr", "uruguay": "uy", "venezuela": "ve",

            // Oceania
                "australia": "au", "federated states of micronesia": "fm", "fiji": "fj", "kiribati": "ki", "marshall islands": "mh",
                "nauru": "nr", "new zealand": "nz", "palau": "pw", "papua new guinea": "pg", "samoa": "ws",
                "solomon islands": "sb", "tonga": "to", "tuvalu": "tv", "vanuatu": "vu"
};

        if(countryCodes[country]){
            flagImage.src = "https://flagcdn.com/48x36/" + countryCodes[country] + ".png";
            flagImage.style.display = "block";
        } else {
            flagImage.style.display = "none";
        }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>