var old_data = '';
var timer = null;
var categoryChartInstance = null;
var timelineChartInstance = null;
var current_jwt_token = '';

function Listener() {
    $.post("receiver.php", { "send_me_result": "" }, function (data) {
        if (data != "") {
            if (data.includes("Image")) {
                show_notif("Image Telemetry Captured", 'Path : ' + data.slice(26), true);
            }
            else if (data.includes("Audio")) {
                show_notif("Audio Capture Saved", 'Path : ' + data.slice(26), false);
            }
            else if (data.includes("Google Map")) {
                show_notif("Location Coordinates Acquired", data.slice(18), true);
            }

            old_data += data + "\n-------------------------\n";
            $("#result").val(old_data);
            var textarea = document.getElementById('result');
            if (textarea) {
                textarea.scrollTop = textarea.scrollHeight;
            }
            fetchAnalytics();
        }
    });
}

function show_notif(msg, path, status) {
    var btn_text = 'Open File';
    var notif_timer = 5000;
    var type_notif = "success";

    if (msg.includes("Google Map")) {
        btn_text = "View Map";
        notif_timer = 0;
    }

    GrowlNotification.notify({
        title: msg,
        description: path,
        type: type_notif,
        closeTimeout: notif_timer,
        showProgress: true,
        showButtons: status,
        buttons: {
            action: {
                text: btn_text,
                callback: function () {
                    window.open(path.replace("Path : ", ""), 'popUpWindow', 'height=640,width=640,left=1000,top=300,resizable=yes,scrollbars=yes,toolbar=yes,menubar=no,location=no,directories=no,status=yes');
                }
            },
            cancel: {
                text: 'Dismiss',
                callback: function () { }
            }
        }
    });
}

function getRandomInt(max) {
    return Math.floor(Math.random() * max);
}

function saveTextAsFile(textToWrite, fileNameToSaveAs) {
    if (!textToWrite) return;
    var textFileAsBlob = new Blob([textToWrite], { type: 'text/plain' });
    var downloadLink = document.createElement("a");
    downloadLink.download = "ClickBreaker_" + getRandomInt(10000) + "_" + fileNameToSaveAs;
    if (window.webkitURL != null) {
        downloadLink.href = window.webkitURL.createObjectURL(textFileAsBlob);
    }
    else {
        downloadLink.href = window.URL.createObjectURL(textFileAsBlob);
        downloadLink.style.display = "none";
        document.body.appendChild(downloadLink);
    }
    downloadLink.click();
}

function check_new_version() {
    $.get("Settings.json", function (data) {
        console.log("Click Breaker v2.0 Active");
    });
}

function copy_api_jwt() {
    if (current_jwt_token) {
        navigator.clipboard.writeText(current_jwt_token);
        Swal.fire({
            icon: 'success',
            title: 'JWT Bearer Token Copied!',
            text: current_jwt_token.substring(0, 40) + '...',
            timer: 2000,
            showConfirmButton: false,
            background: '#0f172a',
            color: '#f8fafc'
        });
    }
}

function fetchAnalytics() {
    $.get("analytics_api.php", function (data) {
        if (data && data.status === "success") {
            $("#val-total-captures").text(data.total_captures);
            $("#val-active-modules").text(data.active_modules);
            if (data.jwt_token) {
                current_jwt_token = data.jwt_token;
            }

            // Update Donut Chart
            if (data.categories) {
                var catLabels = Object.keys(data.categories);
                var catData = Object.values(data.categories);

                if (!categoryChartInstance) {
                    var ctx = document.getElementById('categoryChart').getContext('2d');
                    categoryChartInstance = new Chart(ctx, {
                        type: 'doughnut',
                        data: {
                            labels: catLabels,
                            datasets: [{
                                data: catData,
                                backgroundColor: ['#06b6d4', '#8b5cf6', '#10b981', '#f59e0b'],
                                borderWidth: 0
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: { position: 'bottom', labels: { color: '#94a3b8', font: { family: 'Outfit' } } }
                            }
                        }
                    });
                } else {
                    categoryChartInstance.data.labels = catLabels;
                    categoryChartInstance.data.datasets[0].data = catData;
                    categoryChartInstance.update();
                }
            }

            // Update Timeline Chart
            if (data.timeline) {
                var times = data.timeline.map(t => t.time);
                var hits = data.timeline.map(t => t.hits);

                if (!timelineChartInstance) {
                    var ctxLine = document.getElementById('timelineChart').getContext('2d');
                    timelineChartInstance = new Chart(ctxLine, {
                        type: 'line',
                        data: {
                            labels: times,
                            datasets: [{
                                label: 'Capture Rate',
                                data: hits,
                                borderColor: '#06b6d4',
                                backgroundColor: 'rgba(6, 182, 212, 0.1)',
                                fill: true,
                                tension: 0.4
                            }]
                        },
                        options: {
                            responsive: true,
                            scales: {
                                x: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                                y: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(255,255,255,0.05)' } }
                            },
                            plugins: {
                                legend: { display: false }
                            }
                        }
                    });
                } else {
                    timelineChartInstance.data.labels = times;
                    timelineChartInstance.data.datasets[0].data = hits;
                    timelineChartInstance.update();
                }
            }
        }
    });
}

$(document).ready(function () {
    fetchAnalytics();
    setInterval(fetchAnalytics, 6000);

    $.post("list_templates.php", function (data) {
        try {
            var modules = (typeof data === "string") ? JSON.parse(data) : data;
            $("#links").empty();

            for (let i = 0; i < modules.length; i++) {
                let mod = modules[i];
                let modName = mod.name || mod;
                let modPath = mod.path || ("templates/" + modName + "/index.html");
                let modType = mod.type || "built-in";

                let displayName = modName.replace(/_/g, " ").replace(/\b\w/g, c => c.toUpperCase());
                let link = "http://" + location.host + "/" + modPath;
                let typeBadge = modType === "custom-plugin" 
                    ? `<span class="badge bg-purple bg-opacity-20 text-purple" style="background: rgba(139, 92, 246, 0.2); color: #a78bfa; font-size: 0.7rem;">Custom Plugin</span>` 
                    : `<span class="badge bg-info bg-opacity-20 text-info" style="font-size: 0.7rem;">Module</span>`;

                let cardHtml = `
                <div class="col-12 mb-3">
                    <div class="template-card">
                        <div class="template-title d-flex align-items-center justify-content-between">
                            <span><i class="fa-solid fa-cube text-info me-2"></i> ${displayName}</span>
                            ${typeBadge}
                        </div>
                        <div class="input-group">
                            <input type="text" class="form-control input-link-cb" value="${link}" readonly>
                            <button class="btn btn-copy-cb cp-btn" type="button" title="Copy Endpoint URL">
                                <i class="fa-solid fa-copy me-1"></i> Copy
                            </button>
                        </div>
                    </div>
                </div>`;

                $("#links").append(cardHtml);
            }
        } catch (e) {
            console.error("Failed to parse modules JSON:", e);
        }
    });

    setTimeout(function () {
        $(document).on('click', '.cp-btn', function () {
            var node = $(this).closest('.input-group').find('input').val();
            navigator.clipboard.writeText(node);
            Swal.fire({
                icon: 'success',
                title: 'Endpoint URL Copied!',
                text: node,
                timer: 1500,
                showConfirmButton: false,
                background: '#0f172a',
                color: '#f8fafc'
            });
        });

        timer = setInterval(Listener, 2000);

        $("#btn-listen").click(function () {
            let btn = $(this);
            let state = btn.attr("data-state");

            if (state == "running") {
                clearInterval(timer);
                btn.attr("data-state", "stopped");
                btn.removeClass("btn-listen-active").addClass("btn-clear");
                btn.html('<i class="fa-solid fa-circle-pause"></i> <span>Listener Paused &bull; Press to Resume</span>');
            } else {
                timer = setInterval(Listener, 2000);
                btn.attr("data-state", "running");
                btn.removeClass("btn-clear").addClass("btn-listen-active");
                btn.html('<i class="fa-solid fa-satellite-dish"></i> <span>Listener Active &bull; Press to Pause</span>');
            }
        });
    }, 500);
});

$("#btn-clear").click(function () {
    $("#result").val("");
    old_data = "";
});