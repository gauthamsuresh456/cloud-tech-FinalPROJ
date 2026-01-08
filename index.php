<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.plot.ly/plotly-latest.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e8eef5 100%);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: #2c3e50;
            margin: 0;
            padding: 20px;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        h1 {
            text-align: center;
            color: #1a2332;
            font-size: 42px;
            font-weight: 600;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }
        
        .h1home {
            margin: 30px 0 50px 0;
        }
        
        .subtitle {
            text-align: center;
            color: #5a6c7d;
            font-size: 18px;
            font-weight: 400;
            margin-bottom: 40px;
            letter-spacing: 0.2px;
        }
        
        .updated {
            text-align: right;
            color: #2563eb;
            font-size: 15px;
            font-weight: 500;
            margin-bottom: 20px;
            letter-spacing: 0.3px;
        }
        
        .chart-container {
            background: #ffffff;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.06);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }
        
        .chart-container:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 32px rgba(37, 99, 235, 0.15), 0 4px 16px rgba(0, 0, 0, 0.1);
            border-color: rgba(37, 99, 235, 0.2);
        }
        
        h2 {
            color: #1a2332;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 16px;
            letter-spacing: -0.3px;
        }
        
        .chart-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .chart-grid-3col {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .chart-grid-3col-reverse {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .chart-grid-full {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }
        
        @media (max-width: 1200px) {
            .chart-grid, .chart-grid-3col, .chart-grid-3col-reverse, .chart-grid-full {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<?php
$urls = [
    "http://gthmsrsh.atwebpages.com/FinalProject/userSourcesAPI.php",
    "http://gthmsrsh.atwebpages.com/FinalProject/system_resources.php",
    "http://gthmsrsh.atwebpages.com/FinalProject/daily_enery_consumption.php",
    "http://gthmsrsh.atwebpages.com/FinalProject/quaterly_revenue.php"
];

// Initialize arrays
$pie1x = $pie1y = [];
$pie2x = $pie2y = [];
$bar1x = $bar1y = [];
$bar2x = $bar2y = [];

foreach ($urls as $url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_URL, $url);
    $result = curl_exec($ch);
    

    $array = json_decode($result, true);

    if (!$array || !is_array($array)) continue;

    // Pie chart 1: user sources
    if (isset($array[0]['source']) && isset($array[0]['percentage'])) {
        $pie1x = array_merge($pie1x, array_column($array, 'source'));
        $pie1y = array_merge($pie1y, array_column($array, 'percentage'));
    }

    // Pie chart 2: system resources
    if (isset($array[0]['resource_type']) && isset($array[0]['share_percent'])) {
        $pie2x = array_merge($pie2x, array_column($array, 'resource_type'));
        $pie2y = array_merge($pie2y, array_column($array, 'share_percent'));
    }

    // Bar chart 1: daily energy
    foreach ($array as $item) {
        if (isset($item['day']) && isset($item['energy_kwh'])) {
            $bar1x[] = $item['day'];
            $bar1y[] = $item['energy_kwh'];
        }
    }

    // Bar chart 2: quarterly revenue
    foreach ($array as $item) {
        if (isset($item['quarter']) && isset($item['revenue_thousand_pln'])) {
            $bar2x[] = $item['quarter'];
            $bar2y[] = $item['revenue_thousand_pln'];
        }
    }
}

// Encode for JS
$pie1x_json = json_encode($pie1x);
$pie1y_json = json_encode($pie1y);
$pie2x_json = json_encode($pie2x);
$pie2y_json = json_encode($pie2y);
$bar1x_json = json_encode($bar1x);
$bar1y_json = json_encode($bar1y);
$bar2x_json = json_encode($bar2x);
$bar2y_json = json_encode($bar2y);
 
?>
<?php
    // Fetch USD exchange rates
    $url_usd = "http://api.nbp.pl/api/exchangerates/rates/a/usd/last/20/?format=json";
    $client_usd = curl_init($url_usd);
    curl_setopt($client_usd, CURLOPT_RETURNTRANSFER, true);
    $response_usd = curl_exec($client_usd);
    $result_usd = json_decode($response_usd);
    
    
    // Fetch CHF exchange rates
    $url_chf = "http://api.nbp.pl/api/exchangerates/rates/a/chf/last/20/?format=json";
    $client_chf = curl_init($url_chf);
    curl_setopt($client_chf, CURLOPT_RETURNTRANSFER, true);
    $response_chf = curl_exec($client_chf);
    $result_chf = json_decode($response_chf);
    
?>

<h1 class="h1home">Analytics Dashboard</h1>

<div class="chart-grid-3col">
    <div class="chart-container">
        <h2>User Sources</h2>
        <div id="pie1" style="width:100%;height:500px;"></div>
    </div>
    
    <div class="chart-container">
        <h2>Daily Energy Consumption</h2>
        <div id="bar1" style="width:100%;height:400px;"></div>
    </div>
</div>

<div class="chart-grid-3col-reverse">
    <div class="chart-container">
        <h2>Quarterly Revenue</h2>
        <div id="bar2" style="width:100%;height:400px;"></div>
    </div>

    <div class="chart-container">
        <h2>System Resources</h2>
        <div id="pie2" style="width:100%;height:500px;"></div>
    </div>
</div>

<div class="updated">Last Updated: January 7, 2026 08:39 (UTC)</div>

<div class="chart-grid-full">
    <div class="chart-container">
        <h2>USD Exchange Rate</h2>
        <div id='usdDiv' style="width:100%;height:400px;"></div>
    </div>

    <div class="chart-container">
        <h2>CHF Exchange Rate</h2>
        <div id='chfDiv' style="width:100%;height:400px;"></div>
    </div>
</div>

<script>
// Light theme layout
var layout_light = {
    paper_bgcolor: 'rgba(255,255,255,0)',
    plot_bgcolor: 'rgba(248,250,252,0.5)',
    font: {
        family: 'Inter, -apple-system, BlinkMacSystemFont, Segoe UI, sans-serif',
        color: '#2c3e50',
        size: 15
    },
    xaxis: {
        gridcolor: 'rgba(0,0,0,0.08)',
        zerolinecolor: 'rgba(0,0,0,0.12)',
        titlefont: {
            size: 16,
            family: 'Inter, -apple-system, BlinkMacSystemFont, Segoe UI, sans-serif',
            color: '#1a2332'
        },
        tickfont: {
            size: 14,
            color: '#5a6c7d'
        }
    },
    yaxis: {
        gridcolor: 'rgba(0,0,0,0.08)',
        zerolinecolor: 'rgba(0,0,0,0.12)',
        titlefont: {
            size: 16,
            family: 'Inter, -apple-system, BlinkMacSystemFont, Segoe UI, sans-serif',
            color: '#1a2332'
        },
        tickfont: {
            size: 14,
            color: '#5a6c7d'
        }
    }
};

// USD trace
var trace_usd = {
  x: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10],
  y: [<?php echo $result_usd->rates[1]->mid; ?>, <?php echo $result_usd->rates[2]->mid; ?>,
  <?php echo $result_usd->rates[3]->mid; ?>, <?php echo $result_usd->rates[4]->mid; ?>,
  <?php echo $result_usd->rates[5]->mid; ?>,
  <?php echo $result_usd->rates[6]->mid; ?>, <?php echo $result_usd->rates[7]->mid; ?>,
  <?php echo $result_usd->rates[8]->mid; ?>,
  <?php echo $result_usd->rates[9]->mid; ?>],
  mode: 'lines+markers',
  name: 'USD',
  line: {
      shape: 'spline',
      color: '#2563eb',
      width: 3
  },
  marker: {
      color: '#2563eb',
      size: 8
  },
  type: 'scatter'
};

// CHF trace
var trace_chf = {
  x: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10],
  y: [<?php echo $result_chf->rates[1]->mid; ?>, <?php echo $result_chf->rates[2]->mid; ?>,
  <?php echo $result_chf->rates[3]->mid; ?>, <?php echo $result_chf->rates[4]->mid; ?>,
  <?php echo $result_chf->rates[5]->mid; ?>,
  <?php echo $result_chf->rates[6]->mid; ?>, <?php echo $result_chf->rates[7]->mid; ?>,
  <?php echo $result_chf->rates[8]->mid; ?>,
  <?php echo $result_chf->rates[9]->mid; ?>],
  mode: 'lines+markers',
  name: 'CHF',
  line: {
      shape: 'spline',
      color: '#2563eb',
      width: 3
  },
  marker: {
      color: '#2563eb',
      size: 8
  },
  type: 'scatter'
};

var usd_layout = Object.assign({}, layout_light, {
    xaxis: Object.assign({}, layout_light.xaxis, {title: 'Day'}),
    yaxis: Object.assign({}, layout_light.yaxis, {title: 'Rate (PLN)'})
});

var chf_layout = Object.assign({}, layout_light, {
    xaxis: Object.assign({}, layout_light.xaxis, {title: 'Day'}),
    yaxis: Object.assign({}, layout_light.yaxis, {title: 'Rate (PLN)'})
});

Plotly.newPlot('usdDiv', [trace_usd], usd_layout, {responsive: true});
Plotly.newPlot('chfDiv', [trace_chf], chf_layout, {responsive: true});

// Pie 1
Plotly.newPlot("pie1", [{
    labels: <?php echo $pie1x_json; ?>,
    values: <?php echo $pie1y_json; ?>,
    type: "pie",
    marker: {
        colors: ['#3b82f6', '#8b5cf6', '#10b981', '#f59e0b', '#ef4444', '#06b6d4', '#ec4899']
    },
    hole: 0.6,
    textfont: {
        family: 'Inter, -apple-system, BlinkMacSystemFont, Segoe UI, sans-serif',
        color: '#2c3e50',
        size: 15
    }
}], Object.assign({}, layout_light), {responsive: true});

// Pie 2
Plotly.newPlot("pie2", [{
    labels: <?php echo $pie2x_json; ?>,
    values: <?php echo $pie2y_json; ?>,
    type: "pie",
    marker: {
        colors: ['#d0e41cff', '#a855f7', '#f97316', '#14b8a6', '#3b82f6', '#ec4899', '#eab308']
    },
    textfont: {
        family: 'Inter, -apple-system, BlinkMacSystemFont, Segoe UI, sans-serif',
        color: '#2c3e50',
        size: 15
    }
}], Object.assign({}, layout_light), {responsive: true});

// Bar 1
Plotly.newPlot("bar1", [{
    x: <?php echo $bar1x_json; ?>,
    y: <?php echo $bar1y_json; ?>,
    type: "bar",
    marker: {
        color: '#f59e0b',
        line: {
            color: '#d97706',
            width: 1.5
        }
    }
}], Object.assign({}, layout_light, {
    xaxis: Object.assign({}, layout_light.xaxis, {title: "Day"}),
    yaxis: Object.assign({}, layout_light.yaxis, {title: "kWh"})
}), {responsive: true});

// Bar 2
Plotly.newPlot("bar2", [{
    x: <?php echo $bar2x_json; ?>,
    y: <?php echo $bar2y_json; ?>,
    type: "bar",
    marker: {
        color: '#10b981',
        line: {
            color: '#059669',
            width: 1.5
        }
    }
}], Object.assign({}, layout_light, {
    xaxis: Object.assign({}, layout_light.xaxis, {title: "Quarter"}),
    yaxis: Object.assign({}, layout_light.yaxis, {title: "Revenue (k PLN)"})
}), {responsive: true});

</script>

</body>
</html>