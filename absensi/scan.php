<!DOCTYPE html>
<html>
<head>
<title>Scan Wajah</title>
</head>
<body>

<video id="video" width="640" height="480" autoplay></video>

<button id="snap">
Ambil Gambar
</button>

<canvas id="canvas" width="640" height="480"></canvas>

<script>

navigator.mediaDevices.getUserMedia({
    video:true
})
.then(function(stream){
    document.getElementById('video').srcObject = stream;
});

document.getElementById('snap')
.addEventListener('click',function(){

    var canvas =
    document.getElementById('canvas');

    var video =
    document.getElementById('video');

    canvas.getContext('2d')
    .drawImage(
        video,
        0,
        0,
        640,
        480
    );

});

</script>

</body>
</html>