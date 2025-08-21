<?php
$conn = mysqli_connect("localhost", "root", "", "training");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$states = mysqli_query($conn, "SELECT id, state FROM states");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>State, City, Area Selector</title>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<h2>Select State, City and View Areas</h2>

<select id="state-select">
    <option value="">-- Select State --</option>
    <?php while ($state = mysqli_fetch_assoc($states)) : ?>
        <option value="<?= $state['id'] ?>"><?= htmlspecialchars($state['state']) ?></option>
    <?php endwhile; ?>
</select>

<select id="city-select" disabled>
    <option value="">-- Select City --</option>
</select>

<div id="areas-container" style="margin-top:20px;">
    <!-- Areas info will appear here -->
</div>

<script>
$(document).ready(function() {
    $('#state-select').on('change', function() {
        var stateId = $(this).val();
        $('#areas-container').html('');
        if (stateId) {
            $.ajax({
                url: 'ajax.php',
                method: 'POST',
                data: {state_id: stateId},
                dataType: 'json',
                success: function(cities) {
                    var citySelect = $('#city-select');
                    citySelect.empty().append('<option value="">-- Select City --</option>');
                    if(cities.length > 0){
                        $.each(cities, function(i, city) {
                            citySelect.append('<option value="'+city.id+'">'+city.city+'</option>');
                        });
                        citySelect.prop('disabled', false);
                    } else {
                        citySelect.prop('disabled', true);
                    }
                }
            });
        } else {
            $('#city-select').empty().append('<option value="">-- Select City --</option>').prop('disabled', true);
        }
    });

    $('#city-select').on('change', function() {
        var cityId = $(this).val();
        if(cityId){
            $.ajax({
                url: 'ajax.php',
                method: 'POST',
                data: {city_id: cityId},
                dataType: 'json',
                success: function(areas) {
                    var html = '<h3>Areas</h3>';
                    if(areas.length > 0){
                        html += '<table border="1" cellpadding="5"><tr><th>Area</th><th>Corporator</th><th>Population</th></tr>';
                        $.each(areas, function(i, area) {
                            html += '<tr><td>' + area.area + '</td><td>' + area.corporator + '</td><td>' + area.population + '</td></tr>';
                        });
                        html += '</table>';
                    } else {
                        html += '<p>No areas found for this city.</p>';
                    }
                    $('#areas-container').html(html);
                }
            });
        } else {
            $('#areas-container').html('');
        }
    });
});
</script>

</body>
</html>
