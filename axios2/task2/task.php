<?php
$conn = mysqli_connect("localhost", "root", "", "training");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// ADD State
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_state'])) {
    $stmt = $conn->prepare("INSERT INTO states (state, capital, CMname) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $_POST['state'], $_POST['capital'], $_POST['CMname']);
    $stmt->execute();
    header("Location: ?");
    exit();
}

// EDIT State
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_state'])) {
    $stmt = $conn->prepare("UPDATE states SET state=?, capital=?, CMname=? WHERE id=?");
    $stmt->bind_param("sssi", $_POST['state'], $_POST['capital'], $_POST['CMname'], $_POST['state_id']);
    $stmt->execute();
    header("Location: ?");
    exit();
}

// DELETE State
if (isset($_GET['delete_state'])) {
    $stmt = $conn->prepare("DELETE FROM states WHERE id=?");
    $stmt->bind_param("i", $_GET['delete_state']);
    $stmt->execute();
    header("Location: ?");
    exit();
}

// ADD City
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_city'])) {
    $stmt = $conn->prepare("INSERT INTO cities (city, state_id, mla, pincode) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sisi", $_POST['city'], $_POST['state'], $_POST['mla'], $_POST['pincode']);
    $stmt->execute();
    header("Location: ?");
    exit();
}

// EDIT City
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_city'])) {
    $stmt = $conn->prepare("UPDATE cities SET city=?, state_id=?, mla=?, pincode=? WHERE id=?");
    $stmt->bind_param("sisii", $_POST['city'], $_POST['state'], $_POST['mla'], $_POST['pincode'], $_POST['city_id']);
    $stmt->execute();
    header("Location: ?");
    exit();
}

// DELETE City
if (isset($_GET['delete_city'])) {
    $stmt = $conn->prepare("DELETE FROM cities WHERE id=?");
    $stmt->bind_param("i", $_GET['delete_city']);
    $stmt->execute();
    header("Location: ?");
    exit();
}

// ADD Area
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_area'])) {
    $stmt = $conn->prepare("INSERT INTO areas (area, city_id, corporator, population) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sisi", $_POST['area'], $_POST['city'], $_POST['corporator'], $_POST['population']);
    $stmt->execute();
    header("Location: ?");
    exit();
}

// EDIT Area
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_area'])) {
    $stmt = $conn->prepare("UPDATE areas SET area=?, city_id=?, corporator=?, population=? WHERE id=?");
    $stmt->bind_param("sisii", $_POST['area'], $_POST['city'], $_POST['corporator'], $_POST['population'], $_POST['area_id']);
    $stmt->execute();
    header("Location: ?");
    exit();
}

// DELETE Area
if (isset($_GET['delete_area'])) {
    $stmt = $conn->prepare("DELETE FROM areas WHERE id=?");
    $stmt->bind_param("i", $_GET['delete_area']);
    $stmt->execute();
    header("Location: ?");
    exit();
}

// FETCH Data
$states = mysqli_query($conn, "SELECT * FROM states");
$stateArray = [];
while ($row = mysqli_fetch_assoc($states)) {
    $stateArray[] = $row;
}

$cities = mysqli_query($conn, "SELECT cities.*, states.state FROM cities JOIN states ON cities.state_id = states.id");
$cityArray = [];
while ($row = mysqli_fetch_assoc($cities)) {
    $cityArray[] = $row;
}

$areas = mysqli_query($conn, "SELECT areas.*, cities.city, states.state FROM areas 
            JOIN cities ON areas.city_id = cities.id 
            JOIN states ON cities.state_id = states.id");
$areaArray = [];
while ($row = mysqli_fetch_assoc($areas)) {
    $areaArray[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <div class="row">
        <!-- STATES -->
        <div class="col-4">
            <h3>State</h3>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStateModal">Add State</button>
            <table class="table mt-3">
                <thead><tr><th>State</th><th>Capital</th><th>CM</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($stateArray as $state): ?>
                        <tr>
                            <td><?= $state['state'] ?></td>
                            <td><?= $state['capital'] ?></td>
                            <td><?= $state['CMname'] ?></td>
                            <td>
                                <a href="?delete_state=<?= $state['id'] ?>" class="btn btn-danger btn-sm">X</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- ADD STATE MODAL -->
            <div class="modal fade" id="addStateModal" tabindex="-1">
                <div class="modal-dialog">
                    <form method="POST" class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add State</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="text" name="state" class="form-control mb-2" placeholder="State" required>
                            <input type="text" name="capital" class="form-control mb-2" placeholder="Capital" required>
                            <input type="text" name="CMname" class="form-control mb-2" placeholder="CM Name" required>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" name="add_state" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- CITIES -->
        <div class="col-4">
            <h3>City</h3>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCityModal">Add City</button>
            <table class="table mt-3">
                <thead><tr><th>City</th><th>State</th><th>MLA</th><th>Pincode</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($cityArray as $city): ?>
                        <tr>
                            <td><?= $city['city'] ?></td>
                            <td><?= $city['state'] ?></td>
                            <td><?= $city['mla'] ?></td>
                            <td><?= $city['pincode'] ?></td>
                            <td><a href="?delete_city=<?= $city['id'] ?>" class="btn btn-danger btn-sm">X</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- ADD CITY MODAL -->
            <div class="modal fade" id="addCityModal" tabindex="-1">
                <div class="modal-dialog">
                    <form method="POST" class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add City</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <select name="state" class="form-control mb-2" required>
                                <option value="">Select State</option>
                                <?php foreach ($stateArray as $state): ?>
                                    <option value="<?= $state['id'] ?>"><?= $state['state'] ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input type="text" name="city" class="form-control mb-2" placeholder="City Name" required>
                            <input type="text" name="mla" class="form-control mb-2" placeholder="MLA" required>
                            <input type="number" name="pincode" class="form-control mb-2" placeholder="Pincode" required>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" name="add_city" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- AREAS -->
        <div class="col-4">
            <h3>Area</h3>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAreaModal">Add Area</button>
            <table class="table mt-3">
                <thead><tr><th>State</th><th>City</th><th>Area</th><th>Corporator</th><th>Population</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($areaArray as $area): ?>
                        <tr>
                            <td><?= $area['state'] ?></td>
                            <td><?= $area['city'] ?></td>
                            <td><?= $area['area'] ?></td>
                            <td><?= $area['corporator'] ?></td>
                            <td><?= $area['population'] ?></td>
                            <td><a href="?delete_area=<?= $area['id'] ?>" class="btn btn-danger btn-sm">X</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- ADD AREA MODAL -->
            <div class="modal fade" id="addAreaModal" tabindex="-1">
                <div class="modal-dialog">
                    <form method="POST" class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add Area</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <select id="state" class="form-control mb-2" required>
                                <option value="">Select State</option>
                                <?php foreach ($stateArray as $state): ?>
                                    <option value="<?= $state['id'] ?>"><?= $state['state'] ?></option>
                                <?php endforeach; ?>
                            </select>
                            <select name="city" id="city" class="form-control mb-2" required>
                                <option value="">Select City</option>
                            </select>
                            <input type="text" name="area" class="form-control mb-2" placeholder="Area Name" required>
                            <input type="text" name="corporator" class="form-control mb-2" placeholder="Corporator" required>
                            <input type="number" name="population" class="form-control mb-2" placeholder="Population" required>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" name="add_area" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const citySelect = document.getElementById('city');
const stateSelect = document.getElementById('state');
const cities = <?= json_encode($cityArray) ?>;

stateSelect.addEventListener('change', function () {
    const stateId = this.value;
    citySelect.innerHTML = '<option value="">Select City</option>';
    cities.forEach(city => {
        if (city.state_id === stateId) return;
        if (city.state_id == stateId) {
            const opt = document.createElement('option');
            opt.value = city.id;
            opt.text = city.city;
            citySelect.appendChild(opt);
        }
    });
});
</script>
</body>
</html>
