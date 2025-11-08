
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

<script type="text/javascript">
      google.charts.load('current', {'packages':['gauge']});
      google.charts.setOnLoadCallback(drawHerbChart);
      google.charts.setOnLoadCallback(drawVeggieChart);

      function loadSensorData(endpoint, callback) {
        var xhr = new XMLHttpRequest();
        xhr.onreadystatechange = function() {
          if (xhr.readyState == 4 && xhr.status == 200) {
            var value = parseFloat(xhr.responseText);
            if (!isNaN(value)) {
              callback(value);
            }
          }
        };
        xhr.open("GET", "content/" + endpoint, true);
        xhr.send();
      }

      function drawHerbChart() {

        var data = google.visualization.arrayToDataTable([
          ['Label', 'Value'],
          ['Temp', 0],
          ['Humidity', 0],
          ['Soil', 0],
          ['Sun Light', 0]
        ]);

        var options = {
          width: 500, height: 150,
          redFrom: 90, redTo: 100,
          yellowFrom:75, yellowTo: 90,
          minorTicks: 5
        };

        var chart = new google.visualization.Gauge(document.getElementById('chart_div'));

        chart.draw(data, options);

        setInterval(function() {
          loadSensorData('tempSense.php', function(temp) {
            data.setValue(0, 1, temp);
            chart.draw(data, options);
          });
        }, 1300);
        setInterval(function() {
          loadSensorData('humiditySense.php', function(humidity) {
            data.setValue(1, 1, humidity);
            chart.draw(data, options);
          });
        }, 1100);

        setInterval(function() {
          loadSensorData('soilSense.php', function(soil) {
            data.setValue(2, 1, soil);
            chart.draw(data, options);
          });
        }, 1000);
        setInterval(function() {
          loadSensorData('sunlightSense.php', function(sunlight) {
            data.setValue(3, 1, sunlight);
            chart.draw(data, options);
          });
        }, 1200);
      }

      function drawVeggieChart() {

        var data = google.visualization.arrayToDataTable([
          ['Label', 'Value'],
          ['Temp', 0],
          ['Humidity', 0],
          ['Soil', 0],
          ['Sun Light', 0]
        ]);

        var options = {
          width: 500, height: 150,
          redFrom: 90, redTo: 100,
          yellowFrom:75, yellowTo: 90,
          minorTicks: 5
        };

        var chart = new google.visualization.Gauge(document.getElementById('chart_div2'));

        chart.draw(data, options);

        setInterval(function() {
          loadSensorData('tempSense.php', function(temp) {
            data.setValue(0, 1, temp);
            chart.draw(data, options);
          });
        }, 1300);
        setInterval(function() {
          loadSensorData('humiditySense.php', function(humidity) {
            data.setValue(1, 1, humidity);
            chart.draw(data, options);
          });
        }, 1100);


        setInterval(function() {
          loadSensorData('soilSense.php', function(soil) {
            data.setValue(2, 1, soil);
            chart.draw(data, options);
          });
        }, 1000);
        setInterval(function() {
          loadSensorData('sunlightSense.php', function(sunlight) {
            data.setValue(3, 1, sunlight);
            chart.draw(data, options);
          });
        }, 1200);
      }
</script>

<p>Herb Garden Sensors</p>
<div id="chart_div"></div>
<br>
<p>Vegetable Garden Sensors</p>
<div id="chart_div2"></div>
