
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

<script type="text/javascript">
      google.charts.load('current', {'packages':['gauge']});
      google.charts.setOnLoadCallback(drawHerbChart);
      google.charts.setOnLoadCallback(drawVeggieChart);

      async function loadSensorData(endpoint) {
        try {
          const response = await fetch("content/" + endpoint);
          if (!response.ok) {
            throw new Error('Network response was not ok');
          }
          const text = await response.text();
          const value = parseFloat(text);
          return isNaN(value) ? 0 : value;
        } catch (error) {
          console.error('Error loading sensor data:', error);
          return 0;
        }
      }

      function drawHerbChart() {

        const data = google.visualization.arrayToDataTable([
          ['Label', 'Value'],
          ['Temp', 0],
          ['Humidity', 0],
          ['Soil', 0],
          ['Sun Light', 0]
        ]);

        const options = {
          width: 500, height: 150,
          redFrom: 90, redTo: 100,
          yellowFrom:75, yellowTo: 90,
          minorTicks: 5
        };

        const chart = new google.visualization.Gauge(document.getElementById('chart_div'));

        chart.draw(data, options);

        setInterval(async function() {
          const temp = await loadSensorData('tempSense.php');
          data.setValue(0, 1, temp);
          chart.draw(data, options);
        }, 1300);
        setInterval(async function() {
          const humidity = await loadSensorData('humiditySense.php');
          data.setValue(1, 1, humidity);
          chart.draw(data, options);
        }, 1100);

        setInterval(async function() {
          const soil = await loadSensorData('soilSense.php');
          data.setValue(2, 1, soil);
          chart.draw(data, options);
        }, 1000);
        setInterval(async function() {
          const sunlight = await loadSensorData('sunlightSense.php');
          data.setValue(3, 1, sunlight);
          chart.draw(data, options);
        }, 1200);
      }

      function drawVeggieChart() {

        const data = google.visualization.arrayToDataTable([
          ['Label', 'Value'],
          ['Temp', 0],
          ['Humidity', 0],
          ['Soil', 0],
          ['Sun Light', 0]
        ]);

        const options = {
          width: 500, height: 150,
          redFrom: 90, redTo: 100,
          yellowFrom:75, yellowTo: 90,
          minorTicks: 5
        };

        const chart = new google.visualization.Gauge(document.getElementById('chart_div2'));

        chart.draw(data, options);

        setInterval(async function() {
          const temp = await loadSensorData('tempSense.php');
          data.setValue(0, 1, temp);
          chart.draw(data, options);
        }, 1300);
        setInterval(async function() {
          const humidity = await loadSensorData('humiditySense.php');
          data.setValue(1, 1, humidity);
          chart.draw(data, options);
        }, 1100);


        setInterval(async function() {
          const soil = await loadSensorData('soilSense.php');
          data.setValue(2, 1, soil);
          chart.draw(data, options);
        }, 1000);
        setInterval(async function() {
          const sunlight = await loadSensorData('sunlightSense.php');
          data.setValue(3, 1, sunlight);
          chart.draw(data, options);
        }, 1200);
      }
</script>

<p>Herb Garden Sensors</p>
<div id="chart_div"></div>
<br>
<p>Vegetable Garden Sensors</p>
<div id="chart_div2"></div>
