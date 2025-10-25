<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body>
<form action="{{route('update', $edit->id)}}" method="post">
    @csrf
<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">Name address</label>
  <input type="text" class="form-control" id="exampleFormControlInput1"  name="name" value="{{$edit->name}}">
</div>

<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">surname address</label>
  <input type="text" class="form-control" id="exampleFormControlInput1"  name="surname"  value="{{$edit->surname}}">
</div>
<div class="mb-3">
  <label for="exampleFormControlTextarea1" class="form-label">Example textarea</label>
  <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="about_you"  value="">{{$edit->about_you}}</textarea>
</div>

<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">Email address</label>
  <input type="email" class="form-control" id="exampleFormControlInput1"  name="email"  value="{{$edit->email}}">
</div>

  <input type="submit" class="btn btn-primary">

</form>
</body> 
</html>