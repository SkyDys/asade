<?php
include 'db_config.php';
header('Content-Type: application/json');

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $name=trim($_POST['nama']??'');
    $text=trim($_POST['komentar']??'');

    if(!$name || !$text) exit(json_encode(["success"=>false,"message"=>"Nama & komentar wajib diisi."]));

    $stmt=$conn->prepare("INSERT INTO comments (name, text) VALUES (?, ?)");
    $stmt->bind_param("ss",$name,$text);
    echo $stmt->execute() 
        ? json_encode(["success"=>true,"message"=>"Komentar berhasil dikirim."])
        : json_encode(["success"=>false,"message"=>"Gagal: ".$conn->error]);
    $stmt->close();
}
$conn->close();
