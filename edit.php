<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Reservation</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        h1 {
            margin-top: 0;
        }
        form div {
            margin-bottom: 10px;
        }
        input, select {
            width: 260px;
            padding: 6px;
        }
        .space {
            margin-top: 15px;
        }
    </style>
</head>
<body>
<?php
require_once '_db.php';

$id = $_GET['id'];
$stmt = $db->prepare("SELECT * FROM reservations WHERE id = ?");
$stmt->execute([$id]);
$reservation = $stmt->fetch();

$rooms = $db->query("SELECT * FROM rooms ORDER BY name");
?>

<form id="f" action="backend_update.php" method="post">
    <input type="hidden" name="id" value="<?php echo $reservation['id']; ?>" />

    <h1>Edit Reservation</h1>

    <div>Start:</div>
    <div><input type="text" name="start" value="<?php echo htmlspecialchars($reservation['start']); ?>" /></div>

    <div>End:</div>
    <div><input type="text" name="end" value="<?php echo htmlspecialchars($reservation['end']); ?>" /></div>

    <div>Room:</div>
    <div>
        <select name="room">
            <?php foreach ($rooms as $room): ?>
                <option value="<?php echo $room['id']; ?>" <?php echo ($room['id'] == $reservation['room_id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($room['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div>Name:</div>
    <div><input type="text" id="name" name="name" value="<?php echo htmlspecialchars($reservation['name']); ?>" /></div>

    <div>Status:</div>
    <div>
        <select name="status">
            <?php
            $options = array("New", "Confirmed", "Arrived", "CheckedOut");
            foreach ($options as $option):
            ?>
                <option value="<?php echo $option; ?>" <?php echo ($option == $reservation['status']) ? 'selected' : ''; ?>>
                    <?php echo $option; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div>Paid:</div>
    <div>
        <select name="paid">
            <?php
            $paidOptions = array(0, 50, 100);
            foreach ($paidOptions as $option):
            ?>
                <option value="<?php echo $option; ?>" <?php echo ($option == $reservation['paid']) ? 'selected' : ''; ?>>
                    <?php echo $option; ?>%
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="space">
        <input type="submit" value="Save" style="width:auto;" />
        <a href="javascript:close(null);">Cancel</a>
    </div>
</form>

<script>
function close(result) {
    if (parent && parent.DayPilot && parent.DayPilot.ModalStatic) {
        parent.DayPilot.ModalStatic.close(result);
    }
}

$("#f").submit(function () {
    var f = $("#f");
    $.post(f.attr("action"), f.serialize(), function (result) {
        close(result);
    }, "json");
    return false;
});

$(document).ready(function () {
    $("#name").focus();
});
</script>
</body>
</html>