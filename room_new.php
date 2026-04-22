<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Room</title>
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

<form id="f" action="backend_room_create.php" method="post">
    <h1>New Room</h1>

    <div>Name:</div>
    <div><input type="text" id="name" name="name" /></div>

    <div>Capacity:</div>
    <div>
        <select name="capacity">
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="4">4</option>
        </select>
    </div>

    <div>Status:</div>
    <div>
        <select name="status">
            <option value="Ready">Ready</option>
            <option value="Cleanup">Cleanup</option>
            <option value="Dirty">Dirty</option>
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