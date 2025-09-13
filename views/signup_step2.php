<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Step 2</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="login-container">
        <form action="/" method="post">
            <h2>Select Package</h2>
            <input type="hidden" name="page" value="signup_step3">
            <div class="input-group">
                <label for="package">Internet Package</label>
                <select id="package" name="package" required>
                    <option value="" disabled selected>-- Select a Package --</option>
                    <option value="500">10 Mbps - 500 BDT/month</option>
                    <option value="800">20 Mbps - 800 BDT/month</option>
                    <option value="1200">30 Mbps - 1200 BDT/month</option>
                </select>
            </div>
            <button type="submit">Next</button>
        </form>
    </div>
</body>
</html>