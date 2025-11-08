@extends('layouts.app')

@section('title', 'Manage Holidays & Working Days')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1>Manage Holidays & Working Days</h1>
    </div>
</div>

<div class="row">
    <!-- Add Holiday Form -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Add Holiday</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('holidays.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="holidayDate" class="form-label">Date</label>
                        <input type="date" class="form-control" id="holidayDate" name="date" required>
                    </div>
                    <div class="mb-3">
                        <label for="holidayDescription" class="form-label">Description (Optional)</label>
                        <input type="text" class="form-control" id="holidayDescription" name="description" placeholder="E.g., New Year's Day">
                    </div>
                    <button type="submit" class="btn btn-primary">Add Holiday</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Add Working Saturday Form -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Add Working Saturday</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('working-saturdays.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="saturdayDate" class="form-label">Saturday Date</label>
                        <input type="date" class="form-control" id="saturdayDate" name="date" required>
                    </div>
                    <div class="mb-3">
                        <label for="saturdayDescription" class="form-label">Description (Optional)</label>
                        <input type="text" class="form-control" id="saturdayDescription" name="description" placeholder="E.g., Working Saturday">
                    </div>
                    <button type="submit" class="btn btn-success">Add Working Saturday</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Holidays List -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Holidays</h5>
            </div>
            <div class="card-body">
                @if(count($holidays) > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($holidays as $holiday)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($holiday['date'])->format('D, M j, Y') }}</td>
                                        <td>{{ $holiday['description'] ?? 'No description' }}</td>
                                        <td>
                                            <form action="{{ route('holidays.destroy', $holiday['date']) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to remove this holiday?')">
                                                    <i class="bi bi-trash"></i> Remove
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p>No holidays have been added yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Working Saturdays List -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Working Saturdays</h5>
            </div>
            <div class="card-body">
                @if(count($workingSaturdays) > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($workingSaturdays as $saturday)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($saturday['date'])->format('D, M j, Y') }}</td>
                                        <td>{{ $saturday['description'] ?? 'Working Saturday' }}</td>
                                        <td>
                                            <form action="{{ route('working-saturdays.destroy', $saturday['date']) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to remove this working Saturday?')">
                                                    <i class="bi bi-trash"></i> Remove
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p>No working Saturdays have been added yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Set the date input to today's date by default
    document.addEventListener('DOMContentLoaded', function() {
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('holidayDate').value = today;
        
        // For the working Saturday date picker, find the next Saturday
        const nextSaturday = new Date();
        const daysUntilSaturday = (6 - nextSaturday.getDay() + 7) % 7 || 7;
        nextSaturday.setDate(nextSaturday.getDate() + daysUntilSaturday);
        const nextSaturdayStr = nextSaturday.toISOString().split('T')[0];
        document.getElementById('saturdayDate').value = nextSaturdayStr;
    });
</script>
@endpush
@endsection
