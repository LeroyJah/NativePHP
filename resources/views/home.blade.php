<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="{{ asset('/css/styles.css') }}">
</head>
<body>
    <div>
        {{ "hello world" }}
    </div>
    <div>
        <div style="width:20px; height:20p; background-color: red;">
            {}
        </div>
    </div>
    <livewire:flip-card/>
    Reaching 100 grants a special prize
    <livewire:homeButton/>
</body>
</html>