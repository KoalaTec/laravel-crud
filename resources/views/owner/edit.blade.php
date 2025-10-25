<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>
  <body>
<form method="post" action="{{route('owner.update', $edit->id)}}">
  @csrf
  <div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label"> name</label>
  <input type="text" value="{{$edit->name}}" class="form-control"name="name" id="exampleFormControlInput1">
  @error('name')
  <span class="text-danger">{{$message}}</span>
  @enderror
</div>
<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label"> surname</label>
  <input type="text"  value="{{$edit->surname}}" class="form-control" name="surname" id="exampleFormControlInput1" >
  @error('surname')
  <span class="text-danger">{{$message}}</span>
  @enderror
</div>

<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">email</label>
  <input type="email"  value="{{$edit->email}}" class="form-control" name="email" id="exampleFormControlInput1" >
  @error('email')
  <span class="text-danger">{{$message}}</span>
  @enderror
</div>

<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">phone</label>
  <input type="tel"  value="{{$edit->phone}}" class="form-control" name="phone" id="exampleFormControlInput1" >
  @error('phone')
  <span class="text-danger">{{$message}}</span>
  @enderror
</div>

<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">description</label>
  <input type="text"  value="{{$edit->description}}" class="form-control" name="description" id="exampleFormControlInput1" >
  @error('description')
  <span class="text-danger">{{$message}}</span>
  @enderror
</div>
<input type="submit" class="btn btn-primary"  >

</form>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>