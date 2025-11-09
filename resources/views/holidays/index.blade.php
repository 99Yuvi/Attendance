@extends('layouts.app')

@section('title', 'Manage Holidays & Working Days')

@section('content')
<div class="container-fluid">
    <div class="row mb-5">
        <div class="col-12">
            <h1 class="display-5 text-dark fw-bold border-bottom pb-2">📅 Manage Calendar Events</h1>
            <p class="lead text-muted">Use this panel to add/remove company holidays and designate working Saturdays.</p>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-lg-6">
            <div class="card shadow-sm border-primary h-100">
                <div class="card-header bg-primary text-white d-flex align-items-center">
                    <i class="bi bi-calendar-x-fill me-2 fs-5"></i>
                    <h5 class="mb-0 fw-bold">Add New Holiday</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('holidays.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="holidayDate" class="form-label fw-semibold">Holiday Date</label>
                            <input type="date" class="form-control" id="holidayDate" name="date" required>
                        </div>
                        <div class="mb-3">
                            <label for="holidayDescription" class="form-label fw-semibold">Description (Optional)</label>
                            <input type="text" class="form-control" id="holidayDescription" name="description" placeholder="e.g., Christmas Day, National Holiday">
                        </div>
                        <button type="submit" class="btn btn-primary w-100 mt-2">
                            <i class="bi bi-plus-circle-fill me-1"></i> Add Holiday
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm border-success h-100">
                <div class="card-header bg-success text-white d-flex align-items-center">
                    <i class="bi bi-briefcase-fill me-2 fs-5"></i>
                    <h5 class="mb-0 fw-bold">Designate Working Saturday</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('working-saturdays.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="saturdayDate" class="form-label fw-semibold">Saturday Date</label>
                            <input type="date" class="form-control" id="saturdayDate" name="date" required>
                        </div>
                        <div class="mb-3">
                            <label for="saturdayDescription" class="form-label fw-semibold">Description (Optional)</label>
                            <input type="text" class="form-control" id="saturdayDescription" name="description" placeholder="e.g., Quarterly Review Day">
                        </div>
                        <button type="submit" class="btn btn-success w-100 mt-2">
                            <i class="bi bi-plus-circle-fill me-1"></i> Add Working Saturday
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-light border-bottom border-primary">
                    <h5 class="mb-0 text-primary fw-bold"><i class="bi bi-list-ul me-2"></i>Upcoming Holidays</h5>
                </div>
                <div class="card-body p-0">
                    @if(count($holidays) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">Date</th>
                                        <th scope="col">Description</th>
                                        <th scope="col" class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($holidays as $holiday)
                                        <tr>
                                            <td class="text-nowrap">{{ \Carbon\Carbon::parse($holiday['date'])->format('D, M j, Y') }}</td>
                                            <td>{{ $holiday['description'] ?? 'No description provided' }}</td>
                                            <td class="text-center">
                                                <form action="{{ route('holidays.destroy', $holiday['date']) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to remove this holiday?')">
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
                        <div class="p-3">
                            <div class="alert alert-info mb-0" role="alert">
                                <i class="bi bi-info-circle-fill me-1"></i> No holidays have been added yet.
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-light border-bottom border-success">
                    <h5 class="mb-0 text-success fw-bold"><i class="bi bi-list-ul me-2"></i>Designated Working Saturdays</h5>
                </div>
                <div class="card-body p-0">
                    @if(count($workingSaturdays) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">Date</th>
                                        <th scope="col">Description</th>
                                        <th scope="col" class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($workingSaturdays as $saturday)
                                        <tr>
                                            <td class="text-nowrap">{{ \Carbon\Carbon::parse($saturday['date'])->format('D, M j, Y') }}</td>
                                            <td>{{ $saturday['description'] ?? 'Designated Working Saturday' }}</td>
                                            <td class="text-center">
                                                <form action="{{ route('working-saturdays.destroy', $saturday['date']) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to remove this working Saturday?')">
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
                        <div class="p-3">
                            <div class="alert alert-info mb-0" role="alert">
                                <i class="bi bi-info-circle-fill me-1"></i> No working Saturdays have been added yet.
                            </div>
                        </div>
                    @endif
                </div>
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
        // Get day (0=Sun, 6=Sat). Calculate days to next Saturday. Add 7 for when today is Saturday.
        const daysUntilSaturday = (6 - nextSaturday.getDay() + 7) % 7 || 7; 
        nextSaturday.setDate(nextSaturday.getDate() + daysUntilSaturday);
        const nextSaturdayStr = nextSaturday.toISOString().split('T')[0];
        document.getElementById('saturdayDate').value = nextSaturdayStr;
    });
</script>
@endpush
@endsection