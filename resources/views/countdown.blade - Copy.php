<!-- resources/views/countdown.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Countdown Timer</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <h1 class="text-center mb-5">We'll be back soon!</h1>

    <!-- Countdown Timer -->
    <div id="countdown" class="row justify-content-center text-center">
        <div class="col-auto">
            <div class="card shadow p-3 mb-3">
                <div class="card-body">
                    <h2 class="card-title display-5" id="days">--</h2>
                    <p class="card-text">Days</p>
                </div>
            </div>
        </div>
        <div class="col-auto">
            <div class="card shadow p-3 mb-3">
                <div class="card-body">
                    <h2 class="card-title display-5" id="hours">--</h2>
                    <p class="card-text">Hours</p>
                </div>
            </div>
        </div>
        <div class="col-auto">
            <div class="card shadow p-3 mb-3">
                <div class="card-body">
                    <h2 class="card-title display-5" id="minutes">--</h2>
                    <p class="card-text">Minutes</p>
                </div>
            </div>
        </div>
        <div class="col-auto">
            <div class="card shadow p-3 mb-3">
                <div class="card-body">
                    <h2 class="card-title display-5" id="seconds">--</h2>
                    <p class="card-text">Seconds</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Countdown Finished Message -->
    <div id="finished-message" class="text-center mt-5 alert alert-success d-none">
        The event has started!
    </div>
</div>

<!-- Countdown Timer Script -->
<script>
    const targetDate = new Date("{{ $targetDate }}").getTime();

    const countdownInterval = setInterval(function() {
        const now = new Date().getTime();
        const distance = targetDate - now;

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        document.getElementById("days").textContent = days;
        document.getElementById("hours").textContent = hours;
        document.getElementById("minutes").textContent = minutes;
        document.getElementById("seconds").textContent = seconds;

        if (distance < 0) {
            clearInterval(countdownInterval);
            document.getElementById("countdown").style.display = "none";
            document.getElementById("finished-message").classList.remove("d-none");
        }
    }, 1000);
</script>

<!-- Bootstrap 5 JS (optional, if you plan to use Bootstrap JS components) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
