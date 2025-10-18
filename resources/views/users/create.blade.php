@extends('layouts.master')
@section('title','New User')
@section('content')

<div class="container">
<form action="{{route('save.user')}}" method="POST">
    @csrf
  <div class="form-group">
    <label >Name - {{session()->get('user_id')}}</label>
    <input type="text" name="name"  class="form-control @error('name') is-invalid @enderror" id="exampleInputEmail1" placeholder="name">
    @error('name') 
      <p class="alert alert-danger">{{$message}}</p>
    @enderror
  </div>
  <div class="form-group">
    <label >Email</label>
    <input type="email" name="email" class="form-control" id="exampleInputPassword1" placeholder="email">
    @error('email') 
      <p class="alert alert-danger">{{$message}}</p>
    @enderror
  </div>

    <div class="form-group">
    <label >Date Of Birth</label>
    <input type="text" name="date_of_birth" class="form-control" id="exampleInputPassword1" placeholder="dob">
  </div>
<p> </p>

 <div class="form-group">
    <label >Status</label>
  <select class="form-control" name="status" id="status">
    <option value="1">Active</option>
    <option value="0">Inactive</option>  
  </select>
  </div>
<p> </p>
  <button type="submit" class="btn btn-primary">Submit</button>
</form>
</div>
@endsection