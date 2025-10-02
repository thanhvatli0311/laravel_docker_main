<!DOCTYPE html>
<html>
<head>
<title>Get Time</title>
</head>
<body>
<h1> Now is: <?php echo $time;?></h1>
@if($value)
<h1> {{ $value }}</h1>
@else
<h1> No value </h1>
@endif
</body>
</html>