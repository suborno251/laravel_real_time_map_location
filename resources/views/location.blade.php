<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Real-time Location Tracking</title>
    <script src="https://js.pusher.com/7.0/pusher.min.js"></script>
    <script src="/js/app.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyC4ijt0HuXGqF3Ry3FTR_OyGw5Y4LJmNN8"></script>
</head>
<body>
    <h1>Real-time Location Tracking</h1>
    <div id="map" style="height: 500px;"></div>

    <script>
        const userId = 'your_user_id'; // Replace with actual user ID

        // Initialize Pusher
        const pusher = new Pusher('your_app_key', {
            cluster: 'your_app_cluster'
        });

        const channel = pusher.subscribe('location.' + userId);
        channel.bind('LocationUpdated', function(data) {
            // Update the map with new location data
            console.log(data);
            // Here you can add code to update the map with the new coordinates
        });
        let map;
        let marker;

        function initMap() {
            map = new google.maps.Map(document.getElementById('map'), {
                center: { lat: -34.397, lng: 150.644 },
                zoom: 8
            });

            marker = new google.maps.Marker({
                position: map.getCenter(),
                map: map
            });
        }

        channel.bind('LocationUpdated', function(data) {
            const newLocation = { lat: data.location.latitude, lng: data.location.longitude };
            marker.setPosition(newLocation);
            map.setCenter(newLocation);
        });

        window.onload = initMap;
    </script>
</body>
</html>
