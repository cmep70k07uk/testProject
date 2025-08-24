<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lead Form</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body>
<nav>
    <a href="{{ route('lead.form') }}">Form</a> |
    <a href="{{ route('lead.list') }}">Lead List</a>
</nav>
<h1>Send Lead</h1>

<form id="leadForm">
    <label>First Name:</label>
    <input type="text" name="firstName" required><br>

    <label>Last Name:</label>
    <input type="text" name="lastName" required><br>

    <label>Email:</label>
    <input type="email" name="email" required><br>

    <label>Phone:</label>
    <input type="text" name="phone" required><br>

    <button type="submit">Send</button>
</form>

<div id="response"></div>

<script>
    const form = document.getElementById('leadForm');
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        axios.post('/submit-lead', data)
            .then(response => {
                document.getElementById('response').innerText = JSON.stringify(response.data, null, 2);
            })
            .catch(error => {
                if (error.response) {
                    document.getElementById('response').innerText = JSON.stringify(error.response.data, null, 2);
                } else {
                    document.getElementById('response').innerText = 'Error sending request';
                }
            });
    });
</script>
</body>
</html>
