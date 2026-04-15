<!DOCTYPE html>
<html>
<head>
    <title>Logout Attendance</title>
</head>
<body>

<h2>Logout Attendance</h2>

<div style="border:1px solid black; padding:10px; width:300px;">
    <p><b>Date:</b> <span id="date"></span></p>
    <p><b>Time:</b> <span id="time"></span></p>
    <p><b>Location:</b> <span id="location">Waiting...</span></p>
</div>

<br>

<video id="video" width="300" height="250" autoplay></video>
<br><br>
<button onclick="captureLogout()">Logout & Mark OUT</button>

<canvas id="canvas" width="300" height="250" style="display:none;"></canvas>

<script>

// Live Date & Time
function updateTime() {
    let now = new Date();
    document.getElementById("date").innerHTML = now.toLocaleDateString();
    document.getElementById("time").innerHTML = now.toLocaleTimeString();
}
setInterval(updateTime, 1000);
updateTime();

// Start Camera
navigator.mediaDevices.getUserMedia({ video: true })
.then(stream => {
    document.getElementById('video').srcObject = stream;
})
.catch(err => {
    alert("Camera permission required");
});

function captureLogout() {

    document.getElementById("location").innerHTML = "Fetching location...";

    let canvas = document.getElementById('canvas');
    let video = document.getElementById('video');
    canvas.getContext('2d').drawImage(video, 0, 0, 300, 250);
    let imageData = canvas.toDataURL("image/png");

    navigator.geolocation.getCurrentPosition(function(position) {

        let lat = position.coords.latitude;
        let lon = position.coords.longitude;

        fetch("https://nominatim.openstreetmap.org/reverse?format=json&lat="+lat+"&lon="+lon)
        .then(response => response.json())
        .then(data => {

            let address = data.display_name;

            // Show location immediately
            document.getElementById("location").innerHTML = address;

            // Wait 2 seconds before saving
            setTimeout(function(){

                let xhr = new XMLHttpRequest();
                xhr.open("POST", "save_logout.php", true);
                xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

                xhr.send("image=" + encodeURIComponent(imageData) +
                         "&location=" + encodeURIComponent(address));

                alert("Logout Saved Successfully");

                window.location="login.php";

            }, 2000);

        });

    }, function(){
        alert("Location permission required");
    });
}

</script>

</body>
</html>