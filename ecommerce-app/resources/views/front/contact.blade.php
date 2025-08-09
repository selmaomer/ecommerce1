@extends('front.app')
@section('content')
<div class="container">
    <div class="row">
        <div class="col-8 mx-auto">
            <h1 class=text-center mb-5 mt-5>contact Page</h1>
            <form   class="form border p-3" action="{{'send-message'}}" method="Post">
                @csrf
                @if($errors->any())
               @foreach ($errors->all() as $error)
       <div class="alert alert-danger p-1">
           {{ $error }}
      </div>
      @endforeach
     @endif
          @if(session('success'))
          <div class="alert alert-success p-1">
            {{session('success')}}
          </div>
          @endif
            <div class="mb-3">
                <label> Name</label>
                <input type="text" name="name" class="form-control" id="">
        </div>
          <div class="mb-3">
                <label> Email</label>
                <input type="text" name="email" class="form-control" id="">
        </div>
        <div class="mb-3">
                <label> Message</label>
                <textarea  name="message" class="form-control" id=""></textarea>
        </div>
        <div class="mb-3">
               

                <input type="submit" value="sendMessage"   class="form-control btn btn-primary" id="">
        </div>
            </form>
    </div>
</div>
@endsection