<?php
header("refresh:5;url=dash.php");

if(isset($_FILES['image'])){

    $image = $_FILES['image']['tmp_name'];
    $imageData = base64_encode(file_get_contents($image));

    $url = "https://susya.onrender.com";

    $data = json_encode([
        "image" => $imageData
    ]);

    $ch = curl_init($url);

    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json"
    ]);

    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);

    if($response === false){
        echo "Error connecting to AI server.";
        echo "<hr><h3>Demo Result:</h3>";
echo "Plant: Maize<br>";
echo "Disease: Leaf Blight<br>";
echo "Cause: Fungal infection<br>";
echo "Treatment: Use Mancozeb fungicide<br>";
        exit;
    }

    curl_close($ch);

    $result = json_decode($response, true);

    echo "<div style='font-family:Arial;padding:20px'>";
    echo "<h2>🌿 Analysis Result</h2>";

    if($result){
        echo "<b>Plant:</b> " . $result['plant'] . "<br><br>";
        echo "<b>Disease:</b> " . $result['disease'] . "<br><br>";
        echo "<b>Remedy:</b> " . $result['remedy'] . "<br><br>";
    } else {
        echo "<b>Could not detect disease. Try another image.</b>";
    }

    echo "</div>";
}
?>