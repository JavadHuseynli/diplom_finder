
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

// Database connection parameters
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
// Close connection

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">

    <title>Document</title>
</head>
<body>
    <div class="main-content-container container-fluid px-4">
        <div class="page-header row no-gutters py-4">
            <div class="col-12 col-sm-4 text-center text-sm-left mb-0">
              <span class="text-uppercase page-subtitle"></span>
              <h3 class="page-title">DIplom ishleri</h3>
           
            </div>
          </div>
          <div class="row">
            <div class="col">
              <div  style=" max-height: 600px; overflow-y: auto;" class="card card-small mb-4 ">
                <div class="card-header border-bottom">
                  <h6 class="m-0">Active Users</h6>
                </div>
                <div class="card-body p-0 pb-3 text-center">
                  <form class="form-inline mb-4" action="upload.php" method="post" enctype="multipart/form-data">

                    <div style="padding : 10px;" class="input-group">
                     
                      <input type="text" class="form-control" name="d_is" placeholder="Diplom işin adı">
                      
                      <div class="input-group-append ml-3">
                        <input type="date" class="form-control" name="d_tarix" placeholder="Tarix">
                    </div>
      
                      <div  class="input-group-append   ml-3">
                        <input type="text" class="form-control" name="d_muellif" placeholder="Muellif adi">
                    </div>
                  </div>
                  <div style="padding : 10px;" class="input-group">
                
                      <input type="text" class="form-control" name="d_is_nov" placeholder="Magistr / Bakalavr">
                        
                  </div>
                  <div class="form-group col-md-5" style="margin-top: 0.45% ;;">
                                  <select name="d_kafedra"  id="inputState"  class="form-control">
                                    <option selected>Kafedra seçin</option>
                                    <option value="Mühasibat uçotu və audit">  Mühasibat uçotu və audit   kafedrası</option>
                                    <option value="Menecment və marketinq">  Menecment və marketinq   kafedrası</option>
                                    <option value="Maliyyə">  Maliyyə   kafedrası</option>
                                    <option value="İqtisadi nəzəriyyə">  İqtisadi nəzəriyyə   kafedrası</option>
                                    <option value="Biznesin təşkili və bələdiyyə idarəetməsi">  Biznesin təşkili və bələdiyyə idarəetməsi   kafedrası</option>
                                    <option value="Humanitar elmlər">  Humanitar elmlər   kafedrası</option>
                                    <option value="Ali riyaziyyat">  Ali riyaziyyat   kafedrası</option>
                                    <option value="İnformasiya texnologiyaları">  İnformasiya texnologiyaları   kafedrası</option>
                                    <option value="  Dillər  ">  Dillər   kafedrası</option>
                                    
                                  </select>
                                </div>

                  <div class="input-group-append   ml-3">
                
                    <input type="file" class="btn " name="d_file" accept=".doc, .docx" >
                      
                </div>
                  <div class="col">
                    <div  class="input-group-append   ml-3">
                      <button class="btn btn-outline-success" name="submit"  type="submit"><i class="fas fa-file-excel"></i> insert file</button>
                  </div>
                 </div>
                 </form>
                 
                  <table class="table mb-0 ">
                    <thead class="bg-light">
                      <tr>
                        <th scope="col" class="border-0">id</th>
                        <th scope="col" class="border-0">Diplom  iş adı</th>
                        <th scope="col" class="border-0">Tarix</th>
                        <th scope="col" class="border-0">Disertasiya iş</th>
                        <th scope="col" class="border-0">Müəllif</th>
                        <th scope="col" class="border-0">Magistr / Bakalavr</th>
                       
                    
                      </tr>
                    </thead>
                    <tbody>
                    <?php
        // Your database connection code here

        // Fetch data from database
        $sql = "SELECT * FROM diplom";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {

                echo "<tr>";
                echo "<td>" . $row["d_id"] . "</td>";
                echo "<td>" . $row["d_is_ad"] . "</td>";
                echo "<td>" . $row["d_tarix"] . "</td>";
                echo "<td>" . $row["d_fayl"] . "</td>";
                echo "<td>" . $row["d_mullif"] . "</td>";
                echo "<td>" . $row["d_ish_nov"] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No data found</td></tr>";
        }

        // Close your database connection here
        ?>
                        
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
    </div>
</body>

</html>
<?php $conn->close();?>