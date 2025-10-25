<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>
  <body>
  <table class="table">
  <thead>
    <tr>
      
      <th scope="col">First name</th>
      <th scope="col">surname</th>
      <th scope="col">email</th>
      <th scope="col">phone</th>
      <th scope="col">description</th>
    </tr>
  </thead>
  <tbody>
    @foreach($alls as $all)
    <tr>
      <td>{{$all->name}}</td>
      <td>{{$all->surname}}</td>
      <td>{{$all->email}}</td>
      <td>{{$all->phone}}</td>
      <td>{{$all->description}}</td>
      <td><a href="{{route('ower.edit', $all->id)}}">Edit</a></td>
      <td><a href="{{route('ower.delete', $all->id)}}">delete</a></td>
    </tr>
    @endforeach
    
  </tbody>
</table>
</body>