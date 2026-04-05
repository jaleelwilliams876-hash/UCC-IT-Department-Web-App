 <!DOCTYPE html>
<html>
<head>
    <title>UCC IT App</title>

    <link rel="manifest" href="/manifest.json">

    <style>
        body {
            background-color: #FFD700; /* UCC Yellow */
            font-family: Arial, sans-serif;
            text-align: center;
            margin: 0;
        }

        h1 {
            background-color: #0033A0; /* UCC Blue */
            color: white;
            padding: 20px;
            margin: 0;
        }

        ul {
            list-style: none;
            padding: 0;
            margin-top: 40px;
        }

        li {
            margin: 15px 0;
        }

        a {
            text-decoration: none;
            background-color: white;
            color: #0033A0;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: bold;
            display: inline-block;
        }

        a:hover {
            background-color: #0033A0;
            color: white;
        }

        img {
            margin-top: 20px;
            width: 120px;
        }
    </style>

</head>

<body>

    <!--  LOGO -->
    <img src="/images/logo.png" alt="UCC Logo">

    <h1>Welcome to UCC IT Department</h1>

    <ul>
        <li><a href="/directory">Faculty/Staff Directory</a></li>
        <li><a href="/courses">Courses</a></li>
        <li><a href="/admissions">Admissions</a></li>
        <li><a href="/social">Social Media</a></li>
    </ul>

    <script>
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/serviceworker.js')
        .then(function() {
            console.log('Service Worker Registered');
        });
    }
    </script>

</body>
</html>