@extends('layouts.app')
@section('title','Add Record')
@section('content')
<div class="heading"><div><h1>Add No-Dues Record</h1><div class="sub">Enter student and clearance information.</div></div><a class="btn gray" href="{{ route('no-dues.index') }}">Back to List</a></div>
<div class="panel"><form method="POST" action="{{ route('no-dues.store') }}">@csrf @include('no-dues._form')<button class="btn" type="submit">Save Record</button> <a class="btn gray" href="{{ route('no-dues.index') }}">Cancel</a></form></div>
@endsection
