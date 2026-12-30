@extends('layouts.app')
@section('title','Edit Record')
@section('content')
<div class="heading"><div><h1>Edit No-Dues Record</h1><div class="sub">Update the student clearance information.</div></div><a class="btn gray" href="{{ route('no-dues.index') }}">Back to List</a></div>
<div class="panel"><form method="POST" action="{{ route('no-dues.update',$noDue) }}">@csrf @method('PUT') @include('no-dues._form')<button class="btn" type="submit">Update Record</button> <a class="btn gray" href="{{ route('no-dues.index') }}">Cancel</a></form></div>
@endsection
