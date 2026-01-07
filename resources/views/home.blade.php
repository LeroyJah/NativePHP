<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="{{ asset('/css/styles.css') }}">
</head>
<body>
    <div style="display: flex; flex-direction: column; width: 100%; justify-content: center; margin-top: 20px;">
        <div style="width: fit-content; align-items: center;">
            {{ "hello world" }}
        </div>
        <div>
            <div style="width:20px; height:20p; background-color: red;">
                {}
            </div>
        </div>
        <div style="display: flex; justify-content: center;">
            <livewire:flip-card/>
        </div>
        <div style="display: flex; justify-content: center;">
            Reach 99 to get a special prize!
        </div>
        <div style="display: flex; justify-content: center;">
            <livewire:homeButton/>
        </div>
    </div>
</body>
</html>