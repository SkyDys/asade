/*!
* Start Bootstrap - Small Business v5.0.6 (https://startbootstrap.com/template/small-business)
* Copyright 2013-2023 Start Bootstrap
* Licensed under MIT (https://github.com/StartBootstrap/startbootstrap-small-business/blob/master/LICENSE)
*/
// This file is intentionally blank
// Use this file to add JavaScript to your project
document.addEventListener("DOMContentLoaded", function () {
  fetch("hitcounter.php")
    .then((response) => response.text())
    .then((total) => {
      document.getElementById("total-pengunjung").innerText = total;
    })
    .catch((err) => {
      console.error("Gagal memuat total pengunjung:", err);
      document.getElementById("total-pengunjung").innerText = "Error";
    });
});