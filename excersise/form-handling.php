<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="includes" method="post">
        <label for="firstname">firstname?</label >
        <input id ="firstname" type="text" type = "text" name = "firstname" placeholder = "firstname..." required>

        <label for="lastname">lastname?</label>
        <input id ="lastname" type="text" type = "text" name = "lastname" placeholder = "lastname..." required>

        <label for="favoritepet">favoritepet?</label>
        <select id="favoritepet" name="favoritepet" required>
            <option value="none">none</option>
            <option value="dog">dog</option>
            <option value="cat">cat</option>
            <option value="bird">bird</option>
        </select>
        <button type = "submit">submit</button required>
    </form>
</body>
</html>