<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="login-container">
        <form action="/" method="post">
            <h2>Sign Up - Step 1</h2>
            <input type="hidden" name="page" value="signup_step2">
            <div class="input-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="input-group">
                <label for="address">Address</label>
                <input type="text" id="address" name="address" required>
            </div>
            <div class="input-group">
                <label for="phone">Mobile Number</label>
                <input type="text" id="phone" name="phone" required>
            </div>
            <div class="input-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="input-group">
                <label for="coords">GPS Coordinates</label>
                <input type="text" id="coords" name="coords" placeholder="e.g., 23.777176, 90.399452" required>
            </div>
            <button type="submit">Next</button>
        </form>
    </div>
</body>
</html>