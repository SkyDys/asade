<?php
include 'db_config.php';
header('Content-Type: application/json');

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);
    $text=trim($_POST['new_text']??'');

    if(!$id || !$text) exit(json_encode(["success"=>false,"message"=>"Data tidak valid."]));

    $stmt=$conn->prepare("UPDATE comments SET text=? WHERE id=?");
    $stmt->bind_param("si",$text,$id);
    echo $stmt->execute()
        ? json_encode(["success"=>true,"message"=>"Komentar berhasil diperbarui."])
        : json_encode(["success"=>false,"message"=>"Gagal: ".$conn->error]);
    $stmt->close();
}
$conn->close();
