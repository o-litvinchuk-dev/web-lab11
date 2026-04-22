<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>HTML5 Бронювання кімнат в готелі (JavaScript/PHP/MySQL)</title>
    <link rel="stylesheet" href="css/style.css">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@daypilot/daypilot-lite-javascript@5.6.0/daypilot-javascript.min.js"></script>

    <style>
        .scheduler_default_rowheader_inner {
            border-right: 1px solid #ccc;
        }

        .scheduler_default_rowheader.scheduler_default_rowheadercol2 {
            background: #fff;
        }

        .scheduler_default_rowheadercol2 .scheduler_default_rowheader_inner {
            top: 2px;
            bottom: 2px;
            left: 2px;
            background-color: transparent;
            border-left: 5px solid #1a9d13;
            border-right: 0 none;
        }

        .status_dirty.scheduler_default_rowheadercol2 .scheduler_default_rowheader_inner {
            border-left: 5px solid #ea3624;
        }

        .status_cleanup.scheduler_default_rowheadercol2 .scheduler_default_rowheader_inner {
            border-left: 5px solid #f9ba25;
        }

        .toolbar-lab11 {
            margin-bottom: 10px;
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        .toolbar-lab11 label {
            font-weight: bold;
        }

        .toolbar-lab11 select,
        .toolbar-lab11 button {
            padding: 5px 8px;
        }
    </style>
</head>
<body>

<header class="top-header">
    <div class="top-header-inner">
        <h1>HTML5 Бронювання кімнат в готелі (JavaScript/PHP/MySQL)</h1>
        <p>AJAX-застосунок з використанням HTML5, CSS3, JavaScript, jQuery, PHP та MySQL</p>
    </div>
</header>

<main class="page-wrap">
    <div class="scheduler-panel">

        <div class="toolbar-lab11">
            <label for="filter">Show rooms:</label>
            <select id="filter">
                <option value="0">All</option>
                <option value="1">Single</option>
                <option value="2">Double</option>
                <option value="4">Family</option>
            </select>

            <button id="btnRoomNew">Add room</button>
        </div>

        <div class="demo-badge">DEMO</div>
        <div id="dp"></div>
    </div>
</main>

<footer class="page-footer">
    <address>(с) Автор лабораторної роботи: студент спеціальності ІУСТ, Літвінчук Олександр</address>
</footer>

<script>
var dp = new DayPilot.Scheduler("dp");

dp.startDate = DayPilot.Date.today().firstDayOfMonth();
dp.days = DayPilot.Date.today().daysInMonth();
dp.scale = "Day";
dp.timeHeaders = [
    { groupBy: "Month", format: "MMMM yyyy" },
    { groupBy: "Day", format: "d" }
];

dp.rowHeaderColumns = [
    { title: "Room", width: 80 },
    { title: "Capacity", width: 80 },
    { title: "Status", width: 80 }
];

dp.allowEventOverlap = false;
dp.eventDeleteHandling = "Update";

dp.onBeforeResHeaderRender = function(args) {
    var beds = function(count) {
        return count + " bed" + (count > 1 ? "s" : "");
    };

    args.resource.columns[0].html = beds(args.resource.capacity);
    args.resource.columns[1].html = args.resource.status;

    switch (args.resource.status) {
        case "Dirty":
            args.resource.cssClass = "status_dirty";
            break;
        case "Cleanup":
            args.resource.cssClass = "status_cleanup";
            break;
    }
};

dp.onBeforeEventRender = function(args) {
    var start = new DayPilot.Date(args.e.start);
    var end = new DayPilot.Date(args.e.end);

    var today = DayPilot.Date.today();
    var now = new DayPilot.Date();

    args.e.html = args.e.text + " (" + start.toString("M/d/yyyy") + " - " + end.toString("M/d/yyyy") + ")";

    switch (args.e.status) {
        case "New":
            var in2days = today.addDays(1);

            if (start < in2days) {
                args.e.barColor = "red";
                args.e.toolTip = "Expired (not confirmed in time)";
            }
            else {
                args.e.barColor = "orange";
                args.e.toolTip = "New";
            }
            break;

        case "Confirmed":
            var arrivalDeadline = today.addHours(18);

            if (start < today || (start.getDatePart() === today.getDatePart() && now > arrivalDeadline)) {
                args.e.barColor = "#f41616";
                args.e.toolTip = "Late arrival";
            }
            else {
                args.e.barColor = "green";
                args.e.toolTip = "Confirmed";
            }
            break;

        case "Arrived":
            var checkoutDeadline = today.addHours(10);

            if (end < today || (end.getDatePart() === today.getDatePart() && now > checkoutDeadline)) {
                args.e.barColor = "#f41616";
                args.e.toolTip = "Late checkout";
            }
            else {
                args.e.barColor = "#1691f4";
                args.e.toolTip = "Arrived";
            }
            break;

        case "CheckedOut":
            args.e.barColor = "gray";
            args.e.toolTip = "Checked out";
            break;

        default:
            args.e.toolTip = "Undefined status";
            break;
    }

    args.e.html = args.e.html + "<br /><span style='color:gray'>" + args.e.toolTip + "</span>";

    var paid = args.e.paid;
    var paidColor = "#aaaaaa";

    args.e.areas = [
        { bottom: 10, right: 4, html: "<div style='color:" + paidColor + "; font-size: 8pt;'>Paid: " + paid + "%</div>", v: "Visible"},
        { left: 4, bottom: 8, right: 4, height: 2, html: "<div style='background-color:" + paidColor + "; height: 100%; width:" + paid + "%'></div>", v: "Visible" }
    ];
};

function loadResources() {
    $.post("backend_rooms.php",
        { capacity: $("#filter").val() },
        function(data) {
            dp.resources = data;
            dp.update();
        },
        "json"
    );
}

function loadEvents() {
    var start = dp.visibleStart();
    var end = dp.visibleEnd();

    $.post("backend_events.php",
        {
            start: start.toString(),
            end: end.toString()
        },
        function(data) {
            dp.events.list = data;
            dp.update();
        },
        "json"
    );
}

dp.onTimeRangeSelected = function(args) {
    var modal = new DayPilot.Modal();
    modal.closed = function() {
        dp.clearSelection();

        var data = this.result;
        if (data && data.result === "OK") {
            loadEvents();
        }
    };
    modal.showUrl("new.php?start=" + args.start + "&end=" + args.end + "&resource=" + args.resource);
};

dp.onEventClick = function(args) {
    var modal = new DayPilot.Modal();
    modal.closed = function() {
        var data = this.result;
        if (data && data.result === "OK") {
            loadEvents();
        }
    };
    modal.showUrl("edit.php?id=" + args.e.id());
};

dp.onEventMoved = function(args) {
    $.post("backend_move.php",
        {
            id: args.e.id(),
            newStart: args.newStart.toString(),
            newEnd: args.newEnd.toString(),
            newResource: args.newResource
        },
        function(data) {
            if (data.result === "Error") {
                dp.message(data.message);
                loadEvents();
                return;
            }
            dp.message(data.message);
            loadEvents();
        },
        "json"
    );
};

dp.onEventDeleted = function(args) {
    $.post("backend_delete.php",
        {
            id: args.e.id()
        },
        function(data) {
            dp.message(data.message);
            loadEvents();
        },
        "json"
    );
};

$(document).ready(function() {
    $("#filter").change(function() {
        loadResources();
    });

    $("#btnRoomNew").click(function() {
        var modal = new DayPilot.Modal();
        modal.closed = function() {
            var data = this.result;
            if (data && data.result === "OK") {
                loadResources();
            }
        };
        modal.showUrl("room_new.php");
    });
});

dp.init();
loadResources();
loadEvents();
</script>

</body>
</html>