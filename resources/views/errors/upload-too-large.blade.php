<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Upload too large | MediFind</title>
    <link rel="stylesheet" href="{{ asset('css/medifind.css') }}">
</head>
<body>
<div class="mf-auth-single">
    <div class="mf-auth-card" style="text-align:center">
        <h1 class="mf-h1">The files are too large</h1>
        <p class="mf-lead">
            The server could not accept the upload. Please choose a PDF, JPG or PNG file of
            2 MB or less for each license document and submit the form again.
        </p>
        <a class="mf-button" href="{{ $back }}">Go back to the form</a>
    </div>
</div>
</body>
</html>
