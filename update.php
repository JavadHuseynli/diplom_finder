<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set session save path to project directory
$session_path = __DIR__ . '/sessions';
if (!file_exists($session_path)) {
    mkdir($session_path, 0777, true);
}
session_save_path($session_path);
session_start();

// Check if user is logged in
if (!isset($_SESSION['istifadeci'])) {
    header("Location: sing-in.html");
    exit();
}

$servername = "172.18.250.21:3306";
$username_db = "admins";
$password_db = "23234455";
$dbname = "bbu_diplom_ish";

// Create connection
$conn = new mysqli($servername, $username_db, $password_db, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Your database connection code here

// Check if an ID is provided via GET parameter
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch data for the specified ID from the database
    $sql = "SELECT * FROM diplom WHERE d_id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Pre-fill the input fields with the fetched data
        $d_is_ad = $row["d_is_ad"];
        $d_tarix = $row["d_tarix"];
        $d_muellif = $row["d_mullif"];
        $d_ish_nov = $row["d_ish_nov"];
        $d_kafedra = $row["d_kafedra"];
        $d_fayl = $row["d_fayl"]; // Current file name
    } else {
        echo "No record found with the provided ID.";
        exit;
    }
} else {
    echo "No ID provided.";
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disertasiya Məlumatlarını Dəyişdir - DIAS</title>
    <link rel="shortcut icon" href="images/bbu.ico" />
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Typography CSS -->
    <link rel="stylesheet" href="css/typography.css">
    <!-- Style CSS -->
    <link rel="stylesheet" href="css/style.css">
    <!-- Responsive CSS -->
    <link rel="stylesheet" href="css/responsive.css">
    <!-- Dark Mode CSS -->
    <link rel="stylesheet" href="css/dark-mode.css">
</head>
<body class="sidebar-main-active right-column-fixed">
    <div class="wrapper">
        <div class="container-fluid" style="padding-top: 50px;">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="iq-card">
                        <div class="iq-card-header d-flex justify-content-between">
                            <div class="iq-header-title">
                                <h4 class="card-title">Disertasiya Məlumatlarını Dəyişdir</h4>
                            </div>
                        </div>
                        <div class="iq-card-body">
                            <form method="post" action="update_process.php" enctype="multipart/form-data">
                                <input type="hidden" name="id" value="<?php echo $id; ?>">
                                <input type="hidden" name="old_file" value="<?php echo htmlspecialchars($d_fayl); ?>">

                                <div class="form-group">
                                    <label for="d_is_ad">Diplom İş Adı:</label>
                                    <textarea class="form-control" name="d_is_ad" rows="4" required><?php echo htmlspecialchars($d_is_ad); ?></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="d_tarix">Tarix:</label>
                                    <input type="date" class="form-control" name="d_tarix" value="<?php echo htmlspecialchars($d_tarix); ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="d_ish_nov">İşin Növü:</label>
                                    <input type="text" class="form-control" name="d_ish_nov" value="<?php echo htmlspecialchars($d_ish_nov); ?>" placeholder="Magistr / Bakalavr" required>
                                </div>

                                <div class="form-group">
                                    <label for="d_muellif">Müəllif:</label>
                                    <input type="text" class="form-control" name="d_muellif" value="<?php echo htmlspecialchars($d_muellif); ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="d_kafedra">Kafedra:</label>
                                    <select name="d_kafedra" class="form-control" required>
                                        <option value="">Kafedra seçin</option>
                                        <option value="Mühasibat uçotu və audit" <?php if($d_kafedra == "Mühasibat uçotu və audit") echo "selected"; ?>>Mühasibat uçotu və audit kafedrası</option>
                                        <option value="Menecment və marketinq" <?php if($d_kafedra == "Menecment və marketinq") echo "selected"; ?>>Menecment və marketinq kafedrası</option>
                                        <option value="Maliyyə" <?php if($d_kafedra == "Maliyyə") echo "selected"; ?>>Maliyyə kafedrası</option>
                                        <option value="İqtisadi nəzəriyyə" <?php if($d_kafedra == "İqtisadi nəzəriyyə") echo "selected"; ?>>İqtisadi nəzəriyyə kafedrası</option>
                                        <option value="Biznesin təşkili və bələdiyyə idarəetməsi" <?php if($d_kafedra == "Biznesin təşkili və bələdiyyə idarəetməsi") echo "selected"; ?>>Biznesin təşkili və bələdiyyə idarəetməsi kafedrası</option>
                                        <option value="Humanitar elmlər" <?php if($d_kafedra == "Humanitar elmlər") echo "selected"; ?>>Humanitar elmlər kafedrası</option>
                                        <option value="Ali riyaziyyat" <?php if($d_kafedra == "Ali riyaziyyat") echo "selected"; ?>>Ali riyaziyyat kafedrası</option>
                                        <option value="İnformasiya texnologiyaları" <?php if($d_kafedra == "İnformasiya texnologiyaları") echo "selected"; ?>>İnformasiya texnologiyaları kafedrası</option>
                                        <option value="Dillər" <?php if($d_kafedra == "Dillər") echo "selected"; ?>>Dillər kafedrası</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="d_file">Hazırki Fayl:</label>
                                    <div class="alert alert-info">
                                        <i class="ri-file-text-line"></i> <?php echo htmlspecialchars($d_fayl); ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="d_file">Yeni Fayl Yüklə (İstəyə bağlı):</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" name="d_file" id="d_file" accept=".doc,.docx,.pdf">
                                        <label class="custom-file-label" for="d_file">Fayl seçin...</label>
                                    </div>
                                    <small class="form-text text-muted">
                                        Qeyd: Yeni fayl yükləmək istəməsəniz, boş saxlayın. Dəstəklənən formatlar: DOC, DOCX, PDF
                                    </small>
                                </div>

                                <div class="form-group">
                                    <button type="submit" name="update" class="btn btn-primary">
                                        <i class="ri-save-line"></i> Yadda saxla
                                    </button>
                                    <a href="tables-basic.php" class="btn btn-secondary ml-2">
                                        <i class="ri-close-line"></i> Ləğv et
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Theme Toggle Button -->
    <button class="theme-toggle" id="themeToggle" onclick="toggleTheme()">
        <i class="ri-moon-line" id="themeIcon"></i>
    </button>

    <!-- Optional JavaScript -->
    <script src="js/jquery.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>

    <!-- Theme Toggle Script -->
    <script src="js/theme-toggle.js"></script>

    <!-- File input label update -->
    <script>
        document.querySelector('.custom-file-input').addEventListener('change', function(e) {
            var fileName = e.target.files[0] ? e.target.files[0].name : 'Fayl seçin...';
            var nextSibling = e.target.nextElementSibling;
            nextSibling.innerText = fileName;
        });
    </script>
</body>
</html>

<?php 
$conn->close(); ?>
