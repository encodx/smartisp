<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Step 3</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="login-container">
        <form action="/" method="post">
            <h2>Hardware</h2>
            <input type="hidden" name="page" value="signup_step4">
            <div class="input-group">
                <label>Do you have an ONU?</label>
                <input type="radio" id="onu_yes" name="onu" value="yes" checked> <label for="onu_yes">Yes</label>
                <input type="radio" id="onu_no" name="onu" value="no"> <label for="onu_no">No, I want to buy one</label>
            </div>
             <div class="input-group" id="onu_options" style="display: none;">
                <label for="onu_model">ONU Model</label>
                <select id="onu_model" name="onu_model">
                    <option value="1500">Basic ONU - 1500 BDT</option>
                    <option value="2500">Advanced ONU - 2500 BDT</option>
                </select>
            </div>
            <div class="input-group">
                <label>Do you have a Router?</label>
                <input type="radio" id="router_yes" name="router" value="yes" checked> <label for="router_yes">Yes</label>
                <input type="radio" id="router_no" name="router" value="no"> <label for="router_no">No, I want to buy one</label>
            </div>
            <div class="input-group" id="router_options" style="display: none;">
                <label for="router_model">Router Model</label>
                <select id="router_model" name="router_model">
                    <option value="2000">Basic Router - 2000 BDT</option>
                    <option value="3500">Advanced Router - 3500 BDT</option>
                </select>
            </div>
            <button type="submit">Next</button>
        </form>
        <script>
            const onuNo = document.getElementById('onu_no');
            const onuYes = document.getElementById('onu_yes');
            const onuOptions = document.getElementById('onu_options');
            onuNo.addEventListener('change', () => {
                if (onuNo.checked) {
                    onuOptions.style.display = 'block';
                }
            });
            onuYes.addEventListener('change', () => {
                if (onuYes.checked) {
                    onuOptions.style.display = 'none';
                }
            });

            const routerNo = document.getElementById('router_no');
            const routerYes = document.getElementById('router_yes');
            const routerOptions = document.getElementById('router_options');
            routerNo.addEventListener('change', () => {
                if (routerNo.checked) {
                    routerOptions.style.display = 'block';
                }
            });
            routerYes.addEventListener('change', () => {
                if (routerYes.checked) {
                    routerOptions.style.display = 'none';
                }
            });
        </script>
    </div>
</body>
</html>