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
<form action="{{route('bank-add')}}" method="post" enctype="multipart/form-data">
    @csrf
<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">Name address</label>
  <input type="text" class="form-control" id="exampleFormControlInput1"  name="name">
  @error('name')
  <span class="text-danger">{{$message}}</span>
  @enderror
</div>

<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">surname address</label>
  <input type="text" class="form-control" id="exampleFormControlInput1"  name="surname">
  @error('surname')
  <span class="text-danger">{{$message}}</span>
  @enderror
</div>
<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">email address</label>
  <input type="email" class="form-control" id="exampleFormControlInput1"  name="email">
  @error('email')
  <span class="text-danger">{{$message}}</span>
  @enderror
</div>

<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">phone address</label>
  <input type="text" class="form-control" id="exampleFormControlInput1"  name="phone">
  @error('phone')
  <span class="text-danger">{{$message}}</span>
  @enderror
</div>

<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">balance address</label>
  <input type="text" class="form-control" id="exampleFormControlInput1"  name="balance">
  @error('balance')
  <span class="text-danger">{{$message}}</span>
  @enderror
</div>

<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">image address</label>
  <input type="file" class="form-control" id="exampleFormControlInput1"  name="image">
  @error('image')
  <span class="text-danger">{{$message}}</span>
  @enderror
</div>

  <input type="submit" class="btn btn-primary">

</form>
</body> 
</html>


