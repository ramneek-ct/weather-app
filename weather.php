<?php

$handle = curl_init();

if (isset($_GET['location']) && $_GET['location'] != ""){
    $location = urlencode($_GET['location']);

    curl_setopt_array($handle, [
        CURLOPT_URL => 
            "https://api.openweathermap.org/data/2.5/weather?q=$location&appid=09fb06b98d43868daf3a39bce2cfd569",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
    ]);

    $response = curl_exec($handle);
    $data = json_decode($response, true);

}

?>
<!DOCTYPE html>
<html>
    <head>
        <title> Weather App </title>
        <style>
            p span{
                font-weight: bold;
            }
            .weather-icon{
                background-color: #4A90E2;
                width: fit-content;
                border-radius: 50%;
            }
            .weather-icon img{
                width: 80px;
                height: auto;
            }
        </style>
    </head>
    <body>

        <h1>
            Check the Weather
        </h1>
        <form>
            <label for="location"> Enter your location: </label>
            <input type="text" name="location" id="location">
            <input type="submit" value="Check Weather"> 
        </form>

        <?php if(isset($data)){ ?>

        <p>Showing weather results for <span><?php echo $data['name']; ?>, <?php echo $data['sys']['country']; ?></span></p>

        <div class="weather-icon"><img src="https://openweathermap.org/img/wn/<?php echo $data['weather'][0]['icon'] ?>@2x.png" alt="weather icon"></div>

        <p><span><?php echo $data['weather'][0]['main']; ?></span> (<?php echo $data['weather'][0]['description']; ?>)<p>

        <p>Min Temperature: <span><?php echo round($data['main']['temp_min'] - 273.15, 2); ?> °C</span>, Max Temperature: <span><?php echo round($data['main']['temp_max'] - 273.15, 2); ?> °C<span><p>

        <p>Feels Like: <span><?php echo round($data['main']['feels_like'] - 273.15, 2); ?> °C</span><p>

        <p>Humidity: <span><?php echo $data['main']['humidity']; ?>%</span><p>

        <?php
        } ?>
    </body>
</html>

<?php

curl_close($handle);

?>
