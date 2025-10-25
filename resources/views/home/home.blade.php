<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>
  <body>
<form method="post" action="{{route('home.input')}}" enctype="multipart/form-data">
  @csrf
  <div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label"> home title</label>
  <input type="text" class="form-control"name="home_title" id="exampleFormControlInput1">
  @error('home_title')
  <span class="text-danger">{{$message}}</span>
  @enderror
</div>
<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label"> home description</label>
  <input type="text" class="form-control" name="home_description" id="exampleFormControlInput1" >
  @error('home_description')
  <span class="text-danger">{{$message}}</span>
  @enderror
</div>

<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">image</label>
  <input type="file" class="form-control" name="image" id="exampleFormControlInput1" >
  @error('image')
  <span class="text-danger">{{$message}}</span>
  @enderror
</div>


<input type="submit" class="btn btn-primary"  >

</form>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>