<?php
// ================= BACKEND PART =================
if (isset($_GET['action'])) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    $conn = mysqli_connect('localhost', 'root', '', 'trains_task');
    if (mysqli_connect_error()) {
        echo json_encode(["error" => "Database connection Error"]);
        exit;
    }

    $action = $_GET['action'];

    // ====== Autocomplete Stations ======
    if ($action === 'GetStation' && isset($_GET['station'])) {
        $station = mysqli_real_escape_string($conn, $_GET['station']);
        $query = "SELECT station_code, station_name FROM stations 
                  WHERE station_code LIKE '%$station%' 
                     OR station_name LIKE '%$station%'
                  ORDER BY station_name ASC
                  LIMIT 10";
        $result = mysqli_query($conn, $query);

        $stations = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $stations[] = $row['station_code'] . " - " . $row['station_name'];
        }
        echo json_encode($stations);
        exit;
    }

    // ====== Get Train Details ======
    if ($action === 'GetTrainDetails') {
        $from_station = mysqli_real_escape_string($conn, $_GET['from_station']);
        $to_station = mysqli_real_escape_string($conn, $_GET['to_station']);

        // Extract only station code from "CODE - Name"
        if (strpos($from_station, " - ") !== false) {
            $from_station = explode(" - ", $from_station)[0];
        }
        if (strpos($to_station, " - ") !== false) {
            $to_station = explode(" - ", $to_station)[0];
        }

        // Get Source station_id
        $source_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT station_id FROM stations WHERE station_code = '$from_station'"));
        if (!$source_row) { echo json_encode(["error" => "Invalid source station"]); exit; }
        $source_id = $source_row['station_id'];

        // Get Destination station_id
        $dest_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT station_id FROM stations WHERE station_code = '$to_station'"));
        if (!$dest_row) { echo json_encode(["error" => "Invalid destination station"]); exit; }
        $dest_id = $dest_row['station_id'];

        // Get all trains from source
        $source_trains = mysqli_query($conn, "SELECT * FROM train_stations WHERE station_id = '$source_id'");
        $trains = [];

        while ($src = mysqli_fetch_assoc($source_trains)) {
            $query = "
                SELECT t.train_no, t.train_name,
                       src.source_station_name, src.source_station_code,
                       src.departure_time AS source_departure,
                       dest.destination_station_name, dest.destination_station_code,
                       dest.arrival_time AS dest_arrival,
                       dest.distance - src.distance AS distance
                FROM train_stations AS src
                JOIN train_stations AS dest 
                     ON src.train_id = dest.train_id 
                     AND dest.station_id = '$dest_id'
                     AND dest.seq > src.seq
                JOIN trains AS t ON src.train_id = t.train_id
                WHERE src.train_id = '{$src['train_id']}'
                  AND src.station_id = '$source_id'
                LIMIT 1
            ";
            $info = mysqli_query($conn, $query);
            if ($info && mysqli_num_rows($info) > 0) {
                $trains[] = mysqli_fetch_assoc($info);
            }
        }
        echo json_encode($trains, JSON_PRETTY_PRINT);
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Train Search</title>
    <script src="https://cdn.jsdelivr.net/npm/vue@3.4.15/dist/vue.global.prod.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<div id="app" class="container">
    <h2 class="mb-4">Train Search</h2>
    <div class="row g-3">
        <div class="col-md-5">
            <input type="text" class="form-control" placeholder="From Station"
                   v-model="fromStation" @input="fetchStations('from')">
            <ul v-if="fromSuggestions.length" class="list-group">
                <li class="list-group-item list-group-item-action"
                    v-for="s in fromSuggestions" @click="selectStation('from', s)">
                    {{ s }}
                </li>
            </ul>
        </div>
        <div class="col-md-5">
            <input type="text" class="form-control" placeholder="To Station"
                   v-model="toStation" @input="fetchStations('to')">
            <ul v-if="toSuggestions.length" class="list-group">
                <li class="list-group-item list-group-item-action"
                    v-for="s in toSuggestions" @click="selectStation('to', s)">
                    {{ s }}
                </li>
            </ul>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100" @click="findTrains">Find Trains</button>
        </div>
    </div>

    <table v-if="trains.length" class="table table-bordered table-striped mt-4">
        <thead class="table-dark">
            <tr>
                <th>Train No</th>
                <th>Train Name</th>
                <th>From</th>
                <th>Departure</th>
                <th>To</th>
                <th>Arrival</th>
                <th>Distance (km)</th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="train in trains" :key="train.train_no">
                <td>{{ train.train_no }}</td>
                <td>{{ train.train_name }}</td>
                <td>{{ train.source_station_name }} ({{ train.source_station_code }})</td>
                <td>{{ train.source_departure }}</td>
                <td>{{ train.destination_station_name }} ({{ train.destination_station_code }})</td>
                <td>{{ train.dest_arrival }}</td>
                <td>{{ train.distance }}</td>
            </tr>
        </tbody>
    </table>
    <p v-if="!trains.length && searched" class="mt-4 text-danger">No trains found for this route.</p>
</div>

<script>
Vue.createApp({
    data() {
        return {
            fromStation: '',
            toStation: '',
            fromSuggestions: [],
            toSuggestions: [],
            trains: [],
            searched: false
        }
    },
    methods: {
        fetchStations(type) {
            let query = type === 'from' ? this.fromStation : this.toStation;
            if (query.length < 1) return;
            axios.get('index.php?action=GetStation&station=' + query)
                .then(res => {
                    if (type === 'from') this.fromSuggestions = res.data;
                    else this.toSuggestions = res.data;
                });
        },
        selectStation(type, station) {
            if (type === 'from') {
                this.fromStation = station;
                this.fromSuggestions = [];
            } else {
                this.toStation = station;
                this.toSuggestions = [];
            }
        },
        findTrains() {
            this.trains = [];
            this.searched = true;
            axios.get('index.php?action=GetTrainDetails&from_station=' + this.fromStation + '&to_station=' + this.toStation)
                .then(res => {
                    this.trains = res.data;
                });
        }
    }
}).mount('#app');
</script>
</body>
</html>
