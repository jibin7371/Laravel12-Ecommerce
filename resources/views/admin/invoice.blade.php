<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <center>
       customer name: {{$data->user->name}}<br><br><br>
       customer phone: {{$data->receiver_phone}}<br><br><br>
       customer address: {{$data->receiver_address}}<br><br><br>
       product name: {{$data->product->product_title}}<br><br><br>
       product price: {{$data->product->product_price}}<br><br><br>
       total price: {{$data->product->product_price}}<br><br><br>
    </center>
</body>
</html>