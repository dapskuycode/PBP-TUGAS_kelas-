<?php

$ERROR = [];
$RESULT = [];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Student Sign On Form</h2>
    <form action="POST">
        <label>Username : </label>
        <input type="text" name="username"><br>
        <br>

        <label>Email : </label>
        <input type="email" name="email"><br>
        <br>

        <label>Perguruan Tinggi : </label>
        <input type="text" name="PerguruanTinggi"><br>
        <br>

        <label>program studi :</label><br>
        <input type="radio" name="prodi[]" value="informatika"> informatika <br>
        <input type="radio" name="prodi[]" value="matematika"> matematika <br>
        <input type="radio" name="prodi[]" value="fisika"> fisika <br>
        <input type="radio" name="prodi[]" value="kimia"> kimia <br>
        <input type="radio" name="prodi[]" value="statistika"> statistika <br>
        <input type="radio" name="prodi[]" value="biologi"> biologi <br>
        <br>

        <label>Hobi : </label><br>
        <input type="checkbox" name="hobi[]" value="futsal"> futsal <br>
        <input type="checkbox" name="hobi[]" value="badminton"> badminton <br>
        <input type="checkbox" name="hobi[]" value="membaca"> Membaca <br>
        <input type="checkbox" name="hobi[]" value="menulis"> Menulis <br>
        <input type="checkbox" name="hobi[]" value="traveling"> Traveling <br>
        <br>

        <label>password :</label>
        <input type="password" name="password"><br>
        <br>
        
        <button type="submit">Submit</button>
    </form>
</body>
</html>