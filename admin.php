<?php
require 'vendor/autoload.php';
include 'db.php';

use Aws\S3\S3Client;
use Aws\Exception\AwsException;

$message="";

$s3=new S3Client([
    'version'=>'latest',
    'region'=>'ap-south-2'
]);

if(isset($_POST['submit'])){

    $title=trim($_POST['title']);
    $genre=trim($_POST['genre']);
    $description=trim($_POST['description']);

    if(isset($_FILES['movie']) && $_FILES['movie']['error']==0){

        $tmp=$_FILES['movie']['tmp_name'];
        $name=time()."_".basename($_FILES['movie']['name']);

        try{

            $result=$s3->putObject([
                'Bucket'=>'mini-netflix-movies-12345',
                'Key'=>'movies/'.$name,
                'SourceFile'=>$tmp,
                'ContentType'=>'video/mp4'
            ]);

            $movie_url=$result['ObjectURL'];

            $stmt=$conn->prepare("INSERT INTO movies(title,genre,description,movie_url) VALUES (?,?,?,?)");
            $stmt->bind_param("ssss",$title,$genre,$description,$movie_url);

            if($stmt->execute()){
                $message="<div style='background:#198754;color:#fff;padding:12px;border-radius:6px;'>Movie uploaded successfully.</div>";
            }else{
                $message="<div style='background:#dc3545;color:#fff;padding:12px;border-radius:6px;'>".$conn->error."</div>";
            }

        }catch(AwsException $e){
            $message="<div style='background:#dc3545;color:#fff;padding:12px;border-radius:6px;'>".$e->getMessage()."</div>";
        }

    }else{
        $message="<div style='background:#dc3545;color:#fff;padding:12px;border-radius:6px;'>Please choose an MP4 file.</div>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Mini Netflix Admin</title>
<link rel="stylesheet" href="css/style.css">
<style>
body{font-family:Arial;background:#141414;color:#fff;margin:0}
header{background:#000;padding:20px 40px;display:flex;justify-content:space-between}
.logo{color:#e50914;font-size:30px;font-weight:bold}
.container{width:90%;max-width:1000px;margin:auto;padding:30px}
input,textarea,select{width:100%;padding:12px;margin:8px 0 18px;border-radius:5px;border:none}
button{background:#e50914;color:#fff;padding:12px 25px;border:none;border-radius:5px;font-size:16px;cursor:pointer}
table{width:100%;border-collapse:collapse;margin-top:30px}
th,td{border:1px solid #333;padding:12px;text-align:left}
th{background:#e50914}
tr:nth-child(even){background:#1d1d1d}
a{color:#fff;text-decoration:none;margin-left:20px}
</style>
</head>
<body>

<header>
<div class="logo">MINI NETFLIX</div>
<div>
<a href="index.php">Home</a>
<a href="admin.php">Admin</a>
</div>
</header>

<div class="container">

<h1>Upload Movie</h1>

<?php echo $message; ?>

<form method="POST" enctype="multipart/form-data">

<label>Movie Title</label>
<input type="text" name="title" required>

<label>Genre</label>
<select name="genre">
<option>Action</option>
<option>Comedy</option>
<option>Drama</option>
<option>Horror</option>
<option>Sci-Fi</option>
<option>Adventure</option>
<option>Fantasy</option>
</select>

<label>Description</label>
<textarea name="description" rows="5"></textarea>

<label>Movie File (MP4)</label>
<input type="file" name="movie" accept=".mp4" required>

<button type="submit" name="submit">Upload Movie</button>

</form>

<h2>Recently Uploaded Movies</h2>

<table>

<tr>
<th>Title</th>
<th>Genre</th>
<th>Watch</th>
</tr>

<?php
$result=$conn->query("SELECT * FROM movies ORDER BY id DESC");

while($row=$result->fetch_assoc()){
?>
<tr>
<td><?php echo htmlspecialchars($row['title']);?></td>
<td><?php echo htmlspecialchars($row['genre']);?></td>
<td><a target="_blank" href="<?php echo htmlspecialchars($row['movie_url']);?>">▶ Watch</a></td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>