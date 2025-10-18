@extends('layouts.master')
@section('title','New User')
@section('content')
<div class="container">
<form action="{{ route('update.user') }}" method="POST">
    @csrf
    <input type="hidden" name="user_id" value="{{encrypt($user->user_id)}}">
  <div class="form-group">
    <label >Name</label>
    <input type="text" name= "name" value="{{ $user->name}}" class="form-control" id="exampleInputEmail1" placeholder="name">
    
  </div>
  <div class="form-group">
    <label >Email</label>
    <input type="email" name="email" value="{{ $user->email }}" class="form-control" id="exampleInputPassword1" placeholder="email">
  </div>

    <div class="form-group">
    <label >Date Of Birth</label>
    <input type="text" name="date_of_birth" value="{{ $user->date_of_birth_formatted  }}" class="form-control" id="exampleInputPassword1" placeholder="dob">
  </div>
<p> </p>

 <div class="form-group">
    <label >Status</label>
  <select class="form-control" name="status" id="status">
    <option value="1" @if ($user->status=="1") selected="selected") @endif >Active</option>
    <option value="0" @if ($user->status=="0") selected="selected") @endif>Inactive</option>  
  </select>
  </div>
<p> </p>
  <button type="submit" class="btn btn-primary">Submit</button>
</form>
</div>
@endsection