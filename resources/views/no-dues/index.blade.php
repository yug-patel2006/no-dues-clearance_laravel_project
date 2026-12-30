@extends('layouts.app')
@section('title', 'All Records')
@section('content')
<div class="heading"><div><h1>No-Dues Records</h1><div class="sub">Create, view, update and delete student clearance records.</div></div><a class="btn" href="{{ route('no-dues.create') }}">＋ Add New Record</a></div>
<div class="stats">
    <div class="stat"><div class="stat-label">TOTAL REQUESTS</div><div class="stat-value">{{ $stats['total'] }}</div><div class="stat-note">All submitted records</div></div>
    <div class="stat"><div class="stat-label">PENDING</div><div class="stat-value">{{ $stats['pending'] }}</div><div class="stat-note">Awaiting clearance</div></div>
    <div class="stat"><div class="stat-label">CLEARED</div><div class="stat-value">{{ $stats['cleared'] }}</div><div class="stat-note">Successfully cleared</div></div>
    <div class="stat"><div class="stat-label">REJECTED</div><div class="stat-value">{{ $stats['rejected'] }}</div><div class="stat-note">Needs correction / review</div></div>
    <div class="stat"><div class="stat-label">PENDING AMOUNT</div><div class="stat-value" style="font-size:23px">₹{{ number_format((float)$stats['pending_amount'], 2) }}</div><div class="stat-note">Outstanding dues amount</div></div>
</div>
<div class="panel">
    <div class="section-title">Clearance register</div>
    <form class="filters" method="GET" action="{{ route('no-dues.index') }}">
        <input name="search" value="{{ request('search') }}" maxlength="100" placeholder="Search name, enrollment or department">
        <select name="status"><option value="">All statuses</option>@foreach(['Pending','Cleared','Rejected'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ $s }}</option>@endforeach</select>
        <button class="btn" type="submit">Search</button><a class="btn gray" href="{{ route('no-dues.index') }}">Reset</a>
    </form>
    <div class="table-wrap"><table>
        <thead><tr><th>#</th><th>Student</th><th>Enrollment No.</th><th>Department</th><th>Dues Type</th><th>Amount</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($noDues as $record)
        <tr>
            <td>{{ $noDues->firstItem()+$loop->index }}</td><td><strong>{{ $record->student_name }}</strong><br><span class="sub">{{ $record->email }}</span></td>
            <td>{{ $record->enrollment_no }}</td><td>{{ $record->department }}<br><span class="sub">Sem {{ $record->semester }}</span></td>
            <td>{{ $record->dues_type }}</td><td>₹{{ number_format((float)$record->amount,2) }}</td>
            <td><span class="pill {{ $record->status }}">{{ $record->status }}</span></td>
            <td><div class="actions"><a class="btn green" href="{{ route('no-dues.show',$record) }}">View</a><a class="btn" href="{{ route('no-dues.edit',$record) }}">Edit</a>
                <form method="POST" action="{{ route('no-dues.destroy',$record) }}" onsubmit="return confirm('Delete this record?')">@csrf @method('DELETE')<button class="btn red" type="submit">Delete</button></form>
            </div></td>
        </tr>
        @empty<tr><td colspan="8" style="text-align:center;padding:30px;color:#64748b">No records found. Click “Add New Record” to create one.</td></tr>@endforelse
        </tbody>
    </table></div>
    <div class="pagination">{{ $noDues->links() }}</div>
</div>
@endsection
