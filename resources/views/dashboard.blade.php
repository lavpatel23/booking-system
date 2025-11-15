@extends('layouts.app')

@section('content')
<div class="container mt-3">
    <div class="d-flex justify-content-between align-items-center p-3 bg-light border rounded shadow-sm">

        <h5 class="mb-0">
            Welcome, {{ auth()->user()->first_name . ' ' . auth()->user()->last_name }}
        </h5>

        <form action="{{ route('logout') }}" method="POST" class="mb-0">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm">
                Logout
            </button>
        </form>

    </div>
</div>

<div class="container mt-3">

    @error('booking_overlap')
    <div class="alert alert-danger text-center">
        {{ $message }}
    </div>
    @enderror

    @if(session('success'))
    <div class="alert alert-success text-center">
        {{ session('success') }}
    </div>
    @endif

    <div class="d-flex justify-content-center align-items-center p-3 bg-light border rounded shadow-sm">

        <div class="border p-4 rounded" style="width: 500px;">
            <h2 class="text-2xl font-semibold mb-4">Create Booking</h2>

            <form method="POST" action="{{ route('bookings.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label" for="customerName">Customer Name</label>
                    <input type="text" id="customerName" name="customer_name"
                           value="{{ old('customer_name') }}" class="form-control" />
                    @error('customer_name')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="customerEmail">Customer Email</label>
                    <input type="email" id="customerEmail" name="customer_email"
                           value="{{ old('customer_email') }}" class="form-control" />
                    @error('customer_email')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="bookingDate">Booking Date</label>
                    <input type="date" id="bookingDate" name="booking_date"
                           value="{{ old('booking_date') }}" class="form-control" />
                    @error('booking_date')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="bookingType">Booking Type</label>
                    <select name="booking_type" id="bookingType" class="form-select" required>
                        <option value="">Select Booking Type</option>
                        <option value="full_day" {{ old('booking_type')=='full_day' ? 'selected' : '' }}>Full Day</option>
                        <option value="half_day" {{ old('booking_type')=='half_day' ? 'selected' : '' }}>Half Day</option>
                        <option value="custom" {{ old('booking_type')=='custom' ? 'selected' : '' }}>Custom</option>
                    </select>
                    @error('booking_type')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-3" id="slot_wrapper" style="display:none;">
                    <label class="form-label" for="bookingSlot">Booking Slot (for Half Day)</label>
                    <select name="booking_slot" id="bookingSlot" class="form-select">
                        <option value="">Select Booking Slot</option>
                        <option value="first_half" {{ old('booking_slot')=='first_half' ? 'selected' : '' }}>First Half</option>
                        <option value="second_half" {{ old('booking_slot')=='second_half' ? 'selected' : '' }}>Second Half</option>
                    </select>
                    @error('booking_slot')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div id="custom_time_wrapper" style="display:none;">
                    <div class="mb-3">
                        <label class="form-label" for="startTime">From (HH:MM)</label>
                        <input type="time" name="start_time" id="startTime"
                               value="{{ old('start_time') }}" class="form-control" />
                        @error('start_time')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="endTime">To (HH:MM)</label>
                        <input type="time" name="end_time" id="endTime"
                               value="{{ old('end_time') }}" class="form-control" />
                        @error('end_time')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Book</button>
                </div>
            </form>
        </div>

    </div>
</div>



<script>
document.addEventListener('DOMContentLoaded', function () {
    const bookingType = document.getElementById('bookingType');
    const slotWrapper = document.getElementById('slot_wrapper');
    const customWrapper = document.getElementById('custom_time_wrapper');

    function syncVisibility() {
        const val = bookingType.value;
        if (val === 'half_day') {
            slotWrapper.style.display = 'block';
            customWrapper.style.display = 'none';
        } else if (val === 'custom') {
            slotWrapper.style.display = 'none';
            customWrapper.style.display = 'block';
        } else {
            slotWrapper.style.display = 'none';
            customWrapper.style.display = 'none';
        }
    }

    bookingType.addEventListener('change', syncVisibility);
    syncVisibility();
});
</script>
@endsection
