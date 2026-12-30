@extends('layouts.app')
@section('title','View Record')
@section('content')
<div class="heading"><div><h1>Clearance Details</h1><div class="sub">Full information for {{ $noDue->student_name }}.</div></div><div><a class="btn" href="{{ route('no-dues.edit',$noDue) }}">Edit Record</a> <a class="btn gray" href="{{ route('no-dues.index') }}">Back</a></div></div>
<div class="panel"><div class="detail">
<div><b>Student Name</b>{{ $noDue->student_name }}</div><div><b>Enrollment Number</b>{{ $noDue->enrollment_no }}</div>
<div><b>Department</b>{{ $noDue->department }}</div><div><b>Semester</b>{{ $noDue->semester }}</div>
<div><b>Email</b>{{ $noDue->email ?: 'Not provided' }}</div><div><b>Dues Type</b>{{ $noDue->dues_type }}</div>
<div><b>Amount</b>₹{{ number_format((float)$noDue->amount,2) }}</div><div><b>Status</b><span class="pill {{ $noDue->status }}">{{ $noDue->status }}</span></div>
<div style="grid-column:1/-1"><b>Remarks</b>{{ $noDue->remarks ?: 'No remarks' }}</div>
<div><b>Created</b>{{ $noDue->created_at->format('d M Y, h:i A') }}</div><div><b>Last Updated</b>{{ $noDue->updated_at->format('d M Y, h:i A') }}</div>
</div></div>
@endsection
